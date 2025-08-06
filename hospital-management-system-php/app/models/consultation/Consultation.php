<?php
namespace App\Models\Consultation;

class Consultation {
    private $id;
    private $patientId;
    private $doctorId;
    private $consultationDate;
    private $startTime;
    private $endTime;
    private $chiefComplaint;
    private $symptoms;
    private $diagnosis;
    private $treatment;
    private $notes;
    private $status;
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
    
    public function getDoctorId() { return $this->doctorId; }
    public function setDoctorId($doctorId) { $this->doctorId = $doctorId; return $this; }
    
    public function getConsultationDate() { return $this->consultationDate; }
    public function setConsultationDate($consultationDate) { $this->consultationDate = $consultationDate; return $this; }
    
    public function getStartTime() { return $this->startTime; }
    public function setStartTime($startTime) { $this->startTime = $startTime; return $this; }
    
    public function getEndTime() { return $this->endTime; }
    public function setEndTime($endTime) { $this->endTime = $endTime; return $this; }
    
    public function getChiefComplaint() { return $this->chiefComplaint; }
    public function setChiefComplaint($chiefComplaint) { $this->chiefComplaint = $chiefComplaint; return $this; }
    
    public function getSymptoms() { return $this->symptoms; }
    public function setSymptoms($symptoms) { $this->symptoms = $symptoms; return $this; }
    
    public function getDiagnosis() { return $this->diagnosis; }
    public function setDiagnosis($diagnosis) { $this->diagnosis = $diagnosis; return $this; }
    
    public function getTreatment() { return $this->treatment; }
    public function setTreatment($treatment) { $this->treatment = $treatment; return $this; }
    
    public function getNotes() { return $this->notes; }
    public function setNotes($notes) { $this->notes = $notes; return $this; }
    
    public function getStatus() { return $this->status; }
    public function setStatus($status) { $this->status = $status; return $this; }
    
    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt($createdAt) { $this->createdAt = $createdAt; return $this; }
    
    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt($updatedAt) { $this->updatedAt = $updatedAt; return $this; }

    // Convert to array for API responses
    public function toArray() {
        return [
            'id' => $this->id,
            'patientId' => $this->patientId,
            'doctorId' => $this->doctorId,
            'consultationDate' => $this->consultationDate,
            'startTime' => $this->startTime,
            'endTime' => $this->endTime,
            'chiefComplaint' => $this->chiefComplaint,
            'symptoms' => $this->symptoms,
            'diagnosis' => $this->diagnosis,
            'treatment' => $this->treatment,
            'notes' => $this->notes,
            'status' => $this->status,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>