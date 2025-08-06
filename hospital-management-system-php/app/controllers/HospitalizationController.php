<?php
namespace App\Controllers;

use App\Models\Hospitalization\Hospitalization;
use App\Models\Hospitalization\Bed;
use App\Models\Hospitalization\Ward;
use PDO;

class HospitalizationController {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Get all active hospitalizations
     */
    public function getAllHospitalizations($includeDischarge = false) {
        $sql = 'SELECT * FROM hospitalizations';
        
        if (!$includeDischarge) {
            $sql .= ' WHERE discharge_date IS NULL';
        }
        
        $sql .= ' ORDER BY admission_date DESC';
        
        $stmt = $this->db->query($sql);
        $hospitalizations = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $hospitalization = new Hospitalization($row);
            $hospitalizations[] = $hospitalization->toArray();
        }
        
        return $hospitalizations;
    }
    
    /**
     * Get hospitalization by ID
     */
    public function getHospitalizationById($id) {
        $stmt = $this->db->prepare('SELECT * FROM hospitalizations WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $hospitalization = new Hospitalization($row);
            return $hospitalization->toArray();
        }
        
        return null;
    }
    
    /**
     * Get hospitalizations by patient
     */
    public function getHospitalizationsByPatient($patientId) {
        $stmt = $this->db->prepare('SELECT * FROM hospitalizations WHERE patient_id = :patient_id ORDER BY admission_date DESC');
        $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
        $stmt->execute();
        
        $hospitalizations = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $hospitalization = new Hospitalization($row);
            $hospitalizations[] = $hospitalization->toArray();
        }
        
        return $hospitalizations;
    }
    
    /**
     * Create a new hospitalization
     */
    public function createHospitalization($data) {
        // Begin transaction
        $this->db->beginTransaction();
        
        try {
            // Format the dates properly
            if (isset($data['admissionDate'])) {
                $data['admissionDate'] = date('Y-m-d H:i:s', strtotime($data['admissionDate']));
            } else {
                $data['admissionDate'] = date('Y-m-d H:i:s');
            }
            
            // Check if the bed is available
            if (isset($data['bedId'])) {
                $bedAvailable = $this->isBedAvailable($data['bedId']);
                if (!$bedAvailable) {
                    throw new \Exception("Bed is not available");
                }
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
            
            $sql = "INSERT INTO hospitalizations ($fieldStr) VALUES ($placeholderStr)";
            $stmt = $this->db->prepare($sql);
            
            foreach ($data as $field => $value) {
                if ($field !== 'id') {  // Skip ID field
                    $stmt->bindValue(":" . $this->snakeCase($field), $value);
                }
            }
            
            if (!$stmt->execute()) {
                throw new \Exception("Failed to create hospitalization");
            }
            
            $hospitalizationId = $this->db->lastInsertId();
            
            // Update bed status to occupied
            if (isset($data['bedId'])) {
                $updateBedStmt = $this->db->prepare('UPDATE beds SET status = :status, current_patient_id = :patient_id WHERE id = :id');
                $status = 'OCCUPIED';
                $updateBedStmt->bindParam(':status', $status);
                $updateBedStmt->bindParam(':patient_id', $data['patientId']);
                $updateBedStmt->bindParam(':id', $data['bedId']);
                
                if (!$updateBedStmt->execute()) {
                    throw new \Exception("Failed to update bed status");
                }
            }
            
            // Commit transaction
            $this->db->commit();
            
            // Return the created hospitalization
            return $this->getHospitalizationById($hospitalizationId);
        } catch (\Exception $e) {
            // Rollback transaction on error
            $this->db->rollBack();
            throw $e;
        }
    }
    
    /**
     * Discharge patient
     */
    public function dischargePatient($id, $data) {
        // Begin transaction
        $this->db->beginTransaction();
        
        try {
            // Get hospitalization
            $stmt = $this->db->prepare('SELECT * FROM hospitalizations WHERE id = :id');
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                throw new \Exception("Hospitalization not found");
            }
            
            // Format the dates properly
            if (isset($data['dischargeDate'])) {
                $dischargeDate = date('Y-m-d H:i:s', strtotime($data['dischargeDate']));
            } else {
                $dischargeDate = date('Y-m-d H:i:s');
            }
            
            // Update hospitalization with discharge information
            $updateStmt = $this->db->prepare('
                UPDATE hospitalizations 
                SET discharge_date = :discharge_date,
                    discharge_notes = :discharge_notes,
                    discharge_by = :discharge_by,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id
            ');
            $status = 'DISCHARGED';
            $updateStmt->bindParam(':discharge_date', $dischargeDate);
            $updateStmt->bindParam(':discharge_notes', $data['dischargeNotes']);
            $updateStmt->bindParam(':discharge_by', $data['dischargeBy']);
            $updateStmt->bindParam(':status', $status);
            $updateStmt->bindParam(':id', $id);
            
            if (!$updateStmt->execute()) {
                throw new \Exception("Failed to update hospitalization");
            }
            
            // Free the bed
            $bedId = $row['bed_id'];
            if ($bedId) {
                $updateBedStmt = $this->db->prepare('UPDATE beds SET status = :status, current_patient_id = NULL WHERE id = :id');
                $bedStatus = 'AVAILABLE';
                $updateBedStmt->bindParam(':status', $bedStatus);
                $updateBedStmt->bindParam(':id', $bedId);
                
                if (!$updateBedStmt->execute()) {
                    throw new \Exception("Failed to update bed status");
                }
            }
            
            // Commit transaction
            $this->db->commit();
            
            // Return the updated hospitalization
            return $this->getHospitalizationById($id);
        } catch (\Exception $e) {
            // Rollback transaction on error
            $this->db->rollBack();
            throw $e;
        }
    }
    
    /**
     * Get all wards
     */
    public function getAllWards() {
        $stmt = $this->db->query('SELECT * FROM wards ORDER BY name');
        $wards = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $ward = new Ward($row);
            $wards[] = $ward->toArray();
        }
        
        return $wards;
    }
    
    /**
     * Get all beds
     */
    public function getAllBeds() {
        $stmt = $this->db->query('SELECT * FROM beds ORDER BY ward_id, bed_number');
        $beds = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $bed = new Bed($row);
            $beds[] = $bed->toArray();
        }
        
        return $beds;
    }
    
    /**
     * Get available beds
     */
    public function getAvailableBeds() {
        $stmt = $this->db->query("SELECT * FROM beds WHERE status = 'AVAILABLE' ORDER BY ward_id, bed_number");
        $beds = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $bed = new Bed($row);
            $beds[] = $bed->toArray();
        }
        
        return $beds;
    }
    
    /**
     * Check if bed is available
     */
    private function isBedAvailable($bedId) {
        $stmt = $this->db->prepare("SELECT * FROM beds WHERE id = :id AND status = 'AVAILABLE'");
        $stmt->bindParam(':id', $bedId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Convert camelCase to snake_case for database field names
     */
    private function snakeCase($input) {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $input));
    }
}
?>