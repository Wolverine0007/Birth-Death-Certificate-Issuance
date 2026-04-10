<?php
/**
 * Email templates with government branding
 * Colors: Navy #0B3D91, Teal #0F8B8D, Gold #D4AF37, Saffron #FF9933, Green #138808
 */

function wrapEmailTemplate($content) {
    return '<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:20px;background:#f0f2f5;font-family:Arial,sans-serif;">
<div style="max-width:600px;margin:0 auto;font-family:Arial,sans-serif;">
    <!-- Tricolor bar -->
    <div style="height:6px;background:linear-gradient(to right,#FF9933 33.33%,#FFFFFF 33.33%,#FFFFFF 66.66%,#138808 66.66%);"></div>
    <!-- Header -->
    <div style="background:#0B3D91;color:white;padding:20px;text-align:center;">
        <h2 style="margin:0;font-size:18px;">Government of India</h2>
        <p style="margin:4px 0 0;font-size:12px;opacity:0.8;">Birth &amp; Death Certificate Portal</p>
    </div>
    <!-- Content -->
    <div style="padding:24px;background:#ffffff;border:1px solid #E5E7EB;">
        ' . $content . '
    </div>
    <!-- Footer -->
    <div style="background:#f7f9fc;padding:16px;font-size:11px;color:#666;text-align:center;border:1px solid #E5E7EB;border-top:none;">
        This is an automated message. Do not reply.<br>
        Helpline: 1800-XXX-XXXX | Email: support@crsorgi.gov.in<br>
        &copy; Ministry of Home Affairs, Government of India
    </div>
</div>
</body>
</html>';
}

function getRegistrationOTPEmail($firstName, $otpCode) {
    $content = '
        <h3 style="color:#0B3D91;margin:0 0 16px;">Registration Verification</h3>
        <p style="color:#333;line-height:1.6;margin:0 0 16px;">Dear <strong>' . htmlspecialchars($firstName) . '</strong>,</p>
        <p style="color:#333;line-height:1.6;margin:0 0 20px;">Thank you for registering on the Birth &amp; Death Certificate Portal. Please use the following One-Time Password (OTP) to verify your email address and complete your registration.</p>
        <div style="text-align:center;margin:24px 0;">
            <div style="display:inline-block;background:#f0f7ff;border:2px dashed #0B3D91;border-radius:8px;padding:16px 32px;">
                <span style="font-size:32px;font-weight:bold;letter-spacing:8px;color:#0B3D91;">' . htmlspecialchars($otpCode) . '</span>
            </div>
        </div>
        <p style="color:#333;line-height:1.6;margin:0 0 8px;">This OTP is valid for <strong>10 minutes</strong>.</p>
        <div style="background:#FFF8E1;border-left:4px solid #D4AF37;padding:12px 16px;margin:16px 0;font-size:13px;color:#666;">
            <strong style="color:#333;">Security Notice:</strong> Never share your OTP with anyone. Government officials will never ask for your OTP over phone or email.
        </div>
        <p style="color:#999;font-size:12px;margin:16px 0 0;">If you did not initiate this registration, please ignore this email.</p>';
    return wrapEmailTemplate($content);
}

function getApplicationSubmittedEmail($firstName, $applicationId, $applicationType) {
    $typeLabel = ucfirst($applicationType);
    $content = '
        <h3 style="color:#0B3D91;margin:0 0 16px;">Application Submitted Successfully</h3>
        <p style="color:#333;line-height:1.6;margin:0 0 16px;">Dear <strong>' . htmlspecialchars($firstName) . '</strong>,</p>
        <p style="color:#333;line-height:1.6;margin:0 0 20px;">Your <strong>' . htmlspecialchars($typeLabel) . ' Certificate</strong> application has been submitted successfully. Please keep your Application ID for future reference.</p>
        <div style="background:#f0f7ff;border-radius:8px;padding:20px;margin:20px 0;text-align:center;">
            <p style="margin:0 0 8px;font-size:13px;color:#666;">Application ID</p>
            <p style="margin:0;font-size:24px;font-weight:bold;color:#0B3D91;">' . htmlspecialchars($applicationId) . '</p>
            <p style="margin:8px 0 0;font-size:13px;color:#666;">Type: ' . htmlspecialchars($typeLabel) . ' Certificate</p>
        </div>
        <div style="background:#E8F5E9;border-radius:8px;padding:16px;margin:16px 0;">
            <h4 style="color:#138808;margin:0 0 8px;font-size:14px;">What happens next?</h4>
            <ol style="margin:0;padding-left:20px;color:#333;font-size:13px;line-height:1.8;">
                <li>Your application will be reviewed by the registrar</li>
                <li>You may be asked to submit additional documents if needed</li>
                <li>You will be notified via email once your application is processed</li>
                <li>Upon approval, your certificate will be available for download</li>
            </ol>
        </div>
        <p style="color:#333;line-height:1.6;margin:16px 0 0;font-size:13px;">You can track your application status anytime by logging into the portal.</p>';
    return wrapEmailTemplate($content);
}

