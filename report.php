<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/utils.php';
require_role(['direction']);
$db = get_db();

$monthly = $db->query(
    "SELECT DATE_FORMAT(t.date_operation, '%Y-%m') AS month, SUM(t.montant_verse) AS total FROM transactions t GROUP BY month ORDER BY month DESC"
)->fetchAll(PDO::FETCH_ASSOC);

$useFormationJoin = column_exists('inscriptions_formations', 'id_formation') && table_exists('departements_formations');

if ($useFormationJoin) {
    $by_department = $db->query(
        'SELECT df.departement_technique, SUM(t.montant_verse) AS total FROM transactions t JOIN inscriptions_formations i ON t.id_inscription = i.id_inscription JOIN departements_formations df ON i.id_formation = df.id_formation GROUP BY df.departement_technique ORDER BY total DESC'
    )->fetchAll(PDO::FETCH_ASSOC);

    $by_program = $db->query(
        'SELECT df.nom_formation AS filiere_formation, SUM(t.montant_verse) AS total FROM transactions t JOIN inscriptions_formations i ON t.id_inscription = i.id_inscription JOIN departements_formations df ON i.id_formation = df.id_formation GROUP BY df.nom_formation ORDER BY total DESC'
    )->fetchAll(PDO::FETCH_ASSOC);
} else {
    $by_department = $db->query(
        'SELECT i.departement_technique, SUM(t.montant_verse) AS total FROM transactions t JOIN inscriptions_formations i ON t.id_inscription = i.id_inscription GROUP BY i.departement_technique ORDER BY total DESC'
    )->fetchAll(PDO::FETCH_ASSOC);

    $by_program = $db->query(
        'SELECT i.filiere_formation, SUM(t.montant_verse) AS total FROM transactions t JOIN inscriptions_formations i ON t.id_inscription = i.id_inscription GROUP BY i.filiere_formation ORDER BY total DESC'
    )->fetchAll(PDO::FETCH_ASSOC);
}

