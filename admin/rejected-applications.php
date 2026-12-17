<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (!isset($_SESSION['OBCMSaid']) || empty($_SESSION['OBCMSaid'])) {
    header('location:logout.php');
    exit;
}

$search = trim($_GET['search'] ?? '');
$typeFilter = $_GET['type'] ?? '';
$params = [];
$birthWhere = "WHERE status = 'Rejected'";
$deathWhere = "WHERE status = 'Rejected'";

if ($search !== '') {
    $birthWhere .= " AND (application_id LIKE :birth_search OR child_name LIKE :birth_search)";
    $deathWhere .= " AND (application_id LIKE :death_search OR deceased_name LIKE :death_search)";
    $params[':birth_search'] = '%' . $search . '%';
    $params[':death_search'] = '%' . $search . '%';
}

$queries = [];
if ($typeFilter === '' || $typeFilter === 'Birth') {
    $queries[] = "SELECT application_id AS ApplicationID, child_name AS ApplicantName, applicant_mobile AS MobileNumber, updated_at AS UpdatedAt, verifier_remarks AS Remark, 'Birth' AS Type FROM tbl_birth_applications $birthWhere";
}
if ($typeFilter === '' || $typeFilter === 'Death') {
    $queries[] = "SELECT application_id AS ApplicationID, deceased_name AS ApplicantName, declarant_mobile AS MobileNumber, updated_at AS UpdatedAt, verifier_remarks AS Remark, 'Death' AS Type FROM tbl_death_applications $deathWhere";
}

$results = [];
if (!empty($queries)) {
    $sql = implode(' UNION ALL ', $queries) . ' ORDER BY UpdatedAt DESC';
    $query = $dbh->prepare($sql);
    foreach ($params as $key => $value) {
        if (strpos($sql, $key) !== false) {
            $query->bindValue($key, $value);
        }
    }
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rejected Applications - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 24px; }
        .panel { background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 24px; }
        .filters { display: grid; grid-template-columns: 1fr 220px auto auto; gap: 12px; align-items: end; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid var(--light-gray); vertical-align: top; }
        .table th { background: var(--neutral-bg); font-weight: 600; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 12px; color: white; font-size: 12px; background: var(--error-red); }
        .action-btn { padding: 6px 12px; border-radius: 4px; text-decoration: none; display: inline-block; font-size: 12px; }
        .btn-view { background: var(--secondary-teal); color: white; }
        .remark { max-width: 420px; white-space: normal; line-height: 1.5; }
        @media (max-width: 800px) { .filters { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header class="gov-header">
        <div class="container">
            <div class="header-top">
                <div class="gov-logo">
                    <img src="../img/gov_emblem.png" alt="Government Emblem" class="emblem">
                    <div class="logo-text">
                        <h1>Government of India</h1>
                        <p>Ministry of Home Affairs - Admin Panel</p>
                    </div>
                </div>
                <div class="header-actions">
                    <a href="dashboard.php" class="btn btn-outline">Dashboard</a>
                    <a href="logout.php" class="btn btn-primary">Logout</a>
                </div>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="all-birth-application.php">Birth Applications</a></li>
                    <li><a href="all-death-application.php">Death Applications</a></li>
                    <li><a href="between-dates-report.php">Reports</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="admin-container">
        <section class="panel">
            <h1>Rejected Applications</h1>
            <p>Review all rejected birth and death applications with the remarks shared to citizens.</p>
        </section>

        <section class="panel">
            <form method="GET" class="filters">
                <div class="form-group">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-input" value="<?php echo htmlentities($search); ?>" placeholder="Application ID or name">
                </div>
                <div class="form-group">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-input">
                        <option value="" <?php echo $typeFilter === '' ? 'selected' : ''; ?>>All</option>
                        <option value="Birth" <?php echo $typeFilter === 'Birth' ? 'selected' : ''; ?>>Birth</option>
                        <option value="Death" <?php echo $typeFilter === 'Death' ? 'selected' : ''; ?>>Death</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="rejected-applications.php" class="btn btn-outline">Reset</a>
            </form>
        </section>

        <section class="panel">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <h2 style="margin:0;">Rejected Records</h2>
                <strong><?php echo count($results); ?> found</strong>
            </div>
            <div style="overflow-x:auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Application ID</th>
                            <th>Type</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Rejected On</th>
                            <th>Admin Remark</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($results) > 0) {
                            $cnt = 1;
                            foreach ($results as $row) {
                                $detailPage = $row->Type === 'Birth' ? 'view-application-detail.php' : 'views-application-detail.php';
                        ?>
                        <tr>
                            <td><?php echo $cnt++; ?></td>
                            <td><strong><?php echo htmlentities($row->ApplicationID); ?></strong></td>
                            <td><span class="badge"><?php echo htmlentities($row->Type); ?></span></td>
                            <td><?php echo htmlentities($row->ApplicantName); ?></td>
                            <td><?php echo htmlentities($row->MobileNumber); ?></td>
                            <td><?php echo htmlentities(date('d-m-Y', strtotime($row->UpdatedAt))); ?></td>
                            <td class="remark"><?php echo htmlentities($row->Remark ?: 'No remark provided.'); ?></td>
                            <td><a class="action-btn btn-view" href="<?php echo $detailPage; ?>?appid=<?php echo urlencode($row->ApplicationID); ?>">View</a></td>
                        </tr>
                        <?php } } else { ?>
                        <tr>
                            <td colspan="8" style="text-align:center; padding:24px;">No rejected applications found.</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
