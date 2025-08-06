<?php
namespace App\Models\LIMS;

class LabRequest {
    private $id;
    private $requestId;
    private $patientId;
    private $doctorId;
    private $requestDate;
    private $sampleCollectionTime;
    private $priority;
    private $status;
    private $notes;
    private $createdAt;
    private $updatedAt;

    // Constructor
    public function __construct(array $data = []) {
        if (!empty($data)) {
            $this->hydrate($data);
        }
        
        if (empty($this->requestId)) {
            $this->generateRequestId();
        }
        
        if (empty($this->createdAt)) {
            $this->createdAt = date('Y-m-d H:i:s');
        }
        
        $this->updatedAt = date('Y-m-d H:i:s');
    }
    
    // Generate a unique request ID
    private function generateRequestId() {
        $prefix = 'LAB-';
        $date = date('Ymd');
        $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 5));
        $this->requestId = $prefix . $date . '-' . $random;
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
    
    public function getRequestId() { return $this->requestId; }
    public function setRequestId($requestId) { $this->requestId = $requestId; return $this; }
    
    public function getPatientId() { return $this->patientId; }
    public function setPatientId($patientId) { $this->patientId = $patientId; return $this; }
    
    public function getDoctorId() { return $this->doctorId; }
    public function setDoctorId($doctorId) { $this->doctorId = $doctorId; return $this; }
    
    public function getRequestDate() { return $this->requestDate; }
    public function setRequestDate($requestDate) { $this->requestDate = $requestDate; return $this; }
    
    public function getSampleCollectionTime() { return $this->sampleCollectionTime; }
    public function setSampleCollectionTime($sampleCollectionTime) { $this->sampleCollectionTime = $sampleCollectionTime; return $this; }
    
    public function getPriority() { return $this->priority; }
    public function setPriority($priority) { $this->priority = $priority; return $this; }
    
    public function getStatus() { return $this->status; }
    public function setStatus($status) { $this->status = $status; return $this; }
    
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
            'requestId' => $this->requestId,
            'patientId' => $this->patientId,
            'doctorId' => $this->doctorId,
            'requestDate' => $this->requestDate,
            'sampleCollectionTime' => $this->sampleCollectionTime,
            'priority' => $this->priority,
            'status' => $this->status,
            'notes' => $this->notes,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>