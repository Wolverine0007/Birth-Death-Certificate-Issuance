<?php
session_start();
error_reporting(0);

if (!isset($_SESSION['OBCMSuid']) || empty($_SESSION['OBCMSuid'])) {
    header('location:logout.php');
    exit();
}

function handleFileUpload($file, $application_id, $document_type) {
    $upload_dir = '../uploads/documents/birth/';
    
    // Create directory if it doesn't exist
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    // Validate file
    $allowed_types = ['pdf', 'jpg', 'jpeg', 'png'];
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($file_extension, $allowed_types)) {
        return ['success' => false, 'message' => 'Invalid file type. Only PDF, JPG, PNG allowed.'];
    }
    
    if ($file['size'] > 5 * 1024 * 1024) { // 5MB limit
        return ['success' => false, 'message' => 'File size must be less than 5MB.'];
    }
    
    // Generate unique filename
    $filename = $application_id . '_' . $document_type . '_' . time() . '.' . $file_extension;
    $filepath = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return [
            'success' => true, 
            'filename' => $filename,
            'filepath' => $filepath,
            'message' => 'File uploaded successfully.'
        ];
    } else {
        return ['success' => false, 'message' => 'Failed to upload file.'];
    }
}

// Handle AJAX file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES)) {
    $application_id = $_POST['application_id'] ?? 'temp_' . time();
    $document_type = $_POST['document_type'] ?? 'unknown';
    
    if (isset($_FILES['file'])) {
        $result = handleFileUpload($_FILES['file'], $application_id, $document_type);
        header('Content-Type: application/json');
        echo json_encode($result);
    }
}
?>