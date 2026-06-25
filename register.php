<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/utils.php';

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
                $message = 'Votre compte stagiaire a bien été créé. Vous pouvez maintenant vous connecter.';

                $matricule = $nom_complet = $password = '';
                $formation_id = 0;
                $montant = 0;
                $formations = get_formation_options();
                $departments = get_department_options();
            }
        } catch (PDOException $e) {
            $db->rollBack();
            $message = 'Erreur lors de l’inscription : ' . h($e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Créer un compte stagiaire - INPP</title>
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
            <span>Inscription</span>
        </div>
    </aside>

    <main class="auth-card card">
        <div class="auth-header">
            <h1>Créer un compte stagiaire</h1>
            <p class="auth-subtitle">Inscrivez-vous pour suivre vos paiements et consulter votre solde.</p>
        </div>

        <?php if ($message): ?>
            <div class="note <?php echo strpos($message, 'Erreur') === 0 ? 'error' : 'success'; ?>">
                <?php echo h($message); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="register.php">
            <div class="form-grid">
                <div class="form-group">
                    <label>Matricule / Identifiant</label>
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
                        <p class="small-note">Aucune liste de formations disponible. Vérifiez votre base de données.</p>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Montant total dû</label>
                    <input type="number" name="montant_total_du" step="0.01" min="0" value="<?php echo h($montant ?? ''); ?>" required>
                </div>
            </div>
            <button type="submit">Créer mon compte</button>
        </form>

        <p class="small-note">Déjà inscrit ? <a class="button-link" href="login.php">Se connecter</a></p>
    </main>

    <aside class="auth-side auth-side-right">
        <div class="auth-decor auth-decor-alt">
            <span>Filières &amp; Départements</span>
        </div>
    </aside>
</div>
<script src="assets/ui-enhancements.js"></script>
</body>
</html>
