<?php
namespace App\Models\Config;

class SystemConfig {
    private $id;
    private $key;
    private $value;
    private $category;
    private $description;
    private $dataType; // STRING, INTEGER, FLOAT, BOOLEAN, JSON
    private $createdAt;
    private $updatedAt;

    // Constructor
    public function __construct(array $data = []) {
        if (!empty($data)) {
            $this->hydrate($data);
        }
        
        if (empty($this->dataType)) {
            $this->dataType = 'STRING';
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
    
    public function getKey() { return $this->key; }
    public function setKey($key) { $this->key = $key; return $this; }
    
    public function getValue() { return $this->value; }
    public function setValue($value) { $this->value = $value; return $this; }
    
    public function getCategory() { return $this->category; }
    public function setCategory($category) { $this->category = $category; return $this; }
    
    public function getDescription() { return $this->description; }
    public function setDescription($description) { $this->description = $description; return $this; }
    
    public function getDataType() { return $this->dataType; }
    public function setDataType($dataType) { $this->dataType = $dataType; return $this; }
    
    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt($createdAt) { $this->createdAt = $createdAt; return $this; }
    
    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt($updatedAt) { $this->updatedAt = $updatedAt; return $this; }
    
    // Get typed value based on data type
    public function getTypedValue() {
        switch ($this->dataType) {
            case 'INTEGER':
                return (int) $this->value;
            case 'FLOAT':
                return (float) $this->value;
            case 'BOOLEAN':
                return $this->value === 'true' || $this->value === '1' || $this->value === 1;
            case 'JSON':
                return json_decode($this->value, true);
            default:
                return $this->value;
        }
    }

    // Convert to array for API responses
    public function toArray() {
        return [
            'id' => $this->id,
            'key' => $this->key,
            'value' => $this->value,
            'typedValue' => $this->getTypedValue(),
            'category' => $this->category,
            'description' => $this->description,
            'dataType' => $this->dataType,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>