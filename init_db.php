<?php
require_once __DIR__ . '/config.php';

if (file_exists(DB_PATH)) {
    unlink(DB_PATH);
}

$db = new PDO('sqlite:' . DB_PATH);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec('PRAGMA foreign_keys = ON');
$db->exec(
    'CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password_hash TEXT NOT NULL,
        role TEXT NOT NULL,
        display_name TEXT NOT NULL,
        company TEXT,
        training_program TEXT NOT NULL,
        training_cost REAL NOT NULL
    )'
);

$db->exec(
    'CREATE TABLE transactions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        transaction_date TEXT NOT NULL,
        receipt_no TEXT NOT NULL,
        amount REAL NOT NULL,
        payment_method TEXT NOT NULL,
        status TEXT NOT NULL,
        created_at TEXT NOT NULL,
        note TEXT,
        FOREIGN KEY(user_id) REFERENCES users(id)
    )'
);

$db->exec(
    'CREATE TRIGGER immutable_transactions_update
    BEFORE UPDATE ON transactions
    BEGIN
        SELECT RAISE(ABORT, "Transactions are immutable");
    END;'
);

$db->exec(
    'CREATE TRIGGER immutable_transactions_delete
    BEFORE DELETE ON transactions
    BEGIN
        SELECT RAISE(ABORT, "Transactions are immutable");
    END;'
);

$users = [
    ['client1', 'clientpass', 'client', 'Ali Traoré', 'Entreprise A', 'Gestion administrative', 400000],
    ['cashier1', 'cashierpass', 'cashier', 'Sadia Coulibaly', null, 'Comptabilité', 0],
    ['admin1', 'adminpass', 'admin', 'Direction DIPRO', null, 'Direction', 0],
    ['client2', 'clientpass', 'client', 'Entreprise B', 'Entreprise B', 'Technique Réseau', 500000],
];

$stmt = $db->prepare('INSERT INTO users (username, password_hash, role, display_name, company, training_program, training_cost) VALUES (:username, :hash, :role, :display_name, :company, :training_program, :training_cost)');
foreach ($users as $user) {
    $stmt->execute([
        ':username' => $user[0],
        ':hash' => password_hash($user[1], PASSWORD_DEFAULT),
        ':role' => $user[2],
        ':display_name' => $user[3],
        ':company' => $user[4],
        ':training_program' => $user[5],
        ':training_cost' => $user[6],
    ]);
}

$transactions = [
    [1, '2026-06-01 10:15:00', 'REC-1001', 150000, 'Espèces', 'Validé', 'Paiement initial'],
    [1, '2026-06-10 14:30:00', 'REC-1002', 100000, 'Virement', 'Validé', 'Deuxième versement'],
    [4, '2026-06-05 09:00:00', 'REC-1003', 250000, 'Carte bancaire', 'Validé', 'Première tranche'],
];

$stmt = $db->prepare('INSERT INTO transactions (user_id, transaction_date, receipt_no, amount, payment_method, status, created_at, note) VALUES (:user_id, :transaction_date, :receipt_no, :amount, :payment_method, :status, :created_at, :note)');
foreach ($transactions as $transaction) {
    $stmt->execute([
        ':user_id' => $transaction[0],
        ':transaction_date' => $transaction[1],
        ':receipt_no' => $transaction[2],
        ':amount' => $transaction[3],
        ':payment_method' => $transaction[4],
        ':status' => $transaction[5],
        ':created_at' => date('Y-m-d H:i:s'),
        ':note' => $transaction[6],
    ]);
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Initialisation terminée</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <header class="page-header">
        <div class="brand">
            <div class="brand-text">
                <h1>Initialisation terminée</h1>
                <p>La base de données a été créée avec des comptes de démonstration.</p>
            </div>
        </div>
    </header>
    <div class="card">
        <p>Utilisez les identifiants suivants :</p>
        <ul>
            <li><strong>client1</strong> / clientpass</li>
            <li><strong>cashier1</strong> / cashierpass</li>
            <li><strong>admin1</strong> / adminpass</li>
        </ul>
        <p><a href="login.php">Accéder à la connexion</a></p>
    </div>
</div>
</body>
</html>
