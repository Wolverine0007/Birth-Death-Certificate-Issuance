<?php
/**
 * Database Migration Script
 * Migrates from old schema (tbluser, tblapplication, tblapplicat) to enhanced schema
 * Run this script once: php database/migrate.php  OR  visit in browser
 *
 * Safe to re-run: uses CREATE TABLE IF NOT EXISTS and checks for existing migrated data
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database credentials (same as existing connection)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'library123');
define('DB_NAME', 'obcms_db');
define('DB_PORT', '3307');

$isCli = php_sapi_name() === 'cli';
$nl = $isCli ? "\n" : "<br>";

function output($msg, $nl) {
    echo $msg . $nl;
    if (!php_sapi_name() === 'cli') flush();
}

try {
    $dbh = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME,
        DB_USER, DB_PASS,
        [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'",
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
        ]
    );
    output("Connected to database: " . DB_NAME, $nl);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage() . $nl);
}

// ============================================================
// STEP 1: Create Enhanced Tables
// ============================================================
output($nl . "=== STEP 1: Creating Enhanced Tables ===" . $nl, $nl);

$tables_sql = [
    'tbl_users_enhanced' => "
        CREATE TABLE IF NOT EXISTS `tbl_users_enhanced` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `first_name` varchar(100) NOT NULL,
            `last_name` varchar(100) NOT NULL,
            `email` varchar(120) NOT NULL,
            `mobile_number` varchar(15) NOT NULL,
            `password_hash` varchar(255) NOT NULL,
            `national_id` varchar(50) DEFAULT NULL,
            `address` text DEFAULT NULL,
            `role` enum('Citizen','Verifier','Registrar','Admin') NOT NULL DEFAULT 'Citizen',
            `is_verified` boolean DEFAULT FALSE,
            `email_verified_at` timestamp NULL DEFAULT NULL,
            `mobile_verified_at` timestamp NULL DEFAULT NULL,
            `two_factor_enabled` boolean DEFAULT FALSE,
            `two_factor_secret` varchar(255) DEFAULT NULL,
            `last_login_at` timestamp NULL DEFAULT NULL,
            `last_login_ip` varchar(45) DEFAULT NULL,
            `failed_login_attempts` int(3) DEFAULT 0,
            `locked_until` timestamp NULL DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_email` (`email`),
            UNIQUE KEY `idx_mobile` (`mobile_number`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ",

    'tbl_birth_applications' => "
        CREATE TABLE IF NOT EXISTS `tbl_birth_applications` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `user_id` int(11) NOT NULL,
            `application_id` varchar(50) NOT NULL,
            `applicant_name` varchar(200) NOT NULL,
            `relationship_to_child` enum('Mother','Father','Parent','Grandparent','Guardian','Other') NOT NULL,
            `applicant_type` enum('Citizen','Hospital','Government Official') NOT NULL DEFAULT 'Citizen',
            `applicant_email` varchar(120) NOT NULL,
            `applicant_mobile` varchar(15) NOT NULL,
            `applicant_address` text NOT NULL,
            `applicant_id_number` varchar(50) DEFAULT NULL,
            `child_name` varchar(200) NOT NULL,
            `date_of_birth` date NOT NULL,
            `time_of_birth` time DEFAULT NULL,
            `place_of_birth` enum('Hospital','Home','Other') NOT NULL,
            `hospital_name` varchar(200) DEFAULT NULL,
            `sex` enum('Male','Female','Other') NOT NULL,
            `birth_weight` decimal(6,2) DEFAULT NULL,
            `birth_order` int(3) DEFAULT NULL,
            `mother_name` varchar(200) NOT NULL,
            `mother_dob` date NOT NULL,
            `mother_nationality` varchar(50) NOT NULL DEFAULT 'Indian',
            `mother_id_number` varchar(50) DEFAULT NULL,
            `mother_mobile` varchar(15) DEFAULT NULL,
            `mother_address` text DEFAULT NULL,
            `father_name` varchar(200) DEFAULT NULL,
            `father_dob` date DEFAULT NULL,
            `father_nationality` varchar(50) DEFAULT 'Indian',
            `father_id_number` varchar(50) DEFAULT NULL,
            `father_mobile` varchar(15) DEFAULT NULL,
            `father_address` text DEFAULT NULL,
            `registration_type` enum('Normal','Late') NOT NULL DEFAULT 'Normal',
            `late_registration_reason` text DEFAULT NULL,
            `registration_office` varchar(100) NOT NULL DEFAULT 'Main Office',
            `remarks` text DEFAULT NULL,
            `status` enum('Draft','Pending','Under Review','Approved','Rejected','Certificate Issued') NOT NULL DEFAULT 'Pending',
            `verifier_id` int(11) DEFAULT NULL,
            `verifier_remarks` text DEFAULT NULL,
            `certificate_number` varchar(50) DEFAULT NULL,
            `certificate_issued_date` datetime DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            `submitted_at` timestamp NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_application_id` (`application_id`),
            KEY `idx_user_id` (`user_id`),
            KEY `idx_status` (`status`),
            KEY `idx_created_at` (`created_at`),
            KEY `idx_dob` (`date_of_birth`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ",

    'tbl_death_applications' => "
        CREATE TABLE IF NOT EXISTS `tbl_death_applications` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `user_id` int(11) NOT NULL,
            `application_id` varchar(50) NOT NULL,
            `declarant_name` varchar(200) NOT NULL,
            `relationship_to_deceased` varchar(100) NOT NULL,
            `declarant_email` varchar(120) NOT NULL,
            `declarant_mobile` varchar(15) NOT NULL,
            `declarant_address` text NOT NULL,
            `declarant_id_number` varchar(50) DEFAULT NULL,
            `deceased_name` varchar(200) NOT NULL,
            `date_of_death` date NOT NULL,
            `time_of_death` time DEFAULT NULL,
            `place_of_death` enum('Hospital','Home','Other') NOT NULL,
            `hospital_name` varchar(200) DEFAULT NULL,
            `age_at_death` int(3) DEFAULT NULL,
            `deceased_dob` date DEFAULT NULL,
            `sex` enum('Male','Female','Other') NOT NULL,
            `occupation` varchar(100) DEFAULT NULL,
            `marital_status` enum('Single','Married','Divorced','Widowed','Other') DEFAULT NULL,
            `cause_of_death` text NOT NULL,
            `icd_code` varchar(20) DEFAULT NULL,
            `manner_of_death` enum('Natural','Accident','Homicide','Suicide','Pending Investigation') NOT NULL,
            `attending_physician` varchar(200) DEFAULT NULL,
            `physician_registration` varchar(50) DEFAULT NULL,
            `is_medico_legal` boolean DEFAULT FALSE,
            `fir_number` varchar(50) DEFAULT NULL,
            `status` enum('Draft','Pending','Under Review','Approved','Rejected','Certificate Issued') NOT NULL DEFAULT 'Pending',
            `verifier_id` int(11) DEFAULT NULL,
            `verifier_remarks` text DEFAULT NULL,
            `certificate_number` varchar(50) DEFAULT NULL,
            `certificate_issued_date` datetime DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            `submitted_at` timestamp NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_application_id` (`application_id`),
            KEY `idx_user_id` (`user_id`),
            KEY `idx_status` (`status`),
            KEY `idx_created_at` (`created_at`),
            KEY `idx_dod` (`date_of_death`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ",

    'tbl_documents' => "
        CREATE TABLE IF NOT EXISTS `tbl_documents` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `application_id` varchar(50) NOT NULL,
            `application_type` enum('Birth','Death') NOT NULL,
            `document_type` varchar(100) NOT NULL,
            `original_filename` varchar(255) NOT NULL,
            `stored_filename` varchar(255) NOT NULL,
            `file_path` varchar(500) NOT NULL,
            `file_size` bigint(20) NOT NULL,
            `mime_type` varchar(100) NOT NULL,
            `file_checksum` varchar(64) NOT NULL,
            `uploaded_by` int(11) NOT NULL,
            `upload_ip` varchar(45) DEFAULT NULL,
            `is_verified` boolean DEFAULT FALSE,
            `verified_by` int(11) DEFAULT NULL,
            `verified_at` timestamp NULL DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `idx_application_id` (`application_id`),
            KEY `idx_application_type` (`application_type`),
            KEY `idx_document_type` (`document_type`),
            KEY `idx_uploaded_by` (`uploaded_by`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ",

    'tbl_certificates' => "
        CREATE TABLE IF NOT EXISTS `tbl_certificates` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `certificate_number` varchar(50) NOT NULL,
            `application_id` varchar(50) NOT NULL,
            `application_type` enum('Birth','Death') NOT NULL,
            `certificate_type` enum('Original','Duplicate','Corrected') NOT NULL DEFAULT 'Original',
            `issued_by` int(11) NOT NULL,
            `issued_to` varchar(200) NOT NULL,
            `pdf_path` varchar(500) DEFAULT NULL,
            `qr_code` text DEFAULT NULL,
            `digital_signature` text DEFAULT NULL,
            `verification_url` varchar(500) DEFAULT NULL,
            `is_active` boolean DEFAULT TRUE,
            `revoked_at` timestamp NULL DEFAULT NULL,
            `revoked_by` int(11) DEFAULT NULL,
            `revocation_reason` text DEFAULT NULL,
            `issued_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_certificate_number` (`certificate_number`),
            KEY `idx_application_id` (`application_id`),
            KEY `idx_application_type` (`application_type`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ",

    'tbl_audit_log' => "
        CREATE TABLE IF NOT EXISTS `tbl_audit_log` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `user_id` int(11) DEFAULT NULL,
            `action` varchar(100) NOT NULL,
            `table_name` varchar(100) DEFAULT NULL,
            `record_id` varchar(50) DEFAULT NULL,
            `old_values` text DEFAULT NULL,
            `new_values` text DEFAULT NULL,
            `ip_address` varchar(45) DEFAULT NULL,
            `user_agent` text DEFAULT NULL,
            `session_id` varchar(255) DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `idx_user_id` (`user_id`),
            KEY `idx_action` (`action`),
            KEY `idx_created_at` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ",

    'tbl_otp_verification' => "
        CREATE TABLE IF NOT EXISTS `tbl_otp_verification` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `user_id` int(11) DEFAULT NULL,
            `mobile_number` varchar(15) DEFAULT NULL,
            `email` varchar(120) DEFAULT NULL,
            `otp_code` varchar(10) NOT NULL,
            `otp_type` enum('Registration','Login','Password Reset','Mobile Verification','Email Verification') NOT NULL,
            `is_used` boolean DEFAULT FALSE,
            `expires_at` timestamp NOT NULL,
            `used_at` timestamp NULL DEFAULT NULL,
            `ip_address` varchar(45) DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `idx_user_id` (`user_id`),
            KEY `idx_expires_at` (`expires_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ",

    'tbl_system_settings' => "
        CREATE TABLE IF NOT EXISTS `tbl_system_settings` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `setting_key` varchar(100) NOT NULL,
            `setting_value` text DEFAULT NULL,
            `setting_type` enum('string','integer','boolean','json') NOT NULL DEFAULT 'string',
            `description` text DEFAULT NULL,
            `is_public` boolean DEFAULT FALSE,
            `updated_by` int(11) DEFAULT NULL,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_setting_key` (`setting_key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    "
];

foreach ($tables_sql as $table_name => $sql) {
    try {
        $dbh->exec($sql);
        output("Created table: $table_name", $nl);
    } catch (PDOException $e) {
        output("Error creating $table_name: " . $e->getMessage(), $nl);
    }
}

// ============================================================
// STEP 2: Migrate Users from tbluser -> tbl_users_enhanced
// ============================================================
output($nl . "=== STEP 2: Migrating Users ===" . $nl, $nl);

// Check if old table exists
$oldTableExists = false;
try {
    $check = $dbh->query("SELECT 1 FROM tbluser LIMIT 1");
    $oldTableExists = true;
} catch (PDOException $e) {
    output("Old tbluser table does not exist. Skipping user migration.", $nl);
}

if ($oldTableExists) {
    // Check if already migrated
    $existingCount = $dbh->query("SELECT COUNT(*) FROM tbl_users_enhanced")->fetchColumn();

    if ($existingCount > 0) {
        output("tbl_users_enhanced already has $existingCount records. Skipping user migration.", $nl);
    } else {
        $users = $dbh->query("SELECT * FROM tbluser")->fetchAll();
        $migrated = 0;

        $stmt = $dbh->prepare("
            INSERT INTO tbl_users_enhanced (id, first_name, last_name, email, mobile_number, password_hash, address, role, created_at)
            VALUES (:id, :fname, :lname, :email, :mobile, :password, :address, 'Citizen', :created)
        ");

        foreach ($users as $user) {
            try {
                $email = 'user_' . $user->ID . '@placeholder.local';
                $created = isset($user->RegDate) ? $user->RegDate : date('Y-m-d H:i:s');

                $stmt->execute([
                    ':id' => $user->ID,
                    ':fname' => $user->FirstName,
                    ':lname' => $user->LastName,
                    ':email' => $email,
                    ':mobile' => $user->MobileNumber,
                    ':password' => $user->Password,  // Keep MD5 hash; login will handle dual-check
                    ':address' => $user->Address,
                    ':created' => $created
                ]);
                $migrated++;
            } catch (PDOException $e) {
                output("  Error migrating user ID {$user->ID}: " . $e->getMessage(), $nl);
            }
        }
        output("Migrated $migrated users from tbluser -> tbl_users_enhanced", $nl);
    }
}

// ============================================================
// STEP 3: Migrate Birth Applications
// ============================================================
output($nl . "=== STEP 3: Migrating Birth Applications ===" . $nl, $nl);

$oldBirthExists = false;
try {
    $check = $dbh->query("SELECT 1 FROM tblapplication LIMIT 1");
    $oldBirthExists = true;
} catch (PDOException $e) {
    output("Old tblapplication table does not exist. Skipping birth migration.", $nl);
}

if ($oldBirthExists) {
    $existingCount = $dbh->query("SELECT COUNT(*) FROM tbl_birth_applications")->fetchColumn();

    if ($existingCount > 0) {
        output("tbl_birth_applications already has $existingCount records. Skipping.", $nl);
    } else {
        $apps = $dbh->query("SELECT a.*, u.FirstName, u.LastName FROM tblapplication a LEFT JOIN tbluser u ON a.UserID = u.ID")->fetchAll();
        $migrated = 0;

        $stmt = $dbh->prepare("
            INSERT INTO tbl_birth_applications (
                user_id, application_id, applicant_name, relationship_to_child, applicant_type,
                applicant_email, applicant_mobile, applicant_address, child_name, date_of_birth,
                place_of_birth, sex, father_name, mother_name, mother_dob,
                registration_type, registration_office, status, verifier_remarks, created_at, submitted_at
            ) VALUES (
                :uid, :appid, :applicant_name, 'Father', 'Citizen',
                :email, :mobile, :address, :child_name, :dob,
                :place, :sex, :father, 'Not provided', '1900-01-01',
                'Normal', 'Main Office', :status, :remarks, :created, :created
            )
        ");

        foreach ($apps as $app) {
            try {
                // Map status
                $status = 'Pending';
                if ($app->Status === 'Verified') $status = 'Approved';
                elseif ($app->Status === 'Rejected') $status = 'Rejected';
                elseif (!empty($app->Status)) $status = $app->Status;

                // Normalize place_of_birth to enum
                $place = 'Other';
                if (stripos($app->PlaceofBirth, 'hospital') !== false) $place = 'Hospital';
                elseif (stripos($app->PlaceofBirth, 'home') !== false) $place = 'Home';

                // Normalize sex to enum
                $sex = 'Other';
                if (stripos($app->Gender, 'male') !== false && stripos($app->Gender, 'female') === false) $sex = 'Male';
                elseif (stripos($app->Gender, 'female') !== false) $sex = 'Female';

                $applicantName = trim(($app->FirstName ?? '') . ' ' . ($app->LastName ?? ''));
                if (empty($applicantName)) $applicantName = $app->NameofFather ?? 'Unknown';

                $stmt->execute([
                    ':uid' => $app->UserID,
                    ':appid' => $app->ApplicationID,
                    ':applicant_name' => $applicantName,
                    ':email' => $app->Email ?? 'unknown@placeholder.local',
                    ':mobile' => $app->MobileNumber ?? '0000000000',
                    ':address' => $app->PermanentAdd ?? '',
                    ':child_name' => $app->FullName,
                    ':dob' => $app->DateofBirth,
                    ':place' => $place,
                    ':sex' => $sex,
                    ':father' => $app->NameofFather,
                    ':status' => $status,
                    ':remarks' => $app->Remark,
                    ':created' => $app->Dateofapply ?? date('Y-m-d H:i:s')
                ]);
                $migrated++;
            } catch (PDOException $e) {
                output("  Error migrating birth app {$app->ApplicationID}: " . $e->getMessage(), $nl);
            }
        }
        output("Migrated $migrated birth applications", $nl);
    }
}

// ============================================================
// STEP 4: Migrate Death Applications
// ============================================================
output($nl . "=== STEP 4: Migrating Death Applications ===" . $nl, $nl);

$oldDeathExists = false;
try {
    $check = $dbh->query("SELECT 1 FROM tblapplicat LIMIT 1");
    $oldDeathExists = true;
} catch (PDOException $e) {
    output("Old tblapplicat table does not exist. Skipping death migration.", $nl);
}

if ($oldDeathExists) {
    $existingCount = $dbh->query("SELECT COUNT(*) FROM tbl_death_applications")->fetchColumn();

    if ($existingCount > 0) {
        output("tbl_death_applications already has $existingCount records. Skipping.", $nl);
    } else {
        $apps = $dbh->query("SELECT a.*, u.FirstName, u.LastName FROM tblapplicat a LEFT JOIN tbluser u ON a.UserID = u.ID")->fetchAll();
        $migrated = 0;

        $stmt = $dbh->prepare("
            INSERT INTO tbl_death_applications (
                user_id, application_id, declarant_name, relationship_to_deceased,
                declarant_email, declarant_mobile, declarant_address,
                deceased_name, date_of_death, place_of_death, sex,
                cause_of_death, manner_of_death,
                status, verifier_remarks, created_at, submitted_at
            ) VALUES (
                :uid, :appid, :declarant, 'Other',
                :email, :mobile, :address,
                :deceased, :dod, :place, :sex,
                'Not provided in original system', 'Natural',
                :status, :remarks, :created, :created
            )
        ");

        foreach ($apps as $app) {
            try {
                $status = 'Pending';
                if ($app->Status === 'Verified') $status = 'Approved';
                elseif ($app->Status === 'Rejected') $status = 'Rejected';
                elseif (!empty($app->Status)) $status = $app->Status;

                $place = 'Other';
                if (isset($app->PlaceofBirth)) {
                    if (stripos($app->PlaceofBirth, 'hospital') !== false) $place = 'Hospital';
                    elseif (stripos($app->PlaceofBirth, 'home') !== false) $place = 'Home';
                }

                $sex = 'Other';
                if (isset($app->Gender)) {
                    if (stripos($app->Gender, 'male') !== false && stripos($app->Gender, 'female') === false) $sex = 'Male';
                    elseif (stripos($app->Gender, 'female') !== false) $sex = 'Female';
                }

                $declarant = $app->NameofFather ?? trim(($app->FirstName ?? '') . ' ' . ($app->LastName ?? ''));
                if (empty($declarant)) $declarant = 'Unknown';

                $stmt->execute([
                    ':uid' => $app->UserID,
                    ':appid' => $app->ApplicationID,
                    ':declarant' => $declarant,
                    ':email' => $app->Email ?? 'unknown@placeholder.local',
                    ':mobile' => $app->MobileNumber ?? '0000000000',
                    ':address' => $app->PermanentAdd ?? '',
                    ':deceased' => $app->FullName,
                    ':dod' => $app->DateofBirth, // Old schema reuses DateofBirth for death date
                    ':place' => $place,
                    ':sex' => $sex,
                    ':status' => $status,
                    ':remarks' => $app->Remark,
                    ':created' => $app->Dateofapply ?? date('Y-m-d H:i:s')
                ]);
                $migrated++;
            } catch (PDOException $e) {
                output("  Error migrating death app {$app->ApplicationID}: " . $e->getMessage(), $nl);
            }
        }
        output("Migrated $migrated death applications", $nl);
    }
}

// ============================================================
// STEP 5: Insert Default System Settings
// ============================================================
output($nl . "=== STEP 5: Default System Settings ===" . $nl, $nl);

$settingsCount = $dbh->query("SELECT COUNT(*) FROM tbl_system_settings")->fetchColumn();
if ($settingsCount == 0) {
    $dbh->exec("
        INSERT INTO tbl_system_settings (setting_key, setting_value, setting_type, description, is_public) VALUES
        ('site_name', 'Official Birth & Death Certificate Portal', 'string', 'Website name', TRUE),
        ('site_description', 'Government of India - Ministry of Home Affairs', 'string', 'Website description', TRUE),
        ('max_file_size', '5242880', 'integer', 'Maximum file upload size in bytes (5MB)', FALSE),
        ('allowed_file_types', '[\"pdf\",\"jpg\",\"jpeg\",\"png\"]', 'json', 'Allowed file types for document upload', FALSE),
        ('session_timeout', '3600', 'integer', 'Session timeout in seconds', FALSE),
        ('max_login_attempts', '5', 'integer', 'Maximum failed login attempts before lockout', FALSE)
    ");
    output("Inserted default system settings", $nl);
} else {
    output("System settings already exist ($settingsCount entries). Skipping.", $nl);
}

// ============================================================
// DONE
// ============================================================
output($nl . "=== Migration Complete ===" . $nl, $nl);
output("Old tables have NOT been dropped (kept as backup).", $nl);
output("You can now use the enhanced tables in the application.", $nl);
?>
