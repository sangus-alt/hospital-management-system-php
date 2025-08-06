<?php
namespace App\Models\LIMS;

class LabResult {
    private $id;
    private $labRequestId;
    private $testId;
    private $result;
    private $units;
    private $referenceRange;
    private $interpretation;
    private $performedBy;
    private $verifiedBy;
    private $resultDate;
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
    
    public function getLabRequestId() { return $this->labRequestId; }
    public function setLabRequestId($labRequestId) { $this->labRequestId = $labRequestId; return $this; }
    
    public function getTestId() { return $this->testId; }
    public function setTestId($testId) { $this->testId = $testId; return $this; }
    
    public function getResult() { return $this->result; }
    public function setResult($result) { $this->result = $result; return $this; }
    
    public function getUnits() { return $this->units; }
    public function setUnits($units) { $this->units = $units; return $this; }
    
    public function getReferenceRange() { return $this->referenceRange; }
    public function setReferenceRange($referenceRange) { $this->referenceRange = $referenceRange; return $this; }
    
    public function getInterpretation() { return $this->interpretation; }
    public function setInterpretation($interpretation) { $this->interpretation = $interpretation; return $this; }
    
    public function getPerformedBy() { return $this->performedBy; }
    public function setPerformedBy($performedBy) { $this->performedBy = $performedBy; return $this; }
    
    public function getVerifiedBy() { return $this->verifiedBy; }
    public function setVerifiedBy($verifiedBy) { $this->verifiedBy = $verifiedBy; return $this; }
    
    public function getResultDate() { return $this->resultDate; }
    public function setResultDate($resultDate) { $this->resultDate = $resultDate; return $this; }
    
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
            'labRequestId' => $this->labRequestId,
            'testId' => $this->testId,
            'result' => $this->result,
            'units' => $this->units,
            'referenceRange' => $this->referenceRange,
            'interpretation' => $this->interpretation,
            'performedBy' => $this->performedBy,
            'verifiedBy' => $this->verifiedBy,
            'resultDate' => $this->resultDate,
            'status' => $this->status,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>