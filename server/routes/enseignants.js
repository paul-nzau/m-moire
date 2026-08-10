const express = require('express');
const router = express.Router();
const { getDb } = require('../database');

// Get all enseignants
router.get('/', async (req, res) => {
  try {
    const db = getDb();
    const [rows] = await db.query('SELECT * FROM enseignants ORDER BY nom, prenom');
    res.json({ data: rows });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Get one enseignant
router.get('/:id', async (req, res) => {
  try {
    const db = getDb();
    const [rows] = await db.query('SELECT * FROM enseignants WHERE id = ?', [req.params.id]);
    const row = rows[0];
    if (!row) {
      res.status(404).json({ error: 'Enseignant not found' });
      return;
    }
    res.json({ data: row });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Create enseignant
router.post('/', async (req, res) => {
  try {
    const { nom, prenom, email, telephone, departement } = req.body;
    const db = getDb();
    const sql = 'INSERT INTO enseignants (nom, prenom, email, telephone, departement) VALUES (?, ?, ?, ?, ?)';
    const [result] = await db.query(sql, [nom, prenom, email || null, telephone || null, departement || null]);
    res.json({ 
      message: 'Enseignant created successfully', 
      id: result.insertId,
      data: { id: result.insertId, nom, prenom, email, telephone, departement }
    });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Update enseignant
router.put('/:id', async (req, res) => {
  try {
    const { nom, prenom, email, telephone, departement } = req.body;
    const db = getDb();
    const sql = 'UPDATE enseignants SET nom = ?, prenom = ?, email = ?, telephone = ?, departement = ? WHERE id = ?';
    const [result] = await db.query(sql, [nom, prenom, email || null, telephone || null, departement || null, req.params.id]);
    if (result.affectedRows === 0) {
      res.status(404).json({ error: 'Enseignant not found' });
      return;
    }
    res.json({ message: 'Enseignant updated successfully' });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Delete enseignant
router.delete('/:id', async (req, res) => {
  try {
    const db = getDb();
    const [result] = await db.query('DELETE FROM enseignants WHERE id = ?', [req.params.id]);
    if (result.affectedRows === 0) {
      res.status(404).json({ error: 'Enseignant not found' });
      return;
    }
    res.json({ message: 'Enseignant deleted successfully' });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

module.exports = router;
