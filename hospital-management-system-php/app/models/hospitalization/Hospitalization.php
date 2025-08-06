<?php
namespace App\Models\Hospitalization;

class Hospitalization {
    private $id;
    private $patientId;
    private $wardId;
    private $bedId;
    private $admittingDoctorId;
    private $admissionDate;
    private $dischargeDate;
    private $diagnosisAtAdmission;
    private $diagnosisAtDischarge;
    private $treatmentSummary;
    private $admissionNotes;
    private $dischargeNotes;
    private $dischargeBy;
    private $status;
    private $createdAt;
    private $updatedAt;

    // Constructor
    public function __construct(array $data = []) {
        if (!empty($data)) {
            $this->hydrate($data);
        }
        
        if (empty($this->status)) {
            $this->status = 'ADMITTED';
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
    
    public function getWardId() { return $this->wardId; }
    public function setWardId($wardId) { $this->wardId = $wardId; return $this; }
    
    public function getBedId() { return $this->bedId; }
    public function setBedId($bedId) { $this->bedId = $bedId; return $this; }
    
    public function getAdmittingDoctorId() { return $this->admittingDoctorId; }
    public function setAdmittingDoctorId($admittingDoctorId) { $this->admittingDoctorId = $admittingDoctorId; return $this; }
    
    public function getAdmissionDate() { return $this->admissionDate; }
    public function setAdmissionDate($admissionDate) { $this->admissionDate = $admissionDate; return $this; }
    
    public function getDischargeDate() { return $this->dischargeDate; }
    public function setDischargeDate($dischargeDate) { $this->dischargeDate = $dischargeDate; return $this; }
    
    public function getDiagnosisAtAdmission() { return $this->diagnosisAtAdmission; }
    public function setDiagnosisAtAdmission($diagnosisAtAdmission) { $this->diagnosisAtAdmission = $diagnosisAtAdmission; return $this; }
    
    public function getDiagnosisAtDischarge() { return $this->diagnosisAtDischarge; }
    public function setDiagnosisAtDischarge($diagnosisAtDischarge) { $this->diagnosisAtDischarge = $diagnosisAtDischarge; return $this; }
    
    public function getTreatmentSummary() { return $this->treatmentSummary; }
    public function setTreatmentSummary($treatmentSummary) { $this->treatmentSummary = $treatmentSummary; return $this; }
    
    public function getAdmissionNotes() { return $this->admissionNotes; }
    public function setAdmissionNotes($admissionNotes) { $this->admissionNotes = $admissionNotes; return $this; }
    
    public function getDischargeNotes() { return $this->dischargeNotes; }
    public function setDischargeNotes($dischargeNotes) { $this->dischargeNotes = $dischargeNotes; return $this; }
    
    public function getDischargeBy() { return $this->dischargeBy; }
    public function setDischargeBy($dischargeBy) { $this->dischargeBy = $dischargeBy; return $this; }
    
    public function getStatus() { return $this->status; }
    public function setStatus($status) { $this->status = $status; return $this; }
    
    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt($createdAt) { $this->createdAt = $createdAt; return $this; }
    
    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt($updatedAt) { $this->updatedAt = $updatedAt; return $this; }
    
    // Calculate hospitalization duration in days
    public function getDurationDays() {
        $admissionDate = new \DateTime($this->admissionDate);
        
        if (empty($this->dischargeDate)) {
            $endDate = new \DateTime();
        } else {
            $endDate = new \DateTime($this->dischargeDate);
        }
        
        $interval = $admissionDate->diff($endDate);
        return $interval->days;
    }

    // Convert to array for API responses
    public function toArray() {
        return [
            'id' => $this->id,
            'patientId' => $this->patientId,
            'wardId' => $this->wardId,
            'bedId' => $this->bedId,
            'admittingDoctorId' => $this->admittingDoctorId,
            'admissionDate' => $this->admissionDate,
            'dischargeDate' => $this->dischargeDate,
            'diagnosisAtAdmission' => $this->diagnosisAtAdmission,
            'diagnosisAtDischarge' => $this->diagnosisAtDischarge,
            'treatmentSummary' => $this->treatmentSummary,
            'admissionNotes' => $this->admissionNotes,
            'dischargeNotes' => $this->dischargeNotes,
            'dischargeBy' => $this->dischargeBy,
            'status' => $this->status,
            'durationDays' => $this->getDurationDays(),
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>