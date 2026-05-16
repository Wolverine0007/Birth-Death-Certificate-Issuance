<?php
include('includes/gov-ui-components.php');
include('user/includes/dbconnection.php');

if (isset($_GET['action']) && $_GET['action'] === 'verify' && isset($_GET['cert'])) {
    header('Content-Type: application/json');
    $cert = trim($_GET['cert']);

    $sql = "SELECT c.*,
            COALESCE(b.child_name, d.deceased_name) as holder_name,
            COALESCE(b.date_of_birth, d.date_of_death) as event_date,
            COALESCE(b.place_of_birth, d.place_of_death) as event_place,
            COALESCE(b.registration_office, 'Main Office') as reg_office
            FROM tbl_certificates c
            LEFT JOIN tbl_birth_applications b ON c.application_id = b.application_id AND c.application_type = 'Birth'
            LEFT JOIN tbl_death_applications d ON c.application_id = d.application_id AND c.application_type = 'Death'
            WHERE c.certificate_number = :cert AND c.is_active = 1";
    $q = $dbh->prepare($sql);
    $q->execute([':cert' => $cert]);
    $result = $q->fetch();

    if ($result) {
        echo json_encode(['valid' => true, 'data' => [
            'certificate_number' => $result->certificate_number,
            'type' => $result->application_type,
            'holder_name' => $result->holder_name,
            'event_date' => $result->event_date,
            'event_place' => $result->event_place,
            'registration_office' => $result->reg_office,
            'issued_at' => $result->issued_at
        ]]);
    } else {
        echo json_encode(['valid' => false, 'message' => 'Certificate not found or has been revoked']);
    }
    exit;
}

// Auto-fill if cert param provided (from QR code)
$prefillCert = isset($_GET['cert']) ? trim($_GET['cert']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Verification - Official Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="gov-styles.css" rel="stylesheet">
    <style>
        .verification-container {
            max-width: 600px;
            margin: 80px auto;
            padding: 24px;
        }
        .verification-form {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .verification-icon {
            width: 80px;
            height: 80px;
            background: var(--secondary-teal);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }
        .verification-icon i {
            font-size: 32px;
            color: white;
        }
        .qr-scanner {
            border: 2px dashed var(--light-gray);
            padding: 40px;
            margin: 24px 0;
            border-radius: 8px;
        }
        .result-card {
            background: var(--neutral-bg);
            padding: 24px;
            border-radius: 8px;
            margin-top: 24px;
            text-align: left;
        }
        .result-valid {
            border-left: 4px solid var(--success-green);
        }
        .result-invalid {
            border-left: 4px solid var(--error-red);
        }
        #loadingState {
            display: none;
            padding: 24px;
            text-align: center;
        }
        #resultCard {
            display: none;
        }
    </style>
