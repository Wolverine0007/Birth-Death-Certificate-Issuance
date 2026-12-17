<?php
session_start();
include('includes/dbconnection.php');

if(isset($_GET['id']) && isset($_GET['type'])) {
    $appId = $_GET['id'];
    $type = $_GET['type'];
    
    if($type == 'Birth') {
        $sql = "SELECT b.*, b.child_name as FullName, b.date_of_birth as DateofBirth, b.sex as Gender, b.place_of_birth as PlaceofBirth, b.father_name as NameofFather, b.applicant_address as PermanentAdd, b.applicant_mobile as MobileNumber, b.applicant_email as Email, b.application_id as ApplicationID, b.status as Status, b.verifier_remarks as Remark, b.created_at as Dateofapply, u.first_name as FirstName, u.last_name as LastName, u.address as Address
                FROM tbl_birth_applications b
                JOIN tbl_users_enhanced u ON b.user_id = u.id
                WHERE b.application_id = :appid";
    } else {
        $sql = "SELECT d.*, d.deceased_name as FullName, d.date_of_death as DateofBirth, d.sex as Gender, d.place_of_death as PlaceofBirth, d.declarant_name as NameofFather, d.declarant_address as PermanentAdd, d.declarant_mobile as MobileNumber, d.declarant_email as Email, d.application_id as ApplicationID, d.status as Status, d.verifier_remarks as Remark, d.created_at as Dateofapply, u.first_name as FirstName, u.last_name as LastName, u.address as Address
                FROM tbl_death_applications d
                JOIN tbl_users_enhanced u ON d.user_id = u.id
                WHERE d.application_id = :appid";
    }
    
    $query = $dbh->prepare($sql);
    $query->bindParam(':appid', $appId, PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);
    
    if($result) {
        $html = '<div style="max-height: 400px; overflow-y: auto;">';
        $html .= '<table style="width: 100%; border-collapse: collapse;">';
        
        // Applicant Details
        $html .= '<tr style="background: #f8f9fa;"><td colspan="2" style="padding: 8px; font-weight: bold;">Applicant Details</td></tr>';
        $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Name:</td><td style="padding: 8px; border: 1px solid #ddd;">' . $result->FirstName . ' ' . $result->LastName . '</td></tr>';
        $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Mobile:</td><td style="padding: 8px; border: 1px solid #ddd;">' . $result->MobileNumber . '</td></tr>';
        $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Address:</td><td style="padding: 8px; border: 1px solid #ddd;">' . $result->Address . '</td></tr>';
        
        // Certificate Details
        if($type == 'Birth') {
            $html .= '<tr style="background: #f8f9fa;"><td colspan="2" style="padding: 8px; font-weight: bold;">Birth Certificate Details</td></tr>';
            $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Child Name:</td><td style="padding: 8px; border: 1px solid #ddd;">' . $result->FullName . '</td></tr>';
            $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Date of Birth:</td><td style="padding: 8px; border: 1px solid #ddd;">' . $result->DateofBirth . '</td></tr>';
            $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Place of Birth:</td><td style="padding: 8px; border: 1px solid #ddd;">' . $result->PlaceofBirth . '</td></tr>';
            $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Father Name:</td><td style="padding: 8px; border: 1px solid #ddd;">' . $result->NameofFather . '</td></tr>';
            $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Gender:</td><td style="padding: 8px; border: 1px solid #ddd;">' . $result->Gender . '</td></tr>';
        } else {
            $html .= '<tr style="background: #f8f9fa;"><td colspan="2" style="padding: 8px; font-weight: bold;">Death Certificate Details</td></tr>';
            $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Deceased Name:</td><td style="padding: 8px; border: 1px solid #ddd;">' . $result->FullName . '</td></tr>';
            $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Date of Death:</td><td style="padding: 8px; border: 1px solid #ddd;">' . $result->DateofBirth . '</td></tr>';
            $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Place of Death:</td><td style="padding: 8px; border: 1px solid #ddd;">' . $result->PlaceofBirth . '</td></tr>';
            $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Father/Husband Name:</td><td style="padding: 8px; border: 1px solid #ddd;">' . $result->NameofFather . '</td></tr>';
            $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Gender:</td><td style="padding: 8px; border: 1px solid #ddd;">' . $result->Gender . '</td></tr>';
        }
        
        $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Application Date:</td><td style="padding: 8px; border: 1px solid #ddd;">' . date('d-m-Y', strtotime($result->Dateofapply)) . '</td></tr>';
        
        // Documents Section
        $html .= '<tr style="background: #f8f9fa;"><td colspan="2" style="padding: 8px; font-weight: bold;">Uploaded Documents</td></tr>';
        $html .= '<tr><td colspan="2" style="padding: 8px; border: 1px solid #ddd;">';
        $html .= '<div style="display: flex; gap: 10px; flex-wrap: wrap;">';
        
        // Check for uploaded documents (placeholder - you'll need to implement file upload storage)
        $uploadDir = '../uploads/documents/' . strtolower($type) . '/';
        $documents = [
            'Hospital Certificate' => $uploadDir . $appId . '_hospital.pdf',
            'ID Proof' => $uploadDir . $appId . '_id.pdf',
            'Address Proof' => $uploadDir . $appId . '_address.pdf'
        ];
        
        foreach($documents as $docName => $docPath) {
            if(file_exists($docPath)) {
                $html .= '<a href="' . $docPath . '" target="_blank" style="background: #007bff; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 12px;">' . $docName . '</a>';
            } else {
                $html .= '<span style="background: #6c757d; color: white; padding: 5px 10px; border-radius: 4px; font-size: 12px;">' . $docName . ' (Not uploaded)</span>';
            }
        }
        
        $html .= '</div></td></tr>';
        $html .= '</table></div>';
        
        // Calculate delay days dynamically
        $delay_days = 0;
        $reg_type = 'Normal';
        if ($type == 'Birth') {
            $dob = strtotime($result->date_of_birth);
            $applied = strtotime($result->created_at);
            $delay_days = max(0, round(($applied - $dob) / (60 * 60 * 24)));
            $reg_type = $result->registration_type ?: 'Normal';
        } else {
            $dod = strtotime($result->date_of_death);
            $applied = strtotime($result->created_at);
            $delay_days = max(0, round(($applied - $dod) / (60 * 60 * 24)));
        }
        
        echo json_encode([
            'success' => true, 
            'html' => $html,
            'delay_days' => (int)$delay_days,
            'registration_type' => $reg_type,
            'status' => $result->Status ?: ($result->status ?: 'Pending')
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Application not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
}
?>