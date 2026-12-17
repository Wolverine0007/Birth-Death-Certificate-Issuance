<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('../includes/email-helper.php');
include('../includes/email-templates.php');
if (!isset($_SESSION['OBCMSaid']) || empty($_SESSION['OBCMSaid'])) {
    header('location:logout.php');
    exit;
} else {

if(isset($_POST['submit'])) {
    $vid = isset($_GET['viewid']) ? $_GET['viewid'] : $_GET['appid'];
    $status = $_POST['status'];
    $remark = $_POST['remark'];

    $sql = "UPDATE tbl_birth_applications SET status=:status, verifier_remarks=:remark WHERE application_id=:vid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':status', $status, PDO::PARAM_STR);
    $query->bindParam(':remark', $remark, PDO::PARAM_STR);
    $query->bindParam(':vid', $vid, PDO::PARAM_STR);
    $query->execute();

    logAuditTrail($dbh, $_SESSION['OBCMSaid'], 'Update Birth Application Status', 'tbl_birth_applications', $vid, null, ['status' => $status, 'verifier_remarks' => $remark]);

    // Auto-create certificate on approval
    if ($status === 'Approved') {
        $certNumber = 'CERT/BR/' . date('Y') . '/' . substr($vid, -6);
        $nameQ = $dbh->prepare("SELECT child_name, applicant_email, applicant_name FROM tbl_birth_applications WHERE application_id = :id");
        $nameQ->execute([':id' => $vid]);
        $nameRow = $nameQ->fetch();
        $issuedTo = $nameRow ? $nameRow->child_name : 'Unknown';
        $verifyUrl = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/verify-certificate.php?cert=' . urlencode($certNumber);

        $checkQ = $dbh->prepare("SELECT id FROM tbl_certificates WHERE application_id = :id");
        $checkQ->execute([':id' => $vid]);
        if ($checkQ->rowCount() == 0) {
            $dbh->prepare("INSERT INTO tbl_certificates (certificate_number, application_id, application_type, certificate_type, issued_by, issued_to, verification_url) VALUES (:cert, :appid, 'Birth', 'Original', :admin, :to, :url)")
                ->execute([':cert' => $certNumber, ':appid' => $vid, ':admin' => $_SESSION['OBCMSaid'], ':to' => $issuedTo, ':url' => $verifyUrl]);
            $dbh->prepare("UPDATE tbl_birth_applications SET certificate_number = :cert, certificate_issued_date = NOW() WHERE application_id = :id")
                ->execute([':cert' => $certNumber, ':id' => $vid]);
        }

        // Send approval + certificate email
        if ($nameRow && !empty($nameRow->applicant_email)) {
            sendEmail($nameRow->applicant_email, 'Application Approved - ' . SITE_NAME, getStatusUpdateEmail($nameRow->applicant_name, $vid, 'Birth', 'Approved', $remark));
            sendEmail($nameRow->applicant_email, 'Certificate Ready - ' . SITE_NAME, getCertificateReadyEmail($nameRow->applicant_name, $certNumber, $verifyUrl));
        }
    } elseif ($status === 'Rejected') {
        // Send rejection email
        $emailQ = $dbh->prepare("SELECT applicant_email, applicant_name FROM tbl_birth_applications WHERE application_id = :id");
        $emailQ->execute([':id' => $vid]);
        $emailRow = $emailQ->fetch();
        if ($emailRow && !empty($emailRow->applicant_email)) {
            sendEmail($emailRow->applicant_email, 'Application Status Update - ' . SITE_NAME, getStatusUpdateEmail($emailRow->applicant_name, $vid, 'Birth', 'Rejected', $remark));
        }
    }

    $_SESSION['success_message'] = "Application status updated successfully";
    header('location:all-birth-application.php');
    exit;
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

        .status-approved {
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

        .doc-card {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .doc-card .doc-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .doc-card .doc-icon {
            font-size: 1.5rem;
            color: var(--primary-teal);
        }

        .doc-verified {
            color: var(--success-green);
            font-weight: 600;
        }

        .doc-unverified {
            color: var(--warning-orange);
            font-weight: 600;
        }

        .form-check-input:checked {
            background-color: var(--success-green);
            border-color: var(--success-green);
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
            $sql = "SELECT ba.*, ue.first_name, ue.last_name, ue.email AS user_email, ue.mobile_number, ue.address AS user_address
                    FROM tbl_birth_applications ba
                    JOIN tbl_users_enhanced ue ON ba.user_id = ue.id
                    WHERE ba.application_id = :vid";
            $query = $dbh->prepare($sql);
            $query->bindParam(':vid', $vid, PDO::PARAM_STR);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);

            if($query->rowCount() > 0) {
                foreach($results as $row) {
            ?>

            <div class="detail-card">
                <div class="card-header">
                    <h3><i class="fas fa-baby me-2"></i>Birth Certificate Application Details</h3>
                </div>

                <div class="application-id">
                    Application ID: <?php echo htmlentities($row->application_id); ?>
                </div>

                <table class="table detail-table">
                    <!-- Applicant Details -->
                    <tr>
                        <td colspan="4" class="section-header">
                            <i class="fas fa-user me-2"></i>Applicant Details
                        </td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-user me-2"></i>Registered User</th>
                        <td><?php echo htmlentities($row->first_name . ' ' . $row->last_name); ?></td>
                        <th><i class="fas fa-id-card me-2"></i>Applicant Name</th>
                        <td><?php echo htmlentities($row->applicant_name); ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-people-arrows me-2"></i>Relationship to Child</th>
                        <td><?php echo htmlentities($row->relationship_to_child); ?></td>
                        <th><i class="fas fa-user-tag me-2"></i>Applicant Type</th>
                        <td><?php echo htmlentities($row->applicant_type); ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-envelope me-2"></i>Applicant Email</th>
                        <td><?php echo htmlentities($row->applicant_email); ?></td>
                        <th><i class="fas fa-phone me-2"></i>Applicant Mobile</th>
                        <td><?php echo htmlentities($row->applicant_mobile); ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-map-marker-alt me-2"></i>Applicant Address</th>
                        <td><?php echo htmlentities($row->applicant_address); ?></td>
                        <th><i class="fas fa-id-badge me-2"></i>Applicant ID Number</th>
                        <td><?php echo htmlentities($row->applicant_id_number); ?></td>
                    </tr>

                    <!-- Child Details -->
                    <tr>
                        <td colspan="4" class="section-header">
                            <i class="fas fa-baby me-2"></i>Child Details
                        </td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-child me-2"></i>Child Name</th>
                        <td><?php echo htmlentities($row->child_name); ?></td>
                        <th><i class="fas fa-venus-mars me-2"></i>Sex</th>
                        <td><?php echo htmlentities($row->sex); ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-calendar me-2"></i>Date of Birth</th>
                        <td><?php echo htmlentities($row->date_of_birth); ?></td>
                        <th><i class="fas fa-clock me-2"></i>Time of Birth</th>
                        <td><?php echo htmlentities($row->time_of_birth); ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-hospital me-2"></i>Place of Birth</th>
                        <td><?php echo htmlentities($row->place_of_birth); ?></td>
                        <th><i class="fas fa-hospital-alt me-2"></i>Hospital Name</th>
                        <td><?php echo htmlentities($row->hospital_name); ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-weight me-2"></i>Birth Weight (kg)</th>
                        <td><?php echo htmlentities($row->birth_weight); ?></td>
                        <th><i class="fas fa-sort-numeric-up me-2"></i>Birth Order</th>
                        <td><?php echo htmlentities($row->birth_order); ?></td>
                    </tr>

                    <!-- Mother Details -->
                    <tr>
                        <td colspan="4" class="section-header">
                            <i class="fas fa-female me-2"></i>Mother Details
                        </td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-user me-2"></i>Mother Name</th>
                        <td><?php echo htmlentities($row->mother_name); ?></td>
                        <th><i class="fas fa-calendar me-2"></i>Mother Date of Birth</th>
                        <td><?php echo htmlentities($row->mother_dob); ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-flag me-2"></i>Mother Nationality</th>
                        <td><?php echo htmlentities($row->mother_nationality); ?></td>
                        <th><i class="fas fa-id-badge me-2"></i>Mother ID Number</th>
                        <td><?php echo htmlentities($row->mother_id_number); ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-phone me-2"></i>Mother Mobile</th>
                        <td><?php echo htmlentities($row->mother_mobile); ?></td>
                        <th><i class="fas fa-map-marker-alt me-2"></i>Mother Address</th>
                        <td><?php echo htmlentities($row->mother_address); ?></td>
                    </tr>

                    <!-- Father Details -->
                    <tr>
                        <td colspan="4" class="section-header">
                            <i class="fas fa-male me-2"></i>Father Details
                        </td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-user me-2"></i>Father Name</th>
                        <td><?php echo htmlentities($row->father_name); ?></td>
                        <th><i class="fas fa-calendar me-2"></i>Father Date of Birth</th>
                        <td><?php echo htmlentities($row->father_dob); ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-flag me-2"></i>Father Nationality</th>
                        <td><?php echo htmlentities($row->father_nationality); ?></td>
                        <th><i class="fas fa-id-badge me-2"></i>Father ID Number</th>
                        <td><?php echo htmlentities($row->father_id_number); ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-phone me-2"></i>Father Mobile</th>
                        <td><?php echo htmlentities($row->father_mobile); ?></td>
                        <th><i class="fas fa-map-marker-alt me-2"></i>Father Address</th>
                        <td><?php echo htmlentities($row->father_address); ?></td>
                    </tr>

                    <!-- Registration Details -->
                    <tr>
                        <td colspan="4" class="section-header">
                            <i class="fas fa-clipboard-list me-2"></i>Registration Details
                        </td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-file-alt me-2"></i>Registration Type</th>
                        <td><?php echo htmlentities($row->registration_type); ?></td>
                        <th><i class="fas fa-building me-2"></i>Registration Office</th>
                        <td><?php echo htmlentities($row->registration_office); ?></td>
                    </tr>
                    <?php if($row->registration_type === 'Late') { ?>
                    <tr>
                        <th><i class="fas fa-exclamation-triangle me-2"></i>Late Registration Reason</th>
                        <td colspan="3"><?php echo htmlentities($row->late_registration_reason); ?></td>
                    </tr>
                    <?php } ?>
                    <tr>
                        <th><i class="fas fa-comment me-2"></i>Applicant Remarks</th>
                        <td colspan="3"><?php echo htmlentities($row->remarks); ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-calendar-plus me-2"></i>Application Date</th>
                        <td><?php echo htmlentities($row->created_at); ?></td>
                        <th><i class="fas fa-calendar-check me-2"></i>Submitted At</th>
                        <td><?php echo htmlentities($row->submitted_at); ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-info-circle me-2"></i>Status</th>
                        <td>
                            <?php
                            $status = $row->status;
                            if($status == "Approved" || $status == "Certificate Issued") {
                                echo '<span class="status-badge status-approved"><i class="fas fa-check-circle me-1"></i>' . htmlentities($status) . '</span>';
                            } elseif($status == "Rejected") {
                                echo '<span class="status-badge status-rejected"><i class="fas fa-times-circle me-1"></i>Rejected</span>';
                            } else {
                                echo '<span class="status-badge status-pending"><i class="fas fa-clock me-1"></i>' . htmlentities($status) . '</span>';
                            }
                            ?>
                        </td>
                        <th><i class="fas fa-certificate me-2"></i>Certificate Number</th>
                        <td><?php echo $row->certificate_number ? htmlentities($row->certificate_number) : '<em class="text-muted">Not yet issued</em>'; ?></td>
                    </tr>
                    <tr>
                        <th><i class="fas fa-comment-dots me-2"></i>Verifier Remarks</th>
                        <td colspan="3">
                            <?php
                            if(empty($row->verifier_remarks)) {
                                echo '<em class="text-muted">Application is under review</em>';
                            } else {
                                echo htmlentities($row->verifier_remarks);
                            }
                            ?>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Documents Section -->
            <div class="detail-card" id="documents">
                <div class="card-header">
                    <h3><i class="fas fa-folder-open me-2"></i>Uploaded Documents</h3>
                </div>
                <div class="p-3">
                    <?php
                    $docSql = "SELECT * FROM tbl_documents WHERE application_id = :appid AND application_type = 'Birth' ORDER BY created_at DESC";
                    $docQuery = $dbh->prepare($docSql);
                    $docQuery->bindParam(':appid', $vid, PDO::PARAM_STR);
                    $docQuery->execute();
                    $documents = $docQuery->fetchAll(PDO::FETCH_OBJ);

                    if(count($documents) > 0) {
                        echo '<div class="alert alert-info mb-3"><i class="fas fa-paperclip me-2"></i>' . count($documents) . ' uploaded document(s) attached to this application.</div>';
                        foreach($documents as $doc) {
                    ?>
                    <div class="doc-card" id="doc-<?php echo $doc->id; ?>">
                        <div class="doc-info">
                            <i class="fas fa-file-pdf doc-icon"></i>
                            <div>
                                <strong><?php echo htmlentities($doc->document_type); ?></strong><br>
                                <small class="text-muted">
                                    <?php echo htmlentities($doc->original_filename); ?> |
                                    <?php echo round($doc->file_size / 1024, 1); ?> KB |
                                    Uploaded: <?php echo htmlentities($doc->created_at); ?>
                                </small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <a href="serve-document.php?id=<?php echo $doc->id; ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="Open uploaded document">
                                <i class="fas fa-eye me-1"></i>Open Document
                            </a>
                            <div class="form-check form-switch">
                                <input class="form-check-input doc-verify-checkbox" type="checkbox"
                                       data-doc-id="<?php echo $doc->id; ?>"
                                       id="verify-<?php echo $doc->id; ?>"
                                       <?php echo $doc->is_verified ? 'checked' : ''; ?>>
                                <label class="form-check-label <?php echo $doc->is_verified ? 'doc-verified' : 'doc-unverified'; ?>"
                                       for="verify-<?php echo $doc->id; ?>" id="verify-label-<?php echo $doc->id; ?>">
                                    <?php echo $doc->is_verified ? 'Verified' : 'Unverified'; ?>
                                </label>
                            </div>
                        </div>
                    </div>
                    <?php
                        }
                    } else {
                        echo '<div class="alert alert-warning text-center"><i class="fas fa-info-circle me-2"></i>No documents are attached to this application yet.</div>';
                    }
                    ?>
                </div>
            </div>

            <?php if($status == "Pending" || $status == "Under Review" || $status == "Draft") { ?>
            <div class="detail-card">
                <div class="action-section">
                    <button class="btn btn-action" data-bs-toggle="modal" data-bs-target="#actionModal">
                        <i class="fas fa-gavel me-2"></i>Take Action on Application
                    </button>
                </div>
            </div>
            <?php } ?>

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
                                <option value="Approved">Approve Application</option>
                                <option value="Rejected">Reject Application</option>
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
    <script>
    document.querySelectorAll('.doc-verify-checkbox').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            var docId = this.getAttribute('data-doc-id');
            var verified = this.checked ? 1 : 0;
            var label = document.getElementById('verify-label-' + docId);

            fetch('verify-document.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ document_id: docId, verified: verified })
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if(data.success) {
                    label.textContent = verified ? 'Verified' : 'Unverified';
                    label.className = 'form-check-label ' + (verified ? 'doc-verified' : 'doc-unverified');
                } else {
                    alert('Failed to update document verification: ' + (data.message || 'Unknown error'));
                    checkbox.checked = !checkbox.checked;
                }
            })
            .catch(function(err) {
                alert('Error verifying document. Please try again.');
                checkbox.checked = !checkbox.checked;
            });
        });
    });
    </script>
</body>
</html>
<?php } ?>
