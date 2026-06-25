<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/utils.php';
require_role(['direction']);

$db = get_db();
$message = null;
$roles = [
    'client' => 'Stagiaire',
    'comptable' => 'Comptable',
    'direction' => 'Direction',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_user']) && is_numeric($_POST['delete_user'])) {
        $deleteId = (int)$_POST['delete_user'];
        if ($deleteId === current_user()['id_utilisateur']) {
            $message = 'Vous ne pouvez pas supprimer votre propre compte.';
        } else {
            try {
                $stmt = $db->prepare('DELETE FROM utilisateurs WHERE id_utilisateur = :id');
                $stmt->execute([':id' => $deleteId]);
                $message = 'Utilisateur supprimé avec succès.';
            } catch (PDOException $e) {
                $message = 'Erreur lors de la suppression de l’utilisateur : ' . h($e->getMessage());
            }
        }
    } else {
        $matricule = trim($_POST['matricule'] ?? '');
        $nom_complet = trim($_POST['nom_complet'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';

        if ($matricule === '' || $nom_complet === '' || $password === '' || !isset($roles[$role])) {
            $message = 'Veuillez renseigner toutes les informations du nouvel utilisateur.';
        } else {
        try {
            $stmt = $db->prepare('SELECT COUNT(*) FROM utilisateurs WHERE matricule = :matricule');
            $stmt->execute([':matricule' => $matricule]);

            if ($stmt->fetchColumn() > 0) {
                $message = 'Ce matricule existe déjà. Choisissez un autre identifiant.';
            } else {
                $stmt = $db->prepare('INSERT INTO utilisateurs (matricule, nom_complet, mot_de_passe, role) VALUES (:matricule, :nom_complet, :mot_de_passe, :role)');
                $stmt->execute([
                    ':matricule' => $matricule,
                    ':nom_complet' => $nom_complet,
                    ':mot_de_passe' => password_hash($password, PASSWORD_DEFAULT),
                    ':role' => $role,
                ]);
                $message = 'Utilisateur créé avec succès.';
            }
        } catch (PDOException $e) {
            $message = 'Erreur lors de la création de l’utilisateur : ' . h($e->getMessage());
        }
    }
    }
    }

    $users = $db->query('SELECT id_utilisateur, matricule, nom_complet, role FROM utilisateurs ORDER BY role, nom_complet')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Gestion des utilisateurs - INPP</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon-16x16.png">
    <link rel="shortcut icon" href="assets/favicon.ico">
    <script>document.documentElement.classList.add('skeleton-active');</script>
</head>
<body>
<div class="container">
    <header class="page-header">
        <div class="brand">
            <div class="brand-logo"><img src="assets/partner-inpp.png" alt="INPP" class="logo-img"></div>
            <div class="brand-text">
                <h1>Gestion des utilisateurs</h1>
                <p>Créez et consultez les comptes des stagiaires, comptables et directeurs.</p>
            </div>
        </div>
    </header>
    <div class="topbar">
        <div class="left">
            <button class="sidebar-toggle" title="Toggle sidebar">☰</button>
            <div class="search"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" style="opacity:.6;margin-right:8px"><path d="M21 21l-4.35-4.35" stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><input placeholder="Rechercher un utilisateur..." aria-label="Rechercher"></div>
        </div>
        <div class="actions">
            <button class="btn">Importer</button>
            <div class="avatar"><img src="assets/avatar.svg" alt="Vous"></div>
            <div class="user-menu">
                <a href="dashboard.php">Mon profil</a><br>
                <a href="logout.php">Se déconnecter</a>
            </div>
        </div>
    </div>
    <div class="app-shell">
        <?php build_nav(); ?>
        <div class="app-content">
            <div class="card">
                <div class="section-title">
                    <h2>Utilisateurs existants</h2>
                    <span class="pill"><?php echo count($users); ?> comptes</span>
                </div>
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>Matricule</th>
                            <th>Nom</th>
                            <th>Rôle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo h($user['matricule']); ?></td>
                                <td><?php echo h($user['nom_complet']); ?></td>
                                <td><span class="user-role-pill"><?php echo h(get_role_label($user['role'])); ?></span></td>
                                <td>
                                    <?php if ($user['id_utilisateur'] !== current_user()['id_utilisateur']): ?>
                                        <form method="post" action="users.php" onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');">
                                            <input type="hidden" name="delete_user" value="<?php echo h($user['id_utilisateur']); ?>">
                                            <button type="submit" class="btn secondary">Supprimer</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="small-note">Compte actif</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="card">
                <div class="section-title">
                    <h2>Créer un nouvel utilisateur</h2>
                    <span class="pill">Direction</span>
                </div>
                <?php if ($message): ?>
                    <div class="note"><?php echo h($message); ?></div>
                <?php endif; ?>
                <form method="post" action="users.php">
                    <div class="form-grid form-grid full">
                        <div class="form-group">
                            <label>Matricule</label>
                            <input type="text" name="matricule" value="<?php echo h($_POST['matricule'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Nom complet</label>
                            <input type="text" name="nom_complet" value="<?php echo h($_POST['nom_complet'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Mot de passe</label>
                            <input type="password" name="password" required>
                        </div>
                        <div class="form-group">
                            <label>Rôle</label>
                            <select name="role" required>
                                <option value="">Sélectionner un rôle</option>
                                <?php foreach ($roles as $value => $label): ?>
                                    <option value="<?php echo h($value); ?>" <?php echo (($_POST['role'] ?? '') === $value) ? 'selected' : ''; ?>><?php echo h($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <button type="submit">Créer l'utilisateur</button>
                </form>
            </div>
        </div>
    </div>
</div>
    <script src="assets/ui-enhancements.js"></script>
</body>
</html>
