<?php
session_start();
include('includes/dbconnection.php');

// Admin auth check
if (!isset($_SESSION['OBCMSaid']) || empty($_SESSION['OBCMSaid'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

if(isset($_POST['id']) && isset($_POST['type']) && isset($_POST['status'])) {
    $appId = $_POST['id'];
    $type = $_POST['type'];
    $status = $_POST['status'];
    $remarks = $_POST['remarks'] ?? '';

    // Accept 'Approved' instead of 'Verified'
    if($status == 'Verified') {
        $status = 'Approved';
    }

    if($type == 'Birth') {
        $sql = "UPDATE tbl_birth_applications SET status = :status, verifier_remarks = :remarks WHERE application_id = :appid";
    } else {
        $sql = "UPDATE tbl_death_applications SET status = :status, verifier_remarks = :remarks WHERE application_id = :appid";
    }

    $query = $dbh->prepare($sql);
    $query->bindParam(':status', $status, PDO::PARAM_STR);
    $query->bindParam(':remarks', $remarks, PDO::PARAM_STR);
    $query->bindParam(':appid', $appId, PDO::PARAM_STR);

    if($query->execute()) {
        // Log audit trail if function exists
        if(function_exists('logAuditTrail')) {
            logAuditTrail($dbh, $_SESSION['OBCMSaid'], 'UPDATE', $type . ' application ' . $appId . ' status changed to ' . $status);
        }
        echo json_encode(['success' => true, 'message' => 'Application status updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update application status']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
}
?>
