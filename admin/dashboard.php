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
    <title>Admin Dashboard - Official Birth & Death Certificate Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 24px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-bottom: 32px; }
        .stat-card { background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .stat-icon { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }
        .applications-table { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid var(--light-gray); }
        .table th { background: var(--neutral-bg); font-weight: 600; }
        .status-badge { padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500; }
        .status-pending { background: var(--warning-yellow); color: white; }
        .status-verified { background: var(--success-green); color: white; }
        .status-rejected { background: var(--error-red); color: white; }
        .action-btn { padding: 6px 12px; margin: 2px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; }
        .btn-view { background: var(--secondary-teal); color: white; }
        .btn-approve { background: var(--success-green); color: white; }
        .btn-reject { background: var(--error-red); color: white; }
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
                    <a href="profile.php" class="btn btn-outline">Profile</a>
                    <a href="logout.php" class="btn btn-primary">Logout</a>
                </div>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="all-birth-application.php">Birth Applications</a></li>
                    <li><a href="all-death-application.php">Death Applications</a></li>
                    <li><a href="verified-applications.php">Approved</a></li>
                    <li><a href="rejected-applications.php">Rejected</a></li>
                    <li><a href="reports.php">Reports</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <!-- Welcome Section -->
        <div style="background: white; padding: 32px; border-radius: 12px; margin-bottom: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h1>Admin Dashboard</h1>
            <p>Manage and review birth and death certificate applications</p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <?php
            // Get statistics
            $sql_birth_total = "SELECT COUNT(*) as count FROM tbl_birth_applications";
            $query_birth_total = $dbh->prepare($sql_birth_total);
            $query_birth_total->execute();
            $birth_total = $query_birth_total->fetch(PDO::FETCH_OBJ)->count;

            $sql_death_total = "SELECT COUNT(*) as count FROM tbl_death_applications";
            $query_death_total = $dbh->prepare($sql_death_total);
            $query_death_total->execute();
            $death_total = $query_death_total->fetch(PDO::FETCH_OBJ)->count;

            $sql_pending = "SELECT
                (SELECT COUNT(*) FROM tbl_birth_applications WHERE status='Pending') +
                (SELECT COUNT(*) FROM tbl_death_applications WHERE status='Pending') as count";
            $query_pending = $dbh->prepare($sql_pending);
            $query_pending->execute();
            $pending_total = $query_pending->fetch(PDO::FETCH_OBJ)->count;

            $sql_approved = "SELECT
                (SELECT COUNT(*) FROM tbl_birth_applications WHERE status='Approved') +
                (SELECT COUNT(*) FROM tbl_death_applications WHERE status='Approved') as count";
            $query_approved = $dbh->prepare($sql_approved);
            $query_approved->execute();
            $approved_total = $query_approved->fetch(PDO::FETCH_OBJ)->count;
            ?>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--secondary-teal);">
                    <i class="fas fa-baby" style="color: white; font-size: 24px;"></i>
                </div>
                <h3><?php echo $birth_total; ?></h3>
                <p>Birth Applications</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--primary-navy);">
                    <i class="fas fa-cross" style="color: white; font-size: 24px;"></i>
                </div>
                <h3><?php echo $death_total; ?></h3>
                <p>Death Applications</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--warning-yellow);">
                    <i class="fas fa-clock" style="color: white; font-size: 24px;"></i>
                </div>
                <h3><?php echo $pending_total; ?></h3>
                <p>Pending Review</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--success-green);">
                    <i class="fas fa-check-circle" style="color: white; font-size: 24px;"></i>
                </div>
                <h3><?php echo $approved_total; ?></h3>
                <p>Approved</p>
            </div>

            <?php
            // Compute avg processing time
            $avgQ = $dbh->query("SELECT AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)) as avg_h FROM tbl_birth_applications WHERE status IN ('Approved','Rejected')");
            $avgRow = $avgQ->fetch(PDO::FETCH_OBJ);
            $avgHours = ($avgRow && $avgRow->avg_h) ? round($avgRow->avg_h, 1) : 0;

            // Compute approval rate
            $sql_rejected = "SELECT
                (SELECT COUNT(*) FROM tbl_birth_applications WHERE status='Rejected') +
                (SELECT COUNT(*) FROM tbl_death_applications WHERE status='Rejected') as count";
            $query_rejected = $dbh->prepare($sql_rejected);
            $query_rejected->execute();
            $rejected_total = $query_rejected->fetch(PDO::FETCH_OBJ)->count;
            $approvalRate = ($approved_total + $rejected_total) > 0 ? round(($approved_total / ($approved_total + $rejected_total)) * 100, 1) : 0;
            ?>

            <div class="stat-card">
                <div class="stat-icon" style="background: #6366F1;">
                    <i class="fas fa-clock" style="color: white; font-size: 24px;"></i>
                </div>
                <h3><?php echo $avgHours; ?>h</h3>
                <p>Avg Processing Time</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background: #0F8B8D;">
                    <i class="fas fa-chart-pie" style="color: white; font-size: 24px;"></i>
                </div>
                <h3><?php echo $approvalRate; ?>%</h3>
                <p>Approval Rate</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div style="display: grid; grid-template-columns: 3fr 2fr; gap: 24px; margin-bottom: 24px;">
            <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3>Monthly Application Trend</h3>
                <canvas id="monthlyTrendChart" height="200"></canvas>
            </div>
            <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3>Status Distribution</h3>
                <canvas id="statusDistChart" height="200"></canvas>
            </div>
        </div>
        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 24px;">
            <h3>Weekly Applications</h3>
            <canvas id="weeklyBarChart" height="120"></canvas>
        </div>

        <!-- Recent Applications -->
        <div class="applications-table">
            <h3>Recent Applications Requiring Review</h3>
            <div style="overflow-x: auto; margin-top: 16px;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Application ID</th>
                            <th>Type</th>
                            <th>Applicant Name</th>
                            <th>Date Applied</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT b.application_id as ApplicationID, 'Birth' as Type, u.first_name as ApplicantName, b.child_name as ChildName, b.created_at as Dateofapply, b.status as Status
                                FROM tbl_birth_applications b
                                JOIN tbl_users_enhanced u ON b.user_id = u.id
                                WHERE b.status='Pending'
                                UNION ALL
                                SELECT d.application_id as ApplicationID, 'Death' as Type, u.first_name as ApplicantName, d.deceased_name as DeceasedName, d.created_at as Dateofapply, d.status as Status
                                FROM tbl_death_applications d
                                JOIN tbl_users_enhanced u ON d.user_id = u.id
                                WHERE d.status='Pending'
                                ORDER BY Dateofapply DESC LIMIT 10";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                        
                        if($query->rowCount() > 0) {
                            foreach($results as $row) {
                                $status = $row->Status ?: 'Pending';
                                $status_class = 'status-pending';
                                if($status == 'Approved') $status_class = 'status-verified';
                                if($status == 'Rejected') $status_class = 'status-rejected';
                        ?>
                        <tr>
                            <td><strong><?php echo $row->ApplicationID; ?></strong></td>
                            <td><?php echo $row->Type; ?></td>
                            <td><?php echo $row->ApplicantName; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row->Dateofapply)); ?></td>
                            <td><span class="status-badge <?php echo $status_class; ?>"><?php echo $status; ?></span></td>
                            <td>
                                <button class="action-btn btn-view" onclick="viewApplication('<?php echo $row->ApplicationID; ?>', '<?php echo $row->Type; ?>')">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="action-btn btn-approve" onclick="updateStatus('<?php echo $row->ApplicationID; ?>', '<?php echo $row->Type; ?>', 'Approved')">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                                <button class="action-btn btn-reject" onclick="updateStatus('<?php echo $row->ApplicationID; ?>', '<?php echo $row->Type; ?>', 'Rejected')">
                                    <i class="fas fa-times"></i> Reject
                                </button>
                            </td>
                        </tr>
                        <?php } } else { ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 24px; color: var(--dark-slate);">No pending applications found.</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal for Application Review -->
    <div id="reviewModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 32px; border-radius: 12px; max-width: 600px; width: 90%;">
            <h3>Application Review</h3>
            <div id="modalContent"></div>
            <div style="margin-top: 24px;">
                <textarea id="remarks" placeholder="Enter remarks (optional)" style="width: 100%; padding: 12px; border: 1px solid var(--light-gray); border-radius: 6px; margin-bottom: 16px;" rows="3"></textarea>
                <button onclick="submitReview('Approved')" class="btn btn-primary" style="margin-right: 12px;">Approve</button>
                <button onclick="submitReview('Rejected')" class="btn btn-secondary" style="margin-right: 12px;">Reject</button>
                <button onclick="closeModal()" class="btn btn-outline">Cancel</button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script src="js/charts/Chart.js"></script>
    <script>
        fetch('api/dashboard-stats.php')
            .then(function(r) { return r.json(); })
            .then(function(data) {
                // Monthly trend line chart
                new Chart(document.getElementById('monthlyTrendChart').getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: data.monthly.labels,
                        datasets: [
                            { label: 'Birth Applications', data: data.monthly.birth, borderColor: '#0F8B8D', backgroundColor: 'rgba(15,139,141,0.1)', fill: true },
                            { label: 'Death Applications', data: data.monthly.death, borderColor: '#0B3D91', backgroundColor: 'rgba(11,61,145,0.1)', fill: true }
                        ]
                    },
                    options: { responsive: true, scales: { yAxes: [{ ticks: { beginAtZero: true } }] } }
                });

                // Status doughnut chart
                new Chart(document.getElementById('statusDistChart').getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: data.status.labels,
                        datasets: [{ data: data.status.data, backgroundColor: ['#F59E0B', '#0F8B8D', '#10B981', '#EF4444', '#6366F1'] }]
                    },
                    options: { responsive: true }
                });

                // Weekly bar chart
                new Chart(document.getElementById('weeklyBarChart').getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: data.weekly.labels,
                        datasets: [
                            { label: 'Birth', data: data.weekly.birth, backgroundColor: '#0F8B8D' },
                            { label: 'Death', data: data.weekly.death, backgroundColor: '#0B3D91' }
                        ]
                    },
                    options: { responsive: true, scales: { yAxes: [{ ticks: { beginAtZero: true } }] } }
                });
            });
    </script>
    <script>
        let currentAppId = '';
        let currentAppType = '';
        
        function viewApplication(appId, type) {
            currentAppId = appId;
            currentAppType = type;
            
            // Fetch application details via AJAX
            fetch('get-application-details.php?id=' + appId + '&type=' + type)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('modalContent').innerHTML = data.html;
                    document.getElementById('reviewModal').style.display = 'block';
                });
        }
        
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
        
        function submitReview(status) {
            const remarks = document.getElementById('remarks').value;
            
            fetch('update-application-status.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'id=' + currentAppId + '&type=' + currentAppType + '&status=' + status + '&remarks=' + remarks
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alert('Application ' + status.toLowerCase() + ' successfully');
                    closeModal();
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
        }
        
        function closeModal() {
            document.getElementById('reviewModal').style.display = 'none';
        }
    </script>
</body>
</html>
<?php } ?>