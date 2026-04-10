<?php
session_start();
header('Content-Type: application/json');
include('../includes/dbconnection.php');

if (!isset($_SESSION['OBCMSaid']) || empty($_SESSION['OBCMSaid'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$response = [];

// Monthly trend - last 12 months
$months = [];
for ($i = 11; $i >= 0; $i--) {
    $months[] = date('Y-m', strtotime("-$i months"));
}

$birthMonthly = array_fill_keys($months, 0);
$deathMonthly = array_fill_keys($months, 0);

$sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as cnt FROM tbl_birth_applications WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH) GROUP BY month";
$q = $dbh->prepare($sql);
$q->execute();
foreach ($q->fetchAll() as $row) { $birthMonthly[$row->month] = (int)$row->cnt; }

$sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as cnt FROM tbl_death_applications WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH) GROUP BY month";
$q = $dbh->prepare($sql);
$q->execute();
foreach ($q->fetchAll() as $row) { $deathMonthly[$row->month] = (int)$row->cnt; }

$response['monthly'] = [
    'labels' => array_map(function($m) { return date('M Y', strtotime($m . '-01')); }, $months),
    'birth' => array_values($birthMonthly),
    'death' => array_values($deathMonthly)
];

// Status distribution
$statusCounts = ['Pending' => 0, 'Under Review' => 0, 'Approved' => 0, 'Rejected' => 0, 'Certificate Issued' => 0];

$sql = "SELECT status, COUNT(*) as cnt FROM tbl_birth_applications GROUP BY status";
foreach ($dbh->query($sql)->fetchAll() as $row) {
    if (isset($statusCounts[$row->status])) $statusCounts[$row->status] += (int)$row->cnt;
}
$sql = "SELECT status, COUNT(*) as cnt FROM tbl_death_applications GROUP BY status";
foreach ($dbh->query($sql)->fetchAll() as $row) {
    if (isset($statusCounts[$row->status])) $statusCounts[$row->status] += (int)$row->cnt;
}

$response['status'] = [
    'labels' => array_keys($statusCounts),
    'data' => array_values($statusCounts)
];

// Weekly trend - last 4 weeks
$weeks = [];
$birthWeekly = [];
$deathWeekly = [];
for ($i = 3; $i >= 0; $i--) {
    $weekStart = date('Y-m-d', strtotime("-$i weeks Monday"));
    $weekEnd = date('Y-m-d', strtotime("-$i weeks Sunday"));
    $weeks[] = date('M d', strtotime($weekStart));

    $q = $dbh->prepare("SELECT COUNT(*) as cnt FROM tbl_birth_applications WHERE DATE(created_at) BETWEEN :s AND :e");
    $q->execute([':s' => $weekStart, ':e' => $weekEnd]);
    $birthWeekly[] = (int)$q->fetch()->cnt;

    $q = $dbh->prepare("SELECT COUNT(*) as cnt FROM tbl_death_applications WHERE DATE(created_at) BETWEEN :s AND :e");
    $q->execute([':s' => $weekStart, ':e' => $weekEnd]);
    $deathWeekly[] = (int)$q->fetch()->cnt;
}

$response['weekly'] = ['labels' => $weeks, 'birth' => $birthWeekly, 'death' => $deathWeekly];

// Summary
$totalBirth = $dbh->query("SELECT COUNT(*) FROM tbl_birth_applications")->fetchColumn();
$totalDeath = $dbh->query("SELECT COUNT(*) FROM tbl_death_applications")->fetchColumn();
$pending = $dbh->query("SELECT (SELECT COUNT(*) FROM tbl_birth_applications WHERE status='Pending') + (SELECT COUNT(*) FROM tbl_death_applications WHERE status='Pending')")->fetchColumn();
$approved = $dbh->query("SELECT (SELECT COUNT(*) FROM tbl_birth_applications WHERE status='Approved') + (SELECT COUNT(*) FROM tbl_death_applications WHERE status='Approved')")->fetchColumn();
$rejected = $dbh->query("SELECT (SELECT COUNT(*) FROM tbl_birth_applications WHERE status='Rejected') + (SELECT COUNT(*) FROM tbl_death_applications WHERE status='Rejected')")->fetchColumn();

$avgHours = 0;
$avgQ = $dbh->query("SELECT AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)) as avg_h FROM tbl_birth_applications WHERE status IN ('Approved','Rejected')");
$avgRow = $avgQ->fetch();
$avgHours = $avgRow && $avgRow->avg_h ? round($avgRow->avg_h, 1) : 0;

$approvalRate = ($approved + $rejected) > 0 ? round(($approved / ($approved + $rejected)) * 100, 1) : 0;

$response['summary'] = [
    'total' => $totalBirth + $totalDeath,
    'birth' => (int)$totalBirth,
    'death' => (int)$totalDeath,
    'pending' => (int)$pending,
    'approved' => (int)$approved,
    'rejected' => (int)$rejected,
    'avg_processing_hours' => $avgHours,
    'approval_rate' => $approvalRate
];

echo json_encode($response);
?>
