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
    <title>Track Application - Government Portal</title>
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .track-container { max-width: 800px; margin: 0 auto; padding: 24px; }
        .track-card { background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 24px; }
        .status-timeline { display: flex; align-items: center; justify-content: space-between; margin: 32px 0; }
        .timeline-step { text-align: center; flex: 1; position: relative; }
        .timeline-step.active .step-circle { background: var(--success-green); }
        .timeline-step.pending .step-circle { background: var(--warning-yellow); }
        .step-circle { width: 40px; height: 40px; border-radius: 50%; background: var(--light-gray); margin: 0 auto 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }
        .step-line { position: absolute; top: 20px; left: 50%; width: 100%; height: 2px; background: var(--light-gray); z-index: -1; }
        .step-line.active { background: var(--success-green); }
        .detail-table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        .detail-table th, .detail-table td { padding: 12px; border: 1px solid var(--light-gray); text-align: left; }
        .detail-table th { background: var(--neutral-bg); font-weight: 600; }
        .status-badge { padding: 8px 16px; border-radius: 20px; font-weight: 600; }
        .status-verified { background: var(--success-green); color: white; }
        .status-rejected { background: var(--error-red); color: white; }
        .status-pending { background: var(--warning-yellow); color: white; }

        @media (max-width: 768px) {
            .track-container { padding: 12px; }
            .track-card { padding: 20px; }
            .status-timeline { flex-direction: column; align-items: flex-start; gap: 24px; }
            .timeline-step { display: flex; align-items: center; gap: 16px; text-align: left; width: 100%; }
            .step-circle { margin: 0; }
            .step-line { display: none; }
        }
    </style>
