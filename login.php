<?php
require_once __DIR__ . '/config.php';

$error = null;
$usersCount = 0;
try {
    $stmt = get_db()->query('SELECT COUNT(*) FROM utilisateurs');
    $usersCount = (int)$stmt->fetchColumn();
} catch (PDOException $e) {
    $error = 'Impossible de vérifier les utilisateurs : ' . h($e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricule = trim($_POST['matricule'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($matricule === '' || $password === '') {
        $error = 'Veuillez renseigner votre identifiant et votre mot de passe.';
    } else {
        $stmt = get_db()->prepare('SELECT * FROM utilisateurs WHERE matricule = :matricule LIMIT 1');
        $stmt->execute([':matricule' => $matricule]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && (password_verify($password, $user['mot_de_passe']) || $password === $user['mot_de_passe'])) {
            unset($user['mot_de_passe']);
            $_SESSION['user'] = $user;
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Identifiants incorrects.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Connexion - INPP Mini-application</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon-16x16.png">
    <link rel="shortcut icon" href="assets/favicon.ico">
    <script>document.documentElement.classList.add('skeleton-active');</script>
</head>
<body class="auth-page">
<div class="auth-layout">
    <aside class="auth-side auth-side-left">
        <div class="auth-decor">
            <span>INPP/BOMA</span>
        </div>
    </aside>

    <main class="auth-card card">
        <div class="auth-header">
            <h1>Se connecter</h1>
            <p class="auth-subtitle">Accédez à votre espace INPP en toute sécurité.</p>
        </div>

        <?php if ($error): ?>
            <div class="note error"><?php echo h($error); ?></div>
        <?php endif; ?>

        <?php if ($usersCount === 0): ?>
            <div class="note warning">
                Aucun utilisateur n'existe encore dans la base.
                <br>
                <a class="button-link" href="setup.php">Créer les comptes de démonstration</a>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <div class="form-group">
                <label>Matricule / Identifiant</label>
                <input type="text" name="matricule" value="<?php echo h($_POST['matricule'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Se connecter</button>
        </form>

        
    </main>


</div>
<script src="assets/ui-enhancements.js"></script>
</body>
</html>