$total_all = $db->query('SELECT COALESCE(SUM(montant_verse), 0) FROM transactions')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Rapports - INPP</title>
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
                <h1>Rapports financiers</h1>
                <p>Statistiques des recettes par période et par département technique.</p>
            </div>
        </div>
    </header>
    <div class="page-actions">
        <button type="button" class="btn secondary print-report" onclick="window.print()">Imprimer la fiche</button>
    </div>
    <div class="topbar">
        <div class="left">
            <button class="sidebar-toggle" title="Toggle sidebar">☰</button>
            <div class="search"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" style="opacity:.6;margin-right:8px"><path d="M21 21l-4.35-4.35" stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><input placeholder="Rechercher les rapports..." aria-label="Rechercher"></div>
        </div>
        <div class="actions">
            <button class="btn secondary">Période</button>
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
            <div class="report-sheet card">
                <div class="report-sheet-header">
                    <div class="report-sheet-brand">
                        <div class="report-sheet-logo">INPP</div>
                        <div>
                            <p class="report-sheet-org">Institut National de Préparation Professionnelle</p>
                            <p class="report-sheet-sub">Fiche de sortie financière</p>
                        </div>
                    </div>
                    <div class="report-sheet-meta">
                        <div>
                            <span>Date d'émission</span>
                            <strong><?php echo date('d/m/Y'); ?></strong>
                        </div>
                        <div>
                            <span>Période couverte</span>
                            <strong><?php echo $monthly ? h($monthly[0]['month']) . ' — ' . h(end($monthly)['month']) : 'Aucune donnée'; ?></strong>
                        </div>
                        <div>
                            <span>Total recettes</span>
                            <strong><?php echo format_price($total_all ?: 0); ?></strong>
                        </div>
                    </div>
                </div>
                <div class="report-summary-grid">
                    <div class="summary-card">
                        <span>Recettes totales</span>
                        <strong><?php echo format_price($total_all ?: 0); ?></strong>
                    </div>
                    <div class="summary-card">
                        <span>Mois actifs</span>
                        <strong><?php echo count($monthly); ?></strong>
                    </div>
                    <div class="summary-card">
                        <span>Départements</span>
                        <strong><?php echo count($by_department); ?></strong>
                    </div>
                    <div class="summary-card">
                        <span>Filières</span>
                        <strong><?php echo count($by_program); ?></strong>
                    </div>
                </div>
                <div class="report-table-grid">
                    <div class="report-table-card">
                        <h3>Recettes par département</h3>
                        <div class="table-responsive">
                            <table class="report-table">
                                <thead>
                                    <tr><th>Département</th><th>Montant</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($by_department as $row): ?>
                                        <tr><td><?php echo h($row['departement_technique']); ?></td><td><?php echo h(format_price($row['total'])); ?></td></tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="report-table-card">
                        <h3>Recettes par filière</h3>
                        <div class="table-responsive">
                            <table class="report-table">
                                <thead>
                                    <tr><th>Filière</th><th>Montant</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($by_program as $row): ?>
                                        <tr><td><?php echo h($row['filiere_formation']); ?></td><td><?php echo h(format_price($row['total'])); ?></td></tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2>Total des recettes</h2>
                <p class="value"><?php echo format_price($total_all ?: 0); ?></p>
            </div>

            <div class="card graph-card">
                <div class="section-title">
                    <h2>Recettes par mois</h2>
                    <span class="pill">Analyse</span>
                </div>
                <?php $maxMonthly = $monthly ? max(array_column($monthly, 'total')) : 0; ?>
                <?php foreach ($monthly as $row): ?>
                    <?php $width = $maxMonthly ? (int)min(100, ($row['total'] / $maxMonthly) * 100) : 0; ?>
                    <div class="graph-label"><span><?php echo h($row['month']); ?></span><span class="graph-value"><?php echo h(format_price($row['total'])); ?></span></div>
                    <div class="graph-bar"><div class="graph-bar-fill" style="width:<?php echo $width; ?>%"></div></div>
                <?php endforeach; ?>
                <?php if (empty($monthly)): ?>
                    <p class="small-note">Aucune donnée disponible.</p>
                <?php endif; ?>
            </div>

            <div class="card graph-card">
                <div class="section-title">
                    <h2>Recettes par département</h2>
                    <span class="pill">Comparaison</span>
                </div>
                <?php $maxDept = $by_department ? max(array_column($by_department, 'total')) : 0; ?>
                <?php foreach ($by_department as $row): ?>
                    <?php $width = $maxDept ? (int)min(100, ($row['total'] / $maxDept) * 100) : 0; ?>
                    <div class="graph-label"><span><?php echo h($row['departement_technique']); ?></span><span class="graph-value"><?php echo h(format_price($row['total'])); ?></span></div>
                    <div class="graph-bar"><div class="graph-bar-fill" style="width:<?php echo $width; ?>%"></div></div>
                <?php endforeach; ?>
                <?php if (empty($by_department)): ?>
                    <p class="small-note">Aucune donnée disponible.</p>
                <?php endif; ?>
            </div>

            <div class="card graph-card">
                <div class="section-title">
                    <h2>Recettes par filière</h2>
                    <span class="pill">Tendance</span>
                </div>
                <?php $maxProgram = $by_program ? max(array_column($by_program, 'total')) : 0; ?>
                <?php foreach ($by_program as $row): ?>
                    <?php $width = $maxProgram ? (int)min(100, ($row['total'] / $maxProgram) * 100) : 0; ?>
                    <div class="graph-label"><span><?php echo h($row['filiere_formation']); ?></span><span class="graph-value"><?php echo h(format_price($row['total'])); ?></span></div>
                    <div class="graph-bar"><div class="graph-bar-fill" style="width:<?php echo $width; ?>%"></div></div>
                <?php endforeach; ?>
                <?php if (empty($by_program)): ?>
                    <p class="small-note">Aucune donnée disponible.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="assets/ui-enhancements.js"></script>
</body>
</html>
