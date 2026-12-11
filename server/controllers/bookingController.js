// =====================================================
// server/controllers/bookingController.js — what each booking API does
// =====================================================
const Booking = require('../models/bookingModel');
const { validateBooking, validateStatusQuery } = require('../validators/bookingValidator');
const { makeCode } = require('../utils/helpers');

// POST /api/bookings — make a booking
async function createBooking(req, res) {
    const { data, errors } = validateBooking(req.body || {});

    if (Object.keys(errors).length > 0) {
        return res.status(400).json({ success: false, message: 'Please correct the highlighted fields', errors });
    }

    try {
        const id = await Booking.create(data);
        res.status(201).json({
            success: true,
            message: 'Your Spice Garden reservation has been saved successfully!',
            data: { id, code: makeCode(id), status: 'pending' }
        });
    } catch (error) {
        console.error(error);
        res.status(500).json({ success: false, message: 'Could not save your booking. Please try again.' });
    }
}

// GET /api/bookings/status?code=SG-0007&phone=9876543210 — check a booking
async function getBookingStatus(req, res) {
    const query = validateStatusQuery(req.query);

    if (!query) {
        return res.status(400).json({
            success: false,
            message: 'Send your booking code (like SG-0007) and the 10-digit phone number used for the booking'
        });
    }

    try {
        const b = await Booking.findByIdAndPhone(query.id, query.phone);
        if (!b) {
            return res.status(404).json({ success: false, message: 'No booking found with this code and phone number' });
        }

        res.json({
            success: true,
            data: {
                code: makeCode(b.id), name: b.full_name, date: b.booking_date,
                time: b.booking_time, guests: b.guests, status: b.status
            }
        });
    } catch (error) {
        console.error(error);
        res.status(500).json({ success: false, message: 'Could not check the booking' });
    }
}

module.exports = { createBooking, getBookingStatus };