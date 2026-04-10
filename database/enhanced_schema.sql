-- Enhanced Database Schema for Official Birth & Death Certificate System
-- This schema supports government-standard requirements with proper security and audit trails

-- Enhanced Birth Applications Table
CREATE TABLE IF NOT EXISTS `tbl_birth_applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `application_id` varchar(50) NOT NULL UNIQUE,
  
  -- Applicant Details
  `applicant_name` varchar(200) NOT NULL,
  `relationship_to_child` enum('Mother','Father','Parent','Grandparent','Guardian','Other') NOT NULL,
  `applicant_type` enum('Citizen','Hospital','Government Official') NOT NULL,
  `applicant_email` varchar(120) NOT NULL,
  `applicant_mobile` varchar(15) NOT NULL,
  `applicant_address` text NOT NULL,
  `applicant_id_number` varchar(50) DEFAULT NULL,
  
  -- Child Details
  `child_name` varchar(200) NOT NULL,
  `date_of_birth` date NOT NULL,
  `time_of_birth` time DEFAULT NULL,
  `place_of_birth` enum('Hospital','Home','Other') NOT NULL,
  `hospital_name` varchar(200) DEFAULT NULL,
  `sex` enum('Male','Female','Other') NOT NULL,
  `birth_weight` decimal(6,2) DEFAULT NULL,
  `birth_order` int(3) DEFAULT NULL,
  
  -- Mother Details
  `mother_name` varchar(200) NOT NULL,
  `mother_dob` date NOT NULL,
  `mother_nationality` varchar(50) NOT NULL DEFAULT 'Indian',
  `mother_id_number` varchar(50) DEFAULT NULL,
  `mother_mobile` varchar(15) DEFAULT NULL,
  `mother_address` text DEFAULT NULL,
  
  -- Father Details
  `father_name` varchar(200) DEFAULT NULL,
  `father_dob` date DEFAULT NULL,
  `father_nationality` varchar(50) DEFAULT 'Indian',
  `father_id_number` varchar(50) DEFAULT NULL,
  `father_mobile` varchar(15) DEFAULT NULL,
  `father_address` text DEFAULT NULL,
  
  -- Registration Details
  `registration_type` enum('Normal','Late') NOT NULL DEFAULT 'Normal',
  `late_registration_reason` text DEFAULT NULL,
  `registration_office` varchar(100) NOT NULL,
  `remarks` text DEFAULT NULL,
  
  -- Status and Tracking
  `status` enum('Draft','Pending','Under Review','Approved','Rejected','Certificate Issued') NOT NULL DEFAULT 'Pending',
  `verifier_id` int(11) DEFAULT NULL,
  `verifier_remarks` text DEFAULT NULL,
  `certificate_number` varchar(50) DEFAULT NULL,
  `certificate_issued_date` datetime DEFAULT NULL,
  
  -- Timestamps
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `submitted_at` timestamp NULL DEFAULT NULL,
  
  PRIMARY KEY (`id`),
  KEY `idx_application_id` (`application_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Enhanced Death Applications Table
CREATE TABLE IF NOT EXISTS `tbl_death_applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `application_id` varchar(50) NOT NULL UNIQUE,
  
  -- Applicant/Declarant Details
  `declarant_name` varchar(200) NOT NULL,
  `relationship_to_deceased` varchar(100) NOT NULL,
  `declarant_email` varchar(120) NOT NULL,
  `declarant_mobile` varchar(15) NOT NULL,
  `declarant_address` text NOT NULL,
  `declarant_id_number` varchar(50) DEFAULT NULL,
  
  -- Deceased Details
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
  
  -- Medical Details
  `cause_of_death` text NOT NULL,
  `icd_code` varchar(20) DEFAULT NULL,
  `manner_of_death` enum('Natural','Accident','Homicide','Suicide','Pending Investigation') NOT NULL,
  `attending_physician` varchar(200) DEFAULT NULL,
  `physician_registration` varchar(50) DEFAULT NULL,
  `is_medico_legal` boolean DEFAULT FALSE,
  `fir_number` varchar(50) DEFAULT NULL,
  
  -- Status and Tracking
  `status` enum('Draft','Pending','Under Review','Approved','Rejected','Certificate Issued') NOT NULL DEFAULT 'Pending',
  `verifier_id` int(11) DEFAULT NULL,
  `verifier_remarks` text DEFAULT NULL,
  `certificate_number` varchar(50) DEFAULT NULL,
  `certificate_issued_date` datetime DEFAULT NULL,
  
  -- Timestamps
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `submitted_at` timestamp NULL DEFAULT NULL,
  
  PRIMARY KEY (`id`),
  KEY `idx_application_id` (`application_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Enhanced Users Table
