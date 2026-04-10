<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['OBCMSaid']==0)) {
  header('location:logout.php');
} else {
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rejected Birth Applications - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 24px; }
        .applications-table { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid var(--light-gray); }
        .table th { background: var(--neutral-bg); font-weight: 600; }
        .status-rejected { background: var(--error-red); color: white; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500; }
        .action-btn { padding: 6px 12px; margin: 2px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; text-decoration: none; display: inline-block; }
        .btn-view { background: var(--secondary-teal); color: white; }
        .btn-reconsider { background: var(--warning-yellow); color: white; }
        .filters { background: var(--neutral-bg); padding: 16px; border-radius: 8px; margin-bottom: 24px; }
        .filter-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; align-items: end; }
        .remarks-cell { max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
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
                    <li><a href="all-death-application.php">Death Applications</a></li>
                    <li><a href="verified-birth-application.php">Approved Birth</a></li>
                    <li><a href="rejected-birth-application.php" class="active">Rejected Birth</a></li>
                    <li><a href="between-dates-report.php">Reports</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <!-- Page Header -->
        <div style="background: white; padding: 32px; border-radius: 12px; margin-bottom: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h1>Rejected Birth Certificate Applications</h1>
            <p>Review rejected birth certificate applications and reconsider if necessary</p>
        </div>

        <!-- Filters -->
        <div class="filters">
            <form method="GET">
                <div class="filter-row">
                    <div class="form-group">
                        <label class="form-label">Search Application ID</label>
                        <input type="text" name="search" class="form-input" placeholder="Enter Application ID" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date Range</label>
                        <input type="date" name="from_date" class="form-input" value="<?php echo isset($_GET['from_date']) ? $_GET['from_date'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" class="form-input" value="<?php echo isset($_GET['to_date']) ? $_GET['to_date'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="rejected-birth-application.php" class="btn btn-outline">Reset</a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Applications Table -->
        <div class="applications-table">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h3>Rejected Birth Applications</h3>
                <div>
                    <?php
                    $total_sql = "SELECT COUNT(*) as total FROM tblapplication WHERE Status='Rejected'";
                    $total_query = $dbh->prepare($total_sql);
                    $total_query->execute();
                    $total_count = $total_query->fetch(PDO::FETCH_OBJ)->total;
                    echo "<span style='color: var(--error-red); font-weight: 600;'>Rejected: $total_count applications</span>";
                    ?>
                </div>
            </div>
            
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Application ID</th>
                            <th>Child Name</th>
                            <th>Date of Birth</th>
                            <th>Father Name</th>
                            <th>Applied Date</th>
                            <th>Rejection Reason</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Build query based on filters
                        $where_clause = "WHERE Status='Rejected'";
                        $params = [];
                        
                        if (isset($_GET['search']) && !empty($_GET['search'])) {
                            $where_clause .= " AND ApplicationID LIKE :search";
                            $params[':search'] = '%' . $_GET['search'] . '%';
                        }
                        
                        if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                            $where_clause .= " AND DATE(Dateofapply) >= :from_date";
                            $params[':from_date'] = $_GET['from_date'];
                        }
                        
                        if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                            $where_clause .= " AND DATE(Dateofapply) <= :to_date";
                            $params[':to_date'] = $_GET['to_date'];
                        }
                        
                        $sql = "SELECT * FROM tblapplication $where_clause ORDER BY UpdationDate DESC";
                        $query = $dbh->prepare($sql);
                        
                        foreach ($params as $key => $value) {
                            $query->bindValue($key, $value);
                        }
                        
                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                        $cnt = 1;
                        
                        if($query->rowCount() > 0) {
                            foreach($results as $row) {
                        ?>
                        <tr>
                            <td><?php echo $cnt; ?></td>
                            <td><strong><?php echo $row->ApplicationID; ?></strong></td>
                            <td><?php echo $row->FullName; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row->DateofBirth)); ?></td>
                            <td><?php echo $row->NameofFather; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row->Dateofapply)); ?></td>
                            <td class="remarks-cell" title="<?php echo $row->Remark; ?>">
                                <?php echo $row->Remark ?: 'No reason provided'; ?>
                            </td>
                            <td>
                                <a href="view-application-detail.php?appid=<?php echo $row->ApplicationID; ?>" class="action-btn btn-view">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <button class="action-btn btn-reconsider" onclick="reconsiderApplication('<?php echo $row->ApplicationID; ?>')">
                                    <i class="fas fa-redo"></i> Reconsider
                                </button>
                            </td>
                        </tr>
                        <?php $cnt++; } } else { ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 24px; color: var(--dark-slate);">No rejected applications found matching your criteria.</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Summary Statistics -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px; margin-top: 32px;">
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                <h3 style="color: var(--error-red);"><?php echo $total_count; ?></h3>
                <p>Total Rejected</p>
            </div>
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                <?php
                $today_sql = "SELECT COUNT(*) as count FROM tblapplication WHERE Status='Rejected' AND DATE(UpdationDate) = CURDATE()";
                $today_query = $dbh->prepare($today_sql);
                $today_query->execute();
                $today_count = $today_query->fetch(PDO::FETCH_OBJ)->count;
                ?>
                <h3 style="color: var(--warning-yellow);"><?php echo $today_count; ?></h3>
                <p>Rejected Today</p>
            </div>
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                <?php
                $month_sql = "SELECT COUNT(*) as count FROM tblapplication WHERE Status='Rejected' AND MONTH(UpdationDate) = MONTH(CURDATE()) AND YEAR(UpdationDate) = YEAR(CURDATE())";
                $month_query = $dbh->prepare($month_sql);
                $month_query->execute();
                $month_count = $month_query->fetch(PDO::FETCH_OBJ)->count;
                ?>
                <h3 style="color: var(--primary-navy);"><?php echo $month_count; ?></h3>
                <p>This Month</p>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
        function reconsiderApplication(appId) {
            if(confirm('Are you sure you want to reconsider this application? This will change its status to Pending for re-review.')) {
                const remarks = prompt('Enter reconsideration remarks:');
                
                fetch('update-application-status.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'id=' + appId + '&type=Birth&status=Pending&remarks=Reconsidered: ' + (remarks || '')
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert('Application moved to pending for reconsideration');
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