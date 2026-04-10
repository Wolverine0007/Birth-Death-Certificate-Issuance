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
    </style>
</head>
<body>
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
                    <a href="gov-index.php" class="btn btn-outline">Back to Home</a>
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
                <input type="text" id="certificateNumber" class="form-input" placeholder="e.g., BR/2024/123456789">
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
            
            <!-- Verification Result -->
            <div id="verificationResult" style="display: none;"></div>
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
            const certNumber = document.getElementById('certificateNumber').value.trim();
            
            if (!certNumber) {
                alert('Please enter a certificate number');
                return;
            }
            
            // Show loading state
            const resultDiv = document.getElementById('verificationResult');
            resultDiv.style.display = 'block';
            resultDiv.innerHTML = `
                <div class="result-card">
                    <div style="text-align: center;">
                        <i class="fas fa-spinner fa-spin" style="font-size: 24px; color: var(--secondary-teal);"></i>
                        <p>Verifying certificate...</p>
                    </div>
                </div>
            `;
            
            // Simulate API call (replace with actual verification logic)
            setTimeout(() => {
                // Mock verification result
                const isValid = Math.random() > 0.3; // 70% chance of valid certificate
                
                if (isValid) {
                    resultDiv.innerHTML = `
                        <div class="result-card result-valid">
                            <h3 style="color: var(--success-green); margin-bottom: 16px;">
                                <i class="fas fa-check-circle"></i> Certificate Valid
                            </h3>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                                <div>
                                    <strong>Certificate Number:</strong><br>
                                    ${certNumber}
                                </div>
                                <div>
                                    <strong>Type:</strong><br>
                                    Birth Certificate
                                </div>
                                <div>
                                    <strong>Issued Date:</strong><br>
                                    ${new Date().toLocaleDateString()}
                                </div>
                                <div>
                                    <strong>Status:</strong><br>
                                    <span style="color: var(--success-green);">Active</span>
                                </div>
                                <div>
                                    <strong>Issued By:</strong><br>
                                    Registrar Office, Delhi
                                </div>
                                <div>
                                    <strong>Verification Date:</strong><br>
                                    ${new Date().toLocaleString()}
                                </div>
                            </div>
                            <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--light-gray);">
                                <small><i class="fas fa-info-circle"></i> This certificate is genuine and issued by the Government of India</small>
                            </div>
                        </div>
                    `;
                } else {
                    resultDiv.innerHTML = `
                        <div class="result-card result-invalid">
                            <h3 style="color: var(--error-red); margin-bottom: 16px;">
                                <i class="fas fa-times-circle"></i> Certificate Invalid
                            </h3>
                            <p>The certificate number "${certNumber}" could not be verified. This may indicate:</p>
                            <ul style="margin: 16px 0; padding-left: 20px;">
                                <li>Invalid or incorrect certificate number</li>
                                <li>Certificate has been revoked or cancelled</li>
                                <li>Certificate not found in government records</li>
                            </ul>
                            <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--light-gray);">
                                <small><i class="fas fa-exclamation-triangle"></i> If you believe this is an error, please contact the issuing authority</small>
                            </div>
                        </div>
                    `;
                }
            }, 2000);
        }
        
        function startQRScanner() {
            alert('QR Scanner functionality would be implemented here using device camera API');
            // In a real implementation, this would use getUserMedia() API
            // to access camera and a QR code scanning library
        }
        
        // Allow Enter key to trigger verification
        document.getElementById('certificateNumber').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                verifyCertificate();
            }
        });
    </script>
</body>
</html>