CREATE TABLE IF NOT EXISTS `tbl_users_enhanced` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL UNIQUE,
  `mobile_number` varchar(15) NOT NULL UNIQUE,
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
  KEY `idx_email` (`email`),
  KEY `idx_mobile` (`mobile_number`),
  KEY `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Documents Table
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Audit Log Table
CREATE TABLE IF NOT EXISTS `tbl_audit_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `table_name` varchar(100) DEFAULT NULL,
  `record_id` varchar(50) DEFAULT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_action` (`action`),
  KEY `idx_table_name` (`table_name`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Certificates Table
CREATE TABLE IF NOT EXISTS `tbl_certificates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `certificate_number` varchar(50) NOT NULL UNIQUE,
  `application_id` varchar(50) NOT NULL,
  `application_type` enum('Birth','Death') NOT NULL,
  `certificate_type` enum('Original','Duplicate','Corrected') NOT NULL DEFAULT 'Original',
  `issued_by` int(11) NOT NULL,
  `issued_to` varchar(200) NOT NULL,
  `pdf_path` varchar(500) NOT NULL,
  `qr_code` text NOT NULL,
  `digital_signature` text DEFAULT NULL,
  `verification_url` varchar(500) NOT NULL,
  `is_active` boolean DEFAULT TRUE,
  `revoked_at` timestamp NULL DEFAULT NULL,
  `revoked_by` int(11) DEFAULT NULL,
  `revocation_reason` text DEFAULT NULL,
  `issued_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_certificate_number` (`certificate_number`),
  KEY `idx_application_id` (`application_id`),
  KEY `idx_application_type` (`application_type`),
  KEY `idx_issued_by` (`issued_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- OTP Verification Table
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
  KEY `idx_mobile_number` (`mobile_number`),
  KEY `idx_email` (`email`),
  KEY `idx_otp_type` (`otp_type`),
  KEY `idx_expires_at` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- System Settings Table
CREATE TABLE IF NOT EXISTS `tbl_system_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL UNIQUE,
  `setting_value` text DEFAULT NULL,
  `setting_type` enum('string','integer','boolean','json') NOT NULL DEFAULT 'string',
  `description` text DEFAULT NULL,
  `is_public` boolean DEFAULT FALSE,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert default system settings
INSERT INTO `tbl_system_settings` (`setting_key`, `setting_value`, `setting_type`, `description`, `is_public`) VALUES
('site_name', 'Official Birth & Death Certificate Portal', 'string', 'Website name', TRUE),
('site_description', 'Government of India - Ministry of Home Affairs', 'string', 'Website description', TRUE),
('max_file_size', '5242880', 'integer', 'Maximum file upload size in bytes (5MB)', FALSE),
('allowed_file_types', '["pdf","jpg","jpeg","png"]', 'json', 'Allowed file types for document upload', FALSE),
('certificate_validity_years', '99', 'integer', 'Certificate validity in years', FALSE),
('auto_save_interval', '60', 'integer', 'Auto-save interval in seconds', FALSE),
('session_timeout', '3600', 'integer', 'Session timeout in seconds', FALSE),
('max_login_attempts', '5', 'integer', 'Maximum failed login attempts before lockout', FALSE),
('lockout_duration', '1800', 'integer', 'Account lockout duration in seconds', FALSE);

-- Create indexes for better performance
CREATE INDEX idx_birth_dob ON tbl_birth_applications(date_of_birth);
CREATE INDEX idx_death_dod ON tbl_death_applications(date_of_death);
CREATE INDEX idx_certificates_active ON tbl_certificates(is_active);
CREATE INDEX idx_audit_log_date ON tbl_audit_log(created_at);

-- Create views for reporting
CREATE VIEW vw_application_summary AS
SELECT 
    'Birth' as application_type,
    COUNT(*) as total_applications,
    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status = 'Under Review' THEN 1 ELSE 0 END) as under_review,
    SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) as approved,
    SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) as rejected,
    SUM(CASE WHEN status = 'Certificate Issued' THEN 1 ELSE 0 END) as issued
FROM tbl_birth_applications
UNION ALL
SELECT 
    'Death' as application_type,
    COUNT(*) as total_applications,
    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status = 'Under Review' THEN 1 ELSE 0 END) as under_review,
    SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) as approved,
    SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) as rejected,
    SUM(CASE WHEN status = 'Certificate Issued' THEN 1 ELSE 0 END) as issued
FROM tbl_death_applications;