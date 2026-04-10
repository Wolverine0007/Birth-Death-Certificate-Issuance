<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (!isset($_SESSION['OBCMSuid']) || empty($_SESSION['OBCMSuid'])) {
  header('location:logout.php');
} else {
    
if(isset($_POST['submit'])) {
    $uid = $_SESSION['OBCMSuid'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $mobno = $_POST['mobno'];
    $address = $_POST['address'];

    $sql = "UPDATE tbl_users_enhanced SET first_name=:fname, last_name=:lname, email=:email, mobile_number=:mobno, address=:address WHERE id=:uid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':fname', $fname, PDO::PARAM_STR);
    $query->bindParam(':lname', $lname, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':mobno', $mobno, PDO::PARAM_STR);
    $query->bindParam(':address', $address, PDO::PARAM_STR);
    $query->bindParam(':uid', $uid, PDO::PARAM_STR);
    $query->execute();

    echo '<script>alert("Profile updated successfully.");</script>';
}

// Get user details
$uid = $_SESSION['OBCMSuid'];
$sql = "SELECT id, first_name, last_name, email, mobile_number, address, created_at FROM tbl_users_enhanced WHERE id=:uid";
$query = $dbh->prepare($sql);
$query->bindParam(':uid', $uid, PDO::PARAM_STR);
$query->execute();
$result = $query->fetch(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Official Birth & Death Certificate Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .profile-container { max-width: 800px; margin: 0 auto; padding: 24px; }
        .profile-header { background: white; padding: 32px; border-radius: 12px; margin-bottom: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .profile-avatar { width: 100px; height: 100px; background: var(--secondary-teal); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }
        .profile-avatar i { font-size: 40px; color: white; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px; margin-top: 24px; }
        .stat-item { text-align: center; padding: 16px; background: var(--neutral-bg); border-radius: 8px; }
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
                    <a href="dashboard.php" class="btn btn-outline">Back to Dashboard</a>
                    <a href="logout.php" class="btn btn-primary">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <div class="profile-container">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="fas fa-user"></i>
            </div>
            <h1><?php echo $result->first_name . ' ' . $result->last_name; ?></h1>
            <p>Citizen ID: <?php echo str_pad($result->id, 8, '0', STR_PAD_LEFT); ?></p>
            <p style="color: var(--dark-slate); opacity: 0.7;">Member since <?php echo date('F Y', strtotime($result->created_at)); ?></p>
            
            <?php
            // Get user statistics
            $sql_stats = "SELECT
                (SELECT COUNT(*) FROM tbl_birth_applications WHERE user_id=:uid) as birth_apps,
                (SELECT COUNT(*) FROM tbl_death_applications WHERE user_id=:uid) as death_apps,
                (SELECT COUNT(*) FROM tbl_birth_applications WHERE user_id=:uid AND status='Approved') +
                (SELECT COUNT(*) FROM tbl_death_applications WHERE user_id=:uid AND status='Approved') as approved_apps";
            $query_stats = $dbh->prepare($sql_stats);
            $query_stats->bindParam(':uid', $uid, PDO::PARAM_STR);
            $query_stats->execute();
            $stats = $query_stats->fetch(PDO::FETCH_OBJ);
            ?>
            
            <div class="stats-row">
                <div class="stat-item">
                    <h3><?php echo $stats->birth_apps; ?></h3>
                    <p>Birth Applications</p>
                </div>
                <div class="stat-item">
                    <h3><?php echo $stats->death_apps; ?></h3>
                    <p>Death Applications</p>
                </div>
                <div class="stat-item">
                    <h3><?php echo $stats->approved_apps; ?></h3>
                    <p>Approved Certificates</p>
                </div>
            </div>
        </div>

        <!-- Profile Form -->
        <div class="form-container">
            <h2>Update Profile Information</h2>
            <p>Keep your profile information up to date for better service delivery.</p>
            
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label required">First Name</label>
                        <input type="text" name="fname" class="form-input" value="<?php echo $result->first_name; ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label required">Last Name</label>
                        <input type="text" name="lname" class="form-input" value="<?php echo $result->last_name; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label required">Email Address</label>
                    <input type="email" name="email" class="form-input" value="<?php echo $result->email; ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label required">Mobile Number</label>
                    <input type="tel" name="mobno" class="form-input" value="<?php echo $result->mobile_number; ?>" required pattern="[0-9]{10}">
                </div>

                <div class="form-group">
                    <label class="form-label required">Address</label>
                    <textarea name="address" class="form-input" rows="3" required><?php echo $result->address; ?></textarea>
                </div>
                
                <div style="text-align: center; margin-top: 32px;">
                    <button type="submit" name="submit" class="btn btn-primary btn-large">Update Profile</button>
                    <a href="change-password.php" class="btn btn-outline btn-large">Change Password</a>
                </div>
            </form>
        </div>

        <!-- Account Security -->
        <div class="form-container" style="margin-top: 24px;">
            <h3>Account Security</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-top: 16px;">
                <div style="padding: 16px; border: 1px solid var(--light-gray); border-radius: 8px;">
                    <h4><i class="fas fa-lock" style="color: var(--secondary-teal);"></i> Password</h4>
                    <p>Last changed: Never</p>
                    <a href="change-password.php" class="btn btn-outline" style="margin-top: 8px;">Change Password</a>
                </div>
                <div style="padding: 16px; border: 1px solid var(--light-gray); border-radius: 8px;">
                    <h4><i class="fas fa-mobile-alt" style="color: var(--secondary-teal);"></i> Mobile Verification</h4>
                    <p>Status: <span style="color: var(--success-green);">Verified</span></p>
                    <button class="btn btn-outline" style="margin-top: 8px;" disabled>Verified</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>
<?php } ?>