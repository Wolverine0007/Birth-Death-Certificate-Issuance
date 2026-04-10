<?php
// DB credentials.
define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','library123');
define('DB_NAME','obcms_db');
define('DB_PORT','3307');

// Establish database connection.
try {
    $dbh = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME,
        DB_USER, DB_PASS,
        [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'",
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    exit("Error: " . $e->getMessage());
}

/**
 * Log an action to the audit trail
 */
function logAuditTrail($dbh, $userId, $action, $tableName = null, $recordId = null, $oldValues = null, $newValues = null) {
    try {
        $sql = "INSERT INTO tbl_audit_log (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent, session_id)
                VALUES (:uid, :action, :tbl, :rid, :old, :new, :ip, :ua, :sid)";
        $stmt = $dbh->prepare($sql);
        $stmt->execute([
            ':uid' => $userId,
            ':action' => $action,
            ':tbl' => $tableName,
            ':rid' => $recordId,
            ':old' => $oldValues ? json_encode($oldValues) : null,
            ':new' => $newValues ? json_encode($newValues) : null,
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            ':ua' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            ':sid' => session_id()
        ]);
    } catch (PDOException $e) {
        error_log("Audit log error: " . $e->getMessage());
    }
}

/**
 * Handle file upload for document storage
 * Returns array with file info on success, false on failure
 */
function handleDocumentUpload($file, $applicationId, $applicationType, $documentType, $uploadedBy, $dbh) {
    $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
    $allowedExts = ['pdf', 'jpg', 'jpeg', 'png'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] == 0) {
        return false;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts)) {
        return ['error' => 'Invalid file type. Allowed: PDF, JPG, PNG'];
    }

    if ($file['size'] > $maxSize) {
        return ['error' => 'File size exceeds 5MB limit'];
    }

    $subDir = strtolower($applicationType);
    $uploadDir = dirname(dirname(__DIR__)) . '/uploads/documents/' . $subDir . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $storedFilename = $applicationId . '_' . preg_replace('/[^a-z0-9]/', '_', strtolower($documentType)) . '_' . time() . '.' . $ext;
    $filePath = $uploadDir . $storedFilename;

    if (!move_uploaded_file($file['tmp_name'], $filePath)) {
        return ['error' => 'Failed to save file'];
    }

    $checksum = hash_file('sha256', $filePath);

    // Insert into tbl_documents
    $sql = "INSERT INTO tbl_documents (application_id, application_type, document_type, original_filename, stored_filename, file_path, file_size, mime_type, file_checksum, uploaded_by, upload_ip)
            VALUES (:appid, :apptype, :doctype, :origname, :storedname, :filepath, :filesize, :mime, :checksum, :upby, :ip)";
    $stmt = $dbh->prepare($sql);
    $stmt->execute([
        ':appid' => $applicationId,
        ':apptype' => $applicationType,
        ':doctype' => $documentType,
        ':origname' => $file['name'],
        ':storedname' => $storedFilename,
        ':filepath' => 'uploads/documents/' . $subDir . '/' . $storedFilename,
        ':filesize' => $file['size'],
        ':mime' => $file['type'],
        ':checksum' => $checksum,
        ':upby' => $uploadedBy,
        ':ip' => $_SERVER['REMOTE_ADDR'] ?? null
    ]);

    return [
        'success' => true,
        'stored_filename' => $storedFilename,
        'file_path' => 'uploads/documents/' . $subDir . '/' . $storedFilename
    ];
}
?>
