<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/utils.php';
require_login();

if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

// Accept id via POST (fetch) or GET (legacy). For POST we require a CSRF token.
$id = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $csrf = $_POST['csrf'] ?? '';
    if (empty($csrf) || empty($_SESSION['receipt_csrf']) || !hash_equals($_SESSION['receipt_csrf'], $csrf)) {
        http_response_code(403);
        echo 'Accès non autorisé.';
        exit;
    }
    // invalidate token after use
    unset($_SESSION['receipt_csrf']);
} else {
    $id = (int)($_GET['id'] ?? 0);
}

if ($id <= 0) {
    http_response_code(400);
    echo 'Transaction invalide.';
    exit;
}

$useFormationJoin = column_exists('inscriptions_formations', 'id_formation') && table_exists('departements_formations');

if ($useFormationJoin) {
    $stmt = get_db()->prepare('SELECT t.*, df.nom_formation AS filiere_formation, df.departement_technique, u.nom_complet AS client_name, u.matricule AS client_matricule, u2.nom_complet AS recorded_by FROM transactions t JOIN inscriptions_formations i ON t.id_inscription = i.id_inscription JOIN departements_formations df ON i.id_formation = df.id_formation JOIN utilisateurs u ON i.id_utilisateur = u.id_utilisateur JOIN utilisateurs u2 ON t.enregistre_par = u2.id_utilisateur WHERE t.id_transaction = :id');
} else {
    $stmt = get_db()->prepare('SELECT t.*, i.filiere_formation, i.departement_technique, u.nom_complet AS client_name, u.matricule AS client_matricule, u2.nom_complet AS recorded_by FROM transactions t JOIN inscriptions_formations i ON t.id_inscription = i.id_inscription JOIN utilisateurs u ON i.id_utilisateur = u.id_utilisateur JOIN utilisateurs u2 ON t.enregistre_par = u2.id_utilisateur WHERE t.id_transaction = :id');
}
$stmt->execute([':id' => $id]);
$transaction = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$transaction) {
    http_response_code(404);
    echo 'Transaction introuvable.';
    exit;
}

$user = current_user();
if ($user['role'] === 'client' && $transaction['client_matricule'] !== $user['matricule']) {
    http_response_code(403);
    echo 'Accès refusé.';
    exit;
}

class SimplePDF {
    private array $pages = [];
    private int $width = 595;
    private int $height = 842;

    public function addPage() {
        $this->pages[] = [];
    }

    private function escapeText(string $text): string {
        $text = utf8_decode($text);
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }

    public function text(float $x, float $y, string $text, int $size = 12) {
        $page = &$this->pages[count($this->pages) - 1];
        $escaped = $this->escapeText($text);
        $page[] = sprintf('BT /F1 %d Tf %.1f %.1f Td (%s) Tj ET', $size, $x, $this->height - $y, $escaped);
    }

    public function output() {
        $objects = [];
        $content = implode("\n", $this->pages[0]);
        $stream = "";
        $stream .= "$content\n";
        $objects[] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $objects[] = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $objects[] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$this->width} {$this->height}] /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>\nendobj\n";
        $contentStream = "4 0 obj\n<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "endstream\nendobj\n";
        $objects[] = $contentStream;
        $objects[] = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];
        foreach ($objects as $index => $obj) {
            $offsets[$index + 1] = strlen($pdf);
            $pdf .= $obj;
        }

        $xref = "xref\n0 " . (count($objects) + 1) . "\n";
        $xref .= sprintf("%010d 65535 f \n", 0);
        for ($i = 1; $i <= count($objects); $i++) {
            $xref .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= $xref;
        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n" . strlen($pdf) . "\n%%EOF";

        return $pdf;
    }
}

$pdf = new SimplePDF();
$pdf->addPage();
$pdf->text(40, 60, 'Reçu de paiement INPP', 18);
$pdf->text(40, 90, 'Reçu n°: ' . $transaction['num_recu_bordereau'], 12);
$pdf->text(40, 110, 'Date : ' . format_date($transaction['date_operation']), 12);
$pdf->text(40, 130, 'Client : ' . $transaction['client_name'], 12);
$pdf->text(40, 150, 'Matricule : ' . $transaction['client_matricule'], 12);
$pdf->text(40, 170, 'Filière : ' . $transaction['filiere_formation'], 12);
$pdf->text(40, 190, 'Département : ' . $transaction['departement_technique'], 12);
$amountFormatted = number_format((float)($transaction['montant_verse'] ?? 0), 2, ',', ' ');
$currency = $transaction['devise'] ?? 'CDF';
$pdf->text(40, 210, 'Montant payé : ' . $amountFormatted . ' ' . $currency, 12);
$pdf->text(40, 230, 'Mode de paiement : ' . $transaction['mode_paiement'], 12);
$pdf->text(40, 250, 'Enregistré par : ' . $transaction['recorded_by'], 12);

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="recu-' . $transaction['num_recu_bordereau'] . '.pdf"');
echo $pdf->output();
exit;
