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
        /* Profile Dropdown */
        .profile-dropdown-wrap { position: relative; display: inline-block; }
        .profile-btn { display: flex; align-items: center; gap: 10px; background: white; border: 2px solid var(--secondary-teal); border-radius: 50px; padding: 6px 16px 6px 8px; cursor: pointer; font-size: 14px; font-weight: 600; color: var(--primary-navy); transition: all 0.2s; }
        .profile-btn:hover { background: var(--secondary-teal); color: white; }
        .profile-btn:hover .profile-avatar-sm { background: white; color: var(--secondary-teal); }
        .profile-avatar-sm { width: 32px; height: 32px; border-radius: 50%; background: var(--secondary-teal); color: white; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; flex-shrink: 0; }
        .profile-dropdown { display: none; position: absolute; right: 0; top: calc(100% + 8px); background: white; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.15); min-width: 220px; z-index: 999; overflow: hidden; }
        .profile-dropdown.open { display: block; animation: dropIn 0.15s ease; }
        @keyframes dropIn { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:translateY(0); } }
        .dropdown-user-info { padding: 16px; background: linear-gradient(135deg, var(--primary-navy), var(--secondary-teal)); color: white; }
        .dropdown-user-info .uname { font-weight: 700; font-size: 15px; }
        .dropdown-user-info .uemail { font-size: 12px; opacity: 0.85; margin-top: 2px; }
        .dropdown-divider { height: 1px; background: #f0f0f0; margin: 4px 0; }
        .dropdown-item { display: flex; align-items: center; gap: 12px; padding: 11px 16px; color: var(--primary-navy); text-decoration: none; font-size: 14px; transition: background 0.15s; }
        .dropdown-item:hover { background: #f5f9ff; }
        .dropdown-item i { width: 18px; text-align: center; color: var(--secondary-teal); }
        .dropdown-item.danger { color: #dc2626; }
        .dropdown-item.danger i { color: #dc2626; }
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
                    <?php
                    $uid_hdr = $_SESSION['OBCMSuid'];
                    $sqlU = "SELECT first_name, last_name, email FROM tbl_users_enhanced WHERE id=:uid";
                    $qU = $dbh->prepare($sqlU); $qU->execute([':uid'=>$uid_hdr]);
                    $urow = $qU->fetch(PDO::FETCH_OBJ);
                    $initials = strtoupper(substr($urow->first_name??'U',0,1).substr($urow->last_name??'',0,1));
                    $fullname = htmlspecialchars(($urow->first_name??'').' '.($urow->last_name??''));
                    $uemail   = htmlspecialchars($urow->email??'');
                    ?>
                    <div class="profile-dropdown-wrap" id="profileWrap">
                        <button class="profile-btn" onclick="toggleDropdown()" type="button">
                            <span class="profile-avatar-sm"><?php echo $initials; ?></span>
                            <?php echo $fullname; ?> &#9662;
                        </button>
                        <div class="profile-dropdown" id="profileDropdown">
                            <div class="dropdown-user-info">
                                <div class="uname"><?php echo $fullname; ?></div>
                                <div class="uemail"><?php echo $uemail; ?></div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a href="profile.php" class="dropdown-item"><i class="fas fa-user-edit"></i> Edit Profile</a>
                            <a href="change-password.php" class="dropdown-item"><i class="fas fa-lock"></i> Change Password</a>
                            <a href="certificates.php" class="dropdown-item"><i class="fas fa-file-certificate"></i> My Certificates</a>
                            <a href="track-application.php" class="dropdown-item"><i class="fas fa-search"></i> Track Applications</a>
                            <div class="dropdown-divider"></div>
                            <a href="logout.php" class="dropdown-item danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                    </div>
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

            $total_count = $birth_count + $death_count;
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
                <div class="stat-icon" style="background: #7C3AED;">
                    <i class="fas fa-layer-group" style="color: white; font-size: 24px;"></i>
                </div>
                <h3><?php echo $total_count; ?></h3>
                <p>Total Applications</p>
            </div>
        </div>

        <!-- Application Status Summary -->
        <?php
        // Count by status across both tables
        $sqlStatus = "SELECT status, COUNT(*) as cnt FROM (
            SELECT status FROM tbl_birth_applications WHERE user_id=:u1
            UNION ALL
            SELECT status FROM tbl_death_applications WHERE user_id=:u2
        ) combined GROUP BY status";
        $qStatus = $dbh->prepare($sqlStatus);
        $qStatus->execute([':u1'=>$uid,':u2'=>$uid]);
        $statusRows = $qStatus->fetchAll(PDO::FETCH_OBJ);
        $statusMap = [];
        foreach($statusRows as $r) $statusMap[$r->status] = $r->cnt;
        $pending      = ($statusMap['Pending'] ?? 0) + ($statusMap['Draft'] ?? 0);
        $underReview  = $statusMap['Under Review'] ?? 0;
        $approved     = $statusMap['Approved'] ?? 0;
        $certIssued   = $statusMap['Certificate Issued'] ?? 0;
        $rejected     = $statusMap['Rejected'] ?? 0;
        $totalApps    = $pending + $underReview + $approved + $certIssued + $rejected;
        ?>
        <?php if($totalApps > 0): ?>
        <div style="background:white;padding:28px 32px;border-radius:12px;margin-bottom:32px;box-shadow:0 2px 10px rgba(0,0,0,0.08);">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <h2 style="margin:0;font-size:1.2rem;">Application Status Summary</h2>
                <a href="track-application.php" style="font-size:13px;color:var(--secondary-teal);text-decoration:none;font-weight:500;">View All &rarr;</a>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:16px;">
                <div style="background:#FFF9E6;border-radius:10px;padding:18px;text-align:center;border-top:4px solid #F59E0B;">
                    <div style="font-size:2rem;font-weight:700;color:#D97706;"><?php echo $pending; ?></div>
                    <div style="font-size:12px;color:#92400E;margin-top:4px;font-weight:600;">&#9679; Pending</div>
                </div>
                <div style="background:#EFF6FF;border-radius:10px;padding:18px;text-align:center;border-top:4px solid #3B82F6;">
                    <div style="font-size:2rem;font-weight:700;color:#1D4ED8;"><?php echo $underReview; ?></div>
                    <div style="font-size:12px;color:#1E3A8A;margin-top:4px;font-weight:600;">&#9679; Under Review</div>
                </div>
                <div style="background:#FFFBEB;border-radius:10px;padding:18px;text-align:center;border-top:4px solid #F59E0B;">
                    <div style="font-size:2rem;font-weight:700;color:#B45309;"><?php echo $approved; ?></div>
                    <div style="font-size:12px;color:#78350F;margin-top:4px;font-weight:600;">&#9679; Approved</div>
                </div>
                <div style="background:#F0FDF4;border-radius:10px;padding:18px;text-align:center;border-top:4px solid #22C55E;">
                    <div style="font-size:2rem;font-weight:700;color:#15803D;"><?php echo $certIssued; ?></div>
                    <div style="font-size:12px;color:#14532D;margin-top:4px;font-weight:600;">&#9679; Cert. Issued</div>
                </div>
                <div style="background:#FFF1F2;border-radius:10px;padding:18px;text-align:center;border-top:4px solid #EF4444;">
                    <div style="font-size:2rem;font-weight:700;color:#DC2626;"><?php echo $rejected; ?></div>
                    <div style="font-size:12px;color:#7F1D1D;margin-top:4px;font-weight:600;">&#9679; Rejected</div>
                </div>
            </div>
        </div>
        <?php endif; ?>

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
                        $sql = "SELECT application_id as ApplicationID, 'Birth' as Type, created_at as Dateofapply, status as Status, verifier_remarks as Remark FROM tbl_birth_applications WHERE user_id=:uid1
                                UNION ALL
                                SELECT application_id as ApplicationID, 'Death' as Type, created_at as Dateofapply, status as Status, verifier_remarks as Remark FROM tbl_death_applications WHERE user_id=:uid2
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
                                <?php if ($row->Status == 'Rejected') {
                                    $reapplyPage = $row->Type == 'Birth' ? 'birth-application.php' : 'death-application.php';
                                ?>
                                <a href="<?php echo $reapplyPage; ?>?reapply=<?php echo urlencode($row->ApplicationID); ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px; margin-left: 6px;">Reapply</a>
                                <?php if (!empty($row->Remark)) { ?>
                                <div style="margin-top: 8px; font-size: 12px; color: var(--error-red); max-width: 320px;">
                                    Remark: <?php echo htmlentities($row->Remark); ?>
                                </div>
                                <?php } ?>
                                <?php } ?>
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
    <script>
    function toggleDropdown() {
        document.getElementById('profileDropdown').classList.toggle('open');
    }
    document.addEventListener('click', function(e) {
        var wrap = document.getElementById('profileWrap');
        if (wrap && !wrap.contains(e.target)) {
            document.getElementById('profileDropdown').classList.remove('open');
        }
    });
    </script>
</body>
</html>
<?php } ?>
