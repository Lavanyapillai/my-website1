// =====================================================
// server/server.js — Spice Garden API (Node.js + Express)
// =====================================================
require('dotenv').config({ quiet: true });   // read settings from .env
const express = require('express');
const cors = require('cors');
const db = require('./db');

const app = express();
const PORT = process.env.PORT || 5050;

// ---------- Settings ----------
app.use(cors({ origin: 'http://localhost:5173' }));  // allow only our React site
app.use(express.json());                              // read JSON sent to the API

// ---------- API 1: Health check (server + database) ----------
app.get('/api/health', async (req, res) => {
    try {
        await db.query('SELECT 1');          // tiny test query
        res.json({
            success: true,
            message: 'Spice Garden API is running',
            database: 'connected',
            time: new Date().toISOString()
        });
    } catch (error) {
        res.status(500).json({
            success: false,
            message: 'Server is running but the database is not connected',
            error: error.message
        });
    }
});
// ---------- Menu APIs ----------
app.use('/api/menu', require('./routes/menu'));
app.use('/api/bookings', require('./routes/bookings'));
// ---------- Unknown API address ----------
app.use((req, res) => {
    res.status(404).json({ success: false, message: 'API not found' });
});
// ---------- Error handler (bad JSON, unexpected errors) ----------
app.use((err, req, res, next) => {
    if (err.type === 'entity.parse.failed') {
        return res.status(400).json({ success: false, message: 'Invalid JSON in request body' });
    }
    console.error(err);
    res.status(500).json({ success: false, message: 'Something went wrong on the server' });
});
// ---------- Start the server ----------
app.listen(PORT, (error) => {
    if (error) {
        console.error(`Could not start server: ${error.message}`);
        process.exit(1);
    }
    console.log(`Spice Garden API running at http://localhost:${PORT}`);
});
