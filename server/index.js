require('dotenv').config();
const path = require('path');
const express = require('express');
const cors = require('cors');
const db = require('./database');

const app = express();
const PORT = process.env.PORT || 5000;

// Middleware
app.use(cors());
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Routes
app.use('/api/auditoires', require('./routes/auditoires'));
app.use('/api/cours', require('./routes/cours'));
app.use('/api/promotions', require('./routes/promotions'));
app.use('/api/enseignants', require('./routes/enseignants'));
app.use('/api/affectations', require('./routes/affectations'));

if (process.env.NODE_ENV === 'production') {
  const clientBuildPath = path.join(__dirname, '../client/dist');
  app.use(express.static(clientBuildPath));
  app.get('*', (req, res) => {
    res.sendFile(path.join(clientBuildPath, 'index.html'));
  });
}

// Initialize database and start server
const startServer = async () => {
  try {
    await db.initDb();
    console.log('Database initialized successfully');
    app.listen(PORT, () => {
      console.log(`Server running on port ${PORT}`);
    });
  } catch (err) {
    console.error('Database initialization error:', err);
    process.exit(1);
  }
};

startServer();
