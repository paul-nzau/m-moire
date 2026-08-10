const express = require('express');
const router = express.Router();
const { getDb } = require('../database');

// Get all promotions
router.get('/', async (req, res) => {
  try {
    const db = getDb();
    const [rows] = await db.query('SELECT * FROM promotions ORDER BY annee DESC, nom');
    res.json({ data: rows });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Get one promotion
router.get('/:id', async (req, res) => {
  try {
    const db = getDb();
    const [rows] = await db.query('SELECT * FROM promotions WHERE id = ?', [req.params.id]);
    const row = rows[0];
    if (!row) {
      res.status(404).json({ error: 'Promotion not found' });
      return;
    }
    res.json({ data: row });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Create promotion
router.post('/', async (req, res) => {
  try {
    const { nom, annee, effectif, specialite } = req.body;
    const db = getDb();
    const sql = 'INSERT INTO promotions (nom, annee, effectif, specialite) VALUES (?, ?, ?, ?)';
    const [result] = await db.query(sql, [nom, annee, effectif, specialite]);
    res.json({ 
      message: 'Promotion created successfully', 
      id: result.insertId,
      data: { id: result.insertId, nom, annee, effectif, specialite }
    });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Update promotion
router.put('/:id', async (req, res) => {
  try {
    const { nom, annee, effectif, specialite } = req.body;
    const db = getDb();
    const sql = 'UPDATE promotions SET nom = ?, annee = ?, effectif = ?, specialite = ? WHERE id = ?';
    const [result] = await db.query(sql, [nom, annee, effectif, specialite, req.params.id]);
    if (result.affectedRows === 0) {
      res.status(404).json({ error: 'Promotion not found' });
      return;
    }
    res.json({ message: 'Promotion updated successfully' });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Delete promotion
router.delete('/:id', async (req, res) => {
  try {
    const db = getDb();
    const [result] = await db.query('DELETE FROM promotions WHERE id = ?', [req.params.id]);
    if (result.affectedRows === 0) {
      res.status(404).json({ error: 'Promotion not found' });
      return;
    }
    res.json({ message: 'Promotion deleted successfully' });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

module.exports = router;
