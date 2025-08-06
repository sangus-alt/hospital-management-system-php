<?php
namespace App\Controllers;

use App\Models\Assurance\Assurance;
use App\Models\Assurance\PatientAssurance;
use PDO;

class AssuranceController {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Assurance (Insurance) Management
     */
    
    public function getAllAssurances() {
        $stmt = $this->db->query('SELECT * FROM assurances WHERE active = TRUE ORDER BY name');
        $assurances = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $assurance = new Assurance($row);
            $assurances[] = $assurance->toArray();
        }
        
        return $assurances;
    }
    
    public function getAssuranceById($id) {
        $stmt = $this->db->prepare('SELECT * FROM assurances WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $assurance = new Assurance($row);
            return $assurance->toArray();
        }
        
        return null;
    }
    
    public function createAssurance($data) {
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
        
        $sql = "INSERT INTO assurances ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            $assurance = new Assurance($data);
            return $assurance->toArray();
        }
        
        return null;
    }
    
    public function updateAssurance($id, $data) {
        // Check if assurance exists
        $stmt = $this->db->prepare('SELECT * FROM assurances WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
            return null;  // Assurance not found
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
        
        $sql = "UPDATE assurances SET $setFieldsStr WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $id;
            $assurance = new Assurance($data);
            return $assurance->toArray();
        }
        
        return null;
    }
    
    /**
     * Patient Assurance Management
     */
    
    public function getPatientAssurances($patientId) {
        $stmt = $this->db->prepare('
            SELECT pa.*, a.name as assurance_name 
            FROM patient_assurances pa
            JOIN assurances a ON pa.assurance_id = a.id
            WHERE pa.patient_id = :patient_id
            ORDER BY pa.active DESC, pa.start_date DESC
        ');
        $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
        $stmt->execute();
        
        $patientAssurances = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $patientAssurance = new PatientAssurance($row);
            // Add the assurance name to the array
            $data = $patientAssurance->toArray();
            $data['assuranceName'] = $row['assurance_name'];
            $patientAssurances[] = $data;
        }
        
        return $patientAssurances;
    }
    
    public function addPatientAssurance($data) {
        // Format the dates properly
        if (isset($data['startDate'])) {
            $data['startDate'] = date('Y-m-d', strtotime($data['startDate']));
        }
        
        if (isset($data['endDate']) && !empty($data['endDate'])) {
            $data['endDate'] = date('Y-m-d', strtotime($data['endDate']));
        } else {
            $data['endDate'] = null;  // No end date means indefinite coverage
        }
        
        // Create fields and placeholders for SQL
        $fields = [];
        $placeholders = [];
        
        foreach ($data as $field => $value) {
            if ($field !== 'id' && $field !== 'assuranceName') {  // Skip ID and assuranceName field
                $fields[] = $this->snakeCase($field);
                $placeholders[] = ":" . $this->snakeCase($field);
            }
        }
        
        $fieldStr = implode(', ', $fields);
        $placeholderStr = implode(', ', $placeholders);
        
        $sql = "INSERT INTO patient_assurances ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id' && $field !== 'assuranceName') {  // Skip ID and assuranceName field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            $patientAssurance = new PatientAssurance($data);
            return $patientAssurance->toArray();
        }
        
        return null;
    }
    
    public function updatePatientAssurance($id, $data) {
        // Check if patient assurance exists
        $stmt = $this->db->prepare('SELECT * FROM patient_assurances WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
            return null;  // Patient assurance not found
        }
        
        // Format the dates properly
        if (isset($data['startDate'])) {
            $data['startDate'] = date('Y-m-d', strtotime($data['startDate']));
        }
        
        if (isset($data['endDate']) && !empty($data['endDate'])) {
            $data['endDate'] = date('Y-m-d', strtotime($data['endDate']));
        } else {
            $data['endDate'] = null;  // No end date means indefinite coverage
        }
        
        // Create field=placeholder pairs for SQL
        $setFields = [];
        
        foreach ($data as $field => $value) {
            if ($field !== 'id' && $field !== 'assuranceName') {  // Skip ID and assuranceName field
                $snakeField = $this->snakeCase($field);
                $setFields[] = "$snakeField = :$snakeField";
            }
        }
        
        // Always update the updated_at field
        $setFields[] = "updated_at = NOW()";
        
        $setFieldsStr = implode(', ', $setFields);
        
        $sql = "UPDATE patient_assurances SET $setFieldsStr WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id' && $field !== 'assuranceName') {  // Skip ID and assuranceName field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $id;
            $patientAssurance = new PatientAssurance($data);
            return $patientAssurance->toArray();
        }
        
        return null;
    }
    
    /**
     * Convert camelCase to snake_case for database field names
     */
    private function snakeCase($input) {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $input));
    }
}
?>