function getStatusUpdateEmail($firstName, $applicationId, $applicationType, $newStatus, $remarks) {
    $typeLabel = ucfirst($applicationType);
    $isApproved = ($newStatus === 'Approved');
    $isRejected = ($newStatus === 'Rejected');

    $statusColor = '#0F8B8D';
    $statusBg = '#f0f7ff';
    $statusIcon = '&#8505;'; // info
    if ($isApproved) {
        $statusColor = '#138808';
        $statusBg = '#E8F5E9';
        $statusIcon = '&#10003;'; // checkmark
    } elseif ($isRejected) {
        $statusColor = '#D32F2F';
        $statusBg = '#FFEBEE';
        $statusIcon = '&#10007;'; // cross
    }

    $content = '
        <h3 style="color:#0B3D91;margin:0 0 16px;">Application Status Update</h3>
        <p style="color:#333;line-height:1.6;margin:0 0 16px;">Dear <strong>' . htmlspecialchars($firstName) . '</strong>,</p>
        <p style="color:#333;line-height:1.6;margin:0 0 20px;">The status of your <strong>' . htmlspecialchars($typeLabel) . ' Certificate</strong> application has been updated.</p>
        <div style="background:' . $statusBg . ';border-radius:8px;padding:20px;margin:20px 0;text-align:center;">
            <p style="font-size:36px;margin:0;">' . $statusIcon . '</p>
            <p style="margin:8px 0 4px;font-size:13px;color:#666;">Application ID: <strong>' . htmlspecialchars($applicationId) . '</strong></p>
            <p style="margin:0;font-size:20px;font-weight:bold;color:' . $statusColor . ';">' . htmlspecialchars($newStatus) . '</p>
        </div>';

    if (!empty($remarks)) {
        $content .= '
        <div style="background:#FFF8E1;border-left:4px solid #D4AF37;padding:12px 16px;margin:16px 0;">
            <strong style="color:#333;font-size:13px;">Remarks from Registrar:</strong>
            <p style="color:#555;margin:8px 0 0;font-size:13px;line-height:1.6;">' . htmlspecialchars($remarks) . '</p>
        </div>';
    }

    if ($isApproved) {
        $content .= '
        <div style="background:#E8F5E9;border-radius:8px;padding:16px;margin:16px 0;">
            <p style="color:#138808;margin:0;font-size:13px;"><strong>Congratulations!</strong> Your application has been approved. Your certificate will be generated shortly and you will receive another notification when it is ready for download.</p>
        </div>';
    } elseif ($isRejected) {
        $content .= '
        <div style="background:#FFEBEE;border-radius:8px;padding:16px;margin:16px 0;">
            <p style="color:#D32F2F;margin:0;font-size:13px;">Your application has been rejected. Please review the remarks above and consider re-applying with the correct information and documents. If you believe this is an error, you may contact the helpline for assistance.</p>
        </div>';
    }

    $content .= '
        <p style="color:#333;line-height:1.6;margin:16px 0 0;font-size:13px;">Log in to the portal to view full details of your application.</p>';
    return wrapEmailTemplate($content);
}

function getCertificateReadyEmail($firstName, $certificateNumber, $verificationUrl) {
    $content = '
        <h3 style="color:#0B3D91;margin:0 0 16px;">Certificate Ready for Download</h3>
        <p style="color:#333;line-height:1.6;margin:0 0 16px;">Dear <strong>' . htmlspecialchars($firstName) . '</strong>,</p>
        <p style="color:#333;line-height:1.6;margin:0 0 20px;">Your certificate has been issued and is now ready for download from the portal.</p>
        <div style="background:#E8F5E9;border-radius:8px;padding:20px;margin:20px 0;text-align:center;">
            <p style="font-size:36px;margin:0;color:#138808;">&#10003;</p>
            <p style="margin:8px 0 4px;font-size:13px;color:#666;">Certificate Number</p>
            <p style="margin:0;font-size:22px;font-weight:bold;color:#0B3D91;">' . htmlspecialchars($certificateNumber) . '</p>
        </div>
        <div style="text-align:center;margin:24px 0;">
            <a href="' . htmlspecialchars($verificationUrl) . '" style="display:inline-block;background:#0F8B8D;color:white;text-decoration:none;padding:12px 32px;border-radius:6px;font-weight:bold;font-size:14px;">Download Certificate</a>
        </div>
        <div style="background:#f0f7ff;border-radius:8px;padding:16px;margin:16px 0;">
            <h4 style="color:#0B3D91;margin:0 0 8px;font-size:14px;">Verification</h4>
            <p style="color:#333;margin:0;font-size:13px;line-height:1.6;">This certificate can be verified online using the certificate number above. The digitally signed certificate is legally valid as per the Information Technology Act, 2000.</p>
        </div>
        <div style="background:#FFF8E1;border-left:4px solid #D4AF37;padding:12px 16px;margin:16px 0;font-size:13px;color:#666;">
            <strong style="color:#333;">Important:</strong> Please download and save your certificate for your records. You can also access it anytime by logging into the portal.
        </div>';
    return wrapEmailTemplate($content);
}
?>
