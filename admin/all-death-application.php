<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (!isset($_SESSION['OBCMSaid']) || empty($_SESSION['OBCMSaid'])) {
  header('location:logout.php');
} else {
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Death Applications - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 24px; }
        .applications-table { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid var(--light-gray); }
        .table th { background: var(--neutral-bg); font-weight: 600; }
        .status-badge { padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500; }
        .status-pending { background: var(--warning-yellow); color: white; }
        .status-verified { background: var(--success-green); color: white; }
        .status-rejected { background: var(--error-red); color: white; }
        .action-btn { padding: 6px 12px; margin: 2px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; text-decoration: none; display: inline-block; }
        .btn-view { background: var(--secondary-teal); color: white; }
        .btn-approve { background: var(--success-green); color: white; }
        .btn-reject { background: var(--error-red); color: white; }
        .filters { background: var(--neutral-bg); padding: 16px; border-radius: 8px; margin-bottom: 24px; }
        .filter-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; align-items: end; }
    </style>
</head>
<body>
    <!-- Header -->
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
                    <li><a href="all-death-application.php" class="active">Death Applications</a></li>
                    <li><a href="verified-death-application.php">Approved Death</a></li>
                    <li><a href="rejected-death-application.php">Rejected Death</a></li>
                    <li><a href="between-dates-report.php">Reports</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <!-- Page Header -->
        <div style="background: white; padding: 32px; border-radius: 12px; margin-bottom: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h1>All Death Certificate Applications</h1>
            <p>Review and manage all death certificate applications submitted by citizens</p>
        </div>

        <!-- Filters -->
        <div class="filters">
            <form method="GET">
                <div class="filter-row">
                    <div class="form-group">
                        <label class="form-label">Filter by Status</label>
                        <select name="status" class="form-input">
                            <option value="">All Applications</option>
                            <option value="Pending" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="Approved" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Approved') ? 'selected' : ''; ?>>Approved</option>
                            <option value="Rejected" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Search Application ID</label>
                        <input type="text" name="search" class="form-input" placeholder="Enter Application ID" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="all-death-application.php" class="btn btn-outline">Reset</a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Applications Table -->
        <div class="applications-table">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h3>Death Applications</h3>
                <div>
                    <?php
                    $total_sql = "SELECT COUNT(*) as total FROM tbl_death_applications";
                    $total_query = $dbh->prepare($total_sql);
                    $total_query->execute();
                    $total_count = $total_query->fetch(PDO::FETCH_OBJ)->total;
                    echo "<span style='color: var(--dark-slate);'>Total: $total_count applications</span>";
                    ?>
                </div>
            </div>
            
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Application ID</th>
                            <th>Deceased Name</th>
                            <th>Date of Death</th>
                            <th>Declarant</th>
                            <th>Applied Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Build query based on filters
                        $where_clause = "WHERE 1=1";
                        $params = [];
                        
                        if (isset($_GET['status']) && !empty($_GET['status'])) {
                            $where_clause .= " AND status = :status";
                            $params[':status'] = $_GET['status'];
                        }

                        if (isset($_GET['search']) && !empty($_GET['search'])) {
                            $where_clause .= " AND application_id LIKE :search";
                            $params[':search'] = '%' . $_GET['search'] . '%';
                        }

                        $sql = "SELECT * FROM tbl_death_applications $where_clause ORDER BY created_at DESC";
                        $query = $dbh->prepare($sql);
                        
                        foreach ($params as $key => $value) {
                            $query->bindValue($key, $value);
                        }
                        
                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                        $cnt = 1;
                        
                        if($query->rowCount() > 0) {
                            foreach($results as $row) {
                                $status = $row->status ?: 'Pending';
                                $status_class = 'status-pending';
                                if($status == 'Approved') $status_class = 'status-verified';
                                if($status == 'Rejected') $status_class = 'status-rejected';
                        ?>
                        <tr>
                            <td><?php echo $cnt; ?></td>
                            <td><strong><?php echo $row->application_id; ?></strong></td>
                            <td><?php echo $row->deceased_name; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row->date_of_death)); ?></td>
                            <td><?php echo $row->declarant_name; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row->created_at)); ?></td>
                            <td><span class="status-badge <?php echo $status_class; ?>"><?php echo $status; ?></span></td>
                            <td>
                                <a href="views-application-detail.php?appid=<?php echo $row->application_id; ?>" class="action-btn btn-view">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <?php if($status == 'Pending' || empty($status)) { ?>
                                <button class="action-btn btn-approve" onclick="updateStatus('<?php echo $row->application_id; ?>', 'Death', 'Approved')">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                                <button class="action-btn btn-reject" onclick="updateStatus('<?php echo $row->application_id; ?>', 'Death', 'Rejected')">
                                    <i class="fas fa-times"></i> Reject
                                </button>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php $cnt++; } } else { ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 24px; color: var(--dark-slate);">No applications found matching your criteria.</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
        function updateStatus(appId, type, status) {
            if(confirm('Are you sure you want to ' + status.toLowerCase() + ' this application?')) {
                const remarks = prompt('Enter remarks (optional):');
                
                fetch('update-application-status.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'id=' + appId + '&type=' + type + '&status=' + status + '&remarks=' + (remarks || '')
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert('Application ' + status.toLowerCase() + ' successfully');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }
    </script>
</body>
</html>
<?php } ?>