<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
error_reporting(0);
if (!isset($_SESSION['OBCMSaid']) || empty($_SESSION['OBCMSaid'])) {
  header('location:logout.php');
  } else{
if(isset($_POST['submit']))
{
$adminid=$_SESSION['OBCMSaid'];
$cpassword=md5($_POST['currentpassword']);
$newpassword=md5($_POST['newpassword']);
$sql ="SELECT ID FROM tbladmin WHERE ID=:adminid and Password=:cpassword";
$query= $dbh -> prepare($sql);
$query-> bindParam(':adminid', $adminid, PDO::PARAM_STR);
$query-> bindParam(':cpassword', $cpassword, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);

if($query -> rowCount() > 0)
{
$con="update tbladmin set Password=:newpassword where ID=:adminid";
$chngpwd1 = $dbh->prepare($con);
$chngpwd1-> bindParam(':adminid', $adminid, PDO::PARAM_STR);
$chngpwd1-> bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
$chngpwd1->execute();

echo '<script>alert("Password changed successfully")</script>';
echo "<script>window.location.href ='change-password.php'</script>";
} else {
echo '<script>alert("Current password is incorrect")</script>';
}

}

  ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password | Government of India</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #0B3D91;
            --primary-teal: #0F8B8D;
            --accent-gold: #D4AF37;
            --text-dark: #2C3E50;
            --text-light: #6C757D;
            --bg-light: #F8F9FA;
            --border-color: #E9ECEF;
            --success-green: #28A745;
            --warning-orange: #FD7E14;
            --danger-red: #DC3545;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--bg-light) 0%, #ffffff 100%);
            color: var(--text-dark);
            line-height: 1.6;
        }

        .gov-header {
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--primary-teal) 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .gov-header h1 {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
        }

        .breadcrumb-nav {
            background: white;
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .breadcrumb {
            background: none;
            padding: 0;
            margin: 0;
        }

        .breadcrumb-item a {
            color: var(--primary-teal);
            text-decoration: none;
        }

        .main-content {
            padding: 2rem 0;
        }

        .password-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
            max-width: 600px;
            margin: 0 auto;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--primary-teal) 100%);
            color: white;
            padding: 1.5rem;
            border: none;
        }

        .card-header h3 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .card-body {
            padding: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-control {
            border: 2px solid var(--border-color);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-teal);
            box-shadow: 0 0 0 0.2rem rgba(15, 139, 141, 0.25);
        }

        .password-strength {
            margin-top: 0.5rem;
            font-size: 0.875rem;
        }

        .strength-weak {
            color: var(--danger-red);
        }

        .strength-medium {
            color: var(--warning-orange);
        }

        .strength-strong {
            color: var(--success-green);
        }

        .btn-update {
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--primary-teal) 100%);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            width: 100%;
            justify-content: center;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(11, 61, 145, 0.3);
            color: white;
        }

        .security-tips {
            background: var(--bg-light);
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .security-tips h5 {
            color: var(--primary-navy);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .security-tips ul {
            margin: 0;
            padding-left: 1.5rem;
        }

        .security-tips li {
            margin-bottom: 0.5rem;
            color: var(--text-light);
        }

        .back-btn {
            background: var(--text-light);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .back-btn:hover {
            background: var(--text-dark);
            color: white;
            text-decoration: none;
        }

        .password-input-group {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-light);
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }
            
            .form-control {
                padding: 0.6rem 0.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="gov-header">
        <div class="container">
            <div class="d-flex align-items-center">
                <img src="../img/gov_emblem.png" alt="Government Emblem" style="height: 40px; margin-right: 1rem;">
                <h1>Government of India - Birth & Death Registration System</h1>
            </div>
        </div>
    </div>

    <div class="breadcrumb-nav">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="profile.php">Profile</a></li>
                    <li class="breadcrumb-item active">Change Password</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="main-content">
        <div class="container">
            <a href="profile.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Profile
            </a>

            <div class="password-card">
                <div class="card-header">
                    <h3><i class="fas fa-key me-2"></i>Change Password</h3>
                </div>
                
                <div class="card-body">
                    <div class="security-tips">
                        <h5><i class="fas fa-shield-alt"></i>Password Security Guidelines</h5>
                        <ul>
                            <li>Use at least 8 characters with a mix of letters, numbers, and symbols</li>
                            <li>Avoid using personal information or common words</li>
                            <li>Don't reuse passwords from other accounts</li>
                            <li>Change your password regularly for better security</li>
                        </ul>
                    </div>

                    <form method="post" onsubmit="return validatePassword();" name="changepassword">
                        <div class="form-group">
                            <label for="currentpassword" class="form-label">
                                <i class="fas fa-lock"></i>
                                Current Password
                            </label>
                            <div class="password-input-group">
                                <input type="password" class="form-control" id="currentpassword" name="currentpassword" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('currentpassword')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="newpassword" class="form-label">
                                <i class="fas fa-key"></i>
                                New Password
                            </label>
                            <div class="password-input-group">
                                <input type="password" class="form-control" id="newpassword" name="newpassword" 
                                       required onkeyup="checkPasswordStrength()">
                                <button type="button" class="password-toggle" onclick="togglePassword('newpassword')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div id="passwordStrength" class="password-strength"></div>
                        </div>

                        <div class="form-group">
                            <label for="confirmpassword" class="form-label">
                                <i class="fas fa-check-circle"></i>
                                Confirm New Password
                            </label>
                            <div class="password-input-group">
                                <input type="password" class="form-control" id="confirmpassword" name="confirmpassword" 
                                       required onkeyup="checkPasswordMatch()">
                                <button type="button" class="password-toggle" onclick="togglePassword('confirmpassword')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div id="passwordMatch" class="password-strength"></div>
                        </div>

                        <button type="submit" name="submit" class="btn-update">
                            <i class="fas fa-save"></i>
                            Change Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const button = field.nextElementSibling;
            const icon = button.querySelector('i');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function checkPasswordStrength() {
            const password = document.getElementById('newpassword').value;
            const strengthDiv = document.getElementById('passwordStrength');
            
            let strength = 0;
            let feedback = '';
            
            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            switch (strength) {
                case 0:
                case 1:
                case 2:
                    strengthDiv.className = 'password-strength strength-weak';
                    feedback = '⚠️ Weak password';
                    break;
                case 3:
                case 4:
                    strengthDiv.className = 'password-strength strength-medium';
                    feedback = '⚡ Medium strength password';
                    break;
                case 5:
                    strengthDiv.className = 'password-strength strength-strong';
                    feedback = '✅ Strong password';
                    break;
            }
            
            strengthDiv.textContent = feedback;
        }

        function checkPasswordMatch() {
            const newPassword = document.getElementById('newpassword').value;
            const confirmPassword = document.getElementById('confirmpassword').value;
            const matchDiv = document.getElementById('passwordMatch');
            
            if (confirmPassword === '') {
                matchDiv.textContent = '';
                return;
            }
            
            if (newPassword === confirmPassword) {
                matchDiv.className = 'password-strength strength-strong';
                matchDiv.textContent = '✅ Passwords match';
            } else {
                matchDiv.className = 'password-strength strength-weak';
                matchDiv.textContent = '❌ Passwords do not match';
            }
        }

        function validatePassword() {
            const newPassword = document.getElementById('newpassword').value;
            const confirmPassword = document.getElementById('confirmpassword').value;
            
            if (newPassword !== confirmPassword) {
                alert('New Password and Confirm Password do not match');
                document.getElementById('confirmpassword').focus();
                return false;
            }
            
            if (newPassword.length < 6) {
                alert('Password must be at least 6 characters long');
                document.getElementById('newpassword').focus();
                return false;
            }
            
            return true;
        }
    </script>
</body>
</html>
<?php } ?>