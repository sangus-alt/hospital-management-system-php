<?php
namespace App\Controllers;

use App\Models\RIS\RadiologyExam;
use PDO;

class RISController {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Get all radiology exams
     */
    public function getAllRadiologyExams($limit = 100) {
        $stmt = $this->db->prepare('SELECT * FROM radiology_exams ORDER BY exam_date DESC LIMIT :limit');
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $exams = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $exam = new RadiologyExam($row);
            $exams[] = $exam->toArray();
        }
        
        return $exams;
    }
    
    /**
     * Get radiology exam by ID
     */
    public function getRadiologyExamById($id) {
        $stmt = $this->db->prepare('SELECT * FROM radiology_exams WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $exam = new RadiologyExam($row);
            return $exam->toArray();
        }
        
        return null;
    }
    
    /**
     * Get radiology exams by patient
     */
    public function getRadiologyExamsByPatient($patientId) {
        $stmt = $this->db->prepare('SELECT * FROM radiology_exams WHERE patient_id = :patient_id ORDER BY exam_date DESC');
        $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
        $stmt->execute();
        
        $exams = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $exam = new RadiologyExam($row);
            $exams[] = $exam->toArray();
        }
        
        return $exams;
    }
    
    /**
     * Create a new radiology exam
     */
    public function createRadiologyExam($data) {
        // Format the dates properly
        if (isset($data['examDate'])) {
            $data['examDate'] = date('Y-m-d H:i:s', strtotime($data['examDate']));
        } else {
            $data['examDate'] = date('Y-m-d H:i:s');
        }
        
        // Set default status if not provided
        if (!isset($data['status'])) {
            $data['status'] = 'SCHEDULED';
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
        
        $sql = "INSERT INTO radiology_exams ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            $exam = new RadiologyExam($data);
            return $exam->toArray();
        }
        
        return null;
    }
    
    /**
     * Update radiology exam status
     */
    public function updateRadiologyExamStatus($id, $status, $notes = null) {
        $stmt = $this->db->prepare('
            UPDATE radiology_exams 
            SET status = :status, 
                notes = CASE WHEN :notes IS NULL THEN notes ELSE :notes END,
                updated_at = NOW() 
            WHERE id = :id
        ');
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':notes', $notes);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return $this->getRadiologyExamById($id);
        }
        
        return null;
    }
    
    /**
     * Upload radiology exam result
     */
    public function uploadExamResult($id, $resultPath, $findings, $radiologistId) {
        $stmt = $this->db->prepare('
            UPDATE radiology_exams 
            SET result_path = :result_path, 
                findings = :findings,
                radiologist_id = :radiologist_id,
                status = :status,
                result_date = NOW(),
                updated_at = NOW() 
            WHERE id = :id
        ');
        $status = 'COMPLETED';
        $stmt->bindParam(':result_path', $resultPath);
        $stmt->bindParam(':findings', $findings);
        $stmt->bindParam(':radiologist_id', $radiologistId);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return $this->getRadiologyExamById($id);
        }
        
        return null;
    }
    
    /**
     * Get radiology exam types
     */
    public function getExamTypes() {
        $stmt = $this->db->query('SELECT * FROM radiology_exam_types ORDER BY name');
        $types = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $types[] = $row;
        }
        
        return $types;
    }
    
    /**
     * Convert camelCase to snake_case for database field names
     */
    private function snakeCase($input) {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $input));
    }
}
?>