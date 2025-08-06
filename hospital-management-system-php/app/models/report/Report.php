<?php
namespace App\Models\Report;

class Report {
    private $id;
    private $title;
    private $reportType; // PATIENT_STATS, REVENUE, CLINICAL, OPERATIONAL, CUSTOM
    private $parameters;
    private $content;
    private $status; // DRAFT, GENERATED, APPROVED, ARCHIVED
    private $generatedBy;
    private $generatedAt;
    private $createdAt;
    private $updatedAt;

    // Constructor
    public function __construct(array $data = []) {
        if (!empty($data)) {
            $this->hydrate($data);
        }
        
        if (empty($this->status)) {
            $this->status = 'DRAFT';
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
    
    public function getTitle() { return $this->title; }
    public function setTitle($title) { $this->title = $title; return $this; }
    
    public function getReportType() { return $this->reportType; }
    public function setReportType($reportType) { $this->reportType = $reportType; return $this; }
    
    public function getParameters() { return $this->parameters; }
    public function setParameters($parameters) { 
        if (is_array($parameters)) {
            $this->parameters = json_encode($parameters);
        } else {
            $this->parameters = $parameters;
        }
        return $this; 
    }
    
    public function getContent() { return $this->content; }
    public function setContent($content) {
        if (is_array($content)) {
            $this->content = json_encode($content);
        } else {
            $this->content = $content;
        }
        return $this;
    }
    
    public function getStatus() { return $this->status; }
    public function setStatus($status) { $this->status = $status; return $this; }
    
    public function getGeneratedBy() { return $this->generatedBy; }
    public function setGeneratedBy($generatedBy) { $this->generatedBy = $generatedBy; return $this; }
    
    public function getGeneratedAt() { return $this->generatedAt; }
    public function setGeneratedAt($generatedAt) { $this->generatedAt = $generatedAt; return $this; }
    
    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt($createdAt) { $this->createdAt = $createdAt; return $this; }
    
    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt($updatedAt) { $this->updatedAt = $updatedAt; return $this; }
    
    // Get parameters as array
    public function getParametersArray() {
        return json_decode($this->parameters, true) ?? [];
    }
    
    // Get content as array
    public function getContentArray() {
        return json_decode($this->content, true) ?? [];
    }

    // Convert to array for API responses
    public function toArray() {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'reportType' => $this->reportType,
            'parameters' => $this->getParametersArray(),
            'content' => $this->getContentArray(),
            'status' => $this->status,
            'generatedBy' => $this->generatedBy,
            'generatedAt' => $this->generatedAt,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>