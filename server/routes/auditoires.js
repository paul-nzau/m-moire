const express = require('express');
const router = express.Router();
const { getDb } = require('../database');

// Get all auditoires
router.get('/', async (req, res) => {
  try {
    const db = getDb();
    const [rows] = await db.query('SELECT * FROM auditoires ORDER BY nom');
    res.json({ data: rows });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Get one auditoire
router.get('/:id', async (req, res) => {
  try {
    const db = getDb();
    const [rows] = await db.query('SELECT * FROM auditoires WHERE id = ?', [req.params.id]);
    const row = rows[0];
    if (!row) {
      res.status(404).json({ error: 'Auditoire not found' });
      return;
    }
    res.json({ data: row });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Create auditoire
router.post('/', async (req, res) => {
  try {
    const { nom, capacite, batiment, etage, equipements } = req.body;
    const db = getDb();
    const sql = 'INSERT INTO auditoires (nom, capacite, batiment, etage, equipements) VALUES (?, ?, ?, ?, ?)';
    const [result] = await db.query(sql, [nom, capacite, batiment, etage, equipements]);
    res.json({
      message: 'Auditoire created successfully',
      id: result.insertId,
      data: { id: result.insertId, nom, capacite, batiment, etage, equipements }
    });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Update auditoire
router.put('/:id', async (req, res) => {
  try {
    const { nom, capacite, batiment, etage, equipements, disponibilite } = req.body;
    const db = getDb();
    const sql = 'UPDATE auditoires SET nom = ?, capacite = ?, batiment = ?, etage = ?, equipements = ?, disponibilite = ? WHERE id = ?';
    const [result] = await db.query(sql, [nom, capacite, batiment, etage, equipements, disponibilite, req.params.id]);
    if (result.affectedRows === 0) {
      res.status(404).json({ error: 'Auditoire not found' });
      return;
    }
    res.json({ message: 'Auditoire updated successfully' });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Delete auditoire
router.delete('/:id', async (req, res) => {
  try {
    const db = getDb();
    const [result] = await db.query('DELETE FROM auditoires WHERE id = ?', [req.params.id]);
    if (result.affectedRows === 0) {
      res.status(404).json({ error: 'Auditoire not found' });
      return;
    }
    res.json({ message: 'Auditoire deleted successfully' });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

module.exports = router;
