<?php
namespace App\Models\Certificates;

class Certificate {
    private $id;
    private $certificateNumber;
    private $certificateType; // MEDICAL, SICK_LEAVE, FITNESS, BIRTH, DEATH
    private $patientId;
    private $doctorId;
    private $issueDate;
    private $validUntil;
    private $content;
    private $diagnosis;
    private $recommendations;
    private $signature;
    private $signatureDate;
    private $createdAt;
    private $updatedAt;

    // Constructor
    public function __construct(array $data = []) {
        if (!empty($data)) {
            $this->hydrate($data);
        }
        
        if (empty($this->issueDate)) {
            $this->issueDate = date('Y-m-d');
        }
        
        if (empty($this->signatureDate)) {
            $this->signatureDate = date('Y-m-d H:i:s');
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
    
    public function getCertificateNumber() { return $this->certificateNumber; }
    public function setCertificateNumber($certificateNumber) { $this->certificateNumber = $certificateNumber; return $this; }
    
    public function getCertificateType() { return $this->certificateType; }
    public function setCertificateType($certificateType) { $this->certificateType = $certificateType; return $this; }
    
    public function getPatientId() { return $this->patientId; }
    public function setPatientId($patientId) { $this->patientId = $patientId; return $this; }
    
    public function getDoctorId() { return $this->doctorId; }
    public function setDoctorId($doctorId) { $this->doctorId = $doctorId; return $this; }
    
    public function getIssueDate() { return $this->issueDate; }
    public function setIssueDate($issueDate) { $this->issueDate = $issueDate; return $this; }
    
    public function getValidUntil() { return $this->validUntil; }
    public function setValidUntil($validUntil) { $this->validUntil = $validUntil; return $this; }
    
    public function getContent() { return $this->content; }
    public function setContent($content) { $this->content = $content; return $this; }
    
    public function getDiagnosis() { return $this->diagnosis; }
    public function setDiagnosis($diagnosis) { $this->diagnosis = $diagnosis; return $this; }
    
    public function getRecommendations() { return $this->recommendations; }
    public function setRecommendations($recommendations) { $this->recommendations = $recommendations; return $this; }
    
    public function getSignature() { return $this->signature; }
    public function setSignature($signature) { $this->signature = $signature; return $this; }
    
    public function getSignatureDate() { return $this->signatureDate; }
    public function setSignatureDate($signatureDate) { $this->signatureDate = $signatureDate; return $this; }
    
    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt($createdAt) { $this->createdAt = $createdAt; return $this; }
    
    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt($updatedAt) { $this->updatedAt = $updatedAt; return $this; }
    
    // Check if certificate is valid
    public function isValid() {
        if (empty($this->validUntil)) {
            return true; // No expiration date means it's always valid
        }
        
        $today = date('Y-m-d');
        return $this->validUntil >= $today;
    }

    // Convert to array for API responses
    public function toArray() {
        return [
            'id' => $this->id,
            'certificateNumber' => $this->certificateNumber,
            'certificateType' => $this->certificateType,
            'patientId' => $this->patientId,
            'doctorId' => $this->doctorId,
            'issueDate' => $this->issueDate,
            'validUntil' => $this->validUntil,
            'content' => $this->content,
            'diagnosis' => $this->diagnosis,
            'recommendations' => $this->recommendations,
            'signature' => $this->signature,
            'signatureDate' => $this->signatureDate,
            'valid' => $this->isValid(),
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>