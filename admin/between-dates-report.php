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
    <title>Date Range Reports - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 24px; }
        .report-form { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 24px; }
        .report-results { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid var(--light-gray); }
        .table th { background: var(--neutral-bg); font-weight: 600; }
        .status-badge { padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500; }
        .status-pending { background: var(--warning-yellow); color: white; }
        .status-verified { background: var(--success-green); color: white; }
        .status-rejected { background: var(--error-red); color: white; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; align-items: end; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px; margin-bottom: 24px; }
        .stat-card { background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .export-btn { background: var(--accent-gold); color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; margin-left: 8px; }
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
                    <li><a href="between-dates-report.php" class="active">Reports</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <!-- Page Header -->
        <div style="background: white; padding: 32px; border-radius: 12px; margin-bottom: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h1>Date Range Reports</h1>
            <p>Generate comprehensive reports for birth and death certificate applications within specific date ranges</p>
        </div>

        <!-- Report Form -->
        <div class="report-form">
            <h3>Generate Report</h3>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label required">Report Type</label>
                        <select name="report_type" class="form-input" required>
                            <option value="">Select Report Type</option>
                            <option value="birth" <?php echo (isset($_POST['report_type']) && $_POST['report_type'] == 'birth') ? 'selected' : ''; ?>>Birth Applications</option>
                            <option value="death" <?php echo (isset($_POST['report_type']) && $_POST['report_type'] == 'death') ? 'selected' : ''; ?>>Death Applications</option>
                            <option value="both" <?php echo (isset($_POST['report_type']) && $_POST['report_type'] == 'both') ? 'selected' : ''; ?>>Both Birth & Death</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label required">From Date</label>
                        <input type="date" name="from_date" class="form-input" required value="<?php echo isset($_POST['from_date']) ? $_POST['from_date'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label required">To Date</label>
                        <input type="date" name="to_date" class="form-input" required value="<?php echo isset($_POST['to_date']) ? $_POST['to_date'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <button type="submit" name="generate_report" class="btn btn-primary">Generate Report</button>
                        <button type="button" onclick="exportReport()" class="export-btn">
                            <i class="fas fa-download"></i> Export CSV
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <?php if(isset($_POST['generate_report'])) {
            $report_type = $_POST['report_type'];
            $from_date = $_POST['from_date'];
            $to_date = $_POST['to_date'];
            
            // Initialize counters
            $total_applications = 0;
            $pending_count = 0;
            $verified_count = 0;
            $rejected_count = 0;
            $results = [];
            
            if($report_type == 'birth' || $report_type == 'both') {
                $sql_birth = "SELECT application_id as ApplicationID, child_name as FullName, date_of_birth as DateofBirth, created_at as Dateofapply, status as Status, verifier_remarks as Remark, 'Birth' as Type FROM tbl_birth_applications WHERE DATE(created_at) BETWEEN :from_date AND :to_date ORDER BY created_at DESC";
                $query_birth = $dbh->prepare($sql_birth);
                $query_birth->bindParam(':from_date', $from_date, PDO::PARAM_STR);
                $query_birth->bindParam(':to_date', $to_date, PDO::PARAM_STR);
                $query_birth->execute();
                $birth_results = $query_birth->fetchAll(PDO::FETCH_OBJ);
                $results = array_merge($results, $birth_results);
            }
            
            if($report_type == 'death' || $report_type == 'both') {
                $sql_death = "SELECT application_id as ApplicationID, deceased_name as FullName, date_of_death as DateofBirth, created_at as Dateofapply, status as Status, verifier_remarks as Remark, 'Death' as Type FROM tbl_death_applications WHERE DATE(created_at) BETWEEN :from_date AND :to_date ORDER BY created_at DESC";
                $query_death = $dbh->prepare($sql_death);
                $query_death->bindParam(':from_date', $from_date, PDO::PARAM_STR);
                $query_death->bindParam(':to_date', $to_date, PDO::PARAM_STR);
                $query_death->execute();
                $death_results = $query_death->fetchAll(PDO::FETCH_OBJ);
                $results = array_merge($results, $death_results);
            }
            
            // Calculate statistics
            foreach($results as $row) {
                $total_applications++;
                $status = $row->Status ?: 'Pending';
                if($status == 'Pending' || empty($status)) $pending_count++;
                elseif($status == 'Approved') $verified_count++;
                elseif($status == 'Rejected') $rejected_count++;
            }
        ?>

        <!-- Report Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3 style="color: var(--secondary-teal);"><?php echo $total_applications; ?></h3>
                <p>Total Applications</p>
            </div>
            <div class="stat-card">
                <h3 style="color: var(--warning-yellow);"><?php echo $pending_count; ?></h3>
                <p>Pending</p>
            </div>
            <div class="stat-card">
                <h3 style="color: var(--success-green);"><?php echo $verified_count; ?></h3>
                <p>Approved</p>
            </div>
            <div class="stat-card">
                <h3 style="color: var(--error-red);"><?php echo $rejected_count; ?></h3>
                <p>Rejected</p>
            </div>
        </div>

        <!-- Report Results -->
        <div class="report-results">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h3>Report Results (<?php echo date('d-m-Y', strtotime($from_date)); ?> to <?php echo date('d-m-Y', strtotime($to_date)); ?>)</h3>
                <div>
                    <span style="color: var(--dark-slate);">Total: <?php echo $total_applications; ?> applications</span>
                </div>
            </div>
            
            <div style="overflow-x: auto;">
                <table class="table" id="reportTable">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Application ID</th>
                            <th>Type</th>
                            <th>Name</th>
                            <th>Date</th>
                            <th>Applied Date</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(count($results) > 0) {
                            $cnt = 1;
                            foreach($results as $row) {
                                $status = $row->Status ?: 'Pending';
                                $status_class = 'status-pending';
                                if($status == 'Approved') $status_class = 'status-verified';
                                if($status == 'Rejected') $status_class = 'status-rejected';
                        ?>
                        <tr>
                            <td><?php echo $cnt; ?></td>
                            <td><strong><?php echo $row->ApplicationID; ?></strong></td>
                            <td><?php echo $row->Type; ?></td>
                            <td><?php echo $row->FullName; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row->DateofBirth)); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row->Dateofapply)); ?></td>
                            <td><span class="status-badge <?php echo $status_class; ?>"><?php echo $status; ?></span></td>
                            <td><?php echo $row->Remark ?: '-'; ?></td>
                        </tr>
                        <?php $cnt++; } } else { ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 24px; color: var(--dark-slate);">No applications found in the selected date range.</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php } ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
        function exportReport() {
            const table = document.getElementById('reportTable');
            if (!table) {
                alert('Please generate a report first');
                return;
            }
            
            let csv = [];
            const rows = table.querySelectorAll('tr');
            
            for (let i = 0; i < rows.length; i++) {
                const row = [], cols = rows[i].querySelectorAll('td, th');
                
                for (let j = 0; j < cols.length; j++) {
                    let cellText = cols[j].innerText;
                    // Clean up the text and escape quotes
                    cellText = cellText.replace(/"/g, '""');
                    row.push('"' + cellText + '"');
                }
                
                csv.push(row.join(','));
            }
            
            // Create and download CSV file
            const csvFile = new Blob([csv.join('\n')], { type: 'text/csv' });
            const downloadLink = document.createElement('a');
            downloadLink.download = 'certificate_report_' + new Date().toISOString().split('T')[0] + '.csv';
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = 'none';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        }
    </script>
</body>
</html>
<?php } ?>