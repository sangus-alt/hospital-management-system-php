<?php
namespace App\Models\Queue;

class QueueTicket {
    private $id;
    private $ticketNumber;
    private $patientId;
    private $serviceType; // e.g., 'CONSULTATION', 'LAB', 'PHARMACY', 'RADIOLOGY', etc.
    private $priority; // e.g., 'NORMAL', 'URGENT', 'EMERGENCY'
    private $status; // e.g., 'WAITING', 'SERVING', 'COMPLETED', 'CANCELLED'
    private $issueTime;
    private $startTime;
    private $endTime;
    private $notes;
    private $createdAt;
    private $updatedAt;

    // Constructor
    public function __construct(array $data = []) {
        if (!empty($data)) {
            $this->hydrate($data);
        }
        
        if (empty($this->issueTime)) {
            $this->issueTime = date('Y-m-d H:i:s');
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
    
    public function getTicketNumber() { return $this->ticketNumber; }
    public function setTicketNumber($ticketNumber) { $this->ticketNumber = $ticketNumber; return $this; }
    
    public function getPatientId() { return $this->patientId; }
    public function setPatientId($patientId) { $this->patientId = $patientId; return $this; }
    
    public function getServiceType() { return $this->serviceType; }
    public function setServiceType($serviceType) { $this->serviceType = $serviceType; return $this; }
    
    public function getPriority() { return $this->priority; }
    public function setPriority($priority) { $this->priority = $priority; return $this; }
    
    public function getStatus() { return $this->status; }
    public function setStatus($status) { $this->status = $status; return $this; }
    
    public function getIssueTime() { return $this->issueTime; }
    public function setIssueTime($issueTime) { $this->issueTime = $issueTime; return $this; }
    
    public function getStartTime() { return $this->startTime; }
    public function setStartTime($startTime) { $this->startTime = $startTime; return $this; }
    
    public function getEndTime() { return $this->endTime; }
    public function setEndTime($endTime) { $this->endTime = $endTime; return $this; }
    
    public function getNotes() { return $this->notes; }
    public function setNotes($notes) { $this->notes = $notes; return $this; }
    
    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt($createdAt) { $this->createdAt = $createdAt; return $this; }
    
    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt($updatedAt) { $this->updatedAt = $updatedAt; return $this; }
    
    // Calculate waiting time in minutes
    public function getWaitingTime() {
        if (empty($this->startTime)) {
            // If not started yet, calculate waiting time until now
            $issueTime = new \DateTime($this->issueTime);
            $now = new \DateTime();
            $diff = $issueTime->diff($now);
            return ($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i;
        } else {
            // Calculate waiting time until service started
            $issueTime = new \DateTime($this->issueTime);
            $startTime = new \DateTime($this->startTime);
            $diff = $issueTime->diff($startTime);
            return ($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i;
        }
    }
    
    // Calculate service time in minutes
    public function getServiceTime() {
        if (empty($this->startTime) || empty($this->endTime)) {
            return 0;
        }
        
        $startTime = new \DateTime($this->startTime);
        $endTime = new \DateTime($this->endTime);
        $diff = $startTime->diff($endTime);
        return ($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i;
    }

    // Convert to array for API responses
    public function toArray() {
        return [
            'id' => $this->id,
            'ticketNumber' => $this->ticketNumber,
            'patientId' => $this->patientId,
            'serviceType' => $this->serviceType,
            'priority' => $this->priority,
            'status' => $this->status,
            'issueTime' => $this->issueTime,
            'startTime' => $this->startTime,
            'endTime' => $this->endTime,
            'notes' => $this->notes,
            'waitingTime' => $this->getWaitingTime(),
            'serviceTime' => $this->getServiceTime(),
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>