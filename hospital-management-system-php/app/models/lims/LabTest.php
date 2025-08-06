<?php
namespace App\Models\LIMS;

class LabTest {
    private $id;
    private $testCode;
    private $testName;
    private $description;
    private $price;
    private $normalRanges;
    private $units;
    private $categoryId;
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
    
    public function getTestCode() { return $this->testCode; }
    public function setTestCode($testCode) { $this->testCode = $testCode; return $this; }
    
    public function getTestName() { return $this->testName; }
    public function setTestName($testName) { $this->testName = $testName; return $this; }
    
    public function getDescription() { return $this->description; }
    public function setDescription($description) { $this->description = $description; return $this; }
    
    public function getPrice() { return $this->price; }
    public function setPrice($price) { $this->price = $price; return $this; }
    
    public function getNormalRanges() { return $this->normalRanges; }
    public function setNormalRanges($normalRanges) { $this->normalRanges = $normalRanges; return $this; }
    
    public function getUnits() { return $this->units; }
    public function setUnits($units) { $this->units = $units; return $this; }
    
    public function getCategoryId() { return $this->categoryId; }
    public function setCategoryId($categoryId) { $this->categoryId = $categoryId; return $this; }
    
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
            'testCode' => $this->testCode,
            'testName' => $this->testName,
            'description' => $this->description,
            'price' => $this->price,
            'normalRanges' => $this->normalRanges,
            'units' => $this->units,
            'categoryId' => $this->categoryId,
            'active' => $this->active,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>