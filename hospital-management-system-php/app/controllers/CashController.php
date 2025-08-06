<?php
namespace App\Controllers;

use App\Models\Cash\CashTransaction;
use PDO;

class CashController {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Get all cash transactions
     */
    public function getAllCashTransactions($limit = 100) {
        $stmt = $this->db->prepare('SELECT * FROM cash_transactions ORDER BY transaction_date DESC LIMIT :limit');
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $transactions = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $transaction = new CashTransaction($row);
            $transactions[] = $transaction->toArray();
        }
        
        return $transactions;
    }
    
    /**
     * Get transaction by ID
     */
    public function getCashTransactionById($id) {
        $stmt = $this->db->prepare('SELECT * FROM cash_transactions WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $transaction = new CashTransaction($row);
            return $transaction->toArray();
        }
        
        return null;
    }
    
    /**
     * Create a new cash transaction
     */
    public function createCashTransaction($data) {
        // Format the dates properly
        if (isset($data['transactionDate'])) {
            $data['transactionDate'] = date('Y-m-d H:i:s', strtotime($data['transactionDate']));
        } else {
            $data['transactionDate'] = date('Y-m-d H:i:s');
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
        
        $sql = "INSERT INTO cash_transactions ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            $transaction = new CashTransaction($data);
            return $transaction->toArray();
        }
        
        return null;
    }
    
    /**
     * Get daily cash summary
     */
    public function getDailyCashSummary($date = null) {
        if ($date === null) {
            $date = date('Y-m-d');
        }
        
        $stmt = $this->db->prepare('
            SELECT 
                SUM(CASE WHEN transaction_type = \'PAYMENT\' THEN amount ELSE 0 END) as total_payments,
                SUM(CASE WHEN transaction_type = \'REFUND\' THEN amount ELSE 0 END) as total_refunds,
                SUM(CASE WHEN transaction_type = \'PAYMENT\' THEN amount ELSE -amount END) as net_amount,
                COUNT(*) as total_transactions
            FROM cash_transactions 
            WHERE DATE(transaction_date) = :date
        ');
        $stmt->bindParam(':date', $date);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Convert camelCase to snake_case for database field names
     */
    private function snakeCase($input) {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $input));
    }
}
?>