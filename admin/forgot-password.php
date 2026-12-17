<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('../includes/gov-ui-components.php');

if(isset($_POST['submit'])) {
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $newpassword = md5($_POST['newpassword']);
    
    $sql = "SELECT Email FROM tbladmin WHERE Email=:email and MobileNumber=:mobile";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
    $query->execute();
    
    if($query->rowCount() > 0) {
        $con = "update tbladmin set Password=:newpassword where Email=:email and MobileNumber=:mobile";
        $chngpwd1 = $dbh->prepare($con);
        $chngpwd1->bindParam(':email', $email, PDO::PARAM_STR);
        $chngpwd1->bindParam(':mobile', $mobile, PDO::PARAM_STR);
        $chngpwd1->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
        
        if($chngpwd1->execute()) {
            echo "<script>alert('Your Password was successfully changed'); document.location='login.php';</script>";
        } else {
            echo "<script>alert('Something went wrong. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('Email address or mobile number is invalid.');</script>"; 
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .login-container { max-width: 500px; margin: 80px auto; padding: 24px; }
        .login-form { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .login-header { text-align: center; margin-bottom: 32px; }
        .login-icon { width: 80px; height: 80px; background: var(--primary-navy); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; }
        .login-icon i { font-size: 32px; color: white; }
        .form-actions { display: flex; gap: 16px; margin-top: 24px; }
        .form-actions .btn { flex: 1; }
    </style>
    <script type="text/javascript">
    function valid() {
        if(document.chngpwd.newpassword.value != document.chngpwd.confirmpassword.value) {
            alert("New Password and Confirm Password fields do not match!");
            document.chngpwd.confirmpassword.focus();
            return false;
        }
        return true;
    }
    </script>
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
                        <p>Ministry of Home Affairs - Admin Panel</p>
                    </div>
                </div>
                <div class="header-actions">
                    <a href="login.php" class="btn btn-outline">Back to Login</a>
                </div>
            </div>
        </div>
    </header>

    <div class="login-container">
        <div class="login-form">
            <div class="login-header">
                <div class="login-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h1>Forgot Password</h1>
                <p>Reset admin panel credentials</p>
            </div>

            <form method="POST" name="chngpwd" onSubmit="return valid();">
                <div class="form-group">
                    <label class="form-label required">Email Address</label>
                    <input type="email" name="email" class="form-input" required placeholder="Enter admin email address">
                </div>

                <div class="form-group">
                    <label class="form-label required">Mobile Number</label>
                    <input type="tel" name="mobile" class="form-input" required placeholder="Enter admin mobile number" pattern="[0-9]{10}">
                </div>

                <div class="form-group">
                    <label class="form-label required">New Password</label>
                    <input type="password" name="newpassword" class="form-input" required placeholder="Enter new password" minlength="6">
                </div>

                <div class="form-group">
                    <label class="form-label required">Confirm Password</label>
                    <input type="password" name="confirmpassword" class="form-input" required placeholder="Confirm new password" minlength="6">
                </div>

                <div class="form-actions">
                    <button type="submit" name="submit" class="btn btn-primary">Reset Password</button>
                </div>

                <div style="text-align: center; margin-top: 24px;">
                    <p>Remembered password? <a href="login.php" style="color: var(--secondary-teal);">Sign In</a></p>
                </div>
            </form>
        </div>
    </div>

    <?php renderGovFooter(); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>