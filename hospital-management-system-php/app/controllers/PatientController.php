<?php
namespace App\Controllers;

use App\Models\Patient\Patient;
use App\Models\Patient\Department;
use PDO;

class PatientController {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Get all patients
     */
    public function getAllPatients() {
        $stmt = $this->db->query('SELECT * FROM patients');
        $patients = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $patient = new Patient($row);
            $patients[] = $patient->toArray();
        }
        
        return $patients;
    }
    
    /**
     * Get patient by ID
     */
    public function getPatientById($id) {
        $stmt = $this->db->prepare('SELECT * FROM patients WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $patient = new Patient($row);
            return $patient->toArray();
        }
        
        return null;
    }
    
    /**
     * Create a new patient
     */
    public function createPatient($data) {
        // Format the date of birth properly
        if (isset($data['dateOfBirth'])) {
            $data['dateOfBirth'] = date('Y-m-d', strtotime($data['dateOfBirth']));
        }
        
        // Create fields and placeholders for SQL
        $fields = [];
        $placeholders = [];
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $fields[] = $field;
                $placeholders[] = ":$field";
            }
        }
        
        $fieldStr = implode(', ', $fields);
        $placeholderStr = implode(', ', $placeholders);
        
        $sql = "INSERT INTO patients ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":$field", $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            $patient = new Patient($data);
            return $patient->toArray();
        }
        
        return null;
    }
    
    /**
     * Update an existing patient
     */
    public function updatePatient($id, $data) {
        // Check if patient exists
        $stmt = $this->db->prepare('SELECT * FROM patients WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
            return null;  // Patient not found
        }
        
        // Format the date of birth properly
        if (isset($data['dateOfBirth'])) {
            $data['dateOfBirth'] = date('Y-m-d', strtotime($data['dateOfBirth']));
        }
        
        // Create field=placeholder pairs for SQL
        $setFields = [];
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $setFields[] = "$field = :$field";
            }
        }
        
        $setFieldsStr = implode(', ', $setFields);
        
        $sql = "UPDATE patients SET $setFieldsStr WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":$field", $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $id;
            $patient = new Patient($data);
            return $patient->toArray();
        }
        
        return null;
    }
    
    /**
     * Delete a patient by ID
     */
    public function deletePatient($id) {
        $stmt = $this->db->prepare('DELETE FROM patients WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Search for patients by name, ID, or other criteria
     */
    public function searchPatients($searchTerm) {
        $searchTerm = "%$searchTerm%"; // Add wildcards for LIKE query
        
        $sql = 'SELECT * FROM patients WHERE 
                first_name LIKE :term OR
                last_name LIKE :term OR
                unique_id LIKE :term OR
                id_number LIKE :term OR
                phone LIKE :term';
                
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':term', $searchTerm, PDO::PARAM_STR);
        $stmt->execute();
        
        $patients = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $patient = new Patient($row);
            $patients[] = $patient->toArray();
        }
        
        return $patients;
    }
    
    /**
     * Get all departments
     */
    public function getAllDepartments() {
        $stmt = $this->db->query('SELECT * FROM departments');
        $departments = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $department = new Department($row);
            $departments[] = $department->toArray();
        }
        
        return $departments;
    }
}
?>