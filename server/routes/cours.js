const express = require('express');
const router = express.Router();
const { getDb } = require('../database');

// Get all cours
router.get('/', async (req, res) => {
  try {
    const db = getDb();
    const sql = `
      SELECT c.*, e.nom as enseignant_nom, e.prenom as enseignant_prenom, p.nom as promotion_nom 
      FROM cours c 
      LEFT JOIN enseignants e ON c.enseignant_id = e.id 
      LEFT JOIN promotions p ON c.promotion_id = p.id
      ORDER BY c.code
    `;
    const [rows] = await db.query(sql);
    res.json({ data: rows });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Get one cours
router.get('/:id', async (req, res) => {
  try {
    const db = getDb();
    const sql = `
      SELECT c.*, e.nom as enseignant_nom, e.prenom as enseignant_prenom, p.nom as promotion_nom 
      FROM cours c 
      LEFT JOIN enseignants e ON c.enseignant_id = e.id 
      LEFT JOIN promotions p ON c.promotion_id = p.id
      WHERE c.id = ?
    `;
    const [rows] = await db.query(sql, [req.params.id]);
    const row = rows[0];
    if (!row) {
      res.status(404).json({ error: 'Cours not found' });
      return;
    }
    res.json({ data: row });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Create cours
router.post('/', async (req, res) => {
  try {
    const { code, titre, volume_horaire, type_cours, enseignant_id, promotion_id } = req.body;
    const db = getDb();
    const sql = `INSERT INTO cours (code, titre, volume_horaire, type_cours, enseignant_id, promotion_id) VALUES (?, ?, ?, ?, ?, ?)`;
    const [result] = await db.query(sql, [code, titre, volume_horaire, type_cours, enseignant_id || null, promotion_id || null]);
    res.json({ 
      message: 'Cours created successfully', 
      id: result.insertId,
      data: { id: result.insertId, code, titre, volume_horaire, type_cours, enseignant_id, promotion_id }
    });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Update cours
router.put('/:id', async (req, res) => {
  try {
    const { code, titre, volume_horaire, type_cours, enseignant_id, promotion_id } = req.body;
    const db = getDb();
    const sql = `UPDATE cours SET code = ?, titre = ?, volume_horaire = ?, type_cours = ?, enseignant_id = ?, promotion_id = ? WHERE id = ?`;
    const [result] = await db.query(sql, [code, titre, volume_horaire, type_cours, enseignant_id || null, promotion_id || null, req.params.id]);
    if (result.affectedRows === 0) {
      res.status(404).json({ error: 'Cours not found' });
      return;
    }
    res.json({ message: 'Cours updated successfully' });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Delete cours
router.delete('/:id', async (req, res) => {
  try {
    const db = getDb();
    const [result] = await db.query('DELETE FROM cours WHERE id = ?', [req.params.id]);
    if (result.affectedRows === 0) {
      res.status(404).json({ error: 'Cours not found' });
      return;
    }
    res.json({ message: 'Cours deleted successfully' });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

module.exports = router;
