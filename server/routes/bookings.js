// =====================================================
// server/routes/bookings.js — booking API addresses only
// =====================================================
const express = require('express');
const { createBooking, getBookingStatus } = require('../controllers/bookingController');

const router = express.Router();

router.post('/', createBooking);            // API 6: make a booking
router.get('/status', getBookingStatus);    // API 7: check booking status

module.exports = router;