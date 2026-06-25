<?php
require_once __DIR__ . '/config.php';

$message = '';
$hasUsers = false;
try {
    $stmt = get_db()->query('SELECT COUNT(*) FROM utilisateurs');
    $hasUsers = ((int)$stmt->fetchColumn() > 0);
} catch (PDOException $e) {
    $message = 'Impossible de vérifier les utilisateurs : ' . h($e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$hasUsers) {
    $db = get_db();

    try {
        $db->exec('CREATE TABLE IF NOT EXISTS filieres (
            id_filiere INT AUTO_INCREMENT PRIMARY KEY,
            nom_filiere VARCHAR(191) NOT NULL UNIQUE
        )');
        $db->exec('CREATE TABLE IF NOT EXISTS departements (
            id_departement INT AUTO_INCREMENT PRIMARY KEY,
            nom_departement VARCHAR(191) NOT NULL UNIQUE
        )');
        $db->exec('CREATE TABLE IF NOT EXISTS facultes (
            id_faculte INT AUTO_INCREMENT PRIMARY KEY,
            nom_faculte VARCHAR(191) NOT NULL UNIQUE
        )');

        $insertFiliere = $db->prepare('INSERT IGNORE INTO filieres (nom_filiere) VALUES (:nom_filiere)');
        $insertDepartement = $db->prepare('INSERT IGNORE INTO departements (nom_departement) VALUES (:nom_departement)');
        $insertFaculte = $db->prepare('INSERT IGNORE INTO facultes (nom_faculte) VALUES (:nom_faculte)');
        $filieres = [
            'ÉLECTRONIQUE',
            'ÉLECTRICITÉ',
            'MÉCANIQUE AUTOMOBILE',
            'MÉCANIQUE GÉNÉRALE',
            'BÂTIMENT & GÉNIE CIVIL',
            'INFORMATIQUE',
            'COMMERCE, ADMINISTRATION & MODE',
            'HÔTELLERIE & RESTAURATION',
            'FROID & CLIMATISATION',
            'CONTRÔLE TECHNIQUE',
        ];
        $departements = [
            'Électronique',
            'Électricité',
            'Mécanique',
            'Bâtiment',
            'Informatique',
            'Commerce',
            'Hôtellerie',
            'Froid & Climatisation',
            'Contrôle technique',
        ];
        $facultes = [
            'Sciences et Technologies',
            'Économie et Gestion',
            'Sciences Humaines',
            'Communication',
            'Administration des Affaires',
        ];

        foreach ($filieres as $f) {
            $insertFiliere->execute([':nom_filiere' => $f]);
        }
        foreach ($departements as $d) {
            $insertDepartement->execute([':nom_departement' => $d]);
        }
        foreach ($facultes as $f) {
            $insertFaculte->execute([':nom_faculte' => $f]);
        }

        $db->beginTransaction();

        $insertUser = $db->prepare('INSERT INTO utilisateurs (matricule, nom_complet, mot_de_passe, role) VALUES (:matricule, :nom_complet, :mot_de_passe, :role)');
        $users = [
            ['cli001', 'Ali Traoré', password_hash('clientpass', PASSWORD_DEFAULT), 'client'],
            ['comptable1', 'Sadia Coulibaly', password_hash('comptablepass', PASSWORD_DEFAULT), 'comptable'],
            ['direction1', 'Direction DIPRO', password_hash('directionpass', PASSWORD_DEFAULT), 'direction'],
            ['paulin', 'Paulin Directeur', password_hash('paul123', PASSWORD_DEFAULT), 'direction'],
        ];

        foreach ($users as $user) {
            $insertUser->execute([
                ':matricule' => $user[0],
                ':nom_complet' => $user[1],
                ':mot_de_passe' => $user[2],
                ':role' => $user[3],
            ]);
        }

        $stmt = $db->prepare('SELECT id_utilisateur FROM utilisateurs WHERE matricule = :matricule LIMIT 1');
        $stmt->execute([':matricule' => 'cli001']);
        $clientId = (int)$stmt->fetchColumn();

        $stmt->execute([':matricule' => 'comptable1']);
        $comptableId = (int)$stmt->fetchColumn();

        $insertInscription = $db->prepare('INSERT INTO inscriptions_formations (id_utilisateur, filiere_formation, departement_technique, montant_total_du) VALUES (:user_id, :filiere, :departement, :montant)');
        $insertInscription->execute([
            ':user_id' => $clientId,
            ':filiere' => 'Informatique',
            ':departement' => 'Technologie',
            ':montant' => 450000,
        ]);
        $inscriptionId = (int)$db->lastInsertId();

        $insertTransaction = $db->prepare('INSERT INTO transactions (id_inscription, num_recu_bordereau, montant_verse, mode_paiement, enregistre_par) VALUES (:inscription_id, :receipt_no, :amount, :mode_paiement, :recorded_by)');
        $insertTransaction->execute([
            ':inscription_id' => $inscriptionId,
            ':receipt_no' => 'REC-20260622-001',
            ':amount' => 150000,
            ':mode_paiement' => 'Especes',
            ':recorded_by' => $comptableId,
        ]);

        $db->commit();
        $hasUsers = true;
        $message = 'Les comptes de démonstration ont été créés avec succès. Vous pouvez maintenant vous connecter.';
    } catch (PDOException $e) {
        $db->rollBack();
        $message = 'La création des comptes a échoué : ' . h($e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Initialisation - INPP</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="icon" href="assets/favicon.ico">
    <script>document.documentElement.classList.add('skeleton-active');</script>
</head>
<body class="auth-page">
<div class="container">
    <div class="auth-panel">
        <header class="page-header">
            <div class="brand">
                <div class="brand-logo"><img src="assets/partner-inpp.png" alt="INPP" class="logo-img"></div>
                <div class="brand-text">
                    <h1>Initialisation des comptes</h1>
                    <p>Ajoutez rapidement des utilisateurs de démonstration et démarrez votre gestion INPP sans attendre.</p>
                </div>
            </div>
        </header>
        <ul class="auth-benefits">
            <li>Interface moderne et propre</li>
            <li>Comptes de test prêts à l’emploi</li>
            <li>Responsive sur tous les écrans</li>
        </ul>
    </div>

    <div class="card">
        <?php if ($message): ?>
            <div class="note <?php echo $hasUsers ? '' : 'error'; ?>"><?php echo h($message); ?></div>
        <?php endif; ?>

        <?php if (!$hasUsers): ?>
            <p>La base ne contient aucun utilisateur. Cliquez ci-dessous pour créer des comptes de démonstration :</p>
            <form method="post" action="setup.php">
                <button type="submit">Créer les comptes de démonstration</button>
            </form>
        <?php else: ?>
            <div class="note">
                Comptes présents. Utilisez l’un des identifiants suivants pour vous connecter :
                <ul style="margin:12px 0 0;padding-left:18px;">
                    <li><strong>cli001</strong> / clientpass</li>
                    <li><strong>comptable1</strong> / comptablepass</li>
                    <li><strong>direction1</strong> / directionpass</li>
                </ul>
            </div>
            <a class="button-link" href="login.php">Retour à la connexion</a>
        <?php endif; ?>
    </div>
</div>
    <script src="assets/ui-enhancements.js"></script>
</body>
</html>
