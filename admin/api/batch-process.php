<?php
session_start();
header('Content-Type: application/json');
include('../includes/dbconnection.php');
include('../../includes/email-helper.php');
include('../../includes/email-templates.php');

// Admin auth check
if (!isset($_SESSION['OBCMSaid']) || empty($_SESSION['OBCMSaid'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['applications']) || !is_array($input['applications']) || !isset($input['status'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    exit;
}

$applications = $input['applications'];
$status = $input['status'];
$remarks = $input['remarks'] ?? '';

if ($status == 'Verified') {
    $status = 'Approved';
}

$dbh->beginTransaction();

try {
    $processedCount = 0;
    foreach ($applications as $app) {
        $appId = $app['id'] ?? '';
        $type = $app['type'] ?? '';
        
        if (empty($appId) || empty($type)) {
            continue;
        }
        
        if ($type == 'Birth') {
            $sql = "UPDATE tbl_birth_applications SET status = :status, verifier_remarks = :remarks WHERE application_id = :appid AND status = 'Pending'";
        } else if ($type == 'Death') {
            $sql = "UPDATE tbl_death_applications SET status = :status, verifier_remarks = :remarks WHERE application_id = :appid AND status = 'Pending'";
        } else {
            continue;
        }
        
        $query = $dbh->prepare($sql);
        $query->execute([
            ':status' => $status,
            ':remarks' => $remarks,
            ':appid' => $appId
        ]);
        
        if ($query->rowCount() > 0) {
            // Log audit trail
            if (function_exists('logAuditTrail')) {
                logAuditTrail($dbh, $_SESSION['OBCMSaid'], 'BATCH_UPDATE', $type . ' application ' . $appId . ' status changed to ' . $status);
            }
            
            // Auto-create certificate on approval
            if ($status === 'Approved') {
                $certPrefix = ($type == 'Birth') ? 'BR' : 'DR';
                $certNumber = 'CERT/' . $certPrefix . '/' . date('Y') . '/' . substr($appId, -6);
                
                // Get applicant details
                if ($type == 'Birth') {
                    $nameQ = $dbh->prepare("SELECT child_name, applicant_email, applicant_name FROM tbl_birth_applications WHERE application_id = :id");
                } else {
                    $nameQ = $dbh->prepare("SELECT deceased_name as child_name, declarant_email as applicant_email, declarant_name as applicant_name FROM tbl_death_applications WHERE application_id = :id");
                }
                $nameQ->execute([':id' => $appId]);
                $details = $nameQ->fetch();
                $issuedTo = $details ? $details->child_name : 'Unknown';
                $applicantEmail = $details ? $details->applicant_email : '';
                $applicantName = $details ? $details->applicant_name : '';
                
                $verifyUrl = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/verify-certificate.php?cert=' . urlencode($certNumber);
                
                // Insert certificate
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
                    
                    // Update application table
                    $updateTable = ($type == 'Birth') ? 'tbl_birth_applications' : 'tbl_death_applications';
                    $dbh->prepare("UPDATE $updateTable SET certificate_number = :cert, certificate_issued_date = NOW() WHERE application_id = :id")
                        ->execute([':cert' => $certNumber, ':id' => $appId]);
                }
                
                // Send emails
                try {
                    if (!empty($applicantEmail)) {
                        sendEmail(
                            $applicantEmail,
                            'Application Status Update - ' . SITE_NAME,
                            getStatusUpdateEmail($applicantName, $appId, $type, $status, $remarks)
                        );
                        
                        sendEmail(
                            $applicantEmail,
                            'Certificate Ready for Download - ' . SITE_NAME,
                            getCertificateReadyEmail($applicantName, $certNumber, $verifyUrl)
                        );
                    }
                } catch (Exception $mailEx) {
                    error_log("Batch mail error for " . $appId . ": " . $mailEx->getMessage());
                }
            } else if ($status === 'Rejected') {
                // Get applicant details for rejection email
                if ($type == 'Birth') {
                    $nameQ = $dbh->prepare("SELECT applicant_email, applicant_name FROM tbl_birth_applications WHERE application_id = :id");
                } else {
                    $nameQ = $dbh->prepare("SELECT declarant_email as applicant_email, declarant_name as applicant_name FROM tbl_death_applications WHERE application_id = :id");
                }
                $nameQ->execute([':id' => $appId]);
                $details = $nameQ->fetch();
                $applicantEmail = $details ? $details->applicant_email : '';
                $applicantName = $details ? $details->applicant_name : '';
                
                try {
                    if (!empty($applicantEmail)) {
                        sendEmail(
                            $applicantEmail,
                            'Application Status Update - ' . SITE_NAME,
                            getStatusUpdateEmail($applicantName, $appId, $type, $status, $remarks)
                        );
                    }
                } catch (Exception $mailEx) {
                    error_log("Batch rejection mail error for " . $appId . ": " . $mailEx->getMessage());
                }
            }
            
            $processedCount++;
        }
    }
    
    $dbh->commit();
    echo json_encode([
        'success' => true,
        'message' => "Successfully processed $processedCount applications in batch."
    ]);
} catch (Exception $e) {
    $dbh->rollBack();
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Transaction failed: ' . $e->getMessage()
    ]);
}
?>
