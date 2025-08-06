<?php
namespace App\Controllers;

use App\Models\Certificates\Certificate;
use PDO;

class CertificateController {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Get all certificates
     */
    public function getAllCertificates($limit = 100) {
        $stmt = $this->db->prepare('SELECT * FROM certificates ORDER BY issue_date DESC LIMIT :limit');
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $certificates = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $certificate = new Certificate($row);
            $certificates[] = $certificate->toArray();
        }
        
        return $certificates;
    }
    
    /**
     * Get certificate by ID
     */
    public function getCertificateById($id) {
        $stmt = $this->db->prepare('SELECT * FROM certificates WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $certificate = new Certificate($row);
            return $certificate->toArray();
        }
        
        return null;
    }
    
    /**
     * Get certificates by patient
     */
    public function getCertificatesByPatient($patientId) {
        $stmt = $this->db->prepare('SELECT * FROM certificates WHERE patient_id = :patient_id ORDER BY issue_date DESC');
        $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
        $stmt->execute();
        
        $certificates = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $certificate = new Certificate($row);
            $certificates[] = $certificate->toArray();
        }
        
        return $certificates;
    }
    
    /**
     * Create a new certificate
     */
    public function createCertificate($data) {
        // Format the dates properly
        if (isset($data['issueDate'])) {
            $data['issueDate'] = date('Y-m-d', strtotime($data['issueDate']));
        } else {
            $data['issueDate'] = date('Y-m-d');
        }
        
        if (isset($data['validUntil']) && !empty($data['validUntil'])) {
            $data['validUntil'] = date('Y-m-d', strtotime($data['validUntil']));
        }
        
        // Generate certificate number if not provided
        if (empty($data['certificateNumber'])) {
            $data['certificateNumber'] = $this->generateCertificateNumber($data['certificateType']);
        }
        
        // Create fields and placeholders for SQL
        $fields = [];
        $placeholders = [];
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $fields[] = $this->snakeCase($field);
                $placeholders[] = ":" . $this->snakeCase($field);
            }
        }
        
        $fieldStr = implode(', ', $fields);
        $placeholderStr = implode(', ', $placeholders);
        
        $sql = "INSERT INTO certificates ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            $certificate = new Certificate($data);
            return $certificate->toArray();
        }
        
        return null;
    }
    
    /**
     * Generate PDF certificate
     */
    public function generatePDF($id) {
        $certificate = $this->getCertificateById($id);
        
        if (!$certificate) {
            return [
                'success' => false,
                'message' => 'Certificate not found'
            ];
        }
        
        // Get patient information
        $stmt = $this->db->prepare('
            SELECT * FROM patients WHERE id = :id
        ');
        $stmt->bindParam(':id', $certificate['patientId'], PDO::PARAM_INT);
        $stmt->execute();
        $patient = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$patient) {
            return [
                'success' => false,
                'message' => 'Patient not found'
            ];
        }
        
        // Get doctor information
        $stmt = $this->db->prepare('
            SELECT * FROM users WHERE id = :id
        ');
        $stmt->bindParam(':id', $certificate['doctorId'], PDO::PARAM_INT);
        $stmt->execute();
        $doctor = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Get hospital information
        $hospitalInfo = [];
        $configController = new ConfigController($this->db);
        $hospitalInfo = $configController->getHospitalInfo();
        
        // In a real application, we would generate a PDF here
        // For now, we'll just return the data that would be used
        return [
            'success' => true,
            'certificate' => $certificate,
            'patient' => $patient,
            'doctor' => $doctor,
            'hospital' => $hospitalInfo,
            'pdfPath' => '/storage/certificates/' . $certificate['certificateNumber'] . '.pdf'
        ];
    }
    
    /**
     * Get certificate templates
     */
    public function getCertificateTemplates() {
        $stmt = $this->db->query('SELECT * FROM certificate_templates ORDER BY name');
        $templates = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $templates[] = $row;
        }
        
        return $templates;
    }
    
    /**
     * Generate certificate number
     */
    private function generateCertificateNumber($certificateType) {
        $prefix = '';
        
        // Get prefix based on certificate type
        switch ($certificateType) {
            case 'MEDICAL':
                $prefix = 'MED';
                break;
            case 'SICK_LEAVE':
                $prefix = 'SL';
                break;
            case 'FITNESS':
                $prefix = 'FIT';
                break;
            case 'BIRTH':
                $prefix = 'BIRTH';
                break;
            case 'DEATH':
                $prefix = 'DEATH';
                break;
            default:
                $prefix = 'CERT';
        }
        
        // Get current date
        $date = date('Ymd');
        
        // Get sequence number for this certificate type and date
        $stmt = $this->db->prepare('
            SELECT COUNT(*) as count 
            FROM certificates 
            WHERE certificate_type = :certificate_type 
            AND DATE(issue_date) = CURRENT_DATE
        ');
        $stmt->bindParam(':certificate_type', $certificateType);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $sequence = $row['count'] + 1;
        
        // Format certificate number: [PREFIX]-[DATE]-[SEQUENCE]
        return $prefix . '-' . $date . '-' . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }
    
    /**
     * Convert camelCase to snake_case for database field names
     */
    private function snakeCase($input) {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $input));
    }
}
?>