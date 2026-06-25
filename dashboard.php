<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/utils.php';
require_login();
$user = current_user();
$summary = null;
if ($user['role'] === 'client') {
    $summary = get_account_summary($user);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tableau de bord - INPP</title>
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
                <h1>Tableau de bord</h1>
                <p>Bienvenue, <?php echo h($user['nom_complet']); ?> (<?php echo h(get_role_label($user['role'])); ?>)</p>
            </div>
        </div>
    </header>
    <div class="topbar">
        <div class="left">
            <button class="sidebar-toggle" title="Toggle sidebar">☰</button>
            <div class="search"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" style="opacity:.6;margin-right:8px"><path d="M21 21l-4.35-4.35" stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><input placeholder="Rechercher..." aria-label="Rechercher"></div>
        </div>
        <div class="actions">
            <button class="btn secondary">Nouveau</button>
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
            <div class="main-grid">
                <div>
                    <div class="card">
                        <div class="section-title">
                            <h2>Aperçu rapide</h2>
                            <span class="animated-badge">En temps réel</span>
                        </div>
                <p class="small-note">Toutes les informations importantes sont accessibles depuis ce tableau de bord moderne et animé.</p>
                <div class="metric-grid">
                    <div class="metric-card">
                        <div class="label">Utilisateurs</div>
                        <div class="value"><?php echo h($user['role'] === 'client' ? 'Stagiaire' : ( $user['role'] === 'comptable' ? 'Comptable' : 'Direction')); ?></div>
                    </div>
                    <div class="metric-card">
                        <div class="label">Profil</div>
                        <div class="value"><?php echo h(get_role_label($user['role'])); ?></div>
                    </div>
                    <div class="metric-card">
                        <div class="label">Accès rapide</div>
                        <div class="value"><?php echo h(date('d/m/Y')); ?></div>
                    </div>
                </div>
            </div>
            <div class="card graph-card">
                <div class="section-title">
                    <h2>Indicateurs clés</h2>
                    <span class="pill">Performance</span>
                </div>
                <div>
                    <div class="graph-label"><span>Versements traités</span><span class="graph-value">78%</span></div>
                    <div class="graph-bar"><div class="graph-bar-fill" style="width:78%"></div></div>
                </div>
                <div>
                    <div class="graph-label"><span>Élèves ajoutés</span><span class="graph-value">64%</span></div>
                    <div class="graph-bar"><div class="graph-bar-fill" style="width:64%"></div></div>
                </div>
                <div>
                    <div class="graph-label"><span>Activité globale</span><span class="graph-value">92%</span></div>
                    <div class="graph-bar"><div class="graph-bar-fill" style="width:92%"></div></div>
                </div>
            </div>

            <?php if ($user['role'] === 'client'): ?>
                <div class="card">
                    <h2>Solde du compte</h2>
                    <div class="grid grid-3">
                        <div>
                            <div class="label">Montant total dû</div>
                            <div class="value"><?php echo format_price($summary['training_cost']); ?></div>
                        </div>
                        <div>
                            <div class="label">Montant déjà payé</div>
                            <div class="value"><?php echo format_price($summary['total_paid']); ?></div>
                        </div>
                        <div>
                            <div class="label">Solde <?php echo h($summary['status']); ?></div>
                            <div class="value"><?php echo format_price(abs($summary['balance'])); ?></div>
                        </div>
                    </div>
                    <p class="note">Le solde est recalculé automatiquement à chaque transaction confirmée.</p>
                </div>
                <div class="card">
                    <h2>Historique des transactions</h2>
                    <p>Consultez toutes vos opérations dans l'onglet <a href="transactions.php">Transactions</a>.</p>
                </div>
            <?php elseif ($user['role'] === 'comptable'): ?>
                <div class="card">
                    <h2>Enregistrement de versements</h2>
                    <p>Accédez à la page <a href="add_transaction.php">Enregistrer un versement</a> pour saisir rapidement un paiement.</p>
                </div>
                <div class="card">
                    <h2>Inscription de nouveaux stagiaires</h2>
                    <p>Créez de nouveaux profils de stagiaires et affectez-les à une formation.</p>
                    <p class="small-note"><a href="add_student.php">Ajouter un stagiaire</a></p>
                </div>
                <div class="card">
                    <h2>Recherche et suivi</h2>
                    <p>Utilisez la page <a href="transactions.php">Transactions</a> pour rechercher par stagiaire, entreprise ou formation.</p>
                </div>
            <?php else: ?>
                <div class="card">
                    <h2>Rapports financiers</h2>
                    <p>Visualisez les statistiques consolidées dans l'onglet <a href="report.php">Rapports</a>.</p>
                </div>
                <div class="card">
                    <h2>Gestion des utilisateurs</h2>
                    <p>Créez, listez et gérez les profils des collaborateurs et stagiaires.</p>
                    <p class="small-note"><a href="users.php">Ouvrir la gestion utilisateurs</a></p>
                </div>
            <?php endif; ?>
        </div>
        <aside class="side-panel">
            <div class="card">
                <div class="section-title">
                    <h2>Raccourcis</h2>
                </div>
                <div class="quick-links">
                    <a href="transactions.php">Voir les transactions</a>
                        <?php if ($user['role'] === 'comptable'): ?>
                        <a href="add_transaction.php">Ajouter un versement</a>
                        <a href="add_student.php">Ajouter un stagiaire</a>
                    <?php endif; ?>
                    <?php if ($user['role'] === 'direction'): ?>
                        <a href="report.php">Voir les rapports</a>
                        <a href="users.php">Gestion utilisateurs</a>
                    <?php endif; ?>
                    <a href="logout.php">Se déconnecter</a>
                </div>
            </div>

            <div class="card">
                <div class="section-title">
                    <h2>État actuel</h2>
                    <span class="animated-badge">Actif</span>
                </div>
                <?php if ($user['role'] === 'client'): ?>
                    <p class="small-note">Suivez le solde de vos versements et consultez l’historique en un clic.</p>
                <?php elseif ($user['role'] === 'comptable'): ?>
                    <p class="small-note">Gérez facilement les paiements et surveillez les transactions en temps réel.</p>
                <?php else: ?>
                    <p class="small-note">Accédez aux rapports et analysez les performances financières.</p>
                <?php endif; ?>
            </div>
            </div>
        </div>
    </div>
</div>
    <script src="assets/ui-enhancements.js"></script>
</body>
</html>
