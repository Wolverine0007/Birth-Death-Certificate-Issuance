<?php
session_start();
include('includes/dbconnection.php');

if(isset($_POST['id']) && isset($_POST['type']) && isset($_POST['status'])) {
    $appId = $_POST['id'];
    $type = $_POST['type'];
    $status = $_POST['status'];
    $remarks = $_POST['remarks'] ?? '';
    
    if($type == 'Birth') {
        $sql = "UPDATE tblapplication SET Status = :status, Remark = :remarks WHERE ApplicationID = :appid";
    } else {
        $sql = "UPDATE tblapplicat SET Status = :status, Remark = :remarks WHERE ApplicationID = :appid";
    }
    
    $query = $dbh->prepare($sql);
    $query->bindParam(':status', $status, PDO::PARAM_STR);
    $query->bindParam(':remarks', $remarks, PDO::PARAM_STR);
    $query->bindParam(':appid', $appId, PDO::PARAM_STR);
    
    if($query->execute()) {
        echo json_encode(['success' => true, 'message' => 'Application status updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update application status']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
}
?>