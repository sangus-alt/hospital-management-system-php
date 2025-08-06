<?php
namespace App\Controllers;

use App\Models\LIMS\LabTest;
use App\Models\LIMS\LabRequest;
use App\Models\LIMS\LabResult;
use PDO;

class LIMSController {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Lab Test Management
     */
    
    public function getAllLabTests() {
        $stmt = $this->db->query('SELECT * FROM lab_tests WHERE active = TRUE');
        $tests = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $test = new LabTest($row);
            $tests[] = $test->toArray();
        }
        
        return $tests;
    }
    
    public function getLabTestById($id) {
        $stmt = $this->db->prepare('SELECT * FROM lab_tests WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $test = new LabTest($row);
            return $test->toArray();
        }
        
        return null;
    }
    
    public function createLabTest($data) {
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
        
        $sql = "INSERT INTO lab_tests ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            $test = new LabTest($data);
            return $test->toArray();
        }
        
        return null;
    }
    
    public function updateLabTest($id, $data) {
        // Check if lab test exists
        $stmt = $this->db->prepare('SELECT * FROM lab_tests WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
            return null;  // Lab test not found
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
        
        $sql = "UPDATE lab_tests SET $setFieldsStr WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $id;
            $test = new LabTest($data);
            return $test->toArray();
        }
        
        return null;
    }
    
    /**
     * Lab Request Management
     */
    
    public function createLabRequest($data) {
        // Format the dates properly
        if (isset($data['requestDate'])) {
            $data['requestDate'] = date('Y-m-d', strtotime($data['requestDate']));
        }
        
        if (isset($data['sampleCollectionTime'])) {
            $data['sampleCollectionTime'] = date('Y-m-d H:i:s', strtotime($data['sampleCollectionTime']));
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
        
        $sql = "INSERT INTO lab_requests ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            $request = new LabRequest($data);
            return $request->toArray();
        }
        
        return null;
    }
    
    public function getLabRequestsByPatient($patientId) {
        $stmt = $this->db->prepare('SELECT * FROM lab_requests WHERE patient_id = :patient_id ORDER BY request_date DESC');
        $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
        $stmt->execute();
        
        $requests = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $request = new LabRequest($row);
            $requests[] = $request->toArray();
        }
        
        return $requests;
    }
    
    /**
     * Lab Results Management
     */
    
    public function addLabResult($data) {
        // Format the dates properly
        if (isset($data['resultDate'])) {
            $data['resultDate'] = date('Y-m-d H:i:s', strtotime($data['resultDate']));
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
        
        $sql = "INSERT INTO lab_results ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            $result = new LabResult($data);
            
            // Update the lab request status if all tests have results
            $this->checkAndUpdateRequestStatus($data['labRequestId']);
            
            return $result->toArray();
        }
        
        return null;
    }
    
    public function getLabResultsByRequest($requestId) {
        $stmt = $this->db->prepare('SELECT * FROM lab_results WHERE lab_request_id = :lab_request_id');
        $stmt->bindParam(':lab_request_id', $requestId, PDO::PARAM_INT);
        $stmt->execute();
        
        $results = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result = new LabResult($row);
            $results[] = $result->toArray();
        }
        
        return $results;
    }
    
    /**
     * Helper methods
     */
    
    private function checkAndUpdateRequestStatus($requestId) {
        // Check if all tests for this request have results
        $stmt = $this->db->prepare('
            SELECT COUNT(*) as total_tests,
                   SUM(CASE WHEN lr.id IS NOT NULL THEN 1 ELSE 0 END) as completed_tests
            FROM lab_request_tests lrt
            LEFT JOIN lab_results lr ON lrt.test_id = lr.test_id AND lrt.lab_request_id = lr.lab_request_id
            WHERE lrt.lab_request_id = :lab_request_id
        ');
        $stmt->bindParam(':lab_request_id', $requestId, PDO::PARAM_INT);
        $stmt->execute();
        
        $counts = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($counts['total_tests'] > 0 && $counts['total_tests'] == $counts['completed_tests']) {
            // All tests have results, update the request status to completed
            $updateStmt = $this->db->prepare('UPDATE lab_requests SET status = :status WHERE id = :id');
            $status = 'COMPLETED';
            $updateStmt->bindParam(':status', $status);
            $updateStmt->bindParam(':id', $requestId, PDO::PARAM_INT);
            $updateStmt->execute();
        }
    }
    
    /**
     * Convert camelCase to snake_case for database field names
     */
    private function snakeCase($input) {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $input));
    }
}
?>