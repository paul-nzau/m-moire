const express = require('express');
const router = express.Router();
const { getDb } = require('../database');

// Get emploi du temps by auditoire
router.get('/auditoire/:auditoireId', async (req, res) => {
  try {
    const db = getDb();
    const sql = `
      SELECT a.*, c.code as cours_code, c.titre as cours_titre,
             e.nom as enseignant_nom, e.prenom as enseignant_prenom,
             p.nom as promotion_nom
      FROM affectations a
      JOIN cours c ON a.cours_id = c.id
      LEFT JOIN enseignants e ON c.enseignant_id = e.id
      LEFT JOIN promotions p ON c.promotion_id = p.id
      WHERE a.auditoire_id = ?
      ORDER BY a.jour, a.heure_debut
    `;
    const [rows] = await db.query(sql, [req.params.auditoireId]);
    res.json({ data: rows });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Get emploi du temps by promotion
router.get('/promotion/:promotionId', async (req, res) => {
  try {
    const db = getDb();
    const sql = `
      SELECT a.*, c.code as cours_code, c.titre as cours_titre,
             aud.nom as auditoire_nom, aud.batiment, aud.etage,
             e.nom as enseignant_nom, e.prenom as enseignant_prenom
      FROM affectations a
      JOIN cours c ON a.cours_id = c.id
      JOIN auditoires aud ON a.auditoire_id = aud.id
      LEFT JOIN enseignants e ON c.enseignant_id = e.id
      WHERE c.promotion_id = ?
      ORDER BY a.jour, a.heure_debut
    `;
    const [rows] = await db.query(sql, [req.params.promotionId]);
    res.json({ data: rows });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Get one affectation
router.get('/:id', async (req, res) => {
  try {
    const db = getDb();
    const sql = `
      SELECT a.*, c.code as cours_code, c.titre as cours_titre, 
             aud.nom as auditoire_nom, aud.capacite as auditoire_capacite,
             e.nom as enseignant_nom, e.prenom as enseignant_prenom,
             p.nom as promotion_nom
      FROM affectations a
      JOIN cours c ON a.cours_id = c.id
      JOIN auditoires aud ON a.auditoire_id = aud.id
      LEFT JOIN enseignants e ON c.enseignant_id = e.id
      LEFT JOIN promotions p ON c.promotion_id = p.id
      WHERE a.id = ?
    `;
    const [rows] = await db.query(sql, [req.params.id]);
    const row = rows[0];
    if (!row) {
      res.status(404).json({ error: 'Affectation not found' });
      return;
    }
    res.json({ data: row });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Get all affectations
router.get('/', async (req, res) => {
  try {
    const db = getDb();
    const sql = `
      SELECT a.*, c.code as cours_code, c.titre as cours_titre, 
             aud.nom as auditoire_nom, aud.capacite as auditoire_capacite,
             e.nom as enseignant_nom, e.prenom as enseignant_prenom,
             p.nom as promotion_nom
      FROM affectations a
      JOIN cours c ON a.cours_id = c.id
      JOIN auditoires aud ON a.auditoire_id = aud.id
      LEFT JOIN enseignants e ON c.enseignant_id = e.id
      LEFT JOIN promotions p ON c.promotion_id = p.id
      ORDER BY a.jour, a.heure_debut
    `;
    const [rows] = await db.query(sql);
    res.json({ data: rows });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Create affectation
router.post('/', async (req, res) => {
  try {
    const { cours_id, auditoire_id, jour, heure_debut, heure_fin, semestre } = req.body;
    const db = getDb();
    const conflictCheck = `
      SELECT * FROM affectations 
      WHERE auditoire_id = ? 
      AND jour = ? 
      AND ((heure_debut <= ? AND heure_fin >= ?) OR (heure_debut <= ? AND heure_fin >= ?) OR (heure_debut >= ? AND heure_fin <= ?))
    `;
    const [conflicts] = await db.query(conflictCheck, [auditoire_id, jour, heure_debut, heure_debut, heure_fin, heure_fin, heure_debut, heure_fin]);
    if (conflicts.length > 0) {
      res.status(400).json({ error: 'Conflit d\'horaire: cet auditoire est déjà occupé à ce moment' });
      return;
    }
    const sql = 'INSERT INTO affectations (cours_id, auditoire_id, jour, heure_debut, heure_fin, semestre) VALUES (?, ?, ?, ?, ?, ?)';
    const [result] = await db.query(sql, [cours_id, auditoire_id, jour, heure_debut, heure_fin, semestre || null]);
    res.json({ 
      message: 'Affectation created successfully', 
      id: result.insertId,
      data: { id: result.insertId, cours_id, auditoire_id, jour, heure_debut, heure_fin, semestre }
    });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Update affectation
router.put('/:id', async (req, res) => {
  try {
    const { cours_id, auditoire_id, jour, heure_debut, heure_fin, semestre } = req.body;
    const db = getDb();
    const conflictCheck = `
      SELECT * FROM affectations 
      WHERE auditoire_id = ? 
      AND jour = ? 
      AND id != ?
      AND ((heure_debut <= ? AND heure_fin >= ?) OR (heure_debut <= ? AND heure_fin >= ?) OR (heure_debut >= ? AND heure_fin <= ?))
    `;
    const [conflicts] = await db.query(conflictCheck, [auditoire_id, jour, req.params.id, heure_debut, heure_debut, heure_fin, heure_fin, heure_debut, heure_fin]);
    if (conflicts.length > 0) {
      res.status(400).json({ error: 'Conflit d\'horaire: cet auditoire est déjà occupé à ce moment' });
      return;
    }
    const sql = 'UPDATE affectations SET cours_id = ?, auditoire_id = ?, jour = ?, heure_debut = ?, heure_fin = ?, semestre = ? WHERE id = ?';
    const [result] = await db.query(sql, [cours_id, auditoire_id, jour, heure_debut, heure_fin, semestre || null, req.params.id]);
    if (result.affectedRows === 0) {
      res.status(404).json({ error: 'Affectation not found' });
      return;
    }
    res.json({ message: 'Affectation updated successfully' });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// Delete affectation
router.delete('/:id', async (req, res) => {
  try {
    const db = getDb();
    const [result] = await db.query('DELETE FROM affectations WHERE id = ?', [req.params.id]);
    if (result.affectedRows === 0) {
      res.status(404).json({ error: 'Affectation not found' });
      return;
    }
    res.json({ message: 'Affectation deleted successfully' });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

module.exports = router;
