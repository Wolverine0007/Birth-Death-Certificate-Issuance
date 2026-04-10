<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    
    $sql = "SELECT ID FROM tbladmin WHERE UserName=:username and Password=:password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':username', $username, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    
    if($query->rowCount() > 0) {
        foreach ($results as $result) {
            $_SESSION['OBCMSaid'] = $result->ID;
        }
        $_SESSION['alogin'] = $_POST['username'];
        echo "<script type='text/javascript'> document.location ='dashboard.php'; </script>";
    } else {
        echo "<script>alert('Invalid Details');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Official Birth & Death Certificate Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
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
</head>
<body>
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
                    <i class="fas fa-user-shield"></i>
                </div>
                <h1>Admin Login</h1>
                <p>Authorized personnel only - Access the administrative panel</p>
            </div>
            
            <form method="POST">
                <div class="form-group">
                    <label class="form-label required">Username</label>
                    <input type="text" name="username" class="form-input" required placeholder="Enter admin username">
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Password</label>
                    <input type="password" name="password" class="form-input" required placeholder="Enter admin password">
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="login" class="btn btn-primary">Login to Admin Panel</button>
                </div>
                
                <div style="text-align: center; margin-top: 24px;">
                    <p><a href="forgot-password.php" style="color: var(--secondary-teal);">Forgot Password?</a></p>
                    <p style="font-size: 12px; color: var(--dark-slate); opacity: 0.7;">
                        This is a secure government system. Unauthorized access is prohibited.
                    </p>
                </div>
            </form>
        </div>
        
        <!-- Security Notice -->
        <div style="background: white; padding: 24px; border-radius: 12px; margin-top: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h4 style="color: var(--primary-navy); margin-bottom: 16px;">
                <i class="fas fa-shield-alt"></i> Security Notice
            </h4>
            <ul style="margin: 0; padding-left: 20px; color: var(--dark-slate);">
                <li>All login attempts are monitored and logged</li>
                <li>Use strong passwords and keep them confidential</li>
                <li>Report any suspicious activity immediately</li>
                <li>Logout properly after completing your work</li>
            </ul>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>