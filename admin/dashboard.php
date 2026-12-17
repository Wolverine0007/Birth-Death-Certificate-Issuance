<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include_once('includes/admin-ui-components.php');

if (!isset($_SESSION['OBCMSaid']) || empty($_SESSION['OBCMSaid'])) {
    header('location:logout.php');
    exit;
} else {
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Official Birth & Death Certificate Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 24px; }
        .dashboard-welcome { background: white; padding: 32px; border-radius: 12px; margin-bottom: 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .dashboard-welcome h1 { font-family: 'Merriweather', serif; color: var(--primary-navy); margin-bottom: 8px; }
        .dashboard-welcome p { color: var(--text-light); font-size: 15px; }

        /* Stats Grid (8 metrics) */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 32px; }
        .stat-card { background: white; padding: 24px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; border-bottom: 4px solid transparent; transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .stat-icon { width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 20px; color: white; position: relative; }
        .stat-card h3 { font-size: 1.8rem; font-weight: 700; color: var(--primary-navy); margin-bottom: 4px; }
        .stat-card p { font-size: 13px; color: var(--text-light); font-weight: 500; }

        /* Themes */
        .border-purple { border-bottom-color: #7C3AED; }
        .bg-purple { background: #7C3AED; }
        .border-teal { border-bottom-color: var(--secondary-teal); }
        .bg-teal { background: var(--secondary-teal); }
        .border-navy { border-bottom-color: var(--primary-navy); }
        .bg-navy { background: var(--primary-navy); }
        .border-orange { border-bottom-color: #F59E0B; }
        .bg-orange { background: #F59E0B; }
        .border-green { border-bottom-color: var(--success-green); }
        .bg-green { background: var(--success-green); }
        .border-red { border-bottom-color: var(--error-red); }
        .bg-red { background: var(--error-red); }
        .border-indigo { border-bottom-color: #6366F1; }
        .bg-indigo { background: #6366F1; }
        .border-cyan { border-bottom-color: #0F8B8D; }
        .bg-cyan { background: #0F8B8D; }

        /* Pulsing dot for Pending */
        .pulse-dot { position: absolute; top: 0; right: 0; width: 12px; height: 12px; background: #EF4444; border-radius: 50%; border: 2px solid white; animation: pulse 1.5s infinite; }
        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(239, 68, 68, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        /* Charts styling */
        .charts-container { display: grid; grid-template-columns: 3fr 2fr; gap: 24px; margin-bottom: 24px; }
        @media (max-width: 900px) {
            .charts-container { grid-template-columns: 1fr; }
        }
        .chart-card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .chart-card h3 { font-size: 15px; color: var(--primary-navy); margin-bottom: 16px; border-bottom: 1.5px solid var(--light-gray); padding-bottom: 8px; display: flex; align-items: center; gap: 8px; }

        /* Tabs and Tables styling */
        .applications-table { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 32px; }
        .table-header-row { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid var(--light-gray); margin-bottom: 20px; padding-bottom: 12px; gap: 20px; flex-wrap: wrap; }
        .tabs-list { display: flex; gap: 8px; }
        .tab-btn { background: none; border: none; padding: 10px 18px; font-size: 14px; font-weight: 600; color: var(--dark-slate); cursor: pointer; border-radius: 8px; transition: all 0.2s; display: flex; align-items: center; gap: 8px; }
        .tab-btn:hover { background: #f1f5f9; color: var(--primary-navy); }
        .tab-btn.active { background: var(--primary-navy); color: white; }
        
        .badge { font-size: 11px; padding: 2px 8px; border-radius: 20px; font-weight: 700; }
        .badge-orange { background: #FFF9E6; color: #D97706; }
        .badge-green { background: #F0FDF4; color: #15803D; }
        .badge-red { background: #FFF1F2; color: #DC2626; }
        .tab-btn.active .badge-orange { background: rgba(255, 255, 255, 0.25); color: white; }
        .tab-btn.active .badge-green { background: rgba(255, 255, 255, 0.25); color: white; }
        .tab-btn.active .badge-red { background: rgba(255, 255, 255, 0.25); color: white; }

        .search-filter-wrap { display: flex; gap: 12px; align-items: center; }
        .search-input-group { position: relative; }
        .search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-light); }
        .search-input-group .form-input { padding-left: 36px; width: 260px; height: 38px; border-radius: 8px; border: 1.5px solid var(--light-gray); outline: none; transition: all 0.2s; font-size: 13px; }
        .search-input-group .form-input:focus { border-color: var(--secondary-teal); box-shadow: 0 0 0 3px rgba(15, 139, 141, 0.15); }

        .tab-content { display: none; }
        .tab-content.active { display: block; }

        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 14px 12px; text-align: left; border-bottom: 1px solid var(--light-gray); font-size: 13.5px; }
        .table th { background: var(--neutral-bg); font-weight: 600; color: var(--primary-navy); }
        .table-row:hover { background: #f8fafc; }
        
        .status-badge { padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; }
        .status-pending { background: #FFF9E6; color: #D97706; }
        .status-verified { background: #F0FDF4; color: #15803D; }
        .status-rejected { background: #FFF1F2; color: #DC2626; }
        
        .type-badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .type-badge.birth { background: #E0F2FE; color: #0369A1; }
        .type-badge.death { background: #F1F5F9; color: #475569; }

        /* Delay Flags styling */
        .late-badge { font-size: 10px; padding: 2px 6px; border-radius: 4px; font-weight: 700; display: inline-block; margin-top: 4px; text-transform: uppercase; }
        .late-badge.delay-minor { background: #FFFBEB; color: #B45309; border: 1px solid #F59E0B; }
        .late-badge.delay-moderate { background: #FFEDD5; color: #EA580C; border: 1px solid #F97316; }
        .late-badge.delay-severe { background: #FEE2E2; color: #DC2626; border: 1px solid #EF4444; }

        .action-btn { padding: 6px 12px; margin: 2px; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; transition: all 0.15s; }
        .btn-view { background: #E2E8F0; color: var(--dark-slate); }
        .btn-view:hover { background: #CBD5E1; }
        .btn-approve { background: #DCFCE7; color: #166534; }
        .btn-approve:hover { background: #BBF7D0; }
        .btn-reject { background: #FEE2E2; color: #991B1B; }
        .btn-reject:hover { background: #FCA5A5; }

        /* Modal Styles */
        .modal-backdrop { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); z-index: 1000; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
        .modal-container { background: white; border-radius: 16px; max-width: 950px; width: 90%; max-height: 85vh; display: flex; flex-direction: column; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); overflow: hidden; animation: modalSlideUp 0.2s ease-out; }
        @keyframes modalSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .modal-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 24px; border-bottom: 1.5px solid var(--light-gray); background: var(--neutral-bg); }
        .modal-header h3 { margin: 0; font-size: 1.15rem; color: var(--primary-navy); display: flex; align-items: center; gap: 8px; }
        .close-modal-btn { background: none; border: none; font-size: 24px; cursor: pointer; color: var(--text-light); transition: color 0.15s; }
        .close-modal-btn:hover { color: var(--error-red); }
        .modal-body-split { display: grid; grid-template-columns: 1.2fr 0.8fr; }
        @media (max-width: 800px) {
            .modal-body-split { grid-template-columns: 1fr; }
        }
        .modal-pane-left { padding: 24px; overflow-y: auto; max-height: 60vh; border-right: 1.5px solid var(--light-gray); }
        .modal-pane-right { padding: 24px; display: flex; flex-direction: column; background: #F8FAFC; overflow-y: auto; max-height: 60vh; }
        .modal-pane-right h4 { margin: 0; font-size: 0.95rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--dark-slate); border-bottom: 1.5px solid var(--light-gray); padding-bottom: 8px; }
        .modal-actions-footer { margin-top: auto; display: flex; flex-direction: column; gap: 10px; padding-top: 20px; }
        .modal-actions-footer button { padding: 12px; font-weight: 600; border-radius: 8px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.2s; font-size: 13.5px; }
        .btn-modal-success { background: var(--success-green); color: white; }
        .btn-modal-success:hover { background: #166534; box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3); }
        .btn-modal-danger { background: var(--error-red); color: white; }
        .btn-modal-danger:hover { background: #991b1b; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); }

        /* Style inside the dynamic details table */
        #modalContent table { width: 100%; border-collapse: collapse; }
        #modalContent table td { padding: 12px; border: 1px solid #E2E8F0; font-size: 13.5px; color: var(--dark-slate); }
        #modalContent tr[style*="background: #f8f9fa;"] td, #modalContent tr[style*="background:#f8f9fa;"] td { background: #F1F5F9 !important; font-weight: 700 !important; color: var(--primary-navy) !important; padding: 12px 12px 8px !important; border-bottom: 2px solid #CBD5E1 !important; font-size: 12px !important; text-transform: uppercase !important; letter-spacing: 0.5px !important; }

        /* Floating action bar for batch actions */
        .batch-action-bar { position: fixed; bottom: -100px; left: 50%; transform: translateX(-50%); background: #1E293B; color: white; padding: 16px 32px; border-radius: 50px; display: flex; align-items: center; gap: 32px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3), 0 8px 10px -6px rgba(0, 0, 0, 0.3); transition: bottom 0.3s cubic-bezier(0.16, 1, 0.3, 1); z-index: 999; }
        .batch-action-bar.show { bottom: 24px; }
        .selected-count-text { font-size: 14.5px; font-weight: 600; display: flex; align-items: center; gap: 8px; }
        .batch-buttons { display: flex; gap: 12px; }
        .batch-btn-action { padding: 10px 20px; border: none; border-radius: 30px; font-size: 13.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s; }
        .batch-btn-action.batch-approve { background: var(--success-green); color: white; }
        .batch-btn-action.batch-approve:hover { background: #059669; }
        .batch-btn-action.batch-reject { background: var(--error-red); color: white; }
        .batch-btn-action.batch-reject:hover { background: #DC2626; }

        /* Toast Notification Styling */
        .toast-container { position: fixed; top: 24px; right: 24px; z-index: 10000; display: flex; flex-direction: column; gap: 10px; pointer-events: none; }
        .toast-msg { min-width: 320px; padding: 16px 20px; background: white; border-radius: 12px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); display: flex; align-items: center; gap: 12px; pointer-events: auto; animation: toastSlideIn 0.3s cubic-bezier(0.16, 1, 0.3, 1), toastFadeOut 0.3s ease-in 3.5s forwards; border-left: 5px solid transparent; }
        @keyframes toastSlideIn { from { opacity: 0; transform: translateY(-20px) scale(0.9); } to { opacity: 1; transform: translateY(0) scale(1); } }
        @keyframes toastFadeOut { from { opacity: 1; transform: translateY(0); } to { opacity: 0; transform: translateY(-20px) scale(0.9); } }
        .toast-msg.success { border-left-color: var(--success-green); }
        .toast-msg.error { border-left-color: var(--error-red); }
        .toast-msg.info { border-left-color: var(--primary-navy); }
        .toast-icon { font-size: 20px; }
        .toast-msg.success .toast-icon { color: var(--success-green); }
        .toast-msg.error .toast-icon { color: var(--error-red); }
        .toast-msg.info .toast-icon { color: var(--primary-navy); }
        .toast-text { font-size: 13.5px; font-weight: 600; color: var(--dark-slate); }
    </style>
</head>
<body>
    <?php renderAdminHeader('dashboard', $dbh); ?>

    <div class="admin-container">
        <!-- Welcome Section -->
        <div class="dashboard-welcome">
            <h1>Admin Dashboard</h1>
            <p>Welcome back! You are logged in as Administrator. Review, process, and issue birth and death certificates.</p>
        </div>

        <?php
        // Get statistics
        $sql_birth_total = "SELECT COUNT(*) as count FROM tbl_birth_applications";
        $birth_total = $dbh->query($sql_birth_total)->fetch(PDO::FETCH_OBJ)->count;

        $sql_death_total = "SELECT COUNT(*) as count FROM tbl_death_applications";
        $death_total = $dbh->query($sql_death_total)->fetch(PDO::FETCH_OBJ)->count;

        $sql_pending = "SELECT
            (SELECT COUNT(*) FROM tbl_birth_applications WHERE status='Pending') +
            (SELECT COUNT(*) FROM tbl_death_applications WHERE status='Pending') as count";
        $pending_total = $dbh->query($sql_pending)->fetch(PDO::FETCH_OBJ)->count;

        $sql_approved = "SELECT
            (SELECT COUNT(*) FROM tbl_birth_applications WHERE status IN ('Approved', 'Certificate Issued')) +
            (SELECT COUNT(*) FROM tbl_death_applications WHERE status IN ('Approved', 'Certificate Issued')) as count";
        $approved_total = $dbh->query($sql_approved)->fetch(PDO::FETCH_OBJ)->count;

        $sql_rejected = "SELECT
            (SELECT COUNT(*) FROM tbl_birth_applications WHERE status='Rejected') +
            (SELECT COUNT(*) FROM tbl_death_applications WHERE status='Rejected') as count";
        $rejected_total = $dbh->query($sql_rejected)->fetch(PDO::FETCH_OBJ)->count;

        // Compute avg processing time
        $avgQ = $dbh->query("SELECT AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)) as avg_h FROM tbl_birth_applications WHERE status IN ('Approved','Rejected')");
        $avgRow = $avgQ->fetch(PDO::FETCH_OBJ);
        $avgHours = ($avgRow && $avgRow->avg_h) ? round($avgRow->avg_h, 1) : 0;

        // Compute approval rate
        $approvalRate = ($approved_total + $rejected_total) > 0 ? round(($approved_total / ($approved_total + $rejected_total)) * 100, 1) : 0;
        ?>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card border-purple">
                <div class="stat-icon bg-purple">
                    <i class="fas fa-folder-open"></i>
                </div>
                <h3><?php echo ($birth_total + $death_total); ?></h3>
                <p>Total Applications</p>
            </div>
            
            <div class="stat-card border-teal">
                <div class="stat-icon bg-teal">
                    <i class="fas fa-baby"></i>
                </div>
                <h3><?php echo $birth_total; ?></h3>
                <p>Birth Applications</p>
            </div>
            
            <div class="stat-card border-navy">
                <div class="stat-icon bg-navy">
                    <i class="fas fa-monument"></i>
                </div>
                <h3><?php echo $death_total; ?></h3>
                <p>Death Applications</p>
            </div>
            
            <div class="stat-card border-orange">
                <div class="stat-icon bg-orange">
                    <i class="fas fa-clock"></i>
                    <?php if ($pending_total > 0): ?>
                        <span class="pulse-dot"></span>
                    <?php endif; ?>
                </div>
                <h3><?php echo $pending_total; ?></h3>
                <p>Pending Review</p>
            </div>
            
            <div class="stat-card border-green">
                <div class="stat-icon bg-green">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3><?php echo $approved_total; ?></h3>
                <p>Approved Certificates</p>
            </div>

            <div class="stat-card border-red">
                <div class="stat-icon bg-red">
                    <i class="fas fa-times-circle"></i>
                </div>
                <h3><?php echo $rejected_total; ?></h3>
                <p>Rejected Applications</p>
            </div>

            <div class="stat-card border-indigo">
                <div class="stat-icon bg-indigo">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <h3><?php echo $avgHours; ?>h</h3>
                <p>Avg Processing Time</p>
            </div>

            <div class="stat-card border-cyan">
                <div class="stat-icon bg-cyan">
                    <i class="fas fa-percentage"></i>
                </div>
                <h3><?php echo $approvalRate; ?>%</h3>
                <p>Approval Rate</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-container">
            <div class="chart-card">
                <h3><i class="fas fa-chart-line"></i> Monthly Application Trend</h3>
                <canvas id="monthlyTrendChart" height="200"></canvas>
            </div>
            <div class="chart-card">
                <h3><i class="fas fa-chart-pie"></i> Status Distribution</h3>
                <canvas id="statusDistChart" height="200"></canvas>
            </div>
        </div>
        <div class="chart-card" style="margin-bottom: 32px;">
            <h3><i class="fas fa-chart-bar"></i> Weekly Applications</h3>
            <canvas id="weeklyBarChart" height="100"></canvas>
        </div>

        <?php
        // Fetch application records for tabs with DATEDIFF calculation
        // 1. Pending Review
        $sql_pending_list = "SELECT b.application_id as ApplicationID, 'Birth' as Type, u.first_name as ApplicantName, b.child_name as SubjectName, b.created_at as Dateofapply, b.status as Status, DATEDIFF(b.created_at, b.date_of_birth) as DelayDays, b.registration_type as RegType
                             FROM tbl_birth_applications b
                             JOIN tbl_users_enhanced u ON b.user_id = u.id
                             WHERE b.status='Pending'
                             UNION ALL
                             SELECT d.application_id as ApplicationID, 'Death' as Type, u.first_name as ApplicantName, d.deceased_name as SubjectName, d.created_at as Dateofapply, d.status as Status, DATEDIFF(d.created_at, d.date_of_death) as DelayDays, 'Normal' as RegType
                             FROM tbl_death_applications d
                             JOIN tbl_users_enhanced u ON d.user_id = u.id
                             WHERE d.status='Pending'
                             ORDER BY Dateofapply DESC LIMIT 20";
        $query_pending_list = $dbh->prepare($sql_pending_list);
        $query_pending_list->execute();
        $pending_results = $query_pending_list->fetchAll(PDO::FETCH_OBJ);

        // 2. Approved / Issued
        $sql_approved_list = "SELECT b.application_id as ApplicationID, 'Birth' as Type, u.first_name as ApplicantName, b.child_name as SubjectName, b.created_at as Dateofapply, b.status as Status, DATEDIFF(b.created_at, b.date_of_birth) as DelayDays, b.registration_type as RegType
                              FROM tbl_birth_applications b
                              JOIN tbl_users_enhanced u ON b.user_id = u.id
                              WHERE b.status IN ('Approved', 'Certificate Issued')
                              UNION ALL
                              SELECT d.application_id as ApplicationID, 'Death' as Type, u.first_name as ApplicantName, d.deceased_name as SubjectName, d.created_at as Dateofapply, d.status as Status, DATEDIFF(d.created_at, d.date_of_death) as DelayDays, 'Normal' as RegType
                              FROM tbl_death_applications d
                              JOIN tbl_users_enhanced u ON d.user_id = u.id
                              WHERE d.status IN ('Approved', 'Certificate Issued')
                              ORDER BY Dateofapply DESC LIMIT 20";
        $query_approved_list = $dbh->prepare($sql_approved_list);
        $query_approved_list->execute();
        $approved_results = $query_approved_list->fetchAll(PDO::FETCH_OBJ);

        // 3. Rejected
        $sql_rejected_list = "SELECT b.application_id as ApplicationID, 'Birth' as Type, u.first_name as ApplicantName, b.child_name as SubjectName, b.created_at as Dateofapply, b.status as Status, DATEDIFF(b.created_at, b.date_of_birth) as DelayDays, b.registration_type as RegType
                              FROM tbl_birth_applications b
                              JOIN tbl_users_enhanced u ON b.user_id = u.id
                              WHERE b.status='Rejected'
                              UNION ALL
                              SELECT d.application_id as ApplicationID, 'Death' as Type, u.first_name as ApplicantName, d.deceased_name as SubjectName, d.created_at as Dateofapply, d.status as Status, DATEDIFF(d.created_at, d.date_of_death) as DelayDays, 'Normal' as RegType
                              FROM tbl_death_applications d
                              JOIN tbl_users_enhanced u ON d.user_id = u.id
                              WHERE d.status='Rejected'
                              ORDER BY Dateofapply DESC LIMIT 20";
        $query_rejected_list = $dbh->prepare($sql_rejected_list);
        $query_rejected_list->execute();
        $rejected_results = $query_rejected_list->fetchAll(PDO::FETCH_OBJ);
        ?>

        <!-- Recent Applications Table Section -->
        <div class="applications-table">
            <div class="table-header-row">
                <div class="tabs-list">
                    <button class="tab-btn active" onclick="switchTab('pending')">
                        <i class="fas fa-exclamation-circle"></i> Pending Review 
                        <span class="badge badge-orange" id="pendingCount"><?php echo count($pending_results); ?></span>
                    </button>
                    <button class="tab-btn" onclick="switchTab('approved')">
                        <i class="fas fa-check-circle"></i> Approved / Issued 
                        <span class="badge badge-green"><?php echo count($approved_results); ?></span>
                    </button>
                    <button class="tab-btn" onclick="switchTab('rejected')">
                        <i class="fas fa-times-circle"></i> Rejected 
                        <span class="badge badge-red"><?php echo count($rejected_results); ?></span>
                    </button>
                </div>
                
                <div class="search-filter-wrap">
                    <div class="search-input-group">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="dashboardSearch" onkeyup="filterDashboardTable()" placeholder="Search in this list..." class="form-input">
                    </div>
                </div>
            </div>

            <!-- Tab Content: Pending -->
            <div id="tab-pending" class="tab-content active">
                <div style="overflow-x: auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width: 40px; text-align: center;"><input type="checkbox" id="selectAllPending" onclick="toggleSelectAllPending(this)" style="cursor:pointer;"></th>
                                <th>Application ID</th>
                                <th>Type</th>
                                <th>Applicant Name</th>
                                <th>Child/Deceased Name</th>
                                <th>Date Applied</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($pending_results) > 0) {
                                foreach($pending_results as $row) {
                                    $status = $row->Status ?: 'Pending';
                                    $delayDays = (int)$row->DelayDays;
                                    $isLate = ($delayDays > 21 || $row->RegType == 'Late');
                            ?>
                            <tr class="table-row">
                                <td style="text-align: center;">
                                    <input type="checkbox" class="pending-select-chk" data-id="<?php echo $row->ApplicationID; ?>" data-type="<?php echo $row->Type; ?>" onclick="handleRowSelect()" style="cursor:pointer;">
                                </td>
                                <td>
                                    <strong><?php echo $row->ApplicationID; ?></strong>
                                    <?php 
                                    if ($isLate) {
                                        if ($delayDays <= 30) {
                                            echo '<br><span class="late-badge delay-minor"><i class="fas fa-hourglass-half"></i> Late (Delayed)</span>';
                                        } else if ($delayDays <= 365) {
                                            echo '<br><span class="late-badge delay-moderate"><i class="fas fa-file-invoice"></i> Late (Affidavit Req.)</span>';
                                        } else {
                                            echo '<br><span class="late-badge delay-severe"><i class="fas fa-balance-scale"></i> Late (Magistrate Order)</span>';
                                        }
                                    }
                                    ?>
                                </td>
                                <td><span class="type-badge <?php echo strtolower($row->Type); ?>"><?php echo $row->Type; ?></span></td>
                                <td><?php echo htmlspecialchars($row->ApplicantName); ?></td>
                                <td><?php echo htmlspecialchars($row->SubjectName); ?></td>
                                <td><?php echo date('d-m-Y', strtotime($row->Dateofapply)); ?></td>
                                <td><span class="status-badge status-pending"><?php echo $status; ?></span></td>
                                <td>
                                    <button class="action-btn btn-view" onclick="viewApplication('<?php echo $row->ApplicationID; ?>', '<?php echo $row->Type; ?>')">
                                        <i class="fas fa-eye"></i> Review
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
                                <td colspan="8" style="text-align: center; padding: 32px; color: var(--text-light);">No pending applications found.</td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Content: Approved -->
            <div id="tab-approved" class="tab-content">
                <div style="overflow-x: auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Application ID</th>
                                <th>Type</th>
                                <th>Applicant Name</th>
                                <th>Child/Deceased Name</th>
                                <th>Date Applied</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($approved_results) > 0) {
                                foreach($approved_results as $row) {
                                    $status = $row->Status;
                                    $delayDays = (int)$row->DelayDays;
                                    $isLate = ($delayDays > 21 || $row->RegType == 'Late');
                            ?>
                            <tr class="table-row">
                                <td>
                                    <strong><?php echo $row->ApplicationID; ?></strong>
                                    <?php 
                                    if ($isLate) {
                                        if ($delayDays <= 30) {
                                            echo '<br><span class="late-badge delay-minor"><i class="fas fa-hourglass-half"></i> Late</span>';
                                        } else if ($delayDays <= 365) {
                                            echo '<br><span class="late-badge delay-moderate"><i class="fas fa-file-invoice"></i> Late</span>';
                                        } else {
                                            echo '<br><span class="late-badge delay-severe"><i class="fas fa-balance-scale"></i> Late</span>';
                                        }
                                    }
                                    ?>
                                </td>
                                <td><span class="type-badge <?php echo strtolower($row->Type); ?>"><?php echo $row->Type; ?></span></td>
                                <td><?php echo htmlspecialchars($row->ApplicantName); ?></td>
                                <td><?php echo htmlspecialchars($row->SubjectName); ?></td>
                                <td><?php echo date('d-m-Y', strtotime($row->Dateofapply)); ?></td>
                                <td><span class="status-badge status-verified"><?php echo $status; ?></span></td>
                                <td>
                                    <button class="action-btn btn-view" onclick="viewApplication('<?php echo $row->ApplicationID; ?>', '<?php echo $row->Type; ?>')">
                                        <i class="fas fa-eye"></i> View Details
                                    </button>
                                </td>
                            </tr>
                            <?php } } else { ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 32px; color: var(--text-light);">No approved applications found.</td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Content: Rejected -->
            <div id="tab-rejected" class="tab-content">
                <div style="overflow-x: auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Application ID</th>
                                <th>Type</th>
                                <th>Applicant Name</th>
                                <th>Child/Deceased Name</th>
                                <th>Date Applied</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($rejected_results) > 0) {
                                foreach($rejected_results as $row) {
                                    $status = $row->Status;
                                    $delayDays = (int)$row->DelayDays;
                                    $isLate = ($delayDays > 21 || $row->RegType == 'Late');
                            ?>
                            <tr class="table-row">
                                <td>
                                    <strong><?php echo $row->ApplicationID; ?></strong>
                                    <?php 
                                    if ($isLate) {
                                        if ($delayDays <= 30) {
                                            echo '<br><span class="late-badge delay-minor"><i class="fas fa-hourglass-half"></i> Late</span>';
                                        } else if ($delayDays <= 365) {
                                            echo '<br><span class="late-badge delay-moderate"><i class="fas fa-file-invoice"></i> Late</span>';
                                        } else {
                                            echo '<br><span class="late-badge delay-severe"><i class="fas fa-balance-scale"></i> Late</span>';
                                        }
                                    }
                                    ?>
                                </td>
                                <td><span class="type-badge <?php echo strtolower($row->Type); ?>"><?php echo $row->Type; ?></span></td>
                                <td><?php echo htmlspecialchars($row->ApplicantName); ?></td>
                                <td><?php echo htmlspecialchars($row->SubjectName); ?></td>
                                <td><?php echo date('d-m-Y', strtotime($row->Dateofapply)); ?></td>
                                <td><span class="status-badge status-rejected"><?php echo $status; ?></span></td>
                                <td>
                                    <button class="action-btn btn-view" onclick="viewApplication('<?php echo $row->ApplicationID; ?>', '<?php echo $row->Type; ?>')">
                                        <i class="fas fa-eye"></i> View Remarks
                                    </button>
                                </td>
                            </tr>
                            <?php } } else { ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 32px; color: var(--text-light);">No rejected applications found.</td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Floating Batch Actions Bar -->
    <div class="batch-action-bar" id="batchActionBar">
        <span class="selected-count-text">
            <i class="fas fa-check-square"></i> <span id="selectedCountText">0 applications selected</span>
        </span>
        <div class="batch-buttons">
            <button class="batch-btn-action batch-approve" onclick="openBatchModal('Approved')">
                <i class="fas fa-check"></i> Batch Approve
            </button>
            <button class="batch-btn-action batch-reject" onclick="openBatchModal('Rejected')">
                <i class="fas fa-times"></i> Batch Reject
            </button>
        </div>
    </div>

    <!-- Modal for Application Review (Sleek Two-Column Layout) -->
    <div id="reviewModal" class="modal-backdrop" style="display: none;">
        <div class="modal-container">
            <div class="modal-header">
                <h3><i class="fas fa-file-signature"></i> Application Verification & Review</h3>
                <button class="close-modal-btn" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body-split">
                <!-- Left Pane: Application details (dynamically fetched) -->
                <div class="modal-pane-left" id="modalContent"></div>
                
                <!-- Right Pane: Remarks, Checklist & Actions -->
                <div class="modal-pane-right">
                    <h4>Review Process</h4>
                    <div style="margin-top: 20px; display: flex; flex-direction: column; gap: 16px; flex-grow: 1;">
                        <!-- Compliance Checklist Div -->
                        <div id="complianceChecklistContainer" style="background: #FFFBEB; border: 1.5px solid #F59E0B; border-radius: 8px; padding: 16px; display: none;"></div>
                        
                        <div class="form-group">
                            <label class="form-label" style="font-weight: 600; margin-bottom: 6px; display: block; color: var(--dark-slate);">Verification Remarks</label>
                            <textarea id="remarks" placeholder="Enter review notes, verification findings, or reasons for rejection..." class="form-input" rows="5" style="resize: vertical; width: 100%; border: 1.5px solid var(--light-gray); border-radius: 8px; padding: 10px; font-size: 13.5px; box-sizing: border-box;"></textarea>
                        </div>
                    </div>
                    <div class="modal-actions-footer" id="modalActionsFooter">
                        <button onclick="submitReview('Approved')" class="btn-modal-success"><i class="fas fa-check"></i> Approve & Issue Certificate</button>
                        <button onclick="submitReview('Rejected')" class="btn-modal-danger"><i class="fas fa-times"></i> Reject Application</button>
                    </div>
                    <div style="margin-top: 20px; font-size: 12px; color: var(--text-light); line-height: 1.4;">
                        <i class="fas fa-info-circle"></i> Approving will automatically generate a certificate number, log the audit trail, and dispatch an email notification to the applicant.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Batch Process Action Modal -->
    <div id="batchProcessModal" class="modal-backdrop" style="display: none;">
        <div class="modal-container" style="max-width: 550px;">
            <div class="modal-header">
                <h3 id="batchModalTitle">Batch Action</h3>
                <button class="close-modal-btn" onclick="closeBatchModal()">&times;</button>
            </div>
            <div class="modal-body" style="padding: 24px;">
                <p id="batchModalDescription" style="font-size: 14px; margin-bottom: 16px; color: var(--dark-slate); line-height: 1.4;"></p>
                
                <div id="batchSelectedList" style="max-height: 120px; overflow-y: auto; background: #F1F5F9; border-radius: 8px; padding: 12px; margin-bottom: 20px; font-family: monospace; font-size: 12px; display: flex; flex-wrap: wrap; gap: 6px; border: 1px solid var(--light-gray);"></div>
                
                <div class="form-group">
                    <label class="form-label" id="batchRemarksLabel" style="font-weight: 600; display: block; margin-bottom: 6px; color: var(--dark-slate);">Batch Remarks</label>
                    <textarea id="batchRemarks" placeholder="Enter remarks..." class="form-input" rows="4" style="resize: vertical; width: 100%; border: 1.5px solid var(--light-gray); border-radius: 8px; padding: 10px; font-size: 13.5px; box-sizing: border-box;"></textarea>
                </div>
                <div class="modal-actions-footer" style="padding-top: 20px; display: flex; flex-direction: row; justify-content: flex-end; gap: 10px; margin-top: 0;">
                    <button onclick="closeBatchModal()" class="action-btn btn-view" style="padding: 10px 18px; border-radius: 8px; font-size:13.5px; margin:0;">Cancel</button>
                    <button id="batchConfirmBtn" onclick="submitBatchAction()" style="padding: 10px 18px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer; color: white; display: inline-flex; align-items: center; gap: 6px; font-size:13.5px;"></button>
                </div>
            </div>
        </div>
    </div>

    <?php renderAdminFooter(); ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script src="js/charts/Chart.js"></script>
    <script>
        // Fetch and load Chart.js data
        fetch('api/dashboard-stats.php')
            .then(function(r) { return r.json(); })
            .then(function(data) {
                // Monthly trend line chart
                new Chart(document.getElementById('monthlyTrendChart').getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: data.monthly.labels,
                        datasets: [
                            { label: 'Birth Applications', data: data.monthly.birth, borderColor: '#0F8B8D', backgroundColor: 'rgba(15,139,141,0.06)', fill: true, borderWidth: 2, pointRadius: 3 },
                            { label: 'Death Applications', data: data.monthly.death, borderColor: '#0B3D91', backgroundColor: 'rgba(11,61,145,0.06)', fill: true, borderWidth: 2, pointRadius: 3 }
                        ]
                    },
                    options: { responsive: true, legend: { position: 'top' }, scales: { yAxes: [{ ticks: { beginAtZero: true } }] } }
                });

                // Status doughnut chart
                new Chart(document.getElementById('statusDistChart').getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: data.status.labels,
                        datasets: [{ data: data.status.data, backgroundColor: ['#F59E0B', '#3B82F6', '#10B981', '#EF4444', '#7C3AED'] }]
                    },
                    options: { responsive: true, legend: { position: 'bottom' } }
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
        // Toast Notification System
        function showToast(message, type = 'success') {
            let container = document.getElementById('toastContainer');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toastContainer';
                container.className = 'toast-container';
                document.body.appendChild(container);
            }
            
            const toast = document.createElement('div');
            toast.className = `toast-msg ${type}`;
            
            let icon = 'fa-check-circle';
            if (type === 'error') icon = 'fa-times-circle';
            else if (type === 'info') icon = 'fa-info-circle';
            
            toast.innerHTML = `
                <i class="fas ${icon} toast-icon"></i>
                <div class="toast-text">${message}</div>
            `;
            
            container.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
                if (container.children.length === 0) {
                    container.remove();
                }
            }, 3800);
        }

        // Client-side Tabs, Checkbox selection, and Filter logic
        function switchTab(tabId) {
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
            
            // Activate button
            const clickedBtn = document.querySelector(`[onclick="switchTab('${tabId}')"]`);
            if (clickedBtn) clickedBtn.classList.add('active');
            
            // Activate content
            const content = document.getElementById(`tab-${tabId}`);
            if (content) content.classList.add('active');
            
            // Reset select checks and floating bar
            const masterChk = document.getElementById('selectAllPending');
            if (masterChk) masterChk.checked = false;
            
            document.querySelectorAll('.pending-select-chk').forEach(chk => {
                chk.checked = false;
            });
            handleRowSelect();
            
            // Reset search input
            document.getElementById('dashboardSearch').value = '';
            filterDashboardTable();
        }

        function filterDashboardTable() {
            const query = document.getElementById('dashboardSearch').value.toLowerCase();
            const activeContent = document.querySelector('.tab-content.active');
            if (!activeContent) return;
            
            const rows = activeContent.querySelectorAll('.table-row');
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                if (text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        // Selection & Batch Action Logic
        function toggleSelectAllPending(master) {
            const visibleChks = Array.from(document.querySelectorAll('#tab-pending .table-row')).filter(row => row.style.display !== 'none');
            visibleChks.forEach(row => {
                const chk = row.querySelector('.pending-select-chk');
                if (chk) chk.checked = master.checked;
            });
            handleRowSelect();
        }

        function handleRowSelect() {
            const chks = document.querySelectorAll('.pending-select-chk:checked');
            const totalChks = Array.from(document.querySelectorAll('#tab-pending .table-row')).filter(row => row.style.display !== 'none').length;
            const masterChk = document.getElementById('selectAllPending');
            
            // Sync master checkbox
            if (masterChk) {
                masterChk.checked = (chks.length === totalChks && totalChks > 0);
            }
            
            // Show/hide batch action bar
            const bar = document.getElementById('batchActionBar');
            const countText = document.getElementById('selectedCountText');
            
            if (chks.length > 0) {
                countText.textContent = chks.length + (chks.length === 1 ? ' application selected' : ' applications selected');
                bar.classList.add('show');
            } else {
                bar.classList.remove('show');
            }
        }
    </script>
    
    <script>
        // Single Review Modal Logic with Compliance Verification
        let currentAppId = '';
        let currentAppType = '';
        let isComplianceRequired = false;
        
        function viewApplication(appId, type) {
            currentAppId = appId;
            currentAppType = type;
            document.getElementById('remarks').value = '';
            
            // Fetch application details via AJAX
            fetch('get-application-details.php?id=' + appId + '&type=' + type)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('modalContent').innerHTML = data.html;
                    document.getElementById('reviewModal').style.display = 'flex';
                    
                    // Set up compliance checklist
                    setupComplianceChecklist(data.delay_days, data.registration_type);

                    // Show processed message or verification controls
                    const footer = document.getElementById('modalActionsFooter');
                    if (data.status === 'Approved' || data.status === 'Certificate Issued' || data.status === 'Rejected') {
                        footer.innerHTML = `
                            <div style="padding: 14px; background: #F1F5F9; border-radius: 8px; border-left: 4px solid #64748B; color: #475569; font-weight: 600; font-size:13px; text-align:center; width:100%; box-sizing:border-box;">
                                <i class="fas fa-info-circle"></i> Application already processed (Status: ${data.status})
                            </div>
                        `;
                    } else {
                        footer.innerHTML = `
                            <button onclick="submitReview('Approved')" class="btn-modal-success"><i class="fas fa-check"></i> Approve & Issue Certificate</button>
                            <button onclick="submitReview('Rejected')" class="btn-modal-danger"><i class="fas fa-times"></i> Reject Application</button>
                        `;
                    }
                });
        }

        function setupComplianceChecklist(delayDays, regType) {
            const container = document.getElementById('complianceChecklistContainer');
            container.innerHTML = '';
            
            const approveBtn = document.querySelector('.btn-modal-success');
            
            if (delayDays > 21 || regType === 'Late') {
                isComplianceRequired = true;
                container.style.display = 'block';
                if (approveBtn) {
                    approveBtn.disabled = true;
                    approveBtn.style.opacity = '0.5';
                    approveBtn.style.cursor = 'not-allowed';
                }
                
                let checklistHtml = '';
                let headerTitle = '';
                let items = [];
                
                if (delayDays <= 30) {
                    headerTitle = 'Delayed Filing Checklist (22 - 30 Days)';
                    items = [
                        { id: 'fee_verified', label: 'Late filing fee payment verified' },
                        { id: 'reason_verified', label: 'Delayed filing explanation verified' }
                    ];
                } else if (delayDays <= 365) {
                    headerTitle = 'Late Filing Checklist (31 - 365 Days)';
                    items = [
                        { id: 'fee_verified', label: 'Late filing fee payment verified' },
                        { id: 'affidavit_verified', label: 'Notarized Affidavit verified (Notary/Magistrate stamp)' }
                    ];
                } else {
                    headerTitle = 'Late Filing Checklist (> 1 Year)';
                    items = [
                        { id: 'fee_verified', label: 'Late filing fee payment verified' },
                        { id: 'magistrate_verified', label: 'Executive Magistrate Order verified' }
                    ];
                }
                
                checklistHtml = `<h5 style="margin:0 0 10px; color:#B45309; font-size:13px; font-weight:700;"><i class="fas fa-balance-scale"></i> ${headerTitle}</h5>`;
                checklistHtml += `<p style="font-size:12px; margin:0 0 12px; color:#78350F; line-height:1.4;">All compliance checks must be verified before approval.</p>`;
                checklistHtml += `<div style="display:flex; flex-direction:column; gap:8px;">`;
                
                items.forEach(item => {
                    checklistHtml += `
                        <label style="display:flex; align-items:center; gap:8px; font-size:12.5px; color:#78350F; cursor:pointer;">
                            <input type="checkbox" class="compliance-chk" onchange="validateComplianceChecklist()" style="cursor:pointer;">
                            ${item.label}
                        </label>
                    `;
                });
                
                if (delayDays > 365) {
                    checklistHtml += `
                        <div style="margin-top:8px;">
                            <label style="font-size:11.5px; font-weight:700; color:#78350F; display:block; margin-bottom:4px;">Magistrate Order Number</label>
                            <input type="text" id="magistrateOrderNum" onkeyup="validateComplianceChecklist()" placeholder="e.g. MAG/123/2026" style="width:100%; padding:6px 10px; border:1.5px solid #F59E0B; border-radius:6px; font-size:12px; outline:none; box-sizing:border-box;">
                        </div>
                    `;
                }
                
                checklistHtml += `</div>`;
                container.innerHTML = checklistHtml;
            } else {
                isComplianceRequired = false;
                container.style.display = 'none';
                if (approveBtn) {
                    approveBtn.disabled = false;
                    approveBtn.style.opacity = '1';
                    approveBtn.style.cursor = 'pointer';
                }
            }
        }

        function validateComplianceChecklist() {
            if (!isComplianceRequired) return;
            
            const chks = document.querySelectorAll('.compliance-chk');
            let allChecked = true;
            chks.forEach(chk => {
                if (!chk.checked) allChecked = false;
            });
            
            // If Magistrate order is required, verify order number is entered
            const orderInput = document.getElementById('magistrateOrderNum');
            if (orderInput && orderInput.value.trim() === '') {
                allChecked = false;
            }
            
            const approveBtn = document.querySelector('.btn-modal-success');
            if (approveBtn) {
                if (allChecked) {
                    approveBtn.disabled = false;
                    approveBtn.style.opacity = '1';
                    approveBtn.style.cursor = 'pointer';
                } else {
                    approveBtn.disabled = true;
                    approveBtn.style.opacity = '0.5';
                    approveBtn.style.cursor = 'not-allowed';
                }
            }
        }
        
        function updateStatus(appId, type, status) {
            if (status === 'Approved') {
                // If approving from the main list, verify first if late check is needed
                fetch('get-application-details.php?id=' + appId + '&type=' + type)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'Rejected') {
                            showToast('This application is currently Rejected. Please click "Review" to view it. It cannot be approved until resubmitted.', 'error');
                        } else if (data.delay_days > 21 || data.registration_type === 'Late') {
                            showToast('This application requires Late Registration compliance verification. Click "Review" to verify checklist before approving.', 'error');
                        } else {
                            proceedWithSingleStatusUpdate(appId, type, status);
                        }
                    });
            } else {
                proceedWithSingleStatusUpdate(appId, type, status);
            }
        }

        function proceedWithSingleStatusUpdate(appId, type, status) {
            if(confirm('Are you sure you want to ' + status.toLowerCase() + ' this application?')) {
                const remarks = prompt('Enter remarks (optional):');
                
                const body = new URLSearchParams({
                    id: appId,
                    type: type,
                    status: status,
                    remarks: remarks || ''
                });

                fetch('update-application-status.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: body.toString()
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        showToast('Application updated successfully');
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        showToast(data.message, 'error');
                    }
                });
            }
        }
        
        function submitReview(status) {
            const remarks = document.getElementById('remarks').value;
            
            // Disable buttons immediately to prevent double submissions
            const approveBtn = document.querySelector('.btn-modal-success');
            const rejectBtn = document.querySelector('.btn-modal-danger');
            
            if (approveBtn) {
                approveBtn.disabled = true;
                approveBtn.style.opacity = '0.6';
                if (status === 'Approved') approveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            }
            if (rejectBtn) {
                rejectBtn.disabled = true;
                rejectBtn.style.opacity = '0.6';
                if (status === 'Rejected') rejectBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            }

            // Add Magistrate order number to remarks if present
            let finalRemarks = remarks;
            const orderInput = document.getElementById('magistrateOrderNum');
            if (status === 'Approved' && orderInput && orderInput.value.trim() !== '') {
                finalRemarks = (remarks ? remarks + "\n" : '') + "Magistrate Order Ref: " + orderInput.value.trim();
            }

            const body = new URLSearchParams({
                id: currentAppId,
                type: currentAppType,
                status: status,
                remarks: finalRemarks
            });

            fetch('update-application-status.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: body.toString()
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    showToast('Application status updated successfully');
                    setTimeout(() => {
                        closeModal();
                        location.reload();
                    }, 1000);
                } else {
                    showToast(data.message, 'error');
                    // Re-enable buttons if failed
                    if (approveBtn) {
                        approveBtn.disabled = false;
                        approveBtn.style.opacity = '1';
                        approveBtn.innerHTML = '<i class="fas fa-check"></i> Approve & Issue Certificate';
                    }
                    if (rejectBtn) {
                        rejectBtn.disabled = false;
                        rejectBtn.style.opacity = '1';
                        rejectBtn.innerHTML = '<i class="fas fa-times"></i> Reject Application';
                    }
                }
            })
            .catch(err => {
                showToast('Connection error. Failed to save details.', 'error');
                if (approveBtn) {
                    approveBtn.disabled = false;
                    approveBtn.style.opacity = '1';
                }
            });
        }
        
        function closeModal() {
            document.getElementById('reviewModal').style.display = 'none';
        }
    </script>

    <script>
        // Batch Processing Modal and API triggers
        let batchStatus = '';
        let batchSelectedApps = [];
        
        function openBatchModal(status) {
            batchStatus = status;
            batchSelectedApps = [];
            
            const checkedChks = document.querySelectorAll('.pending-select-chk:checked');
            const listContainer = document.getElementById('batchSelectedList');
            listContainer.innerHTML = '';
            
            let hasLateApps = false;
            
            checkedChks.forEach(chk => {
                const appId = chk.getAttribute('data-id');
                const type = chk.getAttribute('data-type');
                
                // Check if any checked app contains a Late Registration badge in its row
                const row = chk.closest('tr');
                if (row && row.querySelector('.late-badge')) {
                    hasLateApps = true;
                }

                batchSelectedApps.push({ id: appId, type: type });
                
                const span = document.createElement('span');
                span.style.cssText = 'background: #E2E8F0; padding: 4px 8px; border-radius: 4px; display: inline-block; font-weight: bold; color: #1E293B; font-size:11px;';
                span.textContent = appId + ' (' + type + ')';
                listContainer.appendChild(span);
            });

            if (status === 'Approved' && hasLateApps) {
                showToast('Selection includes Late Registrations. Late filings require individual checklist verification.', 'error');
                return;
            }
            
            const title = document.getElementById('batchModalTitle');
            const desc = document.getElementById('batchModalDescription');
            const confirmBtn = document.getElementById('batchConfirmBtn');
            const remarksLabel = document.getElementById('batchRemarksLabel');
            
            document.getElementById('batchRemarks').value = '';
            
            if (status === 'Approved') {
                title.innerHTML = '<i class="fas fa-check-circle" style="color:var(--success-green)"></i> Batch Approve Applications';
                desc.textContent = 'You are about to approve the following applications in bulk. This will automatically generate certificates and notify the applicants:';
                confirmBtn.textContent = 'Approve All';
                confirmBtn.className = 'btn-modal-success';
                remarksLabel.textContent = 'Approval Remarks (optional)';
            } else {
                title.innerHTML = '<i class="fas fa-times-circle" style="color:var(--error-red)"></i> Batch Reject Applications';
                desc.textContent = 'You are about to reject the following applications in bulk. Please provide rejection remarks for citizens:';
                confirmBtn.textContent = 'Reject All';
                confirmBtn.className = 'btn-modal-danger';
                remarksLabel.textContent = 'Rejection Remarks (required)';
            }
            
            document.getElementById('batchProcessModal').style.display = 'flex';
        }
        
        function closeBatchModal() {
            document.getElementById('batchProcessModal').style.display = 'none';
        }
        
        function submitBatchAction() {
            const remarks = document.getElementById('batchRemarks').value;
            
            if (batchStatus === 'Rejected' && remarks.trim() === '') {
                showToast('Please provide rejection remarks.', 'error');
                document.getElementById('batchRemarks').focus();
                return;
            }
            
            if (confirm('Are you sure you want to perform this batch action on ' + batchSelectedApps.length + ' applications?')) {
                const confirmBtn = document.getElementById('batchConfirmBtn');
                if (confirmBtn) {
                    confirmBtn.disabled = true;
                    confirmBtn.style.opacity = '0.6';
                    confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                }

                fetch('api/batch-process.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        applications: batchSelectedApps,
                        status: batchStatus,
                        remarks: remarks
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message);
                        setTimeout(() => {
                            closeBatchModal();
                            location.reload();
                        }, 1200);
                    } else {
                        showToast('Error: ' + data.message, 'error');
                        if (confirmBtn) {
                            confirmBtn.disabled = false;
                            confirmBtn.style.opacity = '1';
                            confirmBtn.innerHTML = batchStatus === 'Approved' ? 'Approve All' : 'Reject All';
                        }
                    }
                })
                .catch(err => {
                    showToast('Connection error. Failed to save details.', 'error');
                    if (confirmBtn) {
                        confirmBtn.disabled = false;
                        confirmBtn.style.opacity = '1';
                    }
                });
            }
        }
    </script>
</body>
</html>
<?php } ?>
