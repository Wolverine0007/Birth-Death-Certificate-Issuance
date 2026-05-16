<?php
session_start();
if (!isset($_SESSION['OBCMSaid']) || empty($_SESSION['OBCMSaid'])) {
    http_response_code(403);
    exit('Unauthorized');
}

include('includes/dbconnection.php');

$doc_id = intval($_GET['id'] ?? 0);
if (!$doc_id) {
    http_response_code(400);
    exit('Invalid document ID');
}

$q = $dbh->prepare("SELECT * FROM tbl_documents WHERE id = :id");
$q->execute([':id' => $doc_id]);
$doc = $q->fetch();

if (!$doc) {
    http_response_code(404);
    exit('Document not found');
}

// Resolve absolute path — uploads folder is one level up from admin/
$base = dirname(__DIR__);
$abs_path = $base . '/' . ltrim($doc->file_path, '/');

if (!file_exists($abs_path)) {
    http_response_code(404);
    exit('File not found on server: ' . htmlspecialchars($doc->file_path));
}

$mime = mime_content_type($abs_path);
$inline = in_array($mime, ['application/pdf', 'image/jpeg', 'image/png', 'image/gif']);

header('Content-Type: ' . $mime);
header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . '; filename="' . basename($doc->original_filename) . '"');
header('Content-Length: ' . filesize($abs_path));
header('Cache-Control: private, no-cache');
readfile($abs_path);
exit;
?>
