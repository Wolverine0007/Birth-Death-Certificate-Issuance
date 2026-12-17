<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/dbconnection.php');
if (!isset($_SESSION['OBCMSuid']) || empty($_SESSION['OBCMSuid'])) {
    header('location:logout.php');
    exit;
}

$appid = $_GET['appid'] ?? '';
$type = $_GET['type'] ?? '';

if (empty($appid) || empty($type)) {
    header('location:certificates.php');
    exit;
}

// Fetch application data
if ($type == 'Birth') {
    $sql = "SELECT b.*, CONCAT(u.first_name, ' ', u.last_name) as applicant_name, u.email as applicant_email
            FROM tbl_birth_applications b
            LEFT JOIN tbl_users_enhanced u ON b.user_id = u.id
            WHERE b.application_id = :appid";
} else {
    $sql = "SELECT d.*, CONCAT(u.first_name, ' ', u.last_name) as applicant_name, u.email as applicant_email
            FROM tbl_death_applications d
            LEFT JOIN tbl_users_enhanced u ON d.user_id = u.id
            WHERE d.application_id = :appid";
}

$query = $dbh->prepare($sql);
$query->execute([':appid' => $appid]);
$app = $query->fetch();

if (!$app) {
    header('location:certificates.php');
    exit;
}

// Check/create certificate record
$certSql = "SELECT * FROM tbl_certificates WHERE application_id = :appid";
$certQuery = $dbh->prepare($certSql);
$certQuery->execute([':appid' => $appid]);
$certRecord = $certQuery->fetch();

if (!$certRecord) {
    $certPrefix = ($type == 'Birth') ? 'BR' : 'DR';
    $certNumber = 'CERT/' . $certPrefix . '/' . date('Y') . '/' . substr($appid, -6);
    $personName = ($type == 'Birth') ? ($app->child_name ?? '') : ($app->deceased_name ?? '');
    $verificationUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/verify-certificate.php?cert=' . urlencode($certNumber);

    $insertSql = "INSERT INTO tbl_certificates (certificate_number, application_id, application_type, certificate_type, issued_by, issued_to, verification_url)
                  VALUES (:certnum, :appid, :type, 'Original', 0, :issuedto, :url)";
    $insertQ = $dbh->prepare($insertSql);
    $insertQ->execute([
        ':certnum' => $certNumber,
        ':appid' => $appid,
        ':type' => $type,
        ':issuedto' => $personName,
        ':url' => $verificationUrl
    ]);

    // Update application table with certificate number and mark as Certificate Issued
    $updateTable = ($type == 'Birth') ? 'tbl_birth_applications' : 'tbl_death_applications';
    $dbh->prepare("UPDATE $updateTable SET certificate_number = :cert, certificate_issued_date = NOW(), status = 'Certificate Issued' WHERE application_id = :id")
        ->execute([':cert' => $certNumber, ':id' => $appid]);

    // Re-fetch certificate record
    $certQuery->execute([':appid' => $appid]);
    $certRecord = $certQuery->fetch();
}

$cert_number = $certRecord->certificate_number ?? '';
$verification_url = $certRecord->verification_url ?? '';
$issued_at = $certRecord->issued_at ?? date('Y-m-d H:i:s');

// Build QR code URL
$qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' . urlencode($verification_url);

