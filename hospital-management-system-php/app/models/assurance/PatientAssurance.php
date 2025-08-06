<?php
namespace App\Models\Assurance;

class PatientAssurance {
    private $id;
    private $patientId;
    private $assuranceId;
    private $policyNumber;
    private $coveragePercentage;
    private $startDate;
    private $endDate;
    private $active;
    private $createdAt;
    private $updatedAt;

    // Constructor
    public function __construct(array $data = []) {
        if (!empty($data)) {
            $this->hydrate($data);
        }
        
        if (empty($this->createdAt)) {
            $this->createdAt = date('Y-m-d H:i:s');
        }
        
        $this->updatedAt = date('Y-m-d H:i:s');
    }

    // Hydrate the object from an array of data
    public function hydrate(array $data) {
        foreach ($data as $key => $value) {
            $method = 'set' . ucfirst($key);
            if (method_exists($this, $method)) {
                $this->$method($value);
            }
        }
    }

    // Getters and Setters
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; return $this; }
    
    public function getPatientId() { return $this->patientId; }
    public function setPatientId($patientId) { $this->patientId = $patientId; return $this; }
    
    public function getAssuranceId() { return $this->assuranceId; }
    public function setAssuranceId($assuranceId) { $this->assuranceId = $assuranceId; return $this; }
    
    public function getPolicyNumber() { return $this->policyNumber; }
    public function setPolicyNumber($policyNumber) { $this->policyNumber = $policyNumber; return $this; }
    
    public function getCoveragePercentage() { return $this->coveragePercentage; }
    public function setCoveragePercentage($coveragePercentage) { $this->coveragePercentage = $coveragePercentage; return $this; }
    
    public function getStartDate() { return $this->startDate; }
    public function setStartDate($startDate) { $this->startDate = $startDate; return $this; }
    
    public function getEndDate() { return $this->endDate; }
    public function setEndDate($endDate) { $this->endDate = $endDate; return $this; }
    
    public function getActive() { return $this->active; }
    public function setActive($active) { $this->active = $active; return $this; }
    
    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt($createdAt) { $this->createdAt = $createdAt; return $this; }
    
    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt($updatedAt) { $this->updatedAt = $updatedAt; return $this; }

    // Convert to array for API responses
    public function toArray() {
        return [
            'id' => $this->id,
            'patientId' => $this->patientId,
            'assuranceId' => $this->assuranceId,
            'policyNumber' => $this->policyNumber,
            'coveragePercentage' => $this->coveragePercentage,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'active' => $this->active,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
    
    // Check if the insurance is currently valid
    public function isValid() {
        $today = date('Y-m-d');
        return $this->active && 
               $today >= $this->startDate && 
               (empty($this->endDate) || $today <= $this->endDate);
    }
}
?>