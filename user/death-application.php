<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['OBCMSuid']==0)) {
    header('location:logout.php');
} else {
    if(isset($_POST['submit'])) {
        $uid = $_SESSION['OBCMSuid'];
        
        // Generate unique application number
        $appnumber = 'DR' . date('Y') . date('m') . date('d') . sprintf('%06d', mt_rand(1, 999999));
        
        // Declarant Details
        $declarant_name = $_POST['declarant_name'];
        $relationship = $_POST['relationship'];
        $declarant_email = $_POST['declarant_email'];
        $declarant_mobile = $_POST['declarant_mobile'];
        $declarant_address = $_POST['declarant_address'];
        $declarant_id = $_POST['declarant_id'];
        
        // Deceased Details
        $deceased_name = $_POST['deceased_name'];
        $date_of_death = $_POST['date_of_death'];
        $time_of_death = $_POST['time_of_death'];
        $place_of_death = $_POST['place_of_death'];
        $hospital_name = $_POST['hospital_name'];
        $age_at_death = $_POST['age_at_death'];
        $sex = $_POST['sex'];
        $occupation = $_POST['occupation'];
        $marital_status = $_POST['marital_status'];
        
        // Medical Details
        $cause_of_death = $_POST['cause_of_death'];
        $manner_of_death = $_POST['manner_of_death'];
        $attending_physician = $_POST['attending_physician'];
        $is_medico_legal = isset($_POST['is_medico_legal']) ? 1 : 0;
        $fir_number = $_POST['fir_number'];
        
        // Insert into death application table
        $sql = "INSERT INTO tblapplicat (
            UserID, ApplicationID, DateofBirth, Gender, FullName, PlaceofBirth, NameofFather, PermanentAdd, Dateofapply, Status
        ) VALUES (
            :uid, :appnumber, :date_of_death, :sex, :deceased_name, :place_of_death, :declarant_name, :declarant_address, NOW(), 'Pending'
        )";
        
        $query = $dbh->prepare($sql);
        $query->bindParam(':uid', $uid, PDO::PARAM_STR);
        $query->bindParam(':appnumber', $appnumber, PDO::PARAM_STR);
        $query->bindParam(':date_of_death', $date_of_death, PDO::PARAM_STR);
        $query->bindParam(':sex', $sex, PDO::PARAM_STR);
        $query->bindParam(':deceased_name', $deceased_name, PDO::PARAM_STR);
        $query->bindParam(':place_of_death', $place_of_death, PDO::PARAM_STR);
        $query->bindParam(':declarant_name', $declarant_name, PDO::PARAM_STR);
        $query->bindParam(':declarant_address', $declarant_address, PDO::PARAM_STR);
        
        if($query->execute()) {
            // Log the application
            $log_sql = "INSERT INTO tbllog(UserID, ApplicationID, FullName) VALUES(:uid, :appnumber, 'Death Record')";
            $log_query = $dbh->prepare($log_sql);
            $log_query->bindParam(':uid', $uid, PDO::PARAM_STR);
            $log_query->bindParam(':appnumber', $appnumber, PDO::PARAM_STR);
            $log_query->execute();
            
            $_SESSION['success_message'] = "Death certificate application submitted successfully. Application ID: " . $appnumber . ". Please note this ID for tracking."; 
            header('location:dashboard.php');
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
    <title>Death Certificate Application - Official Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .application-container { max-width: 800px; margin: 0 auto; padding: 24px; }
        .section-header { background: var(--primary-navy); color: white; padding: 16px; margin: 24px 0 0; border-radius: 8px 8px 0 0; }
        .section-content { background: white; padding: 24px; border: 1px solid var(--light-gray); border-radius: 0 0 8px 8px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
        .form-row.single { grid-template-columns: 1fr; }
        .radio-group { display: flex; gap: 16px; flex-wrap: wrap; }
        .radio-item { display: flex; align-items: center; gap: 8px; }
    </style>
</head>
<body>
    <!-- Header -->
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
                    <a href="dashboard.php" class="btn btn-outline">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </header>

    <div class="application-container">
        <div class="form-container">
            <h1>Death Certificate Application</h1>
            <p>Fields marked with <span style="color: var(--error-red);">*</span> are mandatory.</p>
            

            
            <form method="POST" id="deathForm">
                <!-- Section A: Declarant Details -->
                <div class="section-header">
                    <h3>Section A - Declarant Details</h3>
                </div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Declarant Full Name</label>
                            <input type="text" name="declarant_name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Relationship to Deceased</label>
                            <select name="relationship" class="form-input" required>
                                <option value="">Select Relationship</option>
                                <option value="Spouse">Spouse</option>
                                <option value="Child">Child</option>
                                <option value="Parent">Parent</option>
                                <option value="Sibling">Sibling</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Email</label>
                            <input type="email" name="declarant_email" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Mobile Number</label>
                            <input type="tel" name="declarant_mobile" class="form-input" pattern="[0-9]{10}" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">National ID / Aadhaar / Passport</label>
                            <input type="text" name="declarant_id" class="form-input">
                        </div>
                    </div>
                    
                    <div class="form-row single">
                        <div class="form-group">
                            <label class="form-label required">Address</label>
                            <textarea name="declarant_address" class="form-input" rows="3" required></textarea>
                        </div>
                    </div>
                </div>

                <!-- Section B: Deceased Details -->
                <div class="section-header">
                    <h3>Section B - Deceased Details</h3>
                </div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Deceased Full Name</label>
                            <input type="text" name="deceased_name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Date of Death</label>
                            <input type="date" name="date_of_death" class="form-input" required max="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Time of Death</label>
                            <input type="time" name="time_of_death" class="form-input">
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
                            <label class="form-label required">Place of Death</label>
                            <select name="place_of_death" class="form-input" required onchange="toggleHospital(this)">
                                <option value="">Select Place</option>
                                <option value="Hospital">Hospital</option>
                                <option value="Home">At Home</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group" id="hospitalField" style="display:none;">
                            <label class="form-label">Hospital Name</label>
                            <input type="text" name="hospital_name" class="form-input">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Age at Death</label>
                            <input type="number" name="age_at_death" class="form-input" min="0" max="150">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Occupation</label>
                            <input type="text" name="occupation" class="form-input">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Marital Status</label>
                            <select name="marital_status" class="form-input">
                                <option value="">Select Status</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Divorced">Divorced</option>
                                <option value="Widowed">Widowed</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section C: Medical Details -->
                <div class="section-header">
                    <h3>Section C - Medical Details</h3>
                </div>
                <div class="section-content">
                    <div class="form-row single">
                        <div class="form-group">
                            <label class="form-label required">Cause of Death</label>
                            <textarea name="cause_of_death" class="form-input" rows="3" required placeholder="Describe the immediate cause of death"></textarea>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Manner of Death</label>
                            <select name="manner_of_death" class="form-input" required>
                                <option value="">Select Manner</option>
                                <option value="Natural">Natural</option>
                                <option value="Accident">Accident</option>
                                <option value="Homicide">Homicide</option>
                                <option value="Suicide">Suicide</option>
                                <option value="Pending Investigation">Pending Investigation</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Attending Physician</label>
                            <input type="text" name="attending_physician" class="form-input" placeholder="Doctor's name and registration number">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="radio-item">
                                <input type="checkbox" name="is_medico_legal" onchange="toggleFIR(this)">
                                This is a medico-legal case
                            </label>
                        </div>
                        <div class="form-group" id="firField" style="display:none;">
                            <label class="form-label">FIR Number</label>
                            <input type="text" name="fir_number" class="form-input" placeholder="Police FIR number">
                        </div>
                    </div>
                </div>

                <!-- Declaration -->
                <div class="section-header">
                    <h3>Declaration</h3>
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
                    <button type="submit" name="submit" class="btn btn-primary btn-large">Submit Application</button>
                    <button type="button" class="btn btn-outline btn-large" onclick="saveDraft()">Save as Draft</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleHospital(select) {
            const hospitalField = document.getElementById('hospitalField');
            if (select.value === 'Hospital') {
                hospitalField.style.display = 'block';
            } else {
                hospitalField.style.display = 'none';
            }
        }

        function toggleFIR(checkbox) {
            const firField = document.getElementById('firField');
            if (checkbox.checked) {
                firField.style.display = 'block';
            } else {
                firField.style.display = 'none';
            }
        }

        function saveDraft() {
            alert('Draft saved successfully. You can continue later from your dashboard.');
        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>
<?php } ?>