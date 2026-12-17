<?php
require_once 'config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM catalogues WHERE id = ?");
$stmt->execute([$id]);
$cat = $stmt->fetch();

if (!$cat) {
    die("Catalogue not found.");
}

$filePath = __DIR__ . '/uploads/catalogues/pdfs/' . basename($cat['pdf_file']);
if (!file_exists($filePath)) {
    die("PDF file missing on server.");
}

// Increment download count
$pdo->prepare("UPDATE catalogues SET downloads_count = downloads_count + 1 WHERE id = ?")->execute([$id]);

$downloadName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $cat['title']) . '.pdf';
header('Content-Description: File Transfer');
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header('Content-Length: ' . filesize($filePath));
readfile($filePath);
exit;