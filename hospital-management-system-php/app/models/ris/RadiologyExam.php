<?php
namespace App\Models\RIS;

class RadiologyExam {
    private $id;
    private $patientId;
    private $examTypeId;
    private $requestingDoctorId;
    private $radiologistId;
    private $examDate;
    private $clinicalInfo;
    private $urgency; // ROUTINE, URGENT, EMERGENCY
    private $status; // SCHEDULED, IN_PROGRESS, COMPLETED, CANCELLED
    private $findings;
    private $resultPath;
    private $resultDate;
    private $notes;
    private $createdAt;
    private $updatedAt;

    // Constructor
    public function __construct(array $data = []) {
        if (!empty($data)) {
            $this->hydrate($data);
        }
        
        if (empty($this->urgency)) {
            $this->urgency = 'ROUTINE';
        }
        
        if (empty($this->status)) {
            $this->status = 'SCHEDULED';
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
    
    public function getExamTypeId() { return $this->examTypeId; }
    public function setExamTypeId($examTypeId) { $this->examTypeId = $examTypeId; return $this; }
    
    public function getRequestingDoctorId() { return $this->requestingDoctorId; }
    public function setRequestingDoctorId($requestingDoctorId) { $this->requestingDoctorId = $requestingDoctorId; return $this; }
    
    public function getRadiologistId() { return $this->radiologistId; }
    public function setRadiologistId($radiologistId) { $this->radiologistId = $radiologistId; return $this; }
    
    public function getExamDate() { return $this->examDate; }
    public function setExamDate($examDate) { $this->examDate = $examDate; return $this; }
    
    public function getClinicalInfo() { return $this->clinicalInfo; }
    public function setClinicalInfo($clinicalInfo) { $this->clinicalInfo = $clinicalInfo; return $this; }
    
    public function getUrgency() { return $this->urgency; }
    public function setUrgency($urgency) { $this->urgency = $urgency; return $this; }
    
    public function getStatus() { return $this->status; }
    public function setStatus($status) { $this->status = $status; return $this; }
    
    public function getFindings() { return $this->findings; }
    public function setFindings($findings) { $this->findings = $findings; return $this; }
    
    public function getResultPath() { return $this->resultPath; }
    public function setResultPath($resultPath) { $this->resultPath = $resultPath; return $this; }
    
    public function getResultDate() { return $this->resultDate; }
    public function setResultDate($resultDate) { $this->resultDate = $resultDate; return $this; }
    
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
            'patientId' => $this->patientId,
            'examTypeId' => $this->examTypeId,
            'requestingDoctorId' => $this->requestingDoctorId,
            'radiologistId' => $this->radiologistId,
            'examDate' => $this->examDate,
            'clinicalInfo' => $this->clinicalInfo,
            'urgency' => $this->urgency,
            'status' => $this->status,
            'findings' => $this->findings,
            'resultPath' => $this->resultPath,
            'resultDate' => $this->resultDate,
            'notes' => $this->notes,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>