<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['OBCMSaid']==0)) {
  header('location:logout.php');
  } else{
if(isset($_POST['submit']))
  {

$vid = isset($_GET['viewid']) ? $_GET['viewid'] : $_GET['appid'];
    $bookingid=$_GET['bookingid'];
    $status=$_POST['status'];
   $remark=$_POST['remark'];
  
$sql= "update tblapplication set Status=:status,Remark=:remark where ID=:vid";
$query=$dbh->prepare($sql);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->bindParam(':remark',$remark,PDO::PARAM_STR);
$query->bindParam(':vid',$vid,PDO::PARAM_STR);

 $query->execute();

  $_SESSION['success_message'] = "Application status updated successfully";
  header('location:all-birth-application.php');
}

  ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birth Application Details | Government of India</title>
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

        .detail-card {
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

        .application-id {
            background: var(--accent-gold);
            color: var(--primary-navy);
            padding: 0.75rem 1.5rem;
            text-align: center;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .detail-table {
            margin: 0;
        }

        .detail-table th {
            background: var(--bg-light);
            color: var(--text-dark);
            font-weight: 600;
            padding: 1rem;
            border: 1px solid var(--border-color);
            width: 25%;
        }

        .detail-table td {
            padding: 1rem;
            border: 1px solid var(--border-color);
            color: var(--text-dark);
        }

        .section-header {
            background: var(--primary-teal);
            color: white;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            text-align: center;
            font-size: 1.1rem;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .status-verified {
            background: var(--success-green);
            color: white;
        }

        .status-rejected {
            background: var(--danger-red);
            color: white;
        }

        .status-pending {
            background: var(--warning-orange);
            color: white;
        }

        .action-section {
            padding: 2rem;
            text-align: center;
        }

        .btn-action {
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--primary-teal) 100%);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(11, 61, 145, 0.3);
            color: white;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--primary-teal) 100%);
            color: white;
            border: none;
        }

        .form-control:focus {
            border-color: var(--primary-teal);
            box-shadow: 0 0 0 0.2rem rgba(15, 139, 141, 0.25);
        }

        .btn-primary {
            background: var(--primary-teal);
            border-color: var(--primary-teal);
        }

        .btn-primary:hover {
            background: var(--primary-navy);
            border-color: var(--primary-navy);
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

        @media (max-width: 768px) {
            .detail-table th,
            .detail-table td {
                padding: 0.75rem 0.5rem;
                font-size: 0.9rem;
            }
            
            .card-header h3 {
                font-size: 1.1rem;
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
                    <li class="breadcrumb-item"><a href="all-birth-application.php">Birth Applications</a></li>
                    <li class="breadcrumb-item active">Application Details</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="main-content">
        <div class="container">
            <a href="all-birth-application.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Applications
            </a>

            <?php
            $vid = isset($_GET['viewid']) ? $_GET['viewid'] : $_GET['appid'];
            $sql="SELECT tblapplication.*,tbluser.FirstName,tbluser.LastName,tbluser.MobileNumber,tbluser.Address from  tblapplication join  tbluser on tblapplication.UserID=tbluser.ID where tblapplication.ApplicationID=:vid";
            $query = $dbh -> prepare($sql);
            $query-> bindParam(':vid', $vid, PDO::PARAM_STR);
            $query->execute();
            $results=$query->fetchAll(PDO::FETCH_OBJ);

            if($query->rowCount() > 0) {
                foreach($results as $row) {
            ?>

            <div class="detail-card">
                <div class="card-header">
                    <h3><i class="fas fa-baby me-2"></i>Birth Certificate Application Details</h3>
                </div>
                
                <div class="application-id">
                    Application ID: <?php echo $row->ApplicationID; ?>
                </div>

                <table class="table detail-table">
                    <tr>
                        <td colspan="4" class="section-header">
                            <i class="fas fa-user me-2"></i>Applicant Information
                        </td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-user me-2"></i>First Name</th>
                        <td><?php echo $row->FirstName; ?></td>
                        <th><i class="fas fa-user me-2"></i>Last Name</th>
                        <td><?php echo $row->LastName; ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-phone me-2"></i>Mobile Number</th>
                        <td><?php echo $row->MobileNumber; ?></td>
                        <th><i class="fas fa-map-marker-alt me-2"></i>Address</th>
                        <td><?php echo $row->Address; ?></td>
                    </tr>

                    <tr>
                        <td colspan="4" class="section-header">
                            <i class="fas fa-baby me-2"></i>Birth Certificate Details
                        </td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-user me-2"></i>Full Name</th>
                        <td><?php echo $row->FullName; ?></td>
                        <th><i class="fas fa-venus-mars me-2"></i>Gender</th>
                        <td><?php echo $row->Gender; ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-calendar me-2"></i>Date of Birth</th>
                        <td><?php echo $row->DateofBirth; ?></td>
                        <th><i class="fas fa-map-marker-alt me-2"></i>Place of Birth</th>
                        <td><?php echo $row->PlaceofBirth; ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-male me-2"></i>Father's Name</th>
                        <td><?php echo $row->NameofFather; ?></td>
                        <th><i class="fas fa-home me-2"></i>Permanent Address</th>
                        <td><?php echo $row->PermanentAdd; ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-mail-bulk me-2"></i>Postal Address</th>
                        <td><?php echo $row->PostalAdd; ?></td>
                        <th><i class="fas fa-envelope me-2"></i>Email</th>
                        <td><?php echo $row->Email; ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-calendar-plus me-2"></i>Application Date</th>
                        <td><?php echo $row->Dateofapply; ?></td>
                        <th><i class="fas fa-info-circle me-2"></i>Status</th>
                        <td>
                            <?php 
                            $status = $row->Status;
                            if($status == "Verified") {
                                echo '<span class="status-badge status-verified"><i class="fas fa-check-circle me-1"></i>Verified</span>';
                            } elseif($status == "Rejected") {
                                echo '<span class="status-badge status-rejected"><i class="fas fa-times-circle me-1"></i>Rejected</span>';
                            } else {
                                echo '<span class="status-badge status-pending"><i class="fas fa-clock me-1"></i>Pending Review</span>';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-comment me-2"></i>Admin Remarks</th>
                        <td colspan="3">
                            <?php 
                            if($row->Status == "") {
                                echo '<em class="text-muted">Application is under review</em>';
                            } else {
                                echo htmlentities($row->Remark);
                            }
                            ?>
                        </td>
                    </tr>
                </table>

                <?php if ($status == "") { ?>
                <div class="action-section">
                    <button class="btn btn-action" data-bs-toggle="modal" data-bs-target="#actionModal">
                        <i class="fas fa-gavel me-2"></i>Take Action on Application
                    </button>
                </div>
                <?php } ?>
            </div>

            <?php 
                }
            }
            ?>
        </div>
    </div>

    <!-- Action Modal -->
    <div class="modal fade" id="actionModal" tabindex="-1" aria-labelledby="actionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="actionModalLabel">
                        <i class="fas fa-gavel me-2"></i>Review Application
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="post">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="remark" class="form-label">
                                <i class="fas fa-comment me-2"></i>Administrative Remarks
                            </label>
                            <textarea name="remark" id="remark" class="form-control" rows="4" 
                                    placeholder="Enter detailed remarks about the application review..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">
                                <i class="fas fa-flag me-2"></i>Application Status
                            </label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="Verified">
                                    <i class="fas fa-check-circle"></i> Approve Application
                                </option>
                                <option value="Rejected">
                                    <i class="fas fa-times-circle"></i> Reject Application
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="submit" name="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php } ?>