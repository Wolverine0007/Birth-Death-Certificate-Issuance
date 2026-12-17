<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('../includes/gov-ui-components.php');
include('../includes/email-helper.php');
include('../includes/email-templates.php');

if (!isset($_SESSION['OBCMSuid']) || empty($_SESSION['OBCMSuid'])) {
    header('location:logout.php');
} else {
    $uid = $_SESSION['OBCMSuid'];
    $reapplyData = null;
    $reapplyId = $_GET['reapply'] ?? '';

    if ($reapplyId !== '') {
        $reapplyQuery = $dbh->prepare("SELECT * FROM tbl_birth_applications WHERE application_id = :appid AND user_id = :uid AND status = 'Rejected'");
        $reapplyQuery->execute([':appid' => $reapplyId, ':uid' => $uid]);
        $reapplyData = $reapplyQuery->fetch(PDO::FETCH_ASSOC);
        if (!$reapplyData) {
            $_SESSION['error_message'] = 'Only rejected applications can be revised and resubmitted.';
            header('location:dashboard.php');
            exit;
        }
    }

    if(isset($_POST['submit'])) {
        $reapplySubmitId = $_POST['reapply_id'] ?? '';
        $isReapply = $reapplySubmitId !== '';

        if ($isReapply) {
            $checkReapply = $dbh->prepare("SELECT application_id FROM tbl_birth_applications WHERE application_id = :appid AND user_id = :uid AND status = 'Rejected'");
            $checkReapply->execute([':appid' => $reapplySubmitId, ':uid' => $uid]);
            if ($checkReapply->rowCount() === 0) {
                $_SESSION['error_message'] = 'This application is not available for reapply.';
                header('location:dashboard.php');
                exit;
            }
            $appnumber = $reapplySubmitId;
        } else {
            // Generate unique application number
            $appnumber = 'BR' . date('Ymd') . sprintf('%06d', mt_rand(1, 999999));
        }

        // Applicant Details
        $applicant_name = trim($_POST['applicant_name']);
        $relationship = $_POST['relationship'];
        $applicant_type = $_POST['applicant_type'];
        $applicant_email = trim($_POST['applicant_email']);
        $applicant_mobile = trim($_POST['applicant_mobile']);
        $applicant_address = trim($_POST['applicant_address']);
        $applicant_id = trim($_POST['applicant_id'] ?? '');

        // Child Details
        $child_name = trim($_POST['child_name']);
        $dob = $_POST['dob'];
        $time_of_birth = !empty($_POST['time_of_birth']) ? $_POST['time_of_birth'] : null;
        $place_of_birth = $_POST['place_of_birth'];
        $hospital_name = trim($_POST['hospital_name'] ?? '');
        $sex = $_POST['sex'];
        $birth_weight = !empty($_POST['birth_weight']) ? $_POST['birth_weight'] : null;
        $birth_order = !empty($_POST['birth_order']) ? $_POST['birth_order'] : null;

        // Mother Details
        $mother_name = trim($_POST['mother_name']);
        $mother_dob = $_POST['mother_dob'];
        $mother_nationality = trim($_POST['mother_nationality']);
        $mother_id = trim($_POST['mother_id'] ?? '');
        $mother_mobile = trim($_POST['mother_mobile'] ?? '');

        // Father Details
        $father_name = trim($_POST['father_name'] ?? '');
        $father_dob = !empty($_POST['father_dob']) ? $_POST['father_dob'] : null;
        $father_nationality = trim($_POST['father_nationality'] ?? 'Indian');
        $father_id = trim($_POST['father_id'] ?? '');
        $father_mobile = trim($_POST['father_mobile'] ?? '');

        // Registration Details
        $registration_type = $_POST['registration_type'] ?? 'Normal';
        $registration_office = trim($_POST['registration_office'] ?? 'Main Office');
        $remarks = trim($_POST['remarks'] ?? '');

        if ($isReapply) {
            $sql = "UPDATE tbl_birth_applications SET
                applicant_name = :applicant_name,
                relationship_to_child = :relationship,
                applicant_type = :applicant_type,
                applicant_email = :applicant_email,
                applicant_mobile = :applicant_mobile,
                applicant_address = :applicant_address,
                applicant_id_number = :applicant_id,
                child_name = :child_name,
                date_of_birth = :dob,
                time_of_birth = :time_of_birth,
                place_of_birth = :place_of_birth,
                hospital_name = :hospital_name,
                sex = :sex,
                birth_weight = :birth_weight,
                birth_order = :birth_order,
                mother_name = :mother_name,
                mother_dob = :mother_dob,
                mother_nationality = :mother_nationality,
                mother_id_number = :mother_id,
                mother_mobile = :mother_mobile,
                father_name = :father_name,
                father_dob = :father_dob,
                father_nationality = :father_nationality,
                father_id_number = :father_id,
                father_mobile = :father_mobile,
                registration_type = :registration_type,
                registration_office = :registration_office,
                remarks = :remarks,
                status = 'Pending',
                verifier_remarks = NULL,
                submitted_at = NOW()
                WHERE application_id = :appnumber AND user_id = :uid";
        } else {
            // Insert into enhanced birth application table
            $sql = "INSERT INTO tbl_birth_applications (
            user_id, application_id,
            applicant_name, relationship_to_child, applicant_type,
            applicant_email, applicant_mobile, applicant_address, applicant_id_number,
            child_name, date_of_birth, time_of_birth, place_of_birth,
            hospital_name, sex, birth_weight, birth_order,
            mother_name, mother_dob, mother_nationality, mother_id_number, mother_mobile,
            father_name, father_dob, father_nationality, father_id_number, father_mobile,
            registration_type, registration_office, remarks,
            status, submitted_at
        ) VALUES (
            :uid, :appnumber,
            :applicant_name, :relationship, :applicant_type,
            :applicant_email, :applicant_mobile, :applicant_address, :applicant_id,
            :child_name, :dob, :time_of_birth, :place_of_birth,
            :hospital_name, :sex, :birth_weight, :birth_order,
            :mother_name, :mother_dob, :mother_nationality, :mother_id, :mother_mobile,
            :father_name, :father_dob, :father_nationality, :father_id, :father_mobile,
            :registration_type, :registration_office, :remarks,
            'Pending', NOW()
        )";
        }

        $query = $dbh->prepare($sql);
        $query->bindParam(':uid', $uid, PDO::PARAM_INT);
        $query->bindParam(':appnumber', $appnumber, PDO::PARAM_STR);
        $query->bindParam(':applicant_name', $applicant_name, PDO::PARAM_STR);
        $query->bindParam(':relationship', $relationship, PDO::PARAM_STR);
        $query->bindParam(':applicant_type', $applicant_type, PDO::PARAM_STR);
        $query->bindParam(':applicant_email', $applicant_email, PDO::PARAM_STR);
        $query->bindParam(':applicant_mobile', $applicant_mobile, PDO::PARAM_STR);
        $query->bindParam(':applicant_address', $applicant_address, PDO::PARAM_STR);
        $query->bindParam(':applicant_id', $applicant_id, PDO::PARAM_STR);
        $query->bindParam(':child_name', $child_name, PDO::PARAM_STR);
        $query->bindParam(':dob', $dob, PDO::PARAM_STR);
        $query->bindParam(':time_of_birth', $time_of_birth, PDO::PARAM_STR);
        $query->bindParam(':place_of_birth', $place_of_birth, PDO::PARAM_STR);
        $query->bindParam(':hospital_name', $hospital_name, PDO::PARAM_STR);
        $query->bindParam(':sex', $sex, PDO::PARAM_STR);
        $query->bindParam(':birth_weight', $birth_weight);
        $query->bindParam(':birth_order', $birth_order, PDO::PARAM_INT);
        $query->bindParam(':mother_name', $mother_name, PDO::PARAM_STR);
        $query->bindParam(':mother_dob', $mother_dob, PDO::PARAM_STR);
        $query->bindParam(':mother_nationality', $mother_nationality, PDO::PARAM_STR);
        $query->bindParam(':mother_id', $mother_id, PDO::PARAM_STR);
        $query->bindParam(':mother_mobile', $mother_mobile, PDO::PARAM_STR);
        $query->bindParam(':father_name', $father_name, PDO::PARAM_STR);
        $query->bindParam(':father_dob', $father_dob, PDO::PARAM_STR);
        $query->bindParam(':father_nationality', $father_nationality, PDO::PARAM_STR);
        $query->bindParam(':father_id', $father_id, PDO::PARAM_STR);
        $query->bindParam(':father_mobile', $father_mobile, PDO::PARAM_STR);
        $query->bindParam(':registration_type', $registration_type, PDO::PARAM_STR);
        $query->bindParam(':registration_office', $registration_office, PDO::PARAM_STR);
        $query->bindParam(':remarks', $remarks, PDO::PARAM_STR);

        if($query->execute()) {
            // Handle file uploads
            $fileFields = [
                'hospital_certificate' => 'Hospital Birth Certificate',
                'parent_id_proof' => 'Parent ID Proof',
                'address_proof' => 'Address Proof',
                'marriage_certificate' => 'Marriage Certificate',
                'late_reg_affidavit' => 'Late Registration Affidavit'
            ];

            foreach ($fileFields as $fieldName => $docType) {
                if (isset($_FILES[$fieldName]) && $_FILES[$fieldName]['error'] === UPLOAD_ERR_OK) {
                    handleDocumentUpload($_FILES[$fieldName], $appnumber, 'Birth', $docType, $uid, $dbh);
                }
            }

            // Audit log
            logAuditTrail($dbh, $uid, 'BIRTH_APPLICATION_SUBMITTED', 'tbl_birth_applications', $appnumber);

            // Send confirmation email to applicant
            $userEmail = $applicant_email;
            $userName = $applicant_name;
            if (!empty($userEmail)) {
                sendEmail($userEmail, 'Application Submitted - ' . SITE_NAME, getApplicationSubmittedEmail($userName, $appnumber, 'Birth'));
            }

            $_SESSION['success_message'] = $isReapply
                ? "Birth certificate application resubmitted successfully. Application ID: " . $appnumber . "."
                : "Birth certificate application submitted successfully. Application ID: " . $appnumber . ". Please note this ID for tracking.";
            header('location:dashboard.php');
            exit;
        } else {
            $_SESSION['error_message'] = "Something went wrong. Please try again.";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birth Certificate Application - Official Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .application-container { max-width: 1200px; margin: 0 auto; padding: 24px; }
        .section-header { background: var(--primary-navy); color: white; padding: 16px; margin: 24px 0 0; border-radius: 8px 8px 0 0; }
        .section-content { background: white; padding: 24px; border: 1px solid var(--light-gray); border-radius: 0 0 8px 8px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
        .form-row.single { grid-template-columns: 1fr; }
        .radio-group { display: flex; gap: 16px; }
        .radio-item { display: flex; align-items: center; gap: 8px; }
    </style>
</head>
<body>
    <?php renderTricolorStripe(); ?>
    <?php renderAccessibilityToolbar('../js/accessibility.js'); ?>
    <header class="gov-header">
        <div class="container">
            <div class="header-top">
                <div class="gov-logo">
                    <img src="../img/gov_emblem.png" alt="Government Emblem" class="emblem">
                    <div class="logo-text">
                        <h1>Government of India</h1>
                        <p>Ministry of Home Affairs</p>
                    </div>
                </div>
                <div class="header-actions">
                    <a href="dashboard.php" class="btn btn-outline">Dashboard</a>
                </div>
            </div>
        </div>
    </header>

    <div class="application-container">
        <div class="form-container">
            <h1><?php echo $reapplyData ? 'Revise Birth Certificate Application' : 'Birth Certificate Application'; ?></h1>
            <p>Fields marked with <span style="color: var(--error-red);">*</span> are mandatory.</p>
            <?php if ($reapplyData) { ?>
            <div style="background: #fff4f4; border-left: 4px solid var(--error-red); padding: 16px; border-radius: 8px; margin: 20px 0;">
                <strong>Admin remark:</strong>
                <p style="margin: 8px 0 0;"><?php echo htmlentities($reapplyData['verifier_remarks'] ?: 'No remark provided.'); ?></p>
            </div>
            <?php } ?>

            <form method="POST" id="birthForm" enctype="multipart/form-data">
                <?php if ($reapplyData) { ?>
                <input type="hidden" name="reapply_id" value="<?php echo htmlentities($reapplyData['application_id']); ?>">
                <?php } ?>
                <!-- Section A: Applicant Details -->
                <div class="section-header">
                    <h3>Section A - Applicant Details</h3>
                </div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Full Name</label>
                            <input type="text" name="applicant_name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Relationship to Child</label>
                            <select name="relationship" class="form-input" required>
                                <option value="">Select Relationship</option>
                                <option value="Mother">Mother</option>
                                <option value="Father">Father</option>
                                <option value="Parent">Parent</option>
                                <option value="Grandparent">Grandparent</option>
                                <option value="Guardian">Guardian</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Applicant Type</label>
                            <select name="applicant_type" class="form-input" required>
                                <option value="">Select Type</option>
                                <option value="Citizen">Citizen</option>
                                <option value="Hospital">Hospital</option>
                                <option value="Government Official">Government Official</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Email</label>
                            <input type="email" name="applicant_email" class="form-input" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Mobile Number</label>
                            <input type="tel" name="applicant_mobile" class="form-input" pattern="[0-9]{10}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">National ID / Aadhaar / Passport</label>
                            <input type="text" name="applicant_id" class="form-input">
                        </div>
                    </div>

                    <div class="form-row single">
                        <div class="form-group">
                            <label class="form-label required">Current Address</label>
                            <textarea name="applicant_address" class="form-input" rows="2" required placeholder="House No., Street / Colony Name"></textarea>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">District</label>
                            <input type="text" name="applicant_district" class="form-input" required placeholder="e.g. Pune">
                        </div>
                        <div class="form-group">
                            <label class="form-label required">State</label>
                            <select name="applicant_state" class="form-input" required>
                                <option value="">Select State</option>
                                <option>Andhra Pradesh</option><option>Arunachal Pradesh</option><option>Assam</option><option>Bihar</option><option>Chhattisgarh</option><option>Goa</option><option>Gujarat</option><option>Haryana</option><option>Himachal Pradesh</option><option>Jharkhand</option><option>Karnataka</option><option>Kerala</option><option>Madhya Pradesh</option><option>Maharashtra</option><option>Manipur</option><option>Meghalaya</option><option>Mizoram</option><option>Nagaland</option><option>Odisha</option><option>Punjab</option><option>Rajasthan</option><option>Sikkim</option><option>Tamil Nadu</option><option>Telangana</option><option>Tripura</option><option>Uttar Pradesh</option><option>Uttarakhand</option><option>West Bengal</option><option>Andaman and Nicobar Islands</option><option>Chandigarh</option><option>Dadra and Nagar Haveli and Daman and Diu</option><option>Delhi</option><option>Jammu and Kashmir</option><option>Ladakh</option><option>Lakshadweep</option><option>Puducherry</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">PIN Code</label>
                            <input type="text" name="applicant_pin" class="form-input" pattern="[0-9]{6}" maxlength="6" required placeholder="6-digit PIN">
                        </div>
                    </div>
                </div>


                <!-- Section B: Child Details -->
                <div class="section-header">
                    <h3>Section B - Child Details</h3>
                </div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Child's Full Name</label>
                            <input type="text" name="child_name" class="form-input" required placeholder="Enter name or 'Provisional' if not named">
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Date of Birth</label>
                            <input type="date" name="dob" class="form-input" required max="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Time of Birth</label>
                            <input type="time" name="time_of_birth" class="form-input">
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Sex</label>
                            <div class="radio-group">
                                <div class="radio-item">
                                    <input type="radio" name="sex" value="Male" id="male" required>
                                    <label for="male">Male</label>
                                </div>
                                <div class="radio-item">
                                    <input type="radio" name="sex" value="Female" id="female" required>
                                    <label for="female">Female</label>
                                </div>
                                <div class="radio-item">
                                    <input type="radio" name="sex" value="Other" id="other" required>
                                    <label for="other">Other</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Place of Birth</label>
                            <select name="place_of_birth" class="form-input" required onchange="toggleHospital(this)">
                                <option value="">Select Place</option>
                                <option value="Hospital">Hospital</option>
                                <option value="Home">At Home</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group" id="hospitalField" style="display:none;">
                            <label class="form-label">Hospital Name & Registration ID</label>
                            <input type="text" name="hospital_name" class="form-input" placeholder="Hospital name and registration number">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Birth Weight (grams)</label>
                            <input type="number" name="birth_weight" class="form-input" min="200" max="8000" step="1" placeholder="e.g. 3200">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Birth Order (Child Number)</label>
                            <select name="birth_order" class="form-input">
                                <option value="">Select</option>
                                <option value="1">1st child</option>
                                <option value="2">2nd child</option>
                                <option value="3">3rd child</option>
                                <option value="4">4th child</option>
                                <option value="5">5th child or more</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Village / Town / City of Birth</label>
                            <input type="text" name="birth_village" class="form-input" required placeholder="Village or town where birth occurred">
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Taluk / Tehsil</label>
                            <input type="text" name="birth_taluk" class="form-input" required placeholder="Taluk or Tehsil">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">District of Birth</label>
                            <input type="text" name="birth_district" class="form-input" required placeholder="District">
                        </div>
                        <div class="form-group">
                            <label class="form-label required">State of Birth</label>
                            <select name="birth_state" class="form-input" required>
                                <option value="">Select State</option>
                                <option>Andhra Pradesh</option><option>Arunachal Pradesh</option><option>Assam</option><option>Bihar</option><option>Chhattisgarh</option><option>Goa</option><option>Gujarat</option><option>Haryana</option><option>Himachal Pradesh</option><option>Jharkhand</option><option>Karnataka</option><option>Kerala</option><option>Madhya Pradesh</option><option>Maharashtra</option><option>Manipur</option><option>Meghalaya</option><option>Mizoram</option><option>Nagaland</option><option>Odisha</option><option>Punjab</option><option>Rajasthan</option><option>Sikkim</option><option>Tamil Nadu</option><option>Telangana</option><option>Tripura</option><option>Uttar Pradesh</option><option>Uttarakhand</option><option>West Bengal</option><option>Delhi</option><option>Jammu and Kashmir</option><option>Ladakh</option><option>Puducherry</option><option>Chandigarh</option>
                            </select>
                        </div>
                    </div>
                </div>


                <!-- Section C: Mother Details -->
                <div class="section-header">
                    <h3>Section C - Mother Details</h3>
                </div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Mother's Full Name</label>
                            <input type="text" name="mother_name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Mother's Date of Birth</label>
                            <input type="date" name="mother_dob" class="form-input" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Nationality</label>
                            <input type="text" name="mother_nationality" class="form-input" value="Indian" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Aadhaar Number</label>
                            <input type="text" name="mother_id" class="form-input" pattern="[0-9]{12}" maxlength="12" placeholder="12-digit Aadhaar">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Contact Mobile</label>
                            <input type="tel" name="mother_mobile" class="form-input" pattern="[0-9]{10}" placeholder="10-digit mobile">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Mother's Age at Marriage (years)</label>
                            <input type="number" name="mother_age_marriage" class="form-input" min="18" max="60" placeholder="e.g. 24">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Mother's Education Level</label>
                            <select name="mother_education" class="form-input">
                                <option value="">Select</option>
                                <option value="Illiterate">Illiterate</option>
                                <option value="Primary">Primary (up to 5th)</option>
                                <option value="Middle">Middle (up to 8th)</option>
                                <option value="Matric">Matric / 10th Pass</option>
                                <option value="Intermediate">Intermediate / 12th Pass</option>
                                <option value="Graduate">Graduate</option>
                                <option value="Postgraduate">Postgraduate &amp; Above</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Number of Previous Children Born Alive</label>
                            <input type="number" name="mother_prev_children" class="form-input" min="0" max="20" placeholder="0 if first child">
                        </div>
                    </div>
                </div>


                <!-- Section D: Father Details -->
                <div class="section-header">
                    <h3>Section D - Father Details (if applicable)</h3>
                </div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Father's Full Name</label>
                            <input type="text" name="father_name" class="form-input">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Father's Date of Birth</label>
                            <input type="date" name="father_dob" class="form-input">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nationality</label>
                            <input type="text" name="father_nationality" class="form-input" value="Indian">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Aadhaar Number</label>
                            <input type="text" name="father_id" class="form-input" pattern="[0-9]{12}" maxlength="12" placeholder="12-digit Aadhaar">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Contact Mobile</label>
                            <input type="tel" name="father_mobile" class="form-input" pattern="[0-9]{10}" placeholder="10-digit mobile">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Father's Education Level</label>
                            <select name="father_education" class="form-input">
                                <option value="">Select</option>
                                <option value="Illiterate">Illiterate</option>
                                <option value="Primary">Primary (up to 5th)</option>
                                <option value="Middle">Middle (up to 8th)</option>
                                <option value="Matric">Matric / 10th Pass</option>
                                <option value="Intermediate">Intermediate / 12th Pass</option>
                                <option value="Graduate">Graduate</option>
                                <option value="Postgraduate">Postgraduate &amp; Above</option>
                            </select>
                        </div>
                    </div>
                </div>


                <!-- Section E: Registration Details -->
                <div class="section-header">
                    <h3>Section E - Registration Details</h3>
                </div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Registration Type</label>
                            <select name="registration_type" class="form-input" required>
                                <option value="Normal">Normal Registration</option>
                                <option value="Late">Late Registration</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Registration Office</label>
                            <input type="text" name="registration_office" class="form-input" required placeholder="Enter registration office name">
                        </div>
                    </div>
                    <div class="form-row single">
                        <div class="form-group">
                            <label class="form-label">Remarks</label>
                            <textarea name="remarks" class="form-input" rows="2" placeholder="Any additional remarks"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Section F: Document Upload -->
                <div class="section-header">
                    <h3>Section F - Document Upload</h3>
                </div>
                <div class="section-content">
                    <p style="margin-bottom: 24px; color: var(--dark-slate);">
                        <?php echo $reapplyData ? 'Upload only documents that need correction or replacement. Existing uploaded documents remain attached.' : 'Please upload the required documents. Accepted formats: PDF, JPG, PNG (Max 5MB each)'; ?>
                    </p>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Hospital Birth Certificate/Record</label>
                            <input type="file" name="hospital_certificate" class="form-input" accept=".pdf,.jpg,.jpeg,.png" required>
                            <small style="color: var(--dark-slate); opacity: 0.7;">Upload hospital birth notification or birth record</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Parent ID Proof</label>
                            <input type="file" name="parent_id_proof" class="form-input" accept=".pdf,.jpg,.jpeg,.png" required>
                            <small style="color: var(--dark-slate); opacity: 0.7;">Aadhaar, Passport, or Voter ID of parent</small>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Address Proof</label>
                            <input type="file" name="address_proof" class="form-input" accept=".pdf,.jpg,.jpeg,.png">
                            <small style="color: var(--dark-slate); opacity: 0.7;">Utility bill, ration card, or Aadhaar (if address differs)</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Marriage Certificate</label>
                            <input type="file" name="marriage_certificate" class="form-input" accept=".pdf,.jpg,.jpeg,.png">
                            <small style="color: var(--dark-slate); opacity: 0.7;">Parents' marriage certificate (optional)</small>
                        </div>
                    </div>

                    <div class="form-row" id="lateRegDocs" style="display:none;">
                        <div class="form-group">
                            <label class="form-label">Late Registration Affidavit</label>
                            <input type="file" name="late_reg_affidavit" class="form-input" accept=".pdf,.jpg,.jpeg,.png">
                            <small style="color: var(--dark-slate); opacity: 0.7;">Required for late registrations</small>
                        </div>
                    </div>
                </div>

                <!-- Section G: Declaration -->
                <div class="section-header">
                    <h3>Section G - Declaration</h3>
                </div>
                <div class="section-content">
                    <div class="form-group">
                        <label class="radio-item">
                            <input type="checkbox" required>
                            I hereby declare that the information provided above is true and accurate to the best of my knowledge.
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="radio-item">
                            <input type="checkbox" required>
                            I understand that providing false information is a punishable offense under law.
                        </label>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 32px;">
                    <button type="submit" name="submit" class="btn btn-primary btn-large"><?php echo $reapplyData ? 'Resubmit Application' : 'Submit Application'; ?></button>
                    <button type="button" class="btn btn-outline btn-large" onclick="saveDraft()">Save as Draft</button>
                </div>
            </form>
        </div>
    </div>

    <?php renderGovFooter(); ?>
    <script>
        function toggleHospital(select) {
            const hospitalField = document.getElementById('hospitalField');
            if (select.value === 'Hospital') {
                hospitalField.style.display = 'block';
                hospitalField.querySelector('input').required = true;
            } else {
                hospitalField.style.display = 'none';
                hospitalField.querySelector('input').required = false;
            }
        }

        function saveDraft() {
            alert('Draft saved successfully. You can continue later from your dashboard.');
        }

        // Show late registration documents if late registration is selected
        document.querySelector('select[name="registration_type"]').addEventListener('change', function() {
            const lateRegDocs = document.getElementById('lateRegDocs');
            if (this.value === 'Late') {
                lateRegDocs.style.display = 'block';
            } else {
                lateRegDocs.style.display = 'none';
            }
        });

        // File upload validation
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    if (file.size > 5 * 1024 * 1024) {
                        alert('File size must be less than 5MB');
                        this.value = '';
                    }
                }
            });
        });

        const reapplyData = <?php echo json_encode($reapplyData ?: null); ?>;
        if (reapplyData) {
            const fieldMap = {
                applicant_name: 'applicant_name',
                relationship_to_child: 'relationship',
                applicant_type: 'applicant_type',
                applicant_email: 'applicant_email',
                applicant_mobile: 'applicant_mobile',
                applicant_id_number: 'applicant_id',
                applicant_address: 'applicant_address',
                child_name: 'child_name',
                date_of_birth: 'dob',
                time_of_birth: 'time_of_birth',
                place_of_birth: 'place_of_birth',
                hospital_name: 'hospital_name',
                sex: 'sex',
                birth_weight: 'birth_weight',
                birth_order: 'birth_order',
                mother_name: 'mother_name',
                mother_dob: 'mother_dob',
                mother_nationality: 'mother_nationality',
                mother_id_number: 'mother_id',
                mother_mobile: 'mother_mobile',
                father_name: 'father_name',
                father_dob: 'father_dob',
                father_nationality: 'father_nationality',
                father_id_number: 'father_id',
                father_mobile: 'father_mobile',
                registration_type: 'registration_type',
                registration_office: 'registration_office',
                remarks: 'remarks'
            };

            Object.keys(fieldMap).forEach((dbKey) => {
                const value = reapplyData[dbKey] || '';
                const fieldName = fieldMap[dbKey];
                const fields = document.querySelectorAll(`[name="${fieldName}"]`);
                fields.forEach((field) => {
                    if (field.type === 'radio') {
                        field.checked = field.value === value;
                    } else {
                        field.value = value;
                        field.dispatchEvent(new Event('change'));
                    }
                });
            });

            document.querySelectorAll('input[type="file"]').forEach((field) => {
                field.required = false;
            });
        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>
<?php } ?>
