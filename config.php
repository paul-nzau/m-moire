<?php
session_start();

$envHost = getenv('DB_HOST');
$envName = getenv('DB_NAME');
$envUser = getenv('DB_USER');
$envPass = getenv('DB_PASS');

const DB_HOST = '127.0.0.1';
const DB_NAME = 'inpp_finance';
const DB_USER = 'root';
const DB_PASS = '';

if ($envHost !== false && $envHost !== '') {
    define('DB_HOST', $envHost);
}
if ($envName !== false && $envName !== '') {
    define('DB_NAME', $envName);
}
if ($envUser !== false && $envUser !== '') {
    define('DB_USER', $envUser);
}
if ($envPass !== false) {
    define('DB_PASS', $envPass);
}

function get_db() {
    static $db = null;
    if ($db === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $db = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $db;
}

function h($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}

function require_role(array $roles) {
    $user = current_user();
    if (!$user || !in_array($user['role'], $roles, true)) {
        http_response_code(403);
        echo '<p>Accès refusé.</p>';
        exit;
    }
}

function format_price($amount) {
    return number_format((float)$amount, 2, ',', ' ') . ' CFA';
}

function format_date($date)
{
    return date('d/m/Y H:i', strtotime($date));
}

function get_user_by_id($userId)
{
    $stmt = get_db()->prepare('SELECT * FROM utilisateurs WHERE id_utilisateur = :id');
    $stmt->execute([':id' => $userId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function get_account_summary($user)
{
    $db = get_db();
    $stmt = $db->prepare('SELECT COALESCE(SUM(montant_total_du), 0) FROM inscriptions_formations WHERE id_utilisateur = :user_id');
    $stmt->execute([':user_id' => $user['id_utilisateur']]);
    $due = (float)$stmt->fetchColumn();

    $stmt = $db->prepare('SELECT COALESCE(SUM(t.montant_verse), 0) FROM transactions t JOIN inscriptions_formations i ON t.id_inscription = i.id_inscription WHERE i.id_utilisateur = :user_id');
    $stmt->execute([':user_id' => $user['id_utilisateur']]);
    $paid = (float)$stmt->fetchColumn();

    $balance = $paid - $due;
    return [
        'training_cost' => $due,
        'total_paid' => $paid,
        'balance' => $balance,
        'status' => $balance < 0 ? 'Débiteur' : 'Créditeur',
    ];
}
