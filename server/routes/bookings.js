// =====================================================
// server/routes/bookings.js — Customer booking APIs
// =====================================================
const express = require('express');
const db = require('../db');

const router = express.Router();

// ---------- Small helpers ----------

// Today's date in India, as "2026-12-11"
function todayInIndia() {
    return new Date().toLocaleDateString('en-CA', { timeZone: 'Asia/Kolkata' });
}

// Checks "2026-12-20" is a real date (not 2026-02-31)
function isRealDate(text) {
    if (!/^\d{4}-\d{2}-\d{2}$/.test(text)) return false;
    const d = new Date(text + 'T00:00:00Z');
    return !isNaN(d) && d.toISOString().slice(0, 10) === text;
}

// Booking id 7 -> "SG-0007"
function makeCode(id) {
    return 'SG-' + String(id).padStart(4, '0');
}

// Checks every field and collects all mistakes at once
function validateBooking(body) {
    const errors = {};
    const data = {
        full_name:       String(body.full_name ?? '').trim(),
        email:           String(body.email ?? '').trim().toLowerCase(),
        phone:           String(body.phone ?? '').replace(/\s+/g, ''),
        booking_date:    String(body.booking_date ?? '').trim(),
        booking_time:    String(body.booking_time ?? '').trim(),
        guests:          Number(body.guests),
        special_request: String(body.special_request ?? '').trim()
    };

    if (data.full_name.length < 2 || data.full_name.length > 100) {
        errors.full_name = 'Name must be 2 to 100 characters';
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(data.email) || data.email.length > 100) {
        errors.email = 'Enter a valid email address';
    }
    if (!/^\d{10}$/.test(data.phone)) {
        errors.phone = 'Phone number must be exactly 10 digits';
    }
    if (!isRealDate(data.booking_date)) {
        errors.booking_date = 'Date must be in YYYY-MM-DD format, e.g. 2026-12-20';
    } else if (data.booking_date < todayInIndia()) {
        errors.booking_date = 'Booking date cannot be in the past';
    }
    if (!/^([01]\d|2[0-3]):[0-5]\d$/.test(data.booking_time)) {
        errors.booking_time = 'Time must be in HH:MM format, e.g. 19:30';
    }
    if (!Number.isInteger(data.guests) || data.guests < 1 || data.guests > 20) {
        errors.guests = 'Guests must be a whole number from 1 to 20';
    }
    if (data.special_request.length > 300) {
        errors.special_request = 'Special request can be at most 300 characters';
    }

    return { data, errors };
}

// ---------- API 6: POST /api/bookings — make a booking ----------
router.post('/', async (req, res) => {
    const { data, errors } = validateBooking(req.body || {});

    if (Object.keys(errors).length > 0) {
        return res.status(400).json({
            success: false,
            message: 'Please correct the highlighted fields',
            errors
        });
    }

    try {
        const [result] = await db.query(
            `INSERT INTO reservations
                (full_name, email, phone, booking_date, booking_time, guests, special_request, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')`,
            [data.full_name, data.email, data.phone, data.booking_date,
             data.booking_time, data.guests, data.special_request]
        );

        const id = result.insertId;
        res.status(201).json({
            success: true,
            message: 'Your Spice Garden reservation has been saved successfully!',
            data: { id, code: makeCode(id), status: 'pending' }
        });
    } catch (error) {
        console.error(error);
        res.status(500).json({ success: false, message: 'Could not save your booking. Please try again.' });
    }
});

// ---------- API 7: GET /api/bookings/status?code=SG-0007&phone=9876543210 ----------
router.get('/status', async (req, res) => {
    const code  = String(req.query.code ?? '').trim().toUpperCase();
    const phone = String(req.query.phone ?? '').replace(/\s+/g, '');
    const match = code.match(/^SG-(\d{1,10})$/);

    if (!match || !/^\d{10}$/.test(phone)) {
        return res.status(400).json({
            success: false,
            message: 'Send your booking code (like SG-0007) and the 10-digit phone number used for the booking'
        });
    }

    try {
        const [rows] = await db.query(
            `SELECT id, full_name, booking_date, booking_time, guests, status
             FROM reservations
             WHERE id = ? AND phone = ?`,
            [Number(match[1]), phone]
        );

        if (rows.length === 0) {
            return res.status(404).json({ success: false, message: 'No booking found with this code and phone number' });
        }

        const b = rows[0];
        res.json({
            success: true,
            data: {
                code: makeCode(b.id),
                name: b.full_name,
                date: b.booking_date,
                time: b.booking_time,
                guests: b.guests,
                status: b.status
            }
        });
    } catch (error) {
        console.error(error);
        res.status(500).json({ success: false, message: 'Could not check the booking' });
    }
});

module.exports = router;