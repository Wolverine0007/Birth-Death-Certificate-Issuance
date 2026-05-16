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
    <title>My Certificates - Official Birth & Death Certificate Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .certificates-container { max-width: 1000px; margin: 0 auto; padding: 24px; }
        .certificate-card { background: white; border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-left: 4px solid var(--secondary-teal); }
        .cert-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .cert-number { font-size: 18px; font-weight: 600; color: var(--primary-navy); }
        .cert-type { background: var(--secondary-teal); color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; }
        .cert-details { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin: 16px 0; }
        .detail-item { }
        .detail-label { font-size: 12px; color: var(--dark-slate); opacity: 0.7; }
        .detail-value { font-weight: 500; }
        .cert-actions { display: flex; gap: 12px; margin-top: 16px; }
        .qr-code { width: 80px; height: 80px; background: var(--neutral-bg); border: 1px solid var(--light-gray); border-radius: 8px; display: flex; align-items: center; justify-content: center; }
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
                    <a href="dashboard.php" class="btn btn-outline">Back to Dashboard</a>
                </div>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="birth-application.php">Apply Birth Certificate</a></li>
                    <li><a href="death-application.php">Apply Death Certificate</a></li>
                    <li><a href="track-application.php">Track Applications</a></li>
                    <li><a href="certificates.php" class="active">My Certificates</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="certificates-container">
        <div class="form-container">
            <h1>My Certificates</h1>
            <p>Download and manage your issued birth and death certificates</p>
        </div>

        <?php
        $uid = $_SESSION['OBCMSuid'];
        
        // Get approved birth certificates with actual certificate number from DB
        $sql1 = "SELECT b.application_id, b.child_name as Name, b.date_of_birth as Date, b.created_at as Dateofapply, 'Birth' as Type,
                        COALESCE(c.certificate_number, CONCAT('CERT/BR/', YEAR(NOW()), '/', RIGHT(b.application_id,6))) as cert_number
                FROM tbl_birth_applications b
                LEFT JOIN tbl_certificates c ON b.application_id = c.application_id
                WHERE b.user_id=:uid AND b.status='Approved' ORDER BY b.created_at DESC";
        $query1 = $dbh->prepare($sql1);
        $query1->bindParam(':uid', $uid, PDO::PARAM_STR);
        $query1->execute();
        $birth_certs = $query1->fetchAll(PDO::FETCH_OBJ);

        // Get approved death certificates with actual certificate number from DB
        $sql2 = "SELECT b.application_id, b.deceased_name as Name, b.date_of_death as Date, b.created_at as Dateofapply, 'Death' as Type,
                        COALESCE(c.certificate_number, CONCAT('CERT/DR/', YEAR(NOW()), '/', RIGHT(b.application_id,6))) as cert_number
                FROM tbl_death_applications b
                LEFT JOIN tbl_certificates c ON b.application_id = c.application_id
                WHERE b.user_id=:uid AND b.status='Approved' ORDER BY b.created_at DESC";
        $query2 = $dbh->prepare($sql2);
        $query2->bindParam(':uid', $uid, PDO::PARAM_STR);
        $query2->execute();
        $death_certs = $query2->fetchAll(PDO::FETCH_OBJ);
        
        $all_certificates = array_merge($birth_certs, $death_certs);
        
        if(count($all_certificates) > 0) {
            foreach($all_certificates as $cert) {
                $cert_number = $cert->cert_number;
        ?>
        
        <div class="certificate-card">
            <div class="cert-header">
                <div>
                    <div class="cert-number"><?php echo $cert_number; ?></div>
                    <div style="font-size: 14px; color: var(--dark-slate); opacity: 0.7;">Official <?php echo $cert->Type; ?> Certificate</div>
                </div>
                <div style="display: flex; align-items: center; gap: 16px;">
                    <span class="cert-type"><?php echo $cert->Type; ?></span>
                    <div class="qr-code">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . '/verify-certificate.php?cert=' . urlencode($cert_number)); ?>" alt="QR Code" style="width:80px;height:80px;border-radius:4px;">
                    </div>
                </div>
            </div>
            
            <div class="cert-details">
                <div class="detail-item">
                    <div class="detail-label">Certificate Holder</div>
                    <div class="detail-value"><?php echo $cert->Name; ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label"><?php echo $cert->Type == 'Birth' ? 'Date of Birth' : 'Date of Death'; ?></div>
                    <div class="detail-value"><?php echo date('d-m-Y', strtotime($cert->Date)); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Issue Date</div>
                    <div class="detail-value"><?php echo date('d-m-Y', strtotime($cert->Dateofapply)); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Application ID</div>
                    <div class="detail-value"><?php echo $cert->application_id; ?></div>
                </div>
            </div>
            
            <div class="cert-actions">
                <a href="view-certificate.php?appid=<?php echo urlencode($cert->application_id); ?>&type=<?php echo $cert->Type; ?>&download=1" class="btn btn-primary" target="_blank">
                    <i class="fas fa-download"></i> Download PDF
                </a>
                <a href="view-certificate.php?appid=<?php echo urlencode($cert->application_id); ?>&type=<?php echo $cert->Type; ?>" class="btn btn-outline" target="_blank">
                    <i class="fas fa-eye"></i> View Certificate
                </a>
                <a href="../verify-certificate.php?cert=<?php echo $cert_number; ?>" class="btn btn-secondary" target="_blank">
                    <i class="fas fa-shield-alt"></i> Verify Online
                </a>
            </div>
        </div>
        
        <?php } } else { ?>
        
        <div class="certificate-card" style="text-align: center; padding: 60px 24px;">
            <div style="font-size: 48px; color: var(--light-gray); margin-bottom: 16px;">
                <i class="fas fa-certificate"></i>
            </div>
            <h3>No Certificates Found</h3>
            <p>You don't have any issued certificates yet. Apply for a certificate and wait for approval.</p>
            <div style="margin-top: 24px;">
                <a href="birth-application.php" class="btn btn-primary" style="margin-right: 12px;">Apply Birth Certificate</a>
                <a href="death-application.php" class="btn btn-secondary">Apply Death Certificate</a>
            </div>
        </div>
        
        <?php } ?>
        
        <!-- Certificate Information -->
        <div class="form-container" style="margin-top: 32px;">
            <h3>Certificate Information</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; margin-top: 24px;">
                <div>
                    <h4><i class="fas fa-shield-check" style="color: var(--success-green);"></i> Authenticity</h4>
                    <p>All certificates are digitally signed and can be verified online using the QR code or certificate number.</p>
                </div>
                <div>
                    <h4><i class="fas fa-download" style="color: var(--secondary-teal);"></i> Download</h4>
                    <p>Download your certificates in PDF format for printing or digital use. No limit on downloads.</p>
                </div>
                <div>
                    <h4><i class="fas fa-globe" style="color: var(--primary-navy);"></i> Global Acceptance</h4>
                    <p>These certificates are accepted worldwide and can be used for official purposes.</p>
                </div>
            </div>
        </div>
    </div>

    <?php renderGovFooter(); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>
<?php } ?>