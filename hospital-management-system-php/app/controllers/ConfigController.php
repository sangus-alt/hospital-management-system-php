<?php
namespace App\Controllers;

use App\Models\Config\SystemConfig;
use PDO;

class ConfigController {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Get all system configurations
     */
    public function getAllConfigs() {
        $stmt = $this->db->query('SELECT * FROM system_config ORDER BY category, key');
        $configs = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $config = new SystemConfig($row);
            $configs[] = $config->toArray();
        }
        
        return $configs;
    }
    
    /**
     * Get configurations by category
     */
    public function getConfigsByCategory($category) {
        $stmt = $this->db->prepare('SELECT * FROM system_config WHERE category = :category ORDER BY key');
        $stmt->bindParam(':category', $category);
        $stmt->execute();
        
        $configs = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $config = new SystemConfig($row);
            $configs[] = $config->toArray();
        }
        
        return $configs;
    }
    
    /**
     * Get configuration by key
     */
    public function getConfigByKey($key) {
        $stmt = $this->db->prepare('SELECT * FROM system_config WHERE key = :key');
        $stmt->bindParam(':key', $key);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $config = new SystemConfig($row);
            return $config->toArray();
        }
        
        return null;
    }
    
    /**
     * Update configuration value
     */
    public function updateConfig($key, $value) {
        // Check if config exists
        $stmt = $this->db->prepare('SELECT * FROM system_config WHERE key = :key');
        $stmt->bindParam(':key', $key);
        $stmt->execute();
        
        if ($stmt->rowCount() === 0) {
            return [
                'success' => false,
                'message' => 'Configuration key not found'
            ];
        }
        
        // Update the value
        $updateStmt = $this->db->prepare('UPDATE system_config SET value = :value, updated_at = NOW() WHERE key = :key');
        $updateStmt->bindParam(':value', $value);
        $updateStmt->bindParam(':key', $key);
        
        if ($updateStmt->execute()) {
            return [
                'success' => true,
                'key' => $key,
                'value' => $value
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to update configuration'
            ];
        }
    }
    
    /**
     * Create new configuration
     */
    public function createConfig($data) {
        // Check if key already exists
        $stmt = $this->db->prepare('SELECT * FROM system_config WHERE key = :key');
        $stmt->bindParam(':key', $data['key']);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return [
                'success' => false,
                'message' => 'Configuration key already exists'
            ];
        }
        
        // Create fields and placeholders for SQL
        $fields = [];
        $placeholders = [];
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $fields[] = $field;
                $placeholders[] = ":$field";
            }
        }
        
        $fieldStr = implode(', ', $fields);
        $placeholderStr = implode(', ', $placeholders);
        
        $sql = "INSERT INTO system_config ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":$field", $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            $config = new SystemConfig($data);
            return [
                'success' => true,
                'config' => $config->toArray()
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to create configuration'
            ];
        }
    }
    
    /**
     * Get hospital information
     */
    public function getHospitalInfo() {
        $hospitalInfo = [];
        
        $keys = [
            'hospital_name', 
            'hospital_address', 
            'hospital_phone', 
            'hospital_email', 
            'hospital_website',
            'hospital_logo'
        ];
        
        $placeholders = implode(',', array_fill(0, count($keys), '?'));
        
        $stmt = $this->db->prepare("SELECT * FROM system_config WHERE key IN ($placeholders)");
        
        foreach ($keys as $i => $key) {
            $stmt->bindValue($i + 1, $key);
        }
        
        $stmt->execute();
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $hospitalInfo[$row['key']] = $row['value'];
        }
        
        return $hospitalInfo;
    }
}
?>