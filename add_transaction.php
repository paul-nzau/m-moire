<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/utils.php';
require_role(['comptable']);

$db = get_db();
$message = null;
$inscriptions = [];
if (column_exists('inscriptions_formations', 'id_formation') && table_exists('departements_formations')) {
    $inscriptions = $db->query('SELECT i.id_inscription, u.nom_complet, u.matricule, df.nom_formation AS formation_name, df.departement_technique FROM inscriptions_formations i JOIN utilisateurs u ON i.id_utilisateur = u.id_utilisateur JOIN departements_formations df ON i.id_formation = df.id_formation ORDER BY u.nom_complet')->fetchAll(PDO::FETCH_ASSOC);
} else {
    $inscriptions = $db->query('SELECT i.id_inscription, u.nom_complet, u.matricule, i.filiere_formation AS formation_name, i.departement_technique FROM inscriptions_formations i JOIN utilisateurs u ON i.id_utilisateur = u.id_utilisateur ORDER BY u.nom_complet')->fetchAll(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inscription_id = (int)($_POST['inscription_id'] ?? 0);
    $amount = (float)($_POST['amount'] ?? 0);
    $method = trim($_POST['payment_method'] ?? '');
    $devise = strtoupper(trim($_POST['devise'] ?? 'CDF'));
    if (!in_array($devise, ['CDF', 'USD'], true)) {
        $devise = 'CDF';
    }

    if (!$inscription_id || $amount <= 0 || $method === '') {
        $message = 'Veuillez renseigner toutes les informations obligatoires.';
    } else {
        $receipt = 'REC-' . date('YmdHis') . '-' . random_int(100, 999);
        $currentUserId = current_user()['id_utilisateur'];
        // ensure devise column exists
        try {
            $db->exec("ALTER TABLE transactions ADD COLUMN IF NOT EXISTS devise VARCHAR(3) DEFAULT 'CDF'");
        } catch (PDOException $e) {
            // ignore if ALTER not supported on this server/version
        }

        $stmt = $db->prepare('INSERT INTO transactions (id_inscription, num_recu_bordereau, montant_verse, mode_paiement, devise, enregistre_par) VALUES (:inscription_id, :receipt_no, :amount, :payment_method, :devise, :recorded_by)');
        $stmt->execute([
            ':inscription_id' => $inscription_id,
            ':receipt_no' => $receipt,
            ':amount' => $amount,
            ':payment_method' => $method,
            ':devise' => $devise,
            ':recorded_by' => $currentUserId,
        ]);
        $message = 'Versement enregistré avec succès.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Enregistrer un versement - INPP</title>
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
                <h1>Enregistrer un versement</h1>
                <p>Ajoutez un nouveau paiement et mettez à jour le solde automatiquement.</p>
            </div>
        </div>
    </header>
    <div class="topbar">
        <div class="left">
            <button class="sidebar-toggle" title="Toggle sidebar">☰</button>
            <div class="search"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" style="opacity:.6;margin-right:8px"><path d="M21 21l-4.35-4.35" stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><input placeholder="Rechercher une inscription..." aria-label="Rechercher"></div>
        </div>
        <div class="actions">
            <button class="btn">Rapide</button>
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
        <form method="post" action="add_transaction.php">
            <div class="form-group">
                <label>Inscription</label>
                <select name="inscription_id" required>
                    <option value="">Sélectionner</option>
                    <?php foreach ($inscriptions as $inscription): ?>
                        <option value="<?php echo h($inscription['id_inscription']); ?>">
                            <?php echo h($inscription['nom_complet'] . ' (' . $inscription['matricule'] . ') — ' . $inscription['formation_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Montant</label>
                <input type="number" name="amount" step="0.01" min="0" required>
            </div>
            <div class="form-group">
                <label>Mode de paiement</label>
                <select name="payment_method" required>
                    <option value="Especes">Espèces</option>
                    <option value="Banque">Banque</option>
                    <option value="Mobile Money">Mobile Money</option>
                </select>
            </div>
            <div class="form-group">
                <label>Devise</label>
                <select name="devise" required>
                    <option value="CDF" <?php echo (($_POST['devise'] ?? 'CDF') === 'CDF') ? 'selected' : ''; ?>>CDF</option>
                    <option value="USD" <?php echo (($_POST['devise'] ?? '') === 'USD') ? 'selected' : ''; ?>>USD</option>
                </select>
            </div>
            <button type="submit">Enregistrer</button>
        </form>
        </div>
    </div>
</div>
    <script src="assets/ui-enhancements.js"></script>
</body>
</html>
