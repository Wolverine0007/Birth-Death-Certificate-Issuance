<?php
session_start();
include('includes/dbconnection.php');
if (!isset($_SESSION['OBCMSuid']) || empty($_SESSION['OBCMSuid'])) {
    header('location:logout.php');
    exit;
}

$cert = $_GET['cert'] ?? '';
$appid = $_GET['appid'] ?? '';
$type = ucfirst(strtolower($_GET['type'] ?? ''));

if (!empty($cert) && empty($appid)) {
    // Look up application from certificate number
    $sql = "SELECT application_id, application_type FROM tbl_certificates WHERE certificate_number = :cert";
    $q = $dbh->prepare($sql);
    $q->execute([':cert' => $cert]);
    $row = $q->fetch();
    if ($row) {
        $appid = $row->application_id;
        $type = $row->application_type;
    }
}

if (!empty($appid) && !empty($type)) {
    header("Location: view-certificate.php?appid=" . urlencode($appid) . "&type=" . urlencode($type) . "&download=1");
} else {
    header("Location: certificates.php");
}
exit;
?>
