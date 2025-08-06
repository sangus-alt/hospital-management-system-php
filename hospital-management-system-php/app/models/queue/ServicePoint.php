<?php
namespace App\Models\Queue;

class ServicePoint {
    private $id;
    private $name;
    private $code;
    private $serviceType;
    private $status; // e.g., 'ACTIVE', 'INACTIVE', 'MAINTENANCE'
    private $currentTicket;
    private $assignedUserId;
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
    
    public function getName() { return $this->name; }
    public function setName($name) { $this->name = $name; return $this; }
    
    public function getCode() { return $this->code; }
    public function setCode($code) { $this->code = $code; return $this; }
    
    public function getServiceType() { return $this->serviceType; }
    public function setServiceType($serviceType) { $this->serviceType = $serviceType; return $this; }
    
    public function getStatus() { return $this->status; }
    public function setStatus($status) { $this->status = $status; return $this; }
    
    public function getCurrentTicket() { return $this->currentTicket; }
    public function setCurrentTicket($currentTicket) { $this->currentTicket = $currentTicket; return $this; }
    
    public function getAssignedUserId() { return $this->assignedUserId; }
    public function setAssignedUserId($assignedUserId) { $this->assignedUserId = $assignedUserId; return $this; }
    
    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt($createdAt) { $this->createdAt = $createdAt; return $this; }
    
    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt($updatedAt) { $this->updatedAt = $updatedAt; return $this; }

    // Convert to array for API responses
    public function toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'serviceType' => $this->serviceType,
            'status' => $this->status,
            'currentTicket' => $this->currentTicket,
            'assignedUserId' => $this->assignedUserId,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>