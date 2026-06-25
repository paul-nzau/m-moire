<?php
require_once __DIR__ . '/config.php';

function build_nav() {
    $user = current_user();
    $current = basename($_SERVER['PHP_SELF']);
    $items = [
        ['href' => 'dashboard.php', 'label' => 'Tableau de bord'],
        ['href' => 'transactions.php', 'label' => 'Transactions'],
    ];
    if ($user && $user['role'] === 'comptable') {
        $items[] = ['href' => 'add_transaction.php', 'label' => 'Enregistrer un versement'];
        $items[] = ['href' => 'add_student.php', 'label' => 'Ajouter un stagiaire'];
    }
    if ($user && $user['role'] === 'direction') {
        $items[] = ['href' => 'report.php', 'label' => 'Rapports'];
        $items[] = ['href' => 'users.php', 'label' => 'Gestion utilisateurs'];
    }
    $items[] = ['href' => 'logout.php', 'label' => 'Déconnexion'];

    echo '<aside class="app-sidebar">';
    echo '<div class="sidebar-brand">';
    echo '<div class="sidebar-brand-icon">IN</div>';
    echo '<div class="sidebar-brand-text"><p class="brand-title">INPP</p><p class="brand-subtitle">Gestion</p></div>';
    echo '</div>';
    echo '<nav><ul>';
    foreach ($items as $item) {
        $active = $item['href'] === $current ? ' active' : '';
        echo '<li><a class="' . trim($active) . '" href="' . h($item['href']) . '"><span class="nav-icon">•</span>' . h($item['label']) . '</a></li>';
    }
    echo '</ul></nav>';
    echo '</aside>';
}

function table_exists(string $table): bool {
    $db = get_db();
    $stmt = $db->prepare("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = :table");
    $stmt->execute([':table' => $table]);
    return (int)$stmt->fetchColumn() > 0;
}

function column_exists(string $table, string $column): bool {
    $db = get_db();
    $stmt = $db->prepare("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :column");
    $stmt->execute([':table' => $table, ':column' => $column]);
    return (int)$stmt->fetchColumn() > 0;
}

function get_training_program_options() {
    $db = get_db();

    if (table_exists('departements_formations')) {
        $stmt = $db->query('SELECT DISTINCT nom_formation FROM departements_formations ORDER BY departement_technique, nom_formation');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    if (table_exists('filieres')) {
        $stmt = $db->query('SELECT nom_filiere FROM filieres ORDER BY nom_filiere');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    if (column_exists('inscriptions_formations', 'filiere_formation')) {
        $stmt = $db->query('SELECT DISTINCT filiere_formation FROM inscriptions_formations ORDER BY filiere_formation');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    return [];
}

function get_formation_options(): array {
    $db = get_db();
    if (table_exists('departements_formations')) {
        $stmt = $db->query('SELECT id_formation, nom_formation, departement_technique FROM departements_formations ORDER BY departement_technique, nom_formation');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    return [];
}

function get_department_options() {
    $db = get_db();

    if (table_exists('departements_formations')) {
        $stmt = $db->query('SELECT DISTINCT departement_technique FROM departements_formations ORDER BY departement_technique');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    if (table_exists('departements')) {
        $stmt = $db->query('SELECT nom_departement FROM departements ORDER BY nom_departement');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    if (column_exists('inscriptions_formations', 'departement_technique')) {
        $stmt = $db->query('SELECT DISTINCT departement_technique FROM inscriptions_formations ORDER BY departement_technique');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    return [];
}

function get_faculty_options() {
    $db = get_db();
    $stmt = $db->prepare("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = :table");
    $stmt->execute([':table' => 'facultes']);

    if ((int)$stmt->fetchColumn() > 0) {
        $stmt = $db->query('SELECT nom_faculte FROM facultes ORDER BY nom_faculte');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    $stmt = $db->prepare("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'inscriptions_formations' AND column_name = 'faculte'");
    $stmt->execute();

    if ((int)$stmt->fetchColumn() > 0) {
        $stmt = $db->query('SELECT DISTINCT faculte FROM inscriptions_formations ORDER BY faculte');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    return [];
}

function get_role_label($role) {
    return match ($role) {
        'client' => 'Stagiaire / Entreprise',
        'comptable' => 'Guichetier / Comptable',
        'direction' => 'Direction',
        default => 'Utilisateur',
    };
}
