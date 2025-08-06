<?php
namespace App\Controllers;

use App\Models\Facturation\Invoice;
use App\Models\Facturation\InvoiceItem;
use PDO;

class FacturationController {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Invoice Management
     */
    
    public function getAllInvoices($limit = 100) {
        $stmt = $this->db->prepare('SELECT * FROM invoices ORDER BY invoice_date DESC LIMIT :limit');
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $invoices = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $invoice = new Invoice($row);
            $invoices[] = $invoice->toArray();
        }
        
        return $invoices;
    }
    
    public function getInvoiceById($id) {
        $stmt = $this->db->prepare('SELECT * FROM invoices WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $invoice = new Invoice($row);
            return $invoice->toArray();
        }
        
        return null;
    }
    
    public function getInvoicesByPatient($patientId) {
        $stmt = $this->db->prepare('SELECT * FROM invoices WHERE patient_id = :patient_id ORDER BY invoice_date DESC');
        $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
        $stmt->execute();
        
        $invoices = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $invoice = new Invoice($row);
            $invoices[] = $invoice->toArray();
        }
        
        return $invoices;
    }
    
    public function getInvoicesByStatus($status) {
        $stmt = $this->db->prepare('SELECT * FROM invoices WHERE payment_status = :status ORDER BY invoice_date DESC');
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->execute();
        
        $invoices = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $invoice = new Invoice($row);
            $invoices[] = $invoice->toArray();
        }
        
        return $invoices;
    }
    
    public function createInvoice($data, $items = []) {
        // Begin transaction
        $this->db->beginTransaction();
        
        try {
            // Format the dates properly
            if (isset($data['invoiceDate'])) {
                $data['invoiceDate'] = date('Y-m-d', strtotime($data['invoiceDate']));
            } else {
                $data['invoiceDate'] = date('Y-m-d');
            }
            
            if (isset($data['dueDate'])) {
                $data['dueDate'] = date('Y-m-d', strtotime($data['dueDate']));
            } else {
                // Set due date to 30 days from invoice date
                $data['dueDate'] = date('Y-m-d', strtotime('+30 days'));
            }
            
            // Set default payment status if not provided
            if (!isset($data['paymentStatus'])) {
                $data['paymentStatus'] = 'PENDING';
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
            
            $sql = "INSERT INTO invoices ($fieldStr) VALUES ($placeholderStr)";
            $stmt = $this->db->prepare($sql);
            
            foreach ($data as $field => $value) {
                if ($field !== 'id') {  // Skip ID field
                    $stmt->bindValue(":" . $this->snakeCase($field), $value);
                }
            }
            
            if (!$stmt->execute()) {
                throw new \Exception("Failed to create invoice");
            }
            
            $invoiceId = $this->db->lastInsertId();
            
            // Now handle invoice items if provided
            if (!empty($items)) {
                foreach ($items as $item) {
                    $item['invoiceId'] = $invoiceId;
                    $this->addInvoiceItem($item);
                }
                
                // Update the invoice total amount
                $this->updateInvoiceTotal($invoiceId);
            }
            
            // Commit transaction
            $this->db->commit();
            
            // Return the created invoice with items
            return $this->getInvoiceWithItems($invoiceId);
        } catch (\Exception $e) {
            // Rollback transaction on error
            $this->db->rollBack();
            throw $e;
        }
    }
    
    public function updateInvoiceStatus($id, $status) {
        $stmt = $this->db->prepare('UPDATE invoices SET payment_status = :status, updated_at = NOW() WHERE id = :id');
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Invoice Items Management
     */
    
    public function getInvoiceItems($invoiceId) {
        $stmt = $this->db->prepare('SELECT * FROM invoice_items WHERE invoice_id = :invoice_id');
        $stmt->bindParam(':invoice_id', $invoiceId, PDO::PARAM_INT);
        $stmt->execute();
        
        $items = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $item = new InvoiceItem($row);
            $items[] = $item->toArray();
        }
        
        return $items;
    }
    
    public function addInvoiceItem($data) {
        // Ensure the item has a total price calculated
        $invoiceItem = new InvoiceItem($data);
        $invoiceItem->calculateTotalPrice();
        $data = $invoiceItem->toArray();
        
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
        
        $sql = "INSERT INTO invoice_items ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            
            // Update the invoice total amount
            $this->updateInvoiceTotal($data['invoiceId']);
            
            return $data;
        }
        
        return null;
    }
    
    public function deleteInvoiceItem($id) {
        // Get the invoice ID before deleting the item
        $stmt = $this->db->prepare('SELECT invoice_id FROM invoice_items WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return false;  // Item not found
        }
        
        $invoiceId = $row['invoice_id'];
        
        // Delete the item
        $stmt = $this->db->prepare('DELETE FROM invoice_items WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        $result = $stmt->execute();
        
        if ($result) {
            // Update the invoice total amount
            $this->updateInvoiceTotal($invoiceId);
        }
        
        return $result;
    }
    
    /**
     * Helper Methods
     */
    
    private function updateInvoiceTotal($invoiceId) {
        // Calculate the sum of all invoice items
        $stmt = $this->db->prepare('SELECT SUM(total_price) as total FROM invoice_items WHERE invoice_id = :invoice_id');
        $stmt->bindParam(':invoice_id', $invoiceId, PDO::PARAM_INT);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $total = $row['total'] ?? 0;
        
        // Get the invoice to calculate amounts correctly
        $stmt = $this->db->prepare('SELECT * FROM invoices WHERE id = :id');
        $stmt->bindParam(':id', $invoiceId, PDO::PARAM_INT);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $invoice = new Invoice($row);
            $invoice->setTotalAmount($total);
            
            // If there's insurance coverage, calculate it
            if (isset($row['insurance_amount'])) {
                $invoice->calculateAmounts();
                $insuranceAmount = $invoice->getInsuranceAmount();
                $patientAmount = $invoice->getPatientAmount();
            } else {
                $patientAmount = $total;
                $insuranceAmount = 0;
            }
            
            // Update the invoice with the new amounts
            $updateStmt = $this->db->prepare('
                UPDATE invoices 
                SET total_amount = :total_amount,
                    patient_amount = :patient_amount,
                    insurance_amount = :insurance_amount,
                    updated_at = NOW()
                WHERE id = :id
            ');
            $updateStmt->bindParam(':total_amount', $total);
            $updateStmt->bindParam(':patient_amount', $patientAmount);
            $updateStmt->bindParam(':insurance_amount', $insuranceAmount);
            $updateStmt->bindParam(':id', $invoiceId, PDO::PARAM_INT);
            $updateStmt->execute();
        }
    }
    
    private function getInvoiceWithItems($invoiceId) {
        // Get the invoice
        $invoice = $this->getInvoiceById($invoiceId);
        
        if ($invoice) {
            // Get the invoice items
            $items = $this->getInvoiceItems($invoiceId);
            $invoice['items'] = $items;
        }
        
        return $invoice;
    }
    
    /**
     * Convert camelCase to snake_case for database field names
     */
    private function snakeCase($input) {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $input));
    }
}
?>