const mysql = require('mysql2/promise');
const dotenv = require('dotenv');
dotenv.config();

let pool;

const initDb = async () => {
  const {
    DB_HOST = 'localhost',
    DB_PORT = '3306',
    DB_USER = 'root',
    DB_PASSWORD = '',
    DB_NAME = 'gestion_auditoires_ukv'
  } = process.env;

  const connection = await mysql.createConnection({
    host: DB_HOST,
    port: Number(DB_PORT),
    user: DB_USER,
    password: DB_PASSWORD
  });

  await connection.query(`CREATE DATABASE IF NOT EXISTS \`${DB_NAME}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci`);
  await connection.end();

  pool = mysql.createPool({
    host: DB_HOST,
    port: Number(DB_PORT),
    user: DB_USER,
    password: DB_PASSWORD,
    database: DB_NAME,
    waitForConnections: true,
    connectionLimit: 10,
    queueLimit: 0,
    charset: 'utf8mb4'
  });

  await createTables();
};

const createTables = async () => {
  const tables = [
    `CREATE TABLE IF NOT EXISTS auditoires (
      id INT AUTO_INCREMENT PRIMARY KEY,
      nom VARCHAR(255) NOT NULL,
      capacite INT NOT NULL,
      batiment VARCHAR(255),
      etage VARCHAR(255),
      equipements TEXT,
      disponibilite TINYINT(1) DEFAULT 1,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB`,

    `CREATE TABLE IF NOT EXISTS promotions (
      id INT AUTO_INCREMENT PRIMARY KEY,
      nom VARCHAR(255) NOT NULL,
      annee INT NOT NULL,
      effectif INT NOT NULL,
      specialite VARCHAR(255),
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB`,

    `CREATE TABLE IF NOT EXISTS enseignants (
      id INT AUTO_INCREMENT PRIMARY KEY,
      nom VARCHAR(255) NOT NULL,
      prenom VARCHAR(255) NOT NULL,
      email VARCHAR(255) UNIQUE,
      telephone VARCHAR(255),
      departement VARCHAR(255),
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB`,

    `CREATE TABLE IF NOT EXISTS cours (
      id INT AUTO_INCREMENT PRIMARY KEY,
      code VARCHAR(100) NOT NULL UNIQUE,
      titre VARCHAR(255) NOT NULL,
      volume_horaire INT NOT NULL,
      type_cours VARCHAR(100),
      enseignant_id INT,
      promotion_id INT,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      CONSTRAINT fk_cours_enseignant FOREIGN KEY (enseignant_id) REFERENCES enseignants(id) ON DELETE SET NULL ON UPDATE CASCADE,
      CONSTRAINT fk_cours_promotion FOREIGN KEY (promotion_id) REFERENCES promotions(id) ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE=InnoDB`,

    `CREATE TABLE IF NOT EXISTS affectations (
      id INT AUTO_INCREMENT PRIMARY KEY,
      cours_id INT NOT NULL,
      auditoire_id INT NOT NULL,
      jour VARCHAR(50) NOT NULL,
      heure_debut TIME NOT NULL,
      heure_fin TIME NOT NULL,
      semestre VARCHAR(100),
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      CONSTRAINT fk_affectations_cours FOREIGN KEY (cours_id) REFERENCES cours(id) ON DELETE CASCADE ON UPDATE CASCADE,
      CONSTRAINT fk_affectations_auditoire FOREIGN KEY (auditoire_id) REFERENCES auditoires(id) ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE=InnoDB`
  ];

  for (const sql of tables) {
    await pool.query(sql);
  }
};

const getDb = () => pool;

module.exports = {
  initDb,
  getDb
};
