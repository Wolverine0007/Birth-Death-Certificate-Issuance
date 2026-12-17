<?php
session_start();
include('includes/dbconnection.php');
include('../includes/email-helper.php');
include('../includes/email-templates.php');

// Admin auth check
if (!isset($_SESSION['OBCMSaid']) || empty($_SESSION['OBCMSaid'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

if(isset($_POST['id']) && isset($_POST['type']) && isset($_POST['status'])) {
    $appId = $_POST['id'];
    $type = $_POST['type'];
    $status = $_POST['status'];
    $remarks = $_POST['remarks'] ?? '';

    // Accept 'Approved' instead of 'Verified'
    if($status == 'Verified') {
        $status = 'Approved';
    }

    // Check current status first
    if($type == 'Birth') {
        $checkQ = $dbh->prepare("SELECT status FROM tbl_birth_applications WHERE application_id = :appid");
    } else {
        $checkQ = $dbh->prepare("SELECT status FROM tbl_death_applications WHERE application_id = :appid");
    }
    $checkQ->execute([':appid' => $appId]);
    $currentStatusRow = $checkQ->fetch(PDO::FETCH_ASSOC);
    $currentStatus = $currentStatusRow ? $currentStatusRow['status'] : '';

    if ($currentStatus === 'Rejected' && $status === 'Approved') {
        echo json_encode(['success' => false, 'message' => 'This application is currently Rejected. It cannot be approved until resubmitted by the citizen.']);
        exit;
    }

    if($type == 'Birth') {
        $sql = "UPDATE tbl_birth_applications SET status = :status, verifier_remarks = :remarks WHERE application_id = :appid";
    } else {
        $sql = "UPDATE tbl_death_applications SET status = :status, verifier_remarks = :remarks WHERE application_id = :appid";
    }

    $query = $dbh->prepare($sql);
    $query->bindParam(':status', $status, PDO::PARAM_STR);
    $query->bindParam(':remarks', $remarks, PDO::PARAM_STR);
    $query->bindParam(':appid', $appId, PDO::PARAM_STR);

    if($query->execute()) {
        // Log audit trail if function exists
        if(function_exists('logAuditTrail')) {
            logAuditTrail($dbh, $_SESSION['OBCMSaid'], 'UPDATE', $type . ' application ' . $appId . ' status changed to ' . $status);
        }

        // Auto-create certificate record on approval
        if ($status === 'Approved') {
            $certPrefix = ($type == 'Birth') ? 'BR' : 'DR';
            $certNumber = 'CERT/' . $certPrefix . '/' . date('Y') . '/' . substr($appId, -6);

            // Get applicant name
            if ($type == 'Birth') {
                $nameQ = $dbh->prepare("SELECT child_name FROM tbl_birth_applications WHERE application_id = :id");
            } else {
                $nameQ = $dbh->prepare("SELECT deceased_name as child_name FROM tbl_death_applications WHERE application_id = :id");
            }
            $nameQ->execute([':id' => $appId]);
            $nameRow = $nameQ->fetch();
            $issuedTo = $nameRow ? $nameRow->child_name : 'Unknown';

            $verifyUrl = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/verify-certificate.php?cert=' . urlencode($certNumber);

            // Check if certificate already exists
            $checkQ = $dbh->prepare("SELECT id FROM tbl_certificates WHERE application_id = :id");
            $checkQ->execute([':id' => $appId]);
            if ($checkQ->rowCount() == 0) {
                $certSql = "INSERT INTO tbl_certificates (certificate_number, application_id, application_type, certificate_type, issued_by, issued_to, verification_url) VALUES (:certnum, :appid, :type, 'Original', :admin, :issuedto, :url)";
                $certQ = $dbh->prepare($certSql);
                $certQ->execute([
                    ':certnum' => $certNumber,
                    ':appid' => $appId,
                    ':type' => $type,
                    ':admin' => $_SESSION['OBCMSaid'] ?? 0,
                    ':issuedto' => $issuedTo,
                    ':url' => $verifyUrl
                ]);

                // Update application with certificate number
                $updateTable = ($type == 'Birth') ? 'tbl_birth_applications' : 'tbl_death_applications';
                $dbh->prepare("UPDATE $updateTable SET certificate_number = :cert, certificate_issued_date = NOW() WHERE application_id = :id")
                    ->execute([':cert' => $certNumber, ':id' => $appId]);
            }
        }

        // Send email notification to applicant about status change
        if ($type == 'Birth') {
            $emailQ = $dbh->prepare("SELECT applicant_email, applicant_name FROM tbl_birth_applications WHERE application_id = :id");
        } else {
            $emailQ = $dbh->prepare("SELECT declarant_email as applicant_email, declarant_name as applicant_name FROM tbl_death_applications WHERE application_id = :id");
        }
        $emailQ->execute([':id' => $appId]);
        $emailRow = $emailQ->fetch();

        if ($emailRow && !empty($emailRow->applicant_email)) {
            // Send status update email
            sendEmail(
                $emailRow->applicant_email,
                'Application Status Update - ' . SITE_NAME,
                getStatusUpdateEmail($emailRow->applicant_name, $appId, $type, $status, $remarks)
            );

            // If approved, also send certificate ready email
            if ($status === 'Approved' && isset($certNumber)) {
                sendEmail(
                    $emailRow->applicant_email,
                    'Certificate Ready for Download - ' . SITE_NAME,
                    getCertificateReadyEmail($emailRow->applicant_name, $certNumber, $verifyUrl ?? '')
                );
            }
        }

        echo json_encode(['success' => true, 'message' => 'Application status updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update application status']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
}
?>
