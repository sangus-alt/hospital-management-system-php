<?php
namespace App\Models\Dashboard;

class DashboardWidget {
    private $id;
    private $userId;
    private $widgetType;
    private $title;
    private $config;
    private $position;
    private $size;
    private $active;
    private $createdAt;
    private $updatedAt;

    // Constructor
    public function __construct(array $data = []) {
        if (!empty($data)) {
            $this->hydrate($data);
        }
        
        if (empty($this->position)) {
            $this->position = 0;
        }
        
        if (!isset($this->active)) {
            $this->active = true;
        }
        
        if (empty($this->size)) {
            $this->size = 'medium';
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
    
    public function getUserId() { return $this->userId; }
    public function setUserId($userId) { $this->userId = $userId; return $this; }
    
    public function getWidgetType() { return $this->widgetType; }
    public function setWidgetType($widgetType) { $this->widgetType = $widgetType; return $this; }
    
    public function getTitle() { return $this->title; }
    public function setTitle($title) { $this->title = $title; return $this; }
    
    public function getConfig() { return $this->config; }
    public function setConfig($config) { 
        if (is_array($config)) {
            $this->config = json_encode($config);
        } else {
            $this->config = $config;
        }
        return $this; 
    }
    
    public function getPosition() { return $this->position; }
    public function setPosition($position) { $this->position = $position; return $this; }
    
    public function getSize() { return $this->size; }
    public function setSize($size) { $this->size = $size; return $this; }
    
    public function getActive() { return $this->active; }
    public function setActive($active) { $this->active = $active; return $this; }
    
    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt($createdAt) { $this->createdAt = $createdAt; return $this; }
    
    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt($updatedAt) { $this->updatedAt = $updatedAt; return $this; }
    
    // Get config as array
    public function getConfigArray() {
        return json_decode($this->config, true) ?? [];
    }

    // Convert to array for API responses
    public function toArray() {
        return [
            'id' => $this->id,
            'userId' => $this->userId,
            'widgetType' => $this->widgetType,
            'title' => $this->title,
            'config' => $this->getConfigArray(),
            'position' => $this->position,
            'size' => $this->size,
            'active' => $this->active,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>