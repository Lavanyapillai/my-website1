// =====================================================
// server/utils/helpers.js — small helper functions
// =====================================================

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

module.exports = { todayInIndia, isRealDate, makeCode };