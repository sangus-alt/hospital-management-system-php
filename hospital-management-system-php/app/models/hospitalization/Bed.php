<?php
namespace App\Models\Hospitalization;

class Bed {
    private $id;
    private $wardId;
    private $bedNumber;
    private $bedType;
    private $status;
    private $currentPatientId;
    private $notes;
    private $createdAt;
    private $updatedAt;

    // Constructor
    public function __construct(array $data = []) {
        if (!empty($data)) {
            $this->hydrate($data);
        }
        
        if (empty($this->status)) {
            $this->status = 'AVAILABLE';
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
    
    public function getWardId() { return $this->wardId; }
    public function setWardId($wardId) { $this->wardId = $wardId; return $this; }
    
    public function getBedNumber() { return $this->bedNumber; }
    public function setBedNumber($bedNumber) { $this->bedNumber = $bedNumber; return $this; }
    
    public function getBedType() { return $this->bedType; }
    public function setBedType($bedType) { $this->bedType = $bedType; return $this; }
    
    public function getStatus() { return $this->status; }
    public function setStatus($status) { $this->status = $status; return $this; }
    
    public function getCurrentPatientId() { return $this->currentPatientId; }
    public function setCurrentPatientId($currentPatientId) { $this->currentPatientId = $currentPatientId; return $this; }
    
    public function getNotes() { return $this->notes; }
    public function setNotes($notes) { $this->notes = $notes; return $this; }
    
    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt($createdAt) { $this->createdAt = $createdAt; return $this; }
    
    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt($updatedAt) { $this->updatedAt = $updatedAt; return $this; }

    // Convert to array for API responses
    public function toArray() {
        return [
            'id' => $this->id,
            'wardId' => $this->wardId,
            'bedNumber' => $this->bedNumber,
            'bedType' => $this->bedType,
            'status' => $this->status,
            'currentPatientId' => $this->currentPatientId,
            'notes' => $this->notes,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>