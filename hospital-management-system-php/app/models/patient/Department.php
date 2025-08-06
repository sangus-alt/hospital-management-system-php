<?php
namespace App\Models\Patient;

class Department {
    private $id;
    private $name;
    private $code;
    private $description;

    // Constructor
    public function __construct(array $data = []) {
        if (!empty($data)) {
            $this->hydrate($data);
        }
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
    
    public function getDescription() { return $this->description; }
    public function setDescription($description) { $this->description = $description; return $this; }

    // Convert to array for API responses
    public function toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
        ];
    }
}
?>