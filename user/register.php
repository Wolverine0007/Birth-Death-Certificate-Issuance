<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['submit'])) {
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $email = trim($_POST['email']);
    $mobno = trim($_POST['mobno']);
    $address = trim($_POST['address']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if mobile or email already exists
    $ret = "SELECT id FROM tbl_users_enhanced WHERE mobile_number=:mobno OR email=:email";
    $query = $dbh->prepare($ret);
    $query->bindParam(':mobno', $mobno, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->execute();

    if($query->rowCount() == 0) {
        $sql = "INSERT INTO tbl_users_enhanced(first_name, last_name, email, mobile_number, password_hash, address)
                VALUES(:fname, :lname, :email, :mobno, :password, :address)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':fname', $fname, PDO::PARAM_STR);
        $query->bindParam(':lname', $lname, PDO::PARAM_STR);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->bindParam(':mobno', $mobno, PDO::PARAM_STR);
        $query->bindParam(':password', $password, PDO::PARAM_STR);
        $query->bindParam(':address', $address, PDO::PARAM_STR);
        $query->execute();

        $LastInsertId = $dbh->lastInsertId();
        if ($LastInsertId > 0) {
            logAuditTrail($dbh, $LastInsertId, 'USER_REGISTRATION', 'tbl_users_enhanced', $LastInsertId);
            echo '<script>alert("Registration successful. Please login with your credentials."); window.location.href="login.php";</script>';
        } else {
            echo '<script>alert("Something went wrong. Please try again.");</script>';
        }
    } else {
        echo '<script>alert("Mobile number or email already exists. Please try with different credentials.");</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citizen Registration - Official Birth & Death Certificate Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .register-container { max-width: 600px; margin: 80px auto; padding: 24px; }
        .register-form { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .register-header { text-align: center; margin-bottom: 32px; }
        .register-icon { width: 80px; height: 80px; background: var(--secondary-teal); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; }
        .register-icon i { font-size: 32px; color: white; }
        .form-actions { display: flex; gap: 16px; margin-top: 24px; }
        .form-actions .btn { flex: 1; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    </style>
</head>
<body>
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

    <div class="register-container">
        <div class="register-form">
            <div class="register-header">
                <div class="register-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h1>Citizen Registration</h1>
                <p>Create your account to access birth and death certificate services</p>
            </div>

            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label required">First Name</label>
                        <input type="text" name="fname" class="form-input" required placeholder="Enter your first name">
                    </div>
                    <div class="form-group">
                        <label class="form-label required">Last Name</label>
                        <input type="text" name="lname" class="form-input" required placeholder="Enter your last name">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label required">Email Address</label>
                    <input type="email" name="email" class="form-input" required placeholder="Enter your email address">
                </div>

                <div class="form-group">
                    <label class="form-label required">Mobile Number</label>
                    <input type="tel" name="mobno" class="form-input" required placeholder="Enter 10-digit mobile number" pattern="[0-9]{10}" maxlength="10">
                </div>

                <div class="form-group">
                    <label class="form-label required">Address</label>
                    <textarea name="address" class="form-input" rows="3" required placeholder="Enter your complete address"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label required">Password</label>
                    <input type="password" name="password" class="form-input" required placeholder="Create a strong password" minlength="6">
                </div>

                <div class="form-group">
                    <label class="form-label required">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-input" required placeholder="Confirm your password" minlength="6">
                </div>

                <div class="form-group">
                    <label class="radio-item">
                        <input type="checkbox" required>
                        I agree to the <a href="#" style="color: var(--secondary-teal);">Terms and Conditions</a> and <a href="#" style="color: var(--secondary-teal);">Privacy Policy</a>
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" name="submit" class="btn btn-primary">Register</button>
                </div>

                <div style="text-align: center; margin-top: 24px;">
                    <p>Already have an account? <a href="login.php" style="color: var(--secondary-teal);">Login here</a></p>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
        // Password confirmation validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.querySelector('input[name="password"]').value;
            const confirmPassword = document.querySelector('input[name="confirm_password"]').value;

            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match. Please try again.');
            }
        });
    </script>
</body>
</html>
