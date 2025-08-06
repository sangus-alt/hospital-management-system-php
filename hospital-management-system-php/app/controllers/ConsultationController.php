<?php
namespace App\Controllers;

use App\Models\Consultation\Consultation;
use PDO;

class ConsultationController {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Get all consultations
     */
    public function getAllConsultations() {
        $stmt = $this->db->query('SELECT * FROM consultations ORDER BY consultation_date DESC');
        $consultations = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $consultation = new Consultation($row);
            $consultations[] = $consultation->toArray();
        }
        
        return $consultations;
    }
    
    /**
     * Get consultation by ID
     */
    public function getConsultationById($id) {
        $stmt = $this->db->prepare('SELECT * FROM consultations WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $consultation = new Consultation($row);
            return $consultation->toArray();
        }
        
        return null;
    }
    
    /**
     * Get consultations by patient ID
     */
    public function getConsultationsByPatient($patientId) {
        $stmt = $this->db->prepare('SELECT * FROM consultations WHERE patient_id = :patient_id ORDER BY consultation_date DESC');
        $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
        $stmt->execute();
        
        $consultations = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $consultation = new Consultation($row);
            $consultations[] = $consultation->toArray();
        }
        
        return $consultations;
    }
    
    /**
     * Create a new consultation
     */
    public function createConsultation($data) {
        // Format the dates properly
        if (isset($data['consultationDate'])) {
            $data['consultationDate'] = date('Y-m-d', strtotime($data['consultationDate']));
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
        
        $sql = "INSERT INTO consultations ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            $consultation = new Consultation($data);
            return $consultation->toArray();
        }
        
        return null;
    }
    
    /**
     * Update an existing consultation
     */
    public function updateConsultation($id, $data) {
        // Check if consultation exists
        $stmt = $this->db->prepare('SELECT * FROM consultations WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
            return null;  // Consultation not found
        }
        
        // Format the dates properly
        if (isset($data['consultationDate'])) {
            $data['consultationDate'] = date('Y-m-d', strtotime($data['consultationDate']));
        }
        
        // Create field=placeholder pairs for SQL
        $setFields = [];
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $snakeField = $this->snakeCase($field);
                $setFields[] = "$snakeField = :$snakeField";
            }
        }
        
        // Always update the updated_at field
        $setFields[] = "updated_at = NOW()";
        
        $setFieldsStr = implode(', ', $setFields);
        
        $sql = "UPDATE consultations SET $setFieldsStr WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $id;
            $consultation = new Consultation($data);
            return $consultation->toArray();
        }
        
        return null;
    }
    
    /**
     * Delete a consultation by ID
     */
    public function deleteConsultation($id) {
        $stmt = $this->db->prepare('DELETE FROM consultations WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Get consultations by date range
     */
    public function getConsultationsByDateRange($startDate, $endDate) {
        $stmt = $this->db->prepare('SELECT * FROM consultations WHERE consultation_date BETWEEN :start_date AND :end_date ORDER BY consultation_date');
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        
        $consultations = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $consultation = new Consultation($row);
            $consultations[] = $consultation->toArray();
        }
        
        return $consultations;
    }
    
    /**
     * Convert camelCase to snake_case for database field names
     */
    private function snakeCase($input) {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $input));
    }
}
?>