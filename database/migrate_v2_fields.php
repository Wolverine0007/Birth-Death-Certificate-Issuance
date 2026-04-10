<?php
/**
 * Migration V2: Add missing mandatory fields per Indian RBD Act Form No. 1 & Form No. 2
 * Safe to re-run - uses ALTER TABLE IF NOT EXISTS pattern
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'library123');
define('DB_NAME', 'obcms_db');
define('DB_PORT', '3307');

$nl = php_sapi_name() === 'cli' ? "\n" : "<br>";

try {
    $dbh = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME,
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"]
    );
    echo "Connected to database" . $nl;
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage() . $nl);
}

function addColumnIfNotExists($dbh, $table, $column, $definition, $nl) {
    $check = $dbh->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = '" . DB_NAME . "' AND TABLE_NAME = '$table' AND COLUMN_NAME = '$column'")->fetchColumn();
    if ($check == 0) {
        $dbh->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
        echo "  Added: $table.$column" . $nl;
    } else {
        echo "  Exists: $table.$column" . $nl;
    }
}

// ============================================================
// BIRTH APPLICATION: New columns per Form No. 1 (RBD Act)
// ============================================================
echo $nl . "=== Adding Birth Application Fields ===" . $nl;

// Statistical Information (Form No. 1, Items 8-20)
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'religion', "VARCHAR(50) DEFAULT NULL AFTER `birth_order`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'father_education', "VARCHAR(100) DEFAULT NULL AFTER `religion`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'mother_education', "VARCHAR(100) DEFAULT NULL AFTER `father_education`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'father_occupation', "VARCHAR(100) DEFAULT NULL AFTER `mother_education`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'mother_occupation', "VARCHAR(100) DEFAULT NULL AFTER `father_occupation`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'mother_age_at_marriage', "INT(3) DEFAULT NULL AFTER `mother_occupation`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'mother_age_at_birth', "INT(3) DEFAULT NULL AFTER `mother_age_at_marriage`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'total_children_born_alive', "INT(3) DEFAULT NULL AFTER `mother_age_at_birth`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'delivery_attention_type', "VARCHAR(100) DEFAULT NULL AFTER `total_children_born_alive`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'delivery_method', "VARCHAR(50) DEFAULT NULL AFTER `delivery_attention_type`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'pregnancy_duration_weeks', "INT(3) DEFAULT NULL AFTER `delivery_method`", $nl);

// Structured address fields for mother's residence
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'mother_residence_state', "VARCHAR(100) DEFAULT NULL AFTER `pregnancy_duration_weeks`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'mother_residence_district', "VARCHAR(100) DEFAULT NULL AFTER `mother_residence_state`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'mother_residence_city', "VARCHAR(200) DEFAULT NULL AFTER `mother_residence_district`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'mother_residence_pin', "VARCHAR(10) DEFAULT NULL AFTER `mother_residence_city`", $nl);

// Structured address for place of birth
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'birth_state', "VARCHAR(100) DEFAULT NULL AFTER `mother_residence_pin`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'birth_district', "VARCHAR(100) DEFAULT NULL AFTER `birth_state`", $nl);

// Structured address for applicant
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'applicant_state', "VARCHAR(100) DEFAULT NULL AFTER `birth_district`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'applicant_district', "VARCHAR(100) DEFAULT NULL AFTER `applicant_state`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'applicant_city', "VARCHAR(200) DEFAULT NULL AFTER `applicant_district`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'applicant_pin', "VARCHAR(10) DEFAULT NULL AFTER `applicant_city`", $nl);

// Permanent address of parents (separate from present)
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'parents_permanent_address', "TEXT DEFAULT NULL AFTER `applicant_pin`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'parents_permanent_state', "VARCHAR(100) DEFAULT NULL AFTER `parents_permanent_address`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'parents_permanent_district', "VARCHAR(100) DEFAULT NULL AFTER `parents_permanent_state`", $nl);
addColumnIfNotExists($dbh, 'tbl_birth_applications', 'parents_permanent_pin', "VARCHAR(10) DEFAULT NULL AFTER `parents_permanent_district`", $nl);

// ============================================================
// DEATH APPLICATION: New columns per Form No. 2 (RBD Act)
// ============================================================
echo $nl . "=== Adding Death Application Fields ===" . $nl;

addColumnIfNotExists($dbh, 'tbl_death_applications', 'religion', "VARCHAR(50) DEFAULT NULL AFTER `marital_status`", $nl);
addColumnIfNotExists($dbh, 'tbl_death_applications', 'deceased_education', "VARCHAR(100) DEFAULT NULL AFTER `religion`", $nl);
addColumnIfNotExists($dbh, 'tbl_death_applications', 'father_husband_wife_name', "VARCHAR(200) DEFAULT NULL AFTER `deceased_education`", $nl);

// Deceased permanent address (structured)
addColumnIfNotExists($dbh, 'tbl_death_applications', 'deceased_permanent_address', "TEXT DEFAULT NULL AFTER `father_husband_wife_name`", $nl);
addColumnIfNotExists($dbh, 'tbl_death_applications', 'deceased_state', "VARCHAR(100) DEFAULT NULL AFTER `deceased_permanent_address`", $nl);
addColumnIfNotExists($dbh, 'tbl_death_applications', 'deceased_district', "VARCHAR(100) DEFAULT NULL AFTER `deceased_state`", $nl);
addColumnIfNotExists($dbh, 'tbl_death_applications', 'deceased_city', "VARCHAR(200) DEFAULT NULL AFTER `deceased_district`", $nl);
addColumnIfNotExists($dbh, 'tbl_death_applications', 'deceased_pin', "VARCHAR(10) DEFAULT NULL AFTER `deceased_city`", $nl);

// Medical details
addColumnIfNotExists($dbh, 'tbl_death_applications', 'medical_attention_type', "VARCHAR(100) DEFAULT NULL AFTER `deceased_pin`", $nl);
addColumnIfNotExists($dbh, 'tbl_death_applications', 'cause_medically_certified', "BOOLEAN DEFAULT NULL AFTER `medical_attention_type`", $nl);

// Female-specific: pregnancy-related death
addColumnIfNotExists($dbh, 'tbl_death_applications', 'is_pregnancy_related', "VARCHAR(100) DEFAULT NULL AFTER `cause_medically_certified`", $nl);

// Habit information
addColumnIfNotExists($dbh, 'tbl_death_applications', 'smoking_habit_years', "INT(3) DEFAULT NULL AFTER `is_pregnancy_related`", $nl);
addColumnIfNotExists($dbh, 'tbl_death_applications', 'tobacco_chewing_years', "INT(3) DEFAULT NULL AFTER `smoking_habit_years`", $nl);
addColumnIfNotExists($dbh, 'tbl_death_applications', 'alcohol_habit_years', "INT(3) DEFAULT NULL AFTER `tobacco_chewing_years`", $nl);

// Age breakdown for infant deaths
addColumnIfNotExists($dbh, 'tbl_death_applications', 'age_at_death_months', "INT(3) DEFAULT NULL AFTER `alcohol_habit_years`", $nl);
addColumnIfNotExists($dbh, 'tbl_death_applications', 'age_at_death_days', "INT(3) DEFAULT NULL AFTER `age_at_death_months`", $nl);
addColumnIfNotExists($dbh, 'tbl_death_applications', 'age_at_death_hours', "INT(5) DEFAULT NULL AFTER `age_at_death_days`", $nl);

// Declarant structured address
addColumnIfNotExists($dbh, 'tbl_death_applications', 'declarant_state', "VARCHAR(100) DEFAULT NULL AFTER `age_at_death_hours`", $nl);
addColumnIfNotExists($dbh, 'tbl_death_applications', 'declarant_district', "VARCHAR(100) DEFAULT NULL AFTER `declarant_state`", $nl);
addColumnIfNotExists($dbh, 'tbl_death_applications', 'declarant_pin', "VARCHAR(10) DEFAULT NULL AFTER `declarant_district`", $nl);

echo $nl . "=== Migration V2 Complete ===" . $nl;
echo "All missing mandatory fields from RBD Act Form No. 1 & 2 have been added." . $nl;
?>
