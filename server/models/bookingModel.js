// =====================================================
// server/models/bookingModel.js — all SQL for bookings
// =====================================================
const db = require('../db');

// Saves a new booking and returns its id
async function create(b) {
    const [result] = await db.query(
        `INSERT INTO reservations
            (full_name, email, phone, booking_date, booking_time, guests, special_request, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')`,
        [b.full_name, b.email, b.phone, b.booking_date, b.booking_time, b.guests, b.special_request]
    );
    return result.insertId;
}

// Finds a booking by id AND phone (returns null if not found)
async function findByIdAndPhone(id, phone) {
    const [rows] = await db.query(
        `SELECT id, full_name, booking_date, booking_time, guests, status
         FROM reservations
         WHERE id = ? AND phone = ?`,
        [id, phone]
    );
    return rows[0] || null;
}

module.exports = { create, findByIdAndPhone };