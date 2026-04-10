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
    <title>System Logs - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 24px; }
        .logs-table { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid var(--light-gray); }
        .table th { background: var(--neutral-bg); font-weight: 600; }
        .log-type { padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500; }
        .log-birth { background: var(--secondary-teal); color: white; }
        .log-death { background: var(--primary-navy); color: white; }
        .log-admin { background: var(--accent-gold); color: white; }
        .filters { background: var(--neutral-bg); padding: 16px; border-radius: 8px; margin-bottom: 24px; }
        .filter-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; align-items: end; }
        .log-details { font-size: 12px; color: var(--dark-slate); opacity: 0.8; }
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
                    <li><a href="rejected-birth-application.php">Rejected Birth</a></li>
                    <li><a href="logs.php" class="active">System Logs</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <!-- Page Header -->
        <div style="background: white; padding: 32px; border-radius: 12px; margin-bottom: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h1>System Activity Logs</h1>
            <p>Monitor all system activities and user actions for audit and security purposes</p>
        </div>

        <!-- Filters -->
        <div class="filters">
            <form method="GET">
                <div class="filter-row">
                    <div class="form-group">
                        <label class="form-label">Filter by Type</label>
                        <select name="type" class="form-input">
                            <option value="">All Activities</option>
                            <option value="Birth Record" <?php echo (isset($_GET['type']) && $_GET['type'] == 'Birth Record') ? 'selected' : ''; ?>>Birth Records</option>
                            <option value="Death Record" <?php echo (isset($_GET['type']) && $_GET['type'] == 'Death Record') ? 'selected' : ''; ?>>Death Records</option>
                        </select>
                    </div>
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
                        <a href="logs.php" class="btn btn-outline">Reset</a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Logs Table -->
        <div class="logs-table">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h3>Activity Logs</h3>
                <div>
                    <?php
                    $total_sql = "SELECT COUNT(*) as total FROM tbl_audit_log";
                    $total_query = $dbh->prepare($total_sql);
                    $total_query->execute();
                    $total_count = $total_query->fetch(PDO::FETCH_OBJ)->total;
                    echo "<span style='color: var(--dark-slate);'>Total: $total_count log entries</span>";
                    ?>
                </div>
            </div>
            
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Date & Time</th>
                            <th>User ID</th>
                            <th>Application ID</th>
                            <th>Activity Type</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Build query based on filters
                        $where_clause = "WHERE 1=1";
                        $params = [];
                        
                        if (isset($_GET['type']) && !empty($_GET['type'])) {
                            $where_clause .= " AND action LIKE :type";
                            $params[':type'] = $_GET['type'];
                        }
                        
                        if (isset($_GET['search']) && !empty($_GET['search'])) {
                            $where_clause .= " AND record_id LIKE :search";
                            $params[':search'] = '%' . $_GET['search'] . '%';
                        }
                        
                        if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                            $where_clause .= " AND DATE(created_at) >= :from_date";
                            $params[':from_date'] = $_GET['from_date'];
                        }
                        
                        if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                            $where_clause .= " AND DATE(created_at) <= :to_date";
                            $params[':to_date'] = $_GET['to_date'];
                        }
                        
                        $sql = "SELECT * FROM tbl_audit_log $where_clause ORDER BY created_at DESC LIMIT 100";
                        $query = $dbh->prepare($sql);
                        
                        foreach ($params as $key => $value) {
                            $query->bindValue($key, $value);
                        }
                        
                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                        $cnt = 1;
                        
                        if($query->rowCount() > 0) {
                            foreach($results as $row) {
                                $log_class = 'log-birth';
                                if(strpos($row->action, 'Death') !== false) $log_class = 'log-death';
                                if(strpos($row->action, 'Admin') !== false) $log_class = 'log-admin';
                        ?>
                        <tr>
                            <td><?php echo $cnt; ?></td>
                            <td>
                                <strong><?php echo date('d-m-Y', strtotime($row->created_at)); ?></strong><br>
                                <span class="log-details"><?php echo date('H:i:s', strtotime($row->created_at)); ?></span>
                            </td>
                            <td>
                                <strong>User #<?php echo $row->user_id; ?></strong><br>
                                <span class="log-details">
                                    <?php 
                                    // Get user type
                                    if($row->user_id > 1000) {
                                        echo "Admin User";
                                    } else {
                                        echo "Citizen";
                                    }
                                    ?>
                                </span>
                            </td>
                            <td><strong><?php echo $row->record_id; ?></strong></td>
                            <td><span class="log-type <?php echo $log_class; ?>"><?php echo $row->action; ?></span></td>
                            <td>
                                <?php 
                                if(strpos($row->action, 'Birth') !== false) {
                                    echo "New birth certificate application submitted";
                                } elseif(strpos($row->action, 'Death') !== false) {
                                    echo "New death certificate application submitted";
                                } else {
                                    echo "Administrative action performed";
                                }
                                ?>
                                <br>
                                <span class="log-details">Application ID: <?php echo $row->record_id; ?></span>
                            </td>
                        </tr>
                        <?php $cnt++; } } else { ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 24px; color: var(--dark-slate);">No log entries found matching your criteria.</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Log Statistics -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px; margin-top: 32px;">
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                <h3 style="color: var(--secondary-teal);"><?php echo $total_count; ?></h3>
                <p>Total Log Entries</p>
            </div>
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                <?php
                $today_sql = "SELECT COUNT(*) as count FROM tbl_audit_log WHERE DATE(created_at) = CURDATE()";
                $today_query = $dbh->prepare($today_sql);
                $today_query->execute();
                $today_count = $today_query->fetch(PDO::FETCH_OBJ)->count;
                ?>
                <h3 style="color: var(--primary-navy);"><?php echo $today_count; ?></h3>
                <p>Today's Activities</p>
            </div>
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                <?php
                $birth_sql = "SELECT COUNT(*) as count FROM tbl_audit_log WHERE action LIKE '%BIRTH%'";
                $birth_query = $dbh->prepare($birth_sql);
                $birth_query->execute();
                $birth_count = $birth_query->fetch(PDO::FETCH_OBJ)->count;
                ?>
                <h3 style="color: var(--success-green);"><?php echo $birth_count; ?></h3>
                <p>Birth Records</p>
            </div>
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                <?php
                $death_sql = "SELECT COUNT(*) as count FROM tbl_audit_log WHERE action LIKE '%DEATH%'";
                $death_query = $dbh->prepare($death_sql);
                $death_query->execute();
                $death_count = $death_query->fetch(PDO::FETCH_OBJ)->count;
                ?>
                <h3 style="color: var(--warning-yellow);"><?php echo $death_count; ?></h3>
                <p>Death Records</p>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>
<?php } ?>