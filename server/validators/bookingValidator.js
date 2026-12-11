// =====================================================
// server/validators/bookingValidator.js — checks booking data
// =====================================================
const { todayInIndia, isRealDate } = require('../utils/helpers');

// Checks every field of a new booking and collects all mistakes at once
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

// Checks the booking code and phone for a status check.
// Returns { id, phone } if correct, or null if wrong.
function validateStatusQuery(query) {
    const code  = String(query.code ?? '').trim().toUpperCase();
    const phone = String(query.phone ?? '').replace(/\s+/g, '');
    const match = code.match(/^SG-(\d{1,10})$/);

    if (!match || !/^\d{10}$/.test(phone)) return null;
    return { id: Number(match[1]), phone };
}

module.exports = { validateBooking, validateStatusQuery };