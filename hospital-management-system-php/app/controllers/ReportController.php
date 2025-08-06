<?php
namespace App\Controllers;

use App\Models\Report\Report;
use PDO;

class ReportController {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Get all reports
     */
    public function getAllReports($limit = 100) {
        $stmt = $this->db->prepare('SELECT * FROM reports ORDER BY created_at DESC LIMIT :limit');
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $reports = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $report = new Report($row);
            $reports[] = $report->toArray();
        }
        
        return $reports;
    }
    
    /**
     * Get report by ID
     */
    public function getReportById($id) {
        $stmt = $this->db->prepare('SELECT * FROM reports WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $report = new Report($row);
            return $report->toArray();
        }
        
        return null;
    }
    
    /**
     * Create a new report
     */
    public function createReport($data) {
        // Set default values if not provided
        if (!isset($data['status'])) {
            $data['status'] = 'DRAFT';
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
        
        $sql = "INSERT INTO reports ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            $report = new Report($data);
            return $report->toArray();
        }
        
        return null;
    }
    
    /**
     * Generate patient statistics report
     */
    public function generatePatientStatistics($startDate = null, $endDate = null) {
        if ($startDate === null) {
            $startDate = date('Y-m-01'); // First day of current month
        }
        
        if ($endDate === null) {
            $endDate = date('Y-m-d'); // Current date
        }
        
        // Total patients
        $totalPatientsStmt = $this->db->prepare('
            SELECT COUNT(*) as total_patients
            FROM patients
        ');
        $totalPatientsStmt->execute();
        $totalPatients = $totalPatientsStmt->fetch(PDO::FETCH_ASSOC)['total_patients'];
        
        // New patients in period
        $newPatientsStmt = $this->db->prepare('
            SELECT COUNT(*) as new_patients
            FROM patients
            WHERE DATE(created_at) BETWEEN :start_date AND :end_date
        ');
        $newPatientsStmt->bindParam(':start_date', $startDate);
        $newPatientsStmt->bindParam(':end_date', $endDate);
        $newPatientsStmt->execute();
        $newPatients = $newPatientsStmt->fetch(PDO::FETCH_ASSOC)['new_patients'];
        
        // Patients by gender
        $genderStmt = $this->db->query('
            SELECT gender, COUNT(*) as count
            FROM patients
            GROUP BY gender
        ');
        $genderDistribution = $genderStmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Patients by age group
        $ageStmt = $this->db->query('
            SELECT 
                CASE 
                    WHEN EXTRACT(YEAR FROM AGE(NOW(), date_of_birth)) < 18 THEN \'<18\'
                    WHEN EXTRACT(YEAR FROM AGE(NOW(), date_of_birth)) BETWEEN 18 AND 30 THEN \'18-30\'
                    WHEN EXTRACT(YEAR FROM AGE(NOW(), date_of_birth)) BETWEEN 31 AND 45 THEN \'31-45\'
                    WHEN EXTRACT(YEAR FROM AGE(NOW(), date_of_birth)) BETWEEN 46 AND 60 THEN \'46-60\'
                    ELSE \'>60\'
                END as age_group,
                COUNT(*) as count
            FROM patients
            GROUP BY age_group
            ORDER BY age_group
        ');
        $ageDistribution = $ageStmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Return compiled statistics
        return [
            'period' => [
                'startDate' => $startDate,
                'endDate' => $endDate
            ],
            'patientStats' => [
                'totalPatients' => $totalPatients,
                'newPatients' => $newPatients,
                'genderDistribution' => $genderDistribution,
                'ageDistribution' => $ageDistribution
            ]
        ];
    }
    
    /**
     * Generate revenue report
     */
    public function generateRevenueReport($startDate = null, $endDate = null) {
        if ($startDate === null) {
            $startDate = date('Y-m-01'); // First day of current month
        }
        
        if ($endDate === null) {
            $endDate = date('Y-m-d'); // Current date
        }
        
        // Total revenue in period
        $revenueStmt = $this->db->prepare('
            SELECT 
                SUM(total_amount) as total_revenue,
                SUM(patient_amount) as patient_revenue,
                SUM(insurance_amount) as insurance_revenue
            FROM invoices
            WHERE DATE(invoice_date) BETWEEN :start_date AND :end_date
        ');
        $revenueStmt->bindParam(':start_date', $startDate);
        $revenueStmt->bindParam(':end_date', $endDate);
        $revenueStmt->execute();
        $revenueData = $revenueStmt->fetch(PDO::FETCH_ASSOC);
        
        // Revenue by day
        $dailyRevenueStmt = $this->db->prepare('
            SELECT 
                DATE(invoice_date) as date,
                SUM(total_amount) as daily_revenue
            FROM invoices
            WHERE DATE(invoice_date) BETWEEN :start_date AND :end_date
            GROUP BY DATE(invoice_date)
            ORDER BY DATE(invoice_date)
        ');
        $dailyRevenueStmt->bindParam(':start_date', $startDate);
        $dailyRevenueStmt->bindParam(':end_date', $endDate);
        $dailyRevenueStmt->execute();
        $dailyRevenue = $dailyRevenueStmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Revenue by service type
        $serviceRevenueStmt = $this->db->prepare('
            SELECT 
                ii.item_type,
                SUM(ii.total_price) as revenue
            FROM invoice_items ii
            JOIN invoices i ON ii.invoice_id = i.id
            WHERE DATE(i.invoice_date) BETWEEN :start_date AND :end_date
            GROUP BY ii.item_type
            ORDER BY revenue DESC
        ');
        $serviceRevenueStmt->bindParam(':start_date', $startDate);
        $serviceRevenueStmt->bindParam(':end_date', $endDate);
        $serviceRevenueStmt->execute();
        $serviceRevenue = $serviceRevenueStmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Return compiled statistics
        return [
            'period' => [
                'startDate' => $startDate,
                'endDate' => $endDate
            ],
            'revenueStats' => [
                'totalRevenue' => $revenueData['total_revenue'] ?? 0,
                'patientRevenue' => $revenueData['patient_revenue'] ?? 0,
                'insuranceRevenue' => $revenueData['insurance_revenue'] ?? 0,
                'dailyRevenue' => $dailyRevenue,
                'serviceRevenue' => $serviceRevenue
            ]
        ];
    }
    
    /**
     * Convert camelCase to snake_case for database field names
     */
    private function snakeCase($input) {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $input));
    }
}
?>