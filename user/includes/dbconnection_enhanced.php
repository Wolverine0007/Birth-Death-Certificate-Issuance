<?php 
// Enhanced DB credentials for Government System
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'obcms_db');
define('DB_PORT', getenv('DB_PORT') ?: '3307');

// Security settings
define('ENCRYPTION_KEY', getenv('ENCRYPTION_KEY') ?: '');
define('SESSION_TIMEOUT', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_DURATION', 1800); // 30 minutes

// Establish database connection with enhanced security
try {
    $dbh = new PDO(
        "mysql:host=".DB_HOST.";port=".DB_PORT.";dbname=".DB_NAME.";charset=utf8mb4",
        DB_USER, 
        DB_PASS,
        array(
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'",
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        )
    );
} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    exit("Database connection error. Please contact system administrator.");
}

// Audit logging function
function logAuditTrail($user_id, $action, $table_name = null, $record_id = null, $old_values = null, $new_values = null) {
    global $dbh;
    try {
        $sql = "INSERT INTO tbl_audit_log (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent, session_id) 
                VALUES (:user_id, :action, :table_name, :record_id, :old_values, :new_values, :ip_address, :user_agent, :session_id)";
        $stmt = $dbh->prepare($sql);
        $stmt->execute([
            ':user_id' => $user_id,
            ':action' => $action,
            ':table_name' => $table_name,
            ':record_id' => $record_id,
            ':old_values' => $old_values ? json_encode($old_values) : null,
            ':new_values' => $new_values ? json_encode($new_values) : null,
            ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            ':session_id' => session_id()
        ]);
    } catch (Exception $e) {
        error_log("Audit logging failed: " . $e->getMessage());
    }
}
?>
