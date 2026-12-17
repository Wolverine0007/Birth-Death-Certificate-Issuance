<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('../includes/gov-ui-components.php');

if(isset($_POST['login'])) {
    $mobno = trim($_POST['mobno']);
    $passwordInput = $_POST['password'];

    // Fetch user by mobile number
    $sql = "SELECT id, password_hash FROM tbl_users_enhanced WHERE mobile_number=:mobno";
    $query = $dbh->prepare($sql);
    $query->bindParam(':mobno', $mobno, PDO::PARAM_STR);
    $query->execute();

    if($query->rowCount() > 0) {
        $result = $query->fetch(PDO::FETCH_OBJ);
        $authenticated = false;

        // Try password_verify first (for new registrations)
        if (password_verify($passwordInput, $result->password_hash)) {
            $authenticated = true;
        }
        // Fallback: check MD5 for migrated users
        elseif (md5($passwordInput) === $result->password_hash) {
            $authenticated = true;
            // Auto-upgrade to bcrypt hash
            $newHash = password_hash($passwordInput, PASSWORD_DEFAULT);
            $updateSql = "UPDATE tbl_users_enhanced SET password_hash=:hash WHERE id=:id";
            $updateQuery = $dbh->prepare($updateSql);
            $updateQuery->execute([':hash' => $newHash, ':id' => $result->id]);
        }

        if ($authenticated) {
            $_SESSION['OBCMSuid'] = $result->id;
            $_SESSION['login'] = $mobno;

            // Update last login
            $dbh->prepare("UPDATE tbl_users_enhanced SET last_login_at=NOW(), last_login_ip=:ip, failed_login_attempts=0 WHERE id=:id")
                ->execute([':ip' => $_SERVER['REMOTE_ADDR'] ?? null, ':id' => $result->id]);

            logAuditTrail($dbh, $result->id, 'USER_LOGIN', 'tbl_users_enhanced', $result->id);
            echo "<script type='text/javascript'> document.location ='dashboard.php'; </script>";
        } else {
            // Increment failed attempts
            $dbh->prepare("UPDATE tbl_users_enhanced SET failed_login_attempts = failed_login_attempts + 1 WHERE id=:id")
                ->execute([':id' => $result->id]);
            echo "<script>alert('Invalid password. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('No account found with this mobile number.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citizen Login - Official Birth & Death Certificate Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .login-container { max-width: 500px; margin: 80px auto; padding: 24px; }
        .login-form { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .login-header { text-align: center; margin-bottom: 32px; }
        .login-icon { width: 80px; height: 80px; background: var(--secondary-teal); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; }
        .login-icon i { font-size: 32px; color: white; }
        .form-actions { display: flex; gap: 16px; margin-top: 24px; }
        .form-actions .btn { flex: 1; }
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
                    <a href="../gov-index.php" class="btn btn-outline">Back to Home</a>
                </div>
            </div>
        </div>
    </header>

    <div class="login-container">
        <div class="login-form">
            <div class="login-header">
                <div class="login-icon">
                    <i class="fas fa-user"></i>
                </div>
                <h1>Citizen Login</h1>
                <p>Access your birth and death certificate applications</p>
            </div>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label required">Mobile Number</label>
                    <input type="tel" name="mobno" class="form-input" required placeholder="Enter your registered mobile number" pattern="[0-9]{10}">
                </div>

                <div class="form-group">
                    <label class="form-label required">Password</label>
                    <input type="password" name="password" class="form-input" required placeholder="Enter your password">
                </div>

                <div class="form-actions">
                    <button type="submit" name="login" class="btn btn-primary">Login</button>
                </div>

                <div style="text-align: center; margin-top: 24px;">
                    <p>Don't have an account? <a href="register.php" style="color: var(--secondary-teal);">Register here</a></p>
                    <p><a href="forgot-password.php" style="color: var(--secondary-teal);">Forgot Password?</a></p>
                </div>
            </form>
        </div>
    </div>

    <?php renderGovFooter(); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>
