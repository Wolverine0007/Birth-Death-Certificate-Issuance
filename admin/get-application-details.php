<?php
session_start();
include('includes/dbconnection.php');

if(isset($_GET['id']) && isset($_GET['type'])) {
    $appId = $_GET['id'];
    $type = $_GET['type'];
    
    if($type == 'Birth') {
        $sql = "SELECT b.*, u.FirstName, u.LastName, u.MobileNumber, u.Address 
                FROM tblapplication b 
                JOIN tbluser u ON b.UserID = u.ID 
                WHERE b.ApplicationID = :appid";
    } else {
        $sql = "SELECT d.*, u.FirstName, u.LastName, u.MobileNumber, u.Address 
                FROM tblapplicat d 
                JOIN tbluser u ON d.UserID = u.ID 
                WHERE d.ApplicationID = :appid";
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
        
        echo json_encode(['success' => true, 'html' => $html]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Application not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
}
?>