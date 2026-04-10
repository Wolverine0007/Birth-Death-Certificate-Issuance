<?php
session_start();
error_reporting(0);
header('Content-Type: application/json');

// Check admin session
if (!isset($_SESSION['OBCMSaid']) || empty($_SESSION['OBCMSaid'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Please log in.']);
    exit;
}

include('includes/dbconnection.php');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['document_id']) || !isset($input['verified'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters: document_id and verified.']);
    exit;
}

$documentId = intval($input['document_id']);
$verified = intval($input['verified']) ? 1 : 0;
$adminId = $_SESSION['OBCMSaid'];

try {
    $sql = "UPDATE tbl_documents SET is_verified = :verified, verified_by = :admin_id, verified_at = NOW() WHERE id = :doc_id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':verified', $verified, PDO::PARAM_INT);
    $query->bindParam(':admin_id', $adminId, PDO::PARAM_INT);
    $query->bindParam(':doc_id', $documentId, PDO::PARAM_INT);
    $query->execute();

    if ($query->rowCount() > 0) {
        logAuditTrail($dbh, $adminId, $verified ? 'Verify Document' : 'Unverify Document', 'tbl_documents', $documentId, null, ['is_verified' => $verified]);
        echo json_encode(['success' => true, 'message' => 'Document verification updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Document not found or no changes made.']);
    }
} catch (PDOException $e) {
    error_log("Document verification error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred.']);
}
?>