</head>
<body>
    <?php renderTricolorStripe(); ?>
    <?php renderAccessibilityToolbar('../js/accessibility.js'); ?>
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
                    <a href="dashboard.php" class="btn btn-outline">Dashboard</a>
                </div>
            </div>
        </div>
    </header>

    <div class="track-container">
        <?php
        $appid = $_GET['appid'] ?? '';
        if($appid) {
            // Check birth applications
            $sql = "SELECT b.*, u.first_name, u.last_name FROM tbl_birth_applications b JOIN tbl_users_enhanced u ON b.user_id = u.id WHERE b.application_id = :appid AND b.user_id = :uid";
            $query = $dbh->prepare($sql);
            $query->bindParam(':appid', $appid, PDO::PARAM_STR);
            $query->bindParam(':uid', $_SESSION['OBCMSuid'], PDO::PARAM_STR);
            $query->execute();
            $result = $query->fetch(PDO::FETCH_OBJ);
            $type = 'Birth';

            if(!$result) {
                // Check death applications
                $sql = "SELECT d.*, u.first_name, u.last_name FROM tbl_death_applications d JOIN tbl_users_enhanced u ON d.user_id = u.id WHERE d.application_id = :appid AND d.user_id = :uid";
                $query = $dbh->prepare($sql);
                $query->bindParam(':appid', $appid, PDO::PARAM_STR);
                $query->bindParam(':uid', $_SESSION['OBCMSuid'], PDO::PARAM_STR);
                $query->execute();
                $result = $query->fetch(PDO::FETCH_OBJ);
                $type = 'Death';
            }
            
            if($result) {
                $status = $result->status ?: 'Pending';
        ?>
        
        <div class="track-card">
            <h2>Application Status Tracker</h2>
            <p><strong>Application ID:</strong> <?php echo $result->application_id; ?></p>
            <p><strong>Type:</strong> <?php echo $type; ?> Certificate</p>
            
            <!-- Status Timeline -->
            <div class="status-timeline">
                <div class="timeline-step active">
                    <div class="step-circle">1</div>
                    <div class="step-line <?php echo in_array($status, ['Under Review','Approved','Certificate Issued']) ? 'active' : ''; ?>"></div>
                    <p>Submitted</p>
                </div>
                <div class="timeline-step <?php echo in_array($status, ['Under Review','Approved','Certificate Issued']) ? 'active' : 'pending'; ?>">
                    <div class="step-circle">2</div>
                    <div class="step-line <?php echo in_array($status, ['Approved','Certificate Issued']) ? 'active' : ''; ?>"></div>
                    <p>Under Review</p>
                </div>
                <div class="timeline-step <?php echo in_array($status, ['Approved','Certificate Issued']) ? 'active' : (($status == 'Rejected') ? 'rejected' : ''); ?>">
                    <div class="step-circle">3</div>
                    <p><?php echo ($status == 'Rejected') ? 'Rejected' : 'Completed'; ?></p>
                </div>
            </div>
            
            <!-- Current Status -->
            <div style="text-align: center; margin: 24px 0;">
                <h3>Current Status: 
                    <?php if($status == 'Certificate Issued') { ?>
                        <span class="status-badge status-verified">Certificate Issued</span>
                    <?php } elseif($status == 'Approved') { ?>
                        <span class="status-badge status-verified">Approved</span>
                    <?php } elseif($status == 'Rejected') { ?>
                        <span class="status-badge status-rejected">Rejected</span>
                    <?php } elseif($status == 'Under Review') { ?>
                        <span class="status-badge status-pending">Under Review</span>
                    <?php } else { ?>
                        <span class="status-badge status-pending"><?php echo htmlspecialchars($status); ?></span>
                    <?php } ?>
                </h3>
            </div>
        </div>

        <div class="track-card">
            <h3>Application Details</h3>
            <table class="detail-table">
                <tr>
                    <th>Applicant Name</th>
                    <td><?php echo $result->first_name . ' ' . $result->last_name; ?></td>
                </tr>
                <tr>
                    <th><?php echo $type == 'Birth' ? 'Child Name' : 'Deceased Name'; ?></th>
                    <td><?php echo $type == 'Birth' ? $result->child_name : $result->deceased_name; ?></td>
                </tr>
                <tr>
                    <th><?php echo $type == 'Birth' ? 'Date of Birth' : 'Date of Death'; ?></th>
                    <td><?php echo date('d-m-Y', strtotime($type == 'Birth' ? $result->date_of_birth : $result->date_of_death)); ?></td>
                </tr>
                <tr>
                    <th><?php echo $type == 'Birth' ? 'Place of Birth' : 'Place of Death'; ?></th>
                    <td><?php echo $type == 'Birth' ? $result->place_of_birth : $result->place_of_death; ?></td>
                </tr>
                <tr>
                    <th>Application Date</th>
                    <td><?php echo date('d-m-Y', strtotime($result->created_at)); ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <?php if($status == 'Certificate Issued') { ?>
                            <span class="status-badge status-verified">Certificate Issued</span>
                        <?php } elseif($status == 'Approved') { ?>
                            <span class="status-badge status-verified">Approved - Certificate Ready</span>
                        <?php } elseif($status == 'Rejected') { ?>
                            <span class="status-badge status-rejected">Application Rejected</span>
                        <?php } elseif($status == 'Under Review') { ?>
                            <span class="status-badge status-pending">Under Review</span>
                        <?php } else { ?>
                            <span class="status-badge status-pending"><?php echo htmlspecialchars($status); ?></span>
                        <?php } ?>
                    </td>
                </tr>
                <?php if($result->remark) { ?>
                <tr>
                    <th>Admin Remarks</th>
                    <td><?php echo htmlentities($result->remark); ?></td>
                </tr>
                <?php } ?>
            </table>

            <?php if($status == 'Approved' || $status == 'Certificate Issued') { ?>
            <div style="text-align: center; margin-top: 24px;">
                <a href="download-certificate.php?appid=<?php echo $result->application_id; ?>&type=<?php echo ucfirst(strtolower($type)); ?>" class="btn btn-primary">
                    Download Certificate
                </a>
            </div>
            <?php } ?>
        </div>
        
        <?php } else { ?>
        <div class="track-card">
            <h2>Application Not Found</h2>
            <p>The application ID you're looking for was not found or you don't have permission to view it.</p>
            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        </div>
        <?php } ?>
        
        <?php } else { ?>
        <div class="track-card">
            <h2>Track Your Application</h2>
            <form method="GET">
                <div class="form-group">
                    <label class="form-label">Enter Application ID</label>
                    <input type="text" name="appid" class="form-input" placeholder="Enter your application ID" required>
                </div>
                <button type="submit" class="btn btn-primary">Track Application</button>
            </form>
        </div>
        <?php } ?>
    </div>
    <?php renderGovFooter(); ?>
</body>
</html>
<?php } ?>