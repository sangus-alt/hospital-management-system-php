<?php
namespace App\Controllers;

use App\Models\Dashboard\DashboardWidget;
use PDO;

class DashboardController {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Get dashboard summary data
     */
    public function getDashboardSummary() {
        $today = date('Y-m-d');
        
        // Get patient count for today
        $patientCountStmt = $this->db->prepare('
            SELECT COUNT(*) as patient_count 
            FROM patients 
            WHERE DATE(created_at) = :today
        ');
        $patientCountStmt->bindParam(':today', $today);
        $patientCountStmt->execute();
        $patientCount = $patientCountStmt->fetch(PDO::FETCH_ASSOC)['patient_count'] ?? 0;
        
        // Get consultation count for today
        $consultationCountStmt = $this->db->prepare('
            SELECT COUNT(*) as consultation_count 
            FROM consultations 
            WHERE DATE(consultation_date) = :today
        ');
        $consultationCountStmt->bindParam(':today', $today);
        $consultationCountStmt->execute();
        $consultationCount = $consultationCountStmt->fetch(PDO::FETCH_ASSOC)['consultation_count'] ?? 0;
        
        // Get invoice count for today
        $invoiceCountStmt = $this->db->prepare('
            SELECT COUNT(*) as invoice_count 
            FROM invoices 
            WHERE DATE(invoice_date) = :today
        ');
        $invoiceCountStmt->bindParam(':today', $today);
        $invoiceCountStmt->execute();
        $invoiceCount = $invoiceCountStmt->fetch(PDO::FETCH_ASSOC)['invoice_count'] ?? 0;
        
        // Get revenue for today
        $revenueStmt = $this->db->prepare('
            SELECT SUM(total_amount) as total_revenue 
            FROM invoices 
            WHERE DATE(invoice_date) = :today
        ');
        $revenueStmt->bindParam(':today', $today);
        $revenueStmt->execute();
        $revenue = $revenueStmt->fetch(PDO::FETCH_ASSOC)['total_revenue'] ?? 0;
        
        // Return dashboard summary
        return [
            'date' => $today,
            'patientCount' => $patientCount,
            'consultationCount' => $consultationCount,
            'invoiceCount' => $invoiceCount,
            'revenue' => $revenue,
        ];
    }
    
    /**
     * Get recent patients (last 5)
     */
    public function getRecentPatients($limit = 5) {
        $stmt = $this->db->prepare('
            SELECT p.*, d.name as department_name
            FROM patients p
            LEFT JOIN departments d ON p.department_id = d.id
            ORDER BY p.created_at DESC
            LIMIT :limit
        ');
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get today's appointments
     */
    public function getTodayAppointments() {
        $today = date('Y-m-d');
        
        $stmt = $this->db->prepare('
            SELECT c.*, 
                   p.first_name as patient_first_name, 
                   p.last_name as patient_last_name
            FROM consultations c
            JOIN patients p ON c.patient_id = p.id
            WHERE DATE(c.consultation_date) = :today
            ORDER BY c.start_time
        ');
        $stmt->bindParam(':today', $today);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get custom dashboard widgets for a user
     */
    public function getUserDashboardWidgets($userId) {
        $stmt = $this->db->prepare('
            SELECT * FROM dashboard_widgets
            WHERE user_id = :user_id
            ORDER BY position
        ');
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        
        $widgets = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $widget = new DashboardWidget($row);
            $widgets[] = $widget->toArray();
        }
        
        return $widgets;
    }
    
    /**
     * Save user dashboard widget
     */
    public function saveUserWidget($data) {
        if (empty($data['userId']) || empty($data['widgetType'])) {
            return null;
        }
        
        // Create fields and placeholders for SQL
        $fields = [];
        $placeholders = [];
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $fields[] = $this->snakeCase($field);
                $placeholders[] = ":" . $this->snakeCase($field);
            }
        }
        
        $fieldStr = implode(', ', $fields);
        $placeholderStr = implode(', ', $placeholders);
        
        $sql = "INSERT INTO dashboard_widgets ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            $widget = new DashboardWidget($data);
            return $widget->toArray();
        }
        
        return null;
    }
    
    /**
     * Convert camelCase to snake_case for database field names
     */
    private function snakeCase($input) {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $input));
    }
}
?>