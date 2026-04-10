<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (!isset($_SESSION['OBCMSaid']) || empty($_SESSION['OBCMSaid'])) {
  header('location:logout.php');
  } else{
    if(isset($_POST['submit']))
  {
    $adminid=$_SESSION['OBCMSaid'];
    $AName=$_POST['adminname'];
  $mobno=$_POST['mobilenumber'];
  $email=$_POST['email'];
  $sql="update tbladmin set AdminName=:adminname,MobileNumber=:mobilenumber,Email=:email where ID=:aid";
     $query = $dbh->prepare($sql);
     $query->bindParam(':adminname',$AName,PDO::PARAM_STR);
     $query->bindParam(':email',$email,PDO::PARAM_STR);
     $query->bindParam(':mobilenumber',$mobno,PDO::PARAM_STR);
     $query->bindParam(':aid',$adminid,PDO::PARAM_STR);
$query->execute();

        echo '<script>alert("Profile updated successfully")</script>';
         echo "<script>window.location.href ='profile.php'</script>";
     

  }
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile | Government of India</title>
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

        .profile-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
            margin-bottom: 2rem;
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

        .form-control:read-only {
            background-color: var(--bg-light);
            color: var(--text-light);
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
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(11, 61, 145, 0.3);
            color: white;
        }

        .profile-info {
            background: var(--bg-light);
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-value {
            color: var(--text-light);
            font-weight: 500;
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

        .row {
            margin: 0 -0.75rem;
        }

        .col-md-6 {
            padding: 0 0.75rem;
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }
            
            .form-control {
                padding: 0.6rem 0.8rem;
            }
            
            .btn-update {
                width: 100%;
                justify-content: center;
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
                    <li class="breadcrumb-item active">Admin Profile</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="main-content">
        <div class="container">
            <a href="dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>

            <?php
            $sql="SELECT * from tbladmin";
            $query = $dbh -> prepare($sql);
            $query->execute();
            $results=$query->fetchAll(PDO::FETCH_OBJ);
            
            if($query->rowCount() > 0) {
                foreach($results as $row) {
            ?>

            <div class="profile-card">
                <div class="card-header">
                    <h3><i class="fas fa-user-shield me-2"></i>Administrator Profile</h3>
                </div>
                
                <div class="card-body">
                    <div class="profile-info">
                        <div class="info-item">
                            <span class="info-label">
                                <i class="fas fa-calendar-plus"></i>
                                Registration Date
                            </span>
                            <span class="info-value"><?php echo $row->AdminRegdate; ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">
                                <i class="fas fa-user"></i>
                                Username
                            </span>
                            <span class="info-value"><?php echo $row->UserName; ?></span>
                        </div>
                    </div>

                    <form method="post">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="adminname" class="form-label">
                                        <i class="fas fa-user"></i>
                                        Administrator Name
                                    </label>
                                    <input type="text" class="form-control" id="adminname" name="adminname" 
                                           value="<?php echo $row->AdminName; ?>" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="username" class="form-label">
                                        <i class="fas fa-at"></i>
                                        Username
                                    </label>
                                    <input type="text" class="form-control" id="username" name="username" 
                                           value="<?php echo $row->UserName; ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope"></i>
                                        Email Address
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo $row->Email; ?>" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mobilenumber" class="form-label">
                                        <i class="fas fa-phone"></i>
                                        Mobile Number
                                    </label>
                                    <input type="text" class="form-control" id="mobilenumber" name="mobilenumber" 
                                           value="<?php echo $row->MobileNumber; ?>" required maxlength="10" 
                                           pattern="[0-9]{10}" title="Please enter a valid 10-digit mobile number">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="regdate" class="form-label">
                                        <i class="fas fa-calendar"></i>
                                        Registration Date
                                    </label>
                                    <input type="text" class="form-control" id="regdate" 
                                           value="<?php echo $row->AdminRegdate; ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="change-password.php" class="btn btn-outline-secondary">
                                <i class="fas fa-key me-2"></i>Change Password
                            </a>
                            <button type="submit" name="submit" class="btn-update">
                                <i class="fas fa-save"></i>
                                Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <?php 
                }
            }
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const mobile = document.getElementById('mobilenumber').value;
            const email = document.getElementById('email').value;
            
            // Mobile number validation
            if (!/^[0-9]{10}$/.test(mobile)) {
                e.preventDefault();
                alert('Please enter a valid 10-digit mobile number');
                return;
            }
            
            // Email validation
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address');
                return;
            }
        });
    </script>
</body>
</html>
<?php } ?>