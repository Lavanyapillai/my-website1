// =====================================================
// server/db.js — connection to the MySQL database
// =====================================================
const mysql = require('mysql2/promise');

const db = mysql.createPool({
    host:     process.env.DB_HOST,
    user:     process.env.DB_USER,
    password: process.env.DB_PASSWORD || '',
    database: process.env.DB_NAME,
    waitForConnections: true,
    connectionLimit: 10,
    dateStrings: true          // dates come back as "2026-12-11"
});

module.exports = db;
