// =====================================================
// server/routes/menu.js — Menu APIs
// =====================================================
const express = require('express');
const db = require('../db');

const router = express.Router();
const CATEGORIES = ['food', 'dessert', 'drink'];

// ---------- API 2: GET /api/menu  (optional ?category=food) ----------
router.get('/', async (req, res) => {
    const { category } = req.query;
    let sql = `SELECT id, name, description, price, image, category
               FROM menu_items
               WHERE is_available = 1`;
    const params = [];

    if (category !== undefined) {
        if (!CATEGORIES.includes(category)) {
            return res.status(400).json({
                success: false,
                message: 'Category must be food, dessert or drink'
            });
        }
        sql += ' AND category = ?';          // ? = safe placeholder
        params.push(category);
    }
    sql += ' ORDER BY category, id';

    try {
        const [rows] = await db.query(sql, params);
        res.json({ success: true, count: rows.length, data: rows });
    } catch (error) {
        console.error(error);
        res.status(500).json({ success: false, message: 'Could not load the menu' });
    }
});

// ---------- API 3: GET /api/menu/categories ----------
router.get('/categories', async (req, res) => {
    try {
        const [rows] = await db.query(
            `SELECT category, COUNT(*) AS items
             FROM menu_items
             WHERE is_available = 1
             GROUP BY category
             ORDER BY category`
        );
        res.json({ success: true, data: rows });
    } catch (error) {
        console.error(error);
        res.status(500).json({ success: false, message: 'Could not load categories' });
    }
});

// ---------- API 4: GET /api/menu/:id ----------
router.get('/:id', async (req, res) => {
    const id = Number(req.params.id);
    if (!Number.isInteger(id) || id < 1) {
        return res.status(400).json({ success: false, message: 'Menu id must be a positive number' });
    }

    try {
        const [rows] = await db.query(
            `SELECT id, name, description, price, image, category
             FROM menu_items
             WHERE id = ? AND is_available = 1`,
            [id]
        );
        if (rows.length === 0) {
            return res.status(404).json({ success: false, message: `Menu item #${id} not found` });
        }
        res.json({ success: true, data: rows[0] });
    } catch (error) {
        console.error(error);
        res.status(500).json({ success: false, message: 'Could not load the menu item' });
    }
});

module.exports = router;