</head>
<body>
    <?php renderTricolorStripe(); ?>
    <?php renderAccessibilityToolbar('js/accessibility.js'); ?>
    <!-- Header -->
    <header class="gov-header">
        <div class="container">
            <div class="header-top">
                <div class="gov-logo">
                    <img src="img/gov-emblem.png" alt="Government Emblem" class="emblem">
                    <div class="logo-text">
                        <h1>Government of India</h1>
                        <p>Ministry of Home Affairs</p>
                    </div>
                </div>
                <div class="header-actions">
                    <a href="user/dashboard.php" class="btn btn-outline">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </header>

    <div class="verification-container">
        <div class="verification-form">
            <div class="verification-icon">
                <i class="fas fa-shield-alt"></i>
            </div>

            <h1>Certificate Verification</h1>
            <p>Verify the authenticity of birth and death certificates issued by the Government of India</p>

            <!-- Certificate Number Verification -->
            <div class="form-group">
                <label class="form-label">Enter Certificate Number</label>
                <input type="text" id="certNumber" class="form-input" placeholder="e.g., CERT/BR/2024/123456" value="<?php echo htmlspecialchars($prefillCert); ?>">
            </div>

            <button onclick="verifyCertificate()" class="btn btn-primary btn-large">
                <i class="fas fa-search"></i> Verify Certificate
            </button>

            <div style="margin: 32px 0; position: relative;">
                <hr style="border: 1px solid var(--light-gray);">
                <span style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: white; padding: 0 16px; color: var(--dark-slate);">OR</span>
            </div>

            <!-- QR Code Scanner -->
            <div class="qr-scanner">
                <i class="fas fa-qrcode" style="font-size: 48px; color: var(--light-gray); margin-bottom: 16px;"></i>
                <h3>Scan QR Code</h3>
                <p>Use your device camera to scan the QR code on the certificate</p>
                <button onclick="startQRScanner()" class="btn btn-secondary">
                    <i class="fas fa-camera"></i> Start Scanner
                </button>
            </div>

            <!-- Loading State -->
            <div id="loadingState">
                <div class="result-card">
                    <div style="text-align: center;">
                        <i class="fas fa-spinner fa-spin" style="font-size: 24px; color: var(--secondary-teal);"></i>
                        <p>Verifying certificate...</p>
                    </div>
                </div>
            </div>

            <!-- Verification Result -->
            <div id="resultCard"></div>
        </div>

        <!-- Information Section -->
        <div class="form-container" style="margin-top: 32px;">
            <h3>How to Verify</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-top: 24px;">
                <div>
                    <h4><i class="fas fa-keyboard" style="color: var(--secondary-teal);"></i> Manual Entry</h4>
                    <p>Enter the certificate number found on the official certificate document</p>
                </div>
                <div>
                    <h4><i class="fas fa-qrcode" style="color: var(--secondary-teal);"></i> QR Code</h4>
                    <p>Scan the QR code printed on the certificate using your device camera</p>
                </div>
                <div>
                    <h4><i class="fas fa-shield-check" style="color: var(--secondary-teal);"></i> Instant Verification</h4>
                    <p>Get immediate verification results with certificate details and validity status</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function verifyCertificate() {
            var certNumber = document.getElementById('certNumber').value.trim();
            if (!certNumber) {
                alert('Please enter a certificate number');
                return;
            }

            document.getElementById('loadingState').style.display = 'block';
            document.getElementById('resultCard').style.display = 'none';

            fetch('verify-certificate.php?action=verify&cert=' + encodeURIComponent(certNumber))
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    document.getElementById('loadingState').style.display = 'none';
                    if (data.valid) {
                        var d = data.data;
                        var eventDate = d.event_date ? new Date(d.event_date).toLocaleDateString('en-IN', {year: 'numeric', month: 'long', day: 'numeric'}) : 'N/A';
                        var issuedDate = d.issued_at ? new Date(d.issued_at).toLocaleDateString('en-IN', {year: 'numeric', month: 'long', day: 'numeric'}) : 'N/A';
                        document.getElementById('resultCard').style.display = 'block';
                        document.getElementById('resultCard').innerHTML =
                            '<div class="result-card result-valid">' +
                                '<h3 style="color: var(--success-green); margin-bottom: 16px;">' +
                                    '<i class="fas fa-check-circle"></i> Certificate Valid' +
                                '</h3>' +
                                '<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">' +
                                    '<div>' +
                                        '<strong>Certificate Number:</strong><br>' +
                                        escapeHtml(d.certificate_number) +
                                    '</div>' +
                                    '<div>' +
                                        '<strong>Type:</strong><br>' +
                                        escapeHtml(d.type) + ' Certificate' +
                                    '</div>' +
                                    '<div>' +
                                        '<strong>Name:</strong><br>' +
                                        escapeHtml(d.holder_name || 'N/A') +
                                    '</div>' +
                                    '<div>' +
                                        '<strong>Event Date:</strong><br>' +
                                        eventDate +
                                    '</div>' +
                                    '<div>' +
                                        '<strong>Place:</strong><br>' +
                                        escapeHtml(d.event_place || 'N/A') +
                                    '</div>' +
                                    '<div>' +
                                        '<strong>Registration Office:</strong><br>' +
                                        escapeHtml(d.registration_office || 'N/A') +
                                    '</div>' +
                                    '<div>' +
                                        '<strong>Issue Date:</strong><br>' +
                                        issuedDate +
                                    '</div>' +
                                    '<div>' +
                                        '<strong>Status:</strong><br>' +
                                        '<span style="color: var(--success-green);">Active</span>' +
                                    '</div>' +
                                '</div>' +
                                '<div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--light-gray);">' +
                                    '<small><i class="fas fa-info-circle"></i> This certificate is genuine and issued by the Government of India</small>' +
                                '</div>' +
                            '</div>';
                    } else {
                        document.getElementById('resultCard').style.display = 'block';
                        document.getElementById('resultCard').innerHTML =
                            '<div class="result-card result-invalid">' +
                                '<h3 style="color: var(--error-red); margin-bottom: 16px;">' +
                                    '<i class="fas fa-times-circle"></i> Certificate Not Found' +
                                '</h3>' +
                                '<p>' + escapeHtml(data.message || 'Certificate not found or has been revoked') + '</p>' +
                                '<ul style="margin: 16px 0; padding-left: 20px;">' +
                                    '<li>Invalid or incorrect certificate number</li>' +
                                    '<li>Certificate has been revoked or cancelled</li>' +
                                    '<li>Certificate not found in government records</li>' +
                                '</ul>' +
                                '<div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--light-gray);">' +
                                    '<small><i class="fas fa-exclamation-triangle"></i> If you believe this is an error, please contact the issuing authority</small>' +
                                '</div>' +
                            '</div>';
                    }
                })
                .catch(function() {
                    document.getElementById('loadingState').style.display = 'none';
                    alert('Verification failed. Please try again.');
                });
        }

        function escapeHtml(text) {
            if (!text) return '';
            var div = document.createElement('div');
            div.appendChild(document.createTextNode(text));
            return div.innerHTML;
        }

        function startQRScanner() {
            alert('QR Scanner functionality would be implemented here using device camera API');
        }

        // Allow Enter key to trigger verification
        document.getElementById('certNumber').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                verifyCertificate();
            }
        });

        // Auto-verify if cert number is pre-filled (from QR code)
        <?php if (!empty($prefillCert)) { ?>
        window.addEventListener('load', function() {
            verifyCertificate();
        });
        <?php } ?>
    </script>
    <?php renderGovFooter(); ?>
</body>
</html>
