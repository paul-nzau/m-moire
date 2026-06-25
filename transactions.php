<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/utils.php';
require_login();
$user = current_user();
$db = get_db();

$where = ['1 = 1'];
$params = [];
$useFormationJoin = column_exists('inscriptions_formations', 'id_formation') && table_exists('departements_formations');

if ($user['role'] === 'client') {
    $where[] = 'i.id_utilisateur = :user_id';
    $params[':user_id'] = $user['id_utilisateur'];
}

$search = trim($_GET['search'] ?? '');
$program = trim($_GET['program'] ?? '');
$date_from = trim($_GET['from'] ?? '');
$date_to = trim($_GET['to'] ?? '');

if ($date_from !== '') {
    $where[] = 't.date_operation >= :from';
    $params[':from'] = $date_from . ' 00:00:00';
}
if ($date_to !== '') {
    $where[] = 't.date_operation <= :to';
    $params[':to'] = $date_to . ' 23:59:59';
}
if ($search !== '' && $user['role'] !== 'client') {
    $where[] = '(u.nom_complet LIKE :search OR u.matricule LIKE :search OR t.num_recu_bordereau LIKE :search)';
    $params[':search'] = '%' . $search . '%';
}
if ($program !== '' && $user['role'] !== 'client') {
    if ($useFormationJoin) {
        $where[] = 'df.nom_formation = :program';
    } else {
        $where[] = 'i.filiere_formation = :program';
    }
    $params[':program'] = $program;
}

if ($useFormationJoin) {
    $sql = 'SELECT t.*, df.nom_formation AS filiere_formation, df.departement_technique, u.nom_complet, u.matricule FROM transactions t JOIN inscriptions_formations i ON t.id_inscription = i.id_inscription JOIN departements_formations df ON i.id_formation = df.id_formation JOIN utilisateurs u ON i.id_utilisateur = u.id_utilisateur WHERE ' . implode(' AND ', $where) . ' ORDER BY t.date_operation DESC';
} else {
    $sql = 'SELECT t.*, i.filiere_formation, i.departement_technique, u.nom_complet, u.matricule FROM transactions t JOIN inscriptions_formations i ON t.id_inscription = i.id_inscription JOIN utilisateurs u ON i.id_utilisateur = u.id_utilisateur WHERE ' . implode(' AND ', $where) . ' ORDER BY t.date_operation DESC';
}
$stmt = $db->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$programs = get_training_program_options();

// Generate a short-lived CSRF token for receipt fetches
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
$receipt_csrf = bin2hex(random_bytes(16));
$_SESSION['receipt_csrf'] = $receipt_csrf;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Transactions - INPP</title>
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
                <h1>Transactions</h1>
                <p>Historique des versements et recherche avancée.</p>
            </div>
        </div>
    </header>
    <div class="topbar">
        <div class="left">
            <button class="sidebar-toggle" title="Toggle sidebar">☰</button>
            <div class="search"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" style="opacity:.6;margin-right:8px"><path d="M21 21l-4.35-4.35" stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><input placeholder="Rechercher les transactions..." aria-label="Rechercher"></div>
        </div>
        <div class="actions">
            <button class="btn">Exporter</button>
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
            <div class="card hero-banner">
        <div class="section-title">
            <h2>Vue d'ensemble des transactions</h2>
            <span class="pill"><?php echo count($rows); ?> transactions</span>
        </div>
        <p class="small-note">Filtrez, explorez et exportez vos paiements en quelques secondes.</p>
    </div>

    <div class="card">
        <form method="get" action="transactions.php">
            <div class="grid grid-3">
                <div class="form-group">
                    <label>Date début</label>
                    <input type="date" name="from" value="<?php echo h($date_from); ?>">
                </div>
                <div class="form-group">
                    <label>Date fin</label>
                    <input type="date" name="to" value="<?php echo h($date_to); ?>">
                </div>
                <?php if ($user['role'] !== 'client'): ?>
                    <div class="form-group">
                        <label>Filière</label>
                        <select name="program">
                            <option value="">Toutes</option>
                            <?php foreach ($programs as $option): ?>
                                <option value="<?php echo h($option); ?>" <?php echo $option === $program ? 'selected' : ''; ?>><?php echo h($option); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
            </div>
            <?php if ($user['role'] !== 'client'): ?>
                <div class="form-group">
                    <label>Stagiaire / Entreprise / Référence</label>
                    <input type="search" name="search" placeholder="Nom, matricule ou numéro de reçu" value="<?php echo h($search); ?>">
                </div>
            <?php endif; ?>
            <button type="submit">Filtrer</button>
        </form>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Reçu</th>
                    <th>Montant</th>
                    <th>Mode</th>
                    <th>Statut</th>
                    <?php if ($user['role'] !== 'client'): ?>
                        <th>Stagiaire / Entreprise</th>
                        <th>Filière</th>
                    <?php endif; ?>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?php echo h(format_date($row['date_operation'])); ?></td>
                        <td><?php echo h($row['num_recu_bordereau']); ?></td>
                        <td><?php echo h(format_price($row['montant_verse'])); ?></td>
                        <td><?php echo h($row['mode_paiement']); ?></td>
                        <td>Validé</td>
                        <?php if ($user['role'] !== 'client'): ?>
                            <td><?php echo h($row['nom_complet']); ?></td>
                            <td><?php echo h($row['filiere_formation']); ?></td>
                        <?php endif; ?>
                        <td class="actions"><a href="#" class="open-receipt" data-id="<?php echo h($row['id_transaction']); ?>">Reçu PDF</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="<?php echo $user['role'] === 'client' ? '6' : '8'; ?>">Aucune transaction trouvée.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>
    <script>
        document.addEventListener('click', function (e) {
            var t = e.target;
            if (t.matches && t.matches('a.open-receipt')) {
                e.preventDefault();
                var id = t.getAttribute('data-id');
                if (!id) return;
                // fetch PDF via POST and open as blob to avoid exposing server path in address bar
                fetch('receipt_pdf.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id=' + encodeURIComponent(id) + '&csrf=' + encodeURIComponent('<?php echo $receipt_csrf; ?>')
                }).then(function (res) {
                    if (!res.ok) throw new Error('Erreur serveur');
                    return res.blob();
                }).then(function (blob) {
                    var url = URL.createObjectURL(blob);
                    window.open(url, '_blank');
                }).catch(function (err) {
                    alert('Impossible de récupérer le reçu.');
                    console.error(err);
                });
            }
        });
    </script>
    <script src="assets/ui-enhancements.js"></script>
</body>
</html>
