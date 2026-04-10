<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('../includes/email-helper.php');
include('../includes/email-templates.php');
include('../includes/gov-ui-components.php');

// Redirect if no registration temp data in session
if (!isset($_SESSION['reg_temp']) || empty($_SESSION['reg_temp'])) {
    header('Location: register.php');
    exit;
}

$regData = $_SESSION['reg_temp'];
$maskedEmail = preg_replace('/^(.{2})(.*)(@.*)$/', '$1***$3', $regData['email']);
$msg = '';
$msgType = '';

// Handle OTP verification
if (isset($_POST['verify_otp'])) {
    $otpInput = trim($_POST['otp_code']);

    if (strlen($otpInput) !== 6 || !ctype_digit($otpInput)) {
        $msg = 'Please enter a valid 6-digit OTP.';
        $msgType = 'error';
    } else {
        $verified = verifyOTP($dbh, $regData['email'], $otpInput, 'Registration');

        if ($verified) {
            // Insert user into database
            $sql = "INSERT INTO tbl_users_enhanced(first_name, last_name, email, mobile_number, password_hash, address)
                    VALUES(:fname, :lname, :email, :mobno, :password, :address)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':fname', $regData['fname'], PDO::PARAM_STR);
            $query->bindParam(':lname', $regData['lname'], PDO::PARAM_STR);
            $query->bindParam(':email', $regData['email'], PDO::PARAM_STR);
            $query->bindParam(':mobno', $regData['mobno'], PDO::PARAM_STR);
            $query->bindParam(':password', $regData['password_hash'], PDO::PARAM_STR);
            $query->bindParam(':address', $regData['address'], PDO::PARAM_STR);
            $query->execute();

            $lastId = $dbh->lastInsertId();
            if ($lastId > 0) {
                // Clear session temp data
                unset($_SESSION['reg_temp']);
                $_SESSION['reg_success'] = 'Registration successful! Your email has been verified. Please login with your credentials.';
                header('Location: login.php');
                exit;
            } else {
                $msg = 'Something went wrong during registration. Please try again.';
                $msgType = 'error';
            }
        } else {
            $msg = 'Invalid or expired OTP. Please try again or request a new one.';
            $msgType = 'error';
        }
    }
}

// Handle resend OTP
if (isset($_POST['resend_otp'])) {
    $otpCode = generateOTP();
    storeOTP($dbh, null, $regData['email'], $regData['mobno'], $otpCode, 'Registration');
    sendEmail($regData['email'], 'Registration OTP - ' . SITE_NAME, getRegistrationOTPEmail($regData['fname'], $otpCode));
    $msg = 'A new OTP has been sent to your email address.';
    $msgType = 'success';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP - Official Birth & Death Certificate Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .otp-container { max-width: 480px; margin: 80px auto; padding: 24px; }
        .otp-card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); text-align: center; }
        .otp-icon { width: 80px; height: 80px; background: var(--secondary-teal, #0F8B8D); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; }
        .otp-icon i { font-size: 32px; color: white; }
        .otp-input {
            width: 100%;
            max-width: 280px;
            margin: 24px auto;
            padding: 16px;
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 12px;
            text-align: center;
            border: 2px solid #E5E7EB;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.3s;
        }
        .otp-input:focus { border-color: #0B3D91; box-shadow: 0 0 0 3px rgba(11,61,145,0.1); }
        .masked-email { color: #0F8B8D; font-weight: 600; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-error { background: #FFEBEE; color: #D32F2F; border: 1px solid #FFCDD2; }
        .alert-success { background: #E8F5E9; color: #2E7D32; border: 1px solid #C8E6C9; }
        .resend-section { margin-top: 24px; font-size: 14px; color: #666; }
        .resend-link { color: #0F8B8D; font-weight: 600; cursor: pointer; border: none; background: none; font-size: 14px; text-decoration: underline; }
        .resend-link:disabled { color: #999; cursor: not-allowed; text-decoration: none; }
        .countdown { color: #999; font-size: 13px; }
        .btn-verify {
            display: inline-block;
            background: #0B3D91;
            color: white;
            border: none;
            padding: 14px 48px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
            max-width: 280px;
        }
        .btn-verify:hover { background: #092d6e; }
        .back-link { display: inline-block; margin-top: 20px; color: #666; font-size: 13px; text-decoration: none; }
        .back-link:hover { color: #0B3D91; }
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
                    <img src="../img/gov-emblem.png" alt="Government Emblem" class="emblem">
                    <div class="logo-text">
                        <h1>Government of India</h1>
                        <p>Ministry of Home Affairs</p>
                    </div>
                </div>
                <div class="header-actions">
                    <a href="../gov-index.php" class="btn btn-outline">Back to Home</a>
                </div>
            </div>
        </div>
    </header>

    <div class="otp-container">
        <div class="otp-card">
            <div class="otp-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h2 style="color: #0B3D91; margin: 0 0 8px;">Email Verification</h2>
            <p style="color: #666; margin: 0 0 8px; font-size: 14px;">Enter the 6-digit OTP sent to your email</p>
            <p style="margin: 0;"><span class="masked-email"><?php echo htmlspecialchars($maskedEmail); ?></span></p>

            <?php if (!empty($msg)): ?>
                <div class="alert alert-<?php echo $msgType; ?>" style="margin-top: 20px;">
                    <?php if ($msgType === 'error'): ?>
                        <i class="fas fa-exclamation-circle"></i>
                    <?php else: ?>
                        <i class="fas fa-check-circle"></i>
                    <?php endif; ?>
                    <?php echo htmlspecialchars($msg); ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="otpForm">
                <input type="text"
                       name="otp_code"
                       class="otp-input"
                       maxlength="6"
                       pattern="[0-9]{6}"
                       inputmode="numeric"
                       autocomplete="one-time-code"
                       placeholder="------"
                       required
                       autofocus>

                <div>
                    <button type="submit" name="verify_otp" class="btn-verify">
                        <i class="fas fa-check-circle"></i> Verify OTP
                    </button>
                </div>
            </form>

            <div class="resend-section">
                <p>Didn't receive the OTP?</p>
                <form method="POST" style="display: inline;">
                    <button type="submit" name="resend_otp" id="resendBtn" class="resend-link" disabled>
                        Resend OTP
                    </button>
                </form>
                <p class="countdown" id="countdownText">Resend available in <span id="timer">60</span>s</p>
            </div>

            <a href="register.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Registration
            </a>
        </div>
    </div>

    <script>
        // OTP input - only allow digits
        document.querySelector('.otp-input').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Countdown timer for resend
        (function() {
            var seconds = 60;
            var timerEl = document.getElementById('timer');
            var countdownText = document.getElementById('countdownText');
            var resendBtn = document.getElementById('resendBtn');

            var interval = setInterval(function() {
                seconds--;
                timerEl.textContent = seconds;

                if (seconds <= 0) {
                    clearInterval(interval);
                    countdownText.style.display = 'none';
                    resendBtn.disabled = false;
                }
            }, 1000);
        })();
    </script>
</body>
</html>
