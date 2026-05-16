<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('../includes/gov-ui-components.php');
if (!isset($_SESSION['OBCMSuid']) || empty($_SESSION['OBCMSuid'])) {
  header('location:logout.php');
} else {
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citizen Dashboard - Official Birth & Death Certificate Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .dashboard-container { max-width: 1200px; margin: 0 auto; padding: 24px; }
        .dashboard-header { background: white; padding: 32px; border-radius: 12px; margin-bottom: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-bottom: 32px; }
        .stat-card { background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .stat-icon { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }
        .services-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; }
        .service-card { background: white; padding: 32px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .service-icon { width: 80px; height: 80px; background: var(--secondary-teal); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; }
        .service-icon i { font-size: 32px; color: white; }
    </style>
</head>
<body>
    <?php renderTricolorStripe(); ?>
    <?php renderAccessibilityToolbar('../js/accessibility.js'); ?>
    <!-- Header -->
    <header class="gov-header">
        <div class="container">
            <div class="header-top">
                <div class="gov-logo">
                    <img src="../img/gov_emblem.png" alt="Government Emblem" class="emblem">
                    <div class="logo-text">
                        <h1>Government of India</h1>
                        <p>Ministry of Home Affairs</p>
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
                    <li><a href="birth-application.php">Apply Birth Certificate</a></li>
                    <li><a href="death-application.php">Apply Death Certificate</a></li>
                    <li><a href="track-application.php">Track Applications</a></li>
                    <li><a href="certificates.php">My Certificates</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="dashboard-container">
        <?php if(isset($_SESSION['success_message'])) { ?>
        <div style="background: var(--success-green); color: white; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
        </div>
        <?php } ?>
        <?php if(isset($_SESSION['error_message'])) { ?>
        <div style="background: var(--error-red); color: white; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
        <?php } ?>
        <!-- Welcome Section -->
        <div class="dashboard-header">
            <h1>Welcome to Your Dashboard</h1>
            <p>Manage your birth and death certificate applications from this secure portal</p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <?php
            $uid = $_SESSION['OBCMSuid'];
            
            // Birth applications count
            $sql1 = "SELECT COUNT(*) as count FROM tbl_birth_applications WHERE user_id=:uid";
            $query1 = $dbh->prepare($sql1);
            $query1->bindParam(':uid', $uid, PDO::PARAM_STR);
            $query1->execute();
            $birth_count = $query1->fetch(PDO::FETCH_OBJ)->count;

            // Death applications count
            $sql2 = "SELECT COUNT(*) as count FROM tbl_death_applications WHERE user_id=:uid";
            $query2 = $dbh->prepare($sql2);
            $query2->bindParam(':uid', $uid, PDO::PARAM_STR);
            $query2->execute();
            $death_count = $query2->fetch(PDO::FETCH_OBJ)->count;

            // Approved applications
            $sql3 = "SELECT COUNT(*) as count FROM tbl_birth_applications WHERE user_id=:uid AND status='Approved'";
            $query3 = $dbh->prepare($sql3);
            $query3->bindParam(':uid', $uid, PDO::PARAM_STR);
            $query3->execute();
            $approved_count = $query3->fetch(PDO::FETCH_OBJ)->count;
            ?>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--secondary-teal);">
                    <i class="fas fa-baby" style="color: white; font-size: 24px;"></i>
                </div>
                <h3><?php echo $birth_count; ?></h3>
                <p>Birth Applications</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--primary-navy);">
                    <i class="fas fa-cross" style="color: white; font-size: 24px;"></i>
                </div>
                <h3><?php echo $death_count; ?></h3>
                <p>Death Applications</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--success-green);">
                    <i class="fas fa-check-circle" style="color: white; font-size: 24px;"></i>
                </div>
                <h3><?php echo $approved_count; ?></h3>
                <p>Approved Certificates</p>
            </div>
        </div>

        <!-- My Applications Progress -->
        <div style="background: white; padding: 32px; border-radius: 12px; margin-bottom: 32px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h2 style="margin-bottom: 24px;">My Applications Progress</h2>
            <?php
            $sql_progress = "SELECT application_id as ApplicationID, 'Birth' as Type, status as Status FROM tbl_birth_applications WHERE user_id=:uid1
                    UNION ALL
                    SELECT application_id as ApplicationID, 'Death' as Type, status as Status FROM tbl_death_applications WHERE user_id=:uid2
                    ORDER BY ApplicationID DESC LIMIT 10";
            $query_progress = $dbh->prepare($sql_progress);
            $query_progress->bindParam(':uid1', $uid, PDO::PARAM_STR);
            $query_progress->bindParam(':uid2', $uid, PDO::PARAM_STR);
            $query_progress->execute();
            $progress_results = $query_progress->fetchAll(PDO::FETCH_OBJ);

            if(count($progress_results) > 0) {
                foreach($progress_results as $app) {
            ?>
            <div style="margin-bottom: 24px; padding: 16px; border: 1px solid var(--light-gray); border-radius: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <strong><?php echo $app->ApplicationID; ?></strong>
                    <span style="background: var(--secondary-teal); color: white; padding: 2px 10px; border-radius: 12px; font-size: 12px;"><?php echo $app->Type; ?></span>
                </div>
                <?php renderProgressStepper($app->Status); ?>
            </div>
            <?php } } else { ?>
            <p style="text-align: center; color: var(--dark-slate);">No applications yet. Start by applying for a certificate.</p>
            <?php } ?>
        </div>

        <!-- Quick Actions -->
        <h2 style="margin-bottom: 24px;">Quick Actions</h2>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-baby"></i>
                </div>
                <h3>Apply for Birth Certificate</h3>
                <p>Register a new birth and apply for official birth certificate</p>
                <a href="birth-application.php" class="btn btn-primary">Apply Now</a>
            </div>
            
            <div class="service-card">
                <div class="service-icon" style="background: var(--primary-navy);">
                    <i class="fas fa-cross"></i>
                </div>
                <h3>Apply for Death Certificate</h3>
                <p>Register a death and apply for official death certificate</p>
                <a href="death-application.php" class="btn btn-primary">Apply Now</a>
            </div>
            
            <div class="service-card">
                <div class="service-icon" style="background: var(--accent-gold);">
                    <i class="fas fa-search"></i>
                </div>
                <h3>Track Applications</h3>
                <p>Check the status of your submitted applications</p>
                <a href="track-application.php" class="btn btn-primary">Track Now</a>
            </div>
        </div>

        <!-- Recent Applications -->
        <div style="background: white; padding: 32px; border-radius: 12px; margin-top: 32px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3>Recent Applications</h3>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; margin-top: 16px;">
                    <thead>
                        <tr style="background: var(--neutral-bg);">
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid var(--light-gray);">Application ID</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid var(--light-gray);">Type</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid var(--light-gray);">Date</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid var(--light-gray);">Status</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid var(--light-gray);">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT application_id as ApplicationID, 'Birth' as Type, created_at as Dateofapply, status as Status FROM tbl_birth_applications WHERE user_id=:uid1
                                UNION ALL
                                SELECT application_id as ApplicationID, 'Death' as Type, created_at as Dateofapply, status as Status FROM tbl_death_applications WHERE user_id=:uid2
                                ORDER BY Dateofapply DESC LIMIT 5";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':uid1', $uid, PDO::PARAM_STR);
                        $query->bindParam(':uid2', $uid, PDO::PARAM_STR);
                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                        
                        if(count($results) > 0) {
                            foreach($results as $row) {
                                $status_color = $row->Status == 'Approved' ? 'var(--success-green)' :
                                              ($row->Status == 'Rejected' ? 'var(--error-red)' : 'var(--warning-yellow)');
                        ?>
                        <tr>
                            <td style="padding: 12px; border-bottom: 1px solid var(--light-gray);"><?php echo $row->ApplicationID; ?></td>
                            <td style="padding: 12px; border-bottom: 1px solid var(--light-gray);"><?php echo $row->Type; ?></td>
                            <td style="padding: 12px; border-bottom: 1px solid var(--light-gray);"><?php echo date('d-m-Y', strtotime($row->Dateofapply)); ?></td>
                            <td style="padding: 12px; border-bottom: 1px solid var(--light-gray);">
                                <span style="color: <?php echo $status_color; ?>; font-weight: 500;"><?php echo $row->Status ?: 'Pending'; ?></span>
                            </td>
                            <td style="padding: 12px; border-bottom: 1px solid var(--light-gray);">
                                <a href="track-application.php?appid=<?php echo $row->ApplicationID; ?>" class="btn btn-outline" style="padding: 6px 12px; font-size: 12px;">Track</a>
                            </td>
                        </tr>
                        <?php } } else { ?>
                        <tr>
                            <td colspan="5" style="padding: 24px; text-align: center; color: var(--dark-slate);">No applications found. Start by applying for a certificate.</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php renderGovFooter(); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>
<?php } ?>