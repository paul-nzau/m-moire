<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/utils.php';
require_role(['comptable']);

$db = get_db();
$message = null;
$formations = get_formation_options();
$departments = get_department_options();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricule = trim($_POST['matricule'] ?? '');
    $nom_complet = trim($_POST['nom_complet'] ?? '');
    $password = $_POST['password'] ?? '';
    $formation_id = (int)($_POST['formation_id'] ?? 0);
    $montant = (float)($_POST['montant_total_du'] ?? 0);

    if ($matricule === '' || $nom_complet === '' || $password === '' || $formation_id <= 0 || $montant <= 0) {
        $message = 'Merci de remplir tous les champs et de sélectionner une formation valide.';
    } else {
        try {
            $stmt = $db->prepare('SELECT COUNT(*) FROM utilisateurs WHERE matricule = :matricule');
            $stmt->execute([':matricule' => $matricule]);

            if ($stmt->fetchColumn() > 0) {
                $message = 'Ce matricule est déjà utilisé. Choisissez un autre identifiant.';
            } else {
                $db->beginTransaction();

                $insertUser = $db->prepare('INSERT INTO utilisateurs (matricule, nom_complet, mot_de_passe, role) VALUES (:matricule, :nom_complet, :mot_de_passe, :role)');
                $insertUser->execute([
                    ':matricule' => $matricule,
                    ':nom_complet' => $nom_complet,
                    ':mot_de_passe' => password_hash($password, PASSWORD_DEFAULT),
                    ':role' => 'client',
                ]);

                $userId = (int)$db->lastInsertId();
                $insertInscription = $db->prepare('INSERT INTO inscriptions_formations (id_utilisateur, id_formation, montant_total_du) VALUES (:user_id, :formation_id, :montant)');
                $insertInscription->execute([
                    ':user_id' => $userId,
                    ':formation_id' => $formation_id,
                    ':montant' => $montant,
                ]);

                $db->commit();
                $message = 'Le nouveau stagiaire a bien été créé avec un compte et une inscription.';
                $matricule = $nom_complet = $password = '';
                $formation_id = 0;
                $montant = 0;
                $formations = get_formation_options();
                $departments = get_department_options();
            }
        } catch (PDOException $e) {
            $db->rollBack();
            $message = 'Erreur lors de la création du stagiaire : ' . h($e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Ajouter un stagiaire - INPP</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="icon" href="assets/favicon.ico">
    <script>document.documentElement.classList.add('skeleton-active');</script>
</head>
<body>
<div class="container">
    <header class="page-header">
        <div class="brand">
            <div class="brand-logo"><img src="assets/partner-inpp.png" alt="INPP" class="logo-img"></div>
            <div class="brand-text">
                <h1>Ajouter un stagiaire</h1>
                <p>Créez un compte stagiaire et enregistrez immédiatement sa formation.</p>
            </div>
        </div>
    </header>
    <div class="topbar">
        <div class="left">
            <button class="sidebar-toggle" title="Toggle sidebar">☰</button>
            <div class="search"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" style="opacity:.6;margin-right:8px"><path d="M21 21l-4.35-4.35" stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><input placeholder="Rechercher une filière..." aria-label="Rechercher"></div>
        </div>
        <div class="actions">
            <button class="btn">Modèle</button>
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
                <?php if ($message): ?>
                    <div class="note"><?php echo h($message); ?></div>
                <?php endif; ?>
                <form method="post" action="add_student.php">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Matricule</label>
                            <input type="text" name="matricule" value="<?php echo h($matricule ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Nom complet</label>
                            <input type="text" name="nom_complet" value="<?php echo h($nom_complet ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Mot de passe</label>
                            <input type="password" name="password" required>
                        </div>
                        <div class="form-group">
                            <label>Formation</label>
                            <?php if (count($formations) > 0): ?>
                                <select name="formation_id" required>
                                    <option value="">Sélectionnez une formation</option>
                                    <?php foreach ($formations as $formation): ?>
                                        <option value="<?php echo h($formation['id_formation']); ?>" <?php echo (isset($formation_id) && $formation_id === (int)$formation['id_formation']) ? 'selected' : ''; ?>><?php echo h($formation['nom_formation'] . ' — ' . $formation['departement_technique']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php else: ?>
                                <input type="number" name="formation_id" value="<?php echo h($formation_id ?? ''); ?>" required>
                                <p class="small-note">Aucune formation disponible dans la base. Vérifiez votre table departements_formations.</p>
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label>Montant total dû</label>
                            <input type="number" name="montant_total_du" step="0.01" min="0" value="<?php echo h($montant ?? ''); ?>" required>
                        </div>
                    </div>
                    <button type="submit">Créer le stagiaire</button>
                </form>
            </div>
        </div>
    </div>
</div>
    <script src="assets/ui-enhancements.js"></script>
</body>
</html>
