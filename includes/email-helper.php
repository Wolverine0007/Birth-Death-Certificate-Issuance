<?php
/**
 * Email helper utilities with Gmail SMTP support
 * No external libraries needed - uses PHP sockets for SMTP
 */

define('EMAIL_ENABLED', true);
define('SITE_NAME', 'Birth & Death Certificate Portal');
define('SITE_EMAIL', 'akao62704@gmail.com');

// Gmail SMTP Configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'akao62704@gmail.com');
define('SMTP_PASS', 'ngwteohalhcqypfs');

/**
 * Send email via Gmail SMTP
 */
function sendEmail($to, $subject, $htmlBody) {
    if (!EMAIL_ENABLED) {
        error_log("Email disabled - Would send to: $to, Subject: $subject");
        return true;
    }

    try {
        return smtpSend($to, $subject, $htmlBody);
    } catch (Exception $e) {
        error_log("Email send failed: " . $e->getMessage());
        return false;
    }
}

/**
 * SMTP sender using PHP sockets - works without PHPMailer
 */
function smtpSend($to, $subject, $body) {
    $from = SITE_EMAIL;
    $fromName = SITE_NAME;

    // Connect to SMTP server
    $socket = @fsockopen(SMTP_HOST, SMTP_PORT, $errno, $errstr, 30);
    if (!$socket) {
        throw new Exception("Could not connect to SMTP: $errstr ($errno)");
    }

    // Set stream timeout
    stream_set_timeout($socket, 30);

    // Read greeting
    $response = smtpGetResponse($socket);
    if (substr($response, 0, 3) !== '220') {
        fclose($socket);
        throw new Exception("SMTP greeting failed: $response");
    }

    // EHLO
    smtpCommand($socket, "EHLO localhost", '250');

    // STARTTLS
    smtpCommand($socket, "STARTTLS", '220');

    // Enable TLS encryption
    $crypto = stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
    if (!$crypto) {
        fclose($socket);
        throw new Exception("Failed to enable TLS");
    }

    // EHLO again after TLS
    smtpCommand($socket, "EHLO localhost", '250');

    // AUTH LOGIN
    smtpCommand($socket, "AUTH LOGIN", '334');
    smtpCommand($socket, base64_encode(SMTP_USER), '334');
    smtpCommand($socket, base64_encode(SMTP_PASS), '235');

    // MAIL FROM
    smtpCommand($socket, "MAIL FROM:<{$from}>", '250');

    // RCPT TO
    smtpCommand($socket, "RCPT TO:<{$to}>", '250');

    // DATA
    smtpCommand($socket, "DATA", '354');

    // Build email headers and body
    $boundary = md5(uniqid(time()));
    $headers = "From: {$fromName} <{$from}>\r\n";
    $headers .= "To: {$to}\r\n";
    $headers .= "Subject: {$subject}\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "Date: " . date('r') . "\r\n";
    $headers .= "X-Mailer: GovPortal-PHP/" . phpversion() . "\r\n";

    // Send message (escape dots at start of lines)
    $message = $headers . "\r\n" . $body;
    $message = str_replace("\r\n.", "\r\n..", $message);

    fwrite($socket, $message . "\r\n.\r\n");
    $response = smtpGetResponse($socket);
    if (substr($response, 0, 3) !== '250') {
        fclose($socket);
        throw new Exception("DATA send failed: $response");
    }

    // QUIT
    fwrite($socket, "QUIT\r\n");
    fclose($socket);

    return true;
}

function smtpCommand($socket, $command, $expectedCode) {
    fwrite($socket, $command . "\r\n");
    $response = smtpGetResponse($socket);
    if (substr($response, 0, 3) !== $expectedCode) {
        throw new Exception("SMTP command '$command' failed: $response");
    }
    return $response;
}

function smtpGetResponse($socket) {
    $response = '';
    while ($line = fgets($socket, 515)) {
        $response .= $line;
        // Response complete when 4th char is space (not hyphen)
        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }
    return trim($response);
}

/**
 * Generate a cryptographically secure OTP
 */
function generateOTP($length = 6) {
    $otp = '';
    for ($i = 0; $i < $length; $i++) {
        $otp .= random_int(0, 9);
    }
    return $otp;
}

/**
 * Store OTP in database
 */
function storeOTP($dbh, $userId, $email, $mobile, $otpCode, $otpType, $expiresInMinutes = 10) {
    // Invalidate old OTPs for same email+type
    $dbh->prepare("UPDATE tbl_otp_verification SET is_used = 1 WHERE email = :email AND otp_type = :type AND is_used = 0")
        ->execute([':email' => $email, ':type' => $otpType]);

    $sql = "INSERT INTO tbl_otp_verification (user_id, email, mobile_number, otp_code, otp_type, expires_at, ip_address)
            VALUES (:uid, :email, :mobile, :otp, :type, DATE_ADD(NOW(), INTERVAL :mins MINUTE), :ip)";
    $stmt = $dbh->prepare($sql);
    return $stmt->execute([
        ':uid' => $userId,
        ':email' => $email,
        ':mobile' => $mobile,
        ':otp' => $otpCode,
        ':type' => $otpType,
        ':mins' => $expiresInMinutes,
        ':ip' => $_SERVER['REMOTE_ADDR'] ?? null
    ]);
}

/**
 * Verify OTP from database
 */
function verifyOTP($dbh, $email, $otpCode, $otpType) {
    $sql = "SELECT id FROM tbl_otp_verification
            WHERE email = :email AND otp_code = :otp AND otp_type = :type
            AND is_used = 0 AND expires_at > NOW()
            ORDER BY created_at DESC LIMIT 1";
    $stmt = $dbh->prepare($sql);
    $stmt->execute([':email' => $email, ':otp' => $otpCode, ':type' => $otpType]);

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_OBJ);
        $dbh->prepare("UPDATE tbl_otp_verification SET is_used = 1, used_at = NOW() WHERE id = :id")
            ->execute([':id' => $row->id]);
        return true;
    }
    return false;
}
?>