// Person name for header
$person_name = ($type == 'Birth') ? ($app->child_name ?? '') : ($app->deceased_name ?? '');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Certificate - <?php echo htmlspecialchars($cert_number); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        @page { size: A4 portrait; margin: 10mm; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Inter', sans-serif; background: #f0f0f0; }
        .actions-bar {
            padding: 16px;
            text-align: center;
            background: #0B3D91;
        }
        .actions-bar a, .actions-bar button {
            display: inline-block;
            padding: 10px 24px;
            margin: 0 8px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            border: none;
            font-family: 'Inter', sans-serif;
        }
        .actions-bar .btn-print {
            background: #D4AF37;
            color: #1a1a1a;
        }
        .actions-bar .btn-print:hover {
            background: #c9a030;
        }
        .actions-bar .btn-back {
            background: transparent;
            color: white;
            border: 1px solid rgba(255,255,255,0.4);
        }
        .actions-bar .btn-back:hover {
            background: rgba(255,255,255,0.1);
        }
        .certificate-page {
            width: 210mm;
            min-height: 277mm;
            margin: 20px auto;
            background: white;
            padding: 8mm;
            position: relative;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        .cert-border {
            border: 3px double #0B3D91;
            padding: 6mm;
            min-height: 260mm;
            position: relative;
        }
        .cert-inner-border {
            border: 1px solid #D4AF37;
            padding: 6mm;
            min-height: 246mm;
        }
        .cert-watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 60px;
            opacity: 0.04;
            color: #0B3D91;
            font-family: 'Merriweather', serif;
            font-weight: 700;
            white-space: nowrap;
            pointer-events: none;
            z-index: 0;
        }
        .cert-header {
            text-align: center;
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
        }
        .cert-emblem {
            width: 60px;
            height: 60px;
        }
        .cert-govt-name {
            font-family: 'Merriweather', serif;
            font-size: 18px;
            color: #0B3D91;
            font-weight: 700;
            margin: 6px 0 2px;
        }
        .cert-ministry {
            font-size: 13px;
            color: #213445;
        }
        .cert-satyameva {
            font-size: 11px;
            font-style: italic;
            color: #D4AF37;
            margin: 3px 0 10px;
        }
        .cert-title {
            font-family: 'Merriweather', serif;
            font-size: 20px;
            color: #0B3D91;
            border-bottom: 2px solid #D4AF37;
            border-top: 2px solid #D4AF37;
            padding: 6px 0;
            display: inline-block;
            letter-spacing: 2px;
        }
        .cert-number {
            font-size: 12px;
            color: #666;
            margin-top: 6px;
        }
        .cert-body {
            margin-top: 12px;
            position: relative;
            z-index: 1;
        }
        .cert-details-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .cert-details-table th {
            text-align: left;
            padding: 5px 8px;
            color: #0B3D91;
            font-weight: 600;
            width: 38%;
            font-size: 12px;
            border-bottom: 1px solid #E5E7EB;
            word-wrap: break-word;
        }
        .cert-details-table td {
            padding: 5px 8px;
            font-size: 12px;
            border-bottom: 1px solid #E5E7EB;
            word-wrap: break-word;
        }
        .cert-footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 20px;
            position: relative;
            z-index: 1;
        }
        .cert-signature {
            text-align: center;
        }
        .cert-sig-line {
            width: 120px;
            border-top: 1px solid #000;
            margin-bottom: 4px;
        }
        .cert-sig-label {
            font-size: 11px;
            color: #666;
        }
        .cert-qr {
            text-align: center;
        }
        .cert-qr img {
            width: 80px;
            height: 80px;
        }
        .cert-qr-label {
            font-size: 10px;
            color: #666;
            margin-top: 4px;
        }
        .cert-notice {
            text-align: center;
            font-size: 10px;
            color: #999;
            margin-top: 12px;
            font-style: italic;
            position: relative;
            z-index: 1;
        }
        .cert-issue-date {
            text-align: center;
            font-size: 11px;
            color: #666;
            margin-top: 8px;
        }
        @media print {
            body { background: white; }
            .actions-bar, .no-print { display: none !important; }
            .certificate-page {
                width: 100%;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
            .cert-border {
                min-height: auto;
                padding: 5mm;
            }
            .cert-inner-border {
                min-height: auto;
                padding: 5mm;
            }
        }
    </style>
</head>
<body>

<!-- Actions Bar (hidden when printing) -->
<div class="actions-bar no-print" id="actionsBar">
    <?php if (isset($_GET['download'])): ?>
    <button class="btn-print" onclick="triggerDownload()">⬇ Save as PDF</button>
    <?php else: ?>
    <button class="btn-print" onclick="window.print()">🖨 Print Certificate</button>
    <?php endif; ?>
    <a href="certificates.php" class="btn-back">← Back to Certificates</a>
</div>

<?php if (isset($_GET['download'])): ?>
<!-- Download overlay -->
<div id="downloadOverlay" style="position:fixed;top:0;left:0;width:100%;background:#1a3a5c;color:white;z-index:9999;padding:14px;text-align:center;font-family:'Inter',sans-serif;font-size:14px;">
    <strong>📥 To download as PDF:</strong> In the print dialog that opens, set <strong>Destination → Save as PDF</strong>, then click <strong>Save</strong>.
    <button onclick="document.getElementById('downloadOverlay').style.display='none'" style="margin-left:16px;background:rgba(255,255,255,0.2);border:none;color:white;padding:4px 12px;border-radius:4px;cursor:pointer;">✕ Dismiss</button>
</div>
<?php endif; ?>

<div class="certificate-page">
    <div class="cert-border">
        <div class="cert-inner-border">
            <div class="cert-watermark">GOVERNMENT OF INDIA</div>

            <!-- Header -->
            <div class="cert-header">
                <img src="../img/gov_emblem.png" alt="Government Emblem" class="cert-emblem">
                <div class="cert-govt-name">Government of India</div>
                <div class="cert-ministry">Ministry of Home Affairs</div>
                <div class="cert-satyameva">Satyameva Jayate</div>
                <div class="cert-title"><?php echo strtoupper($type); ?> CERTIFICATE</div>
                <div class="cert-number">Certificate No: <?php echo htmlspecialchars($cert_number); ?></div>
            </div>

            <!-- Body -->
            <div class="cert-body">
                <table class="cert-details-table">
                    <?php if ($type == 'Birth') { ?>
                    <tr>
                        <th>Child Name</th>
                        <td><?php echo htmlspecialchars($app->child_name ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Date of Birth</th>
                        <td><?php echo !empty($app->date_of_birth) ? date('d F Y', strtotime($app->date_of_birth)) : ''; ?></td>
                    </tr>
                    <tr>
                        <th>Time of Birth</th>
                        <td><?php echo htmlspecialchars($app->time_of_birth ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Sex</th>
                        <td><?php echo htmlspecialchars($app->sex ?? $app->gender ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Place of Birth</th>
                        <td><?php echo htmlspecialchars($app->place_of_birth ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Hospital Name</th>
                        <td><?php echo htmlspecialchars($app->hospital_name ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Mother's Name</th>
                        <td><?php echo htmlspecialchars($app->mother_name ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Father's Name</th>
                        <td><?php echo htmlspecialchars($app->father_name ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Mother's Nationality</th>
                        <td><?php echo htmlspecialchars($app->mother_nationality ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Father's Nationality</th>
                        <td><?php echo htmlspecialchars($app->father_nationality ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Registration Office</th>
                        <td><?php echo htmlspecialchars($app->registration_office ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Application ID</th>
                        <td><?php echo htmlspecialchars($appid); ?></td>
                    </tr>
                    <tr>
                        <th>Certificate Number</th>
                        <td><?php echo htmlspecialchars($cert_number); ?></td>
                    </tr>
                    <?php } else { ?>
                    <tr>
                        <th>Deceased Name</th>
                        <td><?php echo htmlspecialchars($app->deceased_name ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Date of Death</th>
                        <td><?php echo !empty($app->date_of_death) ? date('d F Y', strtotime($app->date_of_death)) : ''; ?></td>
                    </tr>
                    <tr>
                        <th>Time of Death</th>
                        <td><?php echo htmlspecialchars($app->time_of_death ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Sex</th>
                        <td><?php echo htmlspecialchars($app->sex ?? $app->gender ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Age at Death</th>
                        <td><?php echo htmlspecialchars($app->age_at_death ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Place of Death</th>
                        <td><?php echo htmlspecialchars($app->place_of_death ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Cause of Death</th>
                        <td><?php echo htmlspecialchars($app->cause_of_death ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Manner of Death</th>
                        <td><?php echo htmlspecialchars($app->manner_of_death ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Declarant Name</th>
                        <td><?php echo htmlspecialchars($app->declarant_name ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Relationship</th>
                        <td><?php echo htmlspecialchars($app->declarant_relationship ?? $app->relationship ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Registration Office</th>
                        <td><?php echo htmlspecialchars($app->registration_office ?? ''); ?></td>
                    </tr>
                    <tr>
                        <th>Application ID</th>
                        <td><?php echo htmlspecialchars($appid); ?></td>
                    </tr>
                    <tr>
                        <th>Certificate Number</th>
                        <td><?php echo htmlspecialchars($cert_number); ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>

            <!-- Footer -->
            <div class="cert-footer">
                <div class="cert-signature">
                    <div class="cert-sig-line"></div>
                    <div class="cert-sig-label">Registrar</div>
                </div>
                <div class="cert-qr">
                    <img src="<?php echo htmlspecialchars($qr_url); ?>" alt="Verification QR Code">
                    <div class="cert-qr-label">Scan to Verify</div>
                </div>
                <div class="cert-signature">
                    <div class="cert-sig-line"></div>
                    <div class="cert-sig-label">Issuing Authority</div>
                </div>
            </div>

            <div class="cert-issue-date">
                Date of Issue: <?php echo date('d F Y', strtotime($issued_at)); ?>
            </div>

            <div class="cert-notice">
                This is a computer-generated certificate. It can be verified online at the government portal using the QR code or certificate number.
            </div>
        </div>
    </div>
</div>

<?php if (isset($_GET['autoprint']) || isset($_GET['download'])): ?>
<script>
function triggerDownload() {
    document.getElementById('downloadOverlay') && (document.getElementById('downloadOverlay').style.display = 'none');
    window.print();
}
window.onload = function() {
    <?php if (isset($_GET['download'])): ?>
    // Small delay so overlay is visible before print dialog
    setTimeout(function() { window.print(); }, 800);
    <?php else: ?>
    window.print();
    <?php endif; ?>
};
</script>
<?php endif; ?>

</body>
</html>
