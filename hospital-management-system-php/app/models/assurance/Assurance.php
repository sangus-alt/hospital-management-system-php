<?php
namespace App\Models\Assurance;

class Assurance {
    private $id;
    private $name;
    private $code;
    private $address;
    private $phone;
    private $email;
    private $contactPerson;
    private $coveragePercentage;
    private $active;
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
    
    public function getAddress() { return $this->address; }
    public function setAddress($address) { $this->address = $address; return $this; }
    
    public function getPhone() { return $this->phone; }
    public function setPhone($phone) { $this->phone = $phone; return $this; }
    
    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; return $this; }
    
    public function getContactPerson() { return $this->contactPerson; }
    public function setContactPerson($contactPerson) { $this->contactPerson = $contactPerson; return $this; }
    
    public function getCoveragePercentage() { return $this->coveragePercentage; }
    public function setCoveragePercentage($coveragePercentage) { $this->coveragePercentage = $coveragePercentage; return $this; }
    
    public function getActive() { return $this->active; }
    public function setActive($active) { $this->active = $active; return $this; }
    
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
            'address' => $this->address,
            'phone' => $this->phone,
            'email' => $this->email,
            'contactPerson' => $this->contactPerson,
            'coveragePercentage' => $this->coveragePercentage,
            'active' => $this->active,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>