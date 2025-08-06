<?php
namespace App\Controllers;

use App\Models\Queue\QueueTicket;
use App\Models\Queue\ServicePoint;
use PDO;

class QueueController {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Queue Ticket Management
     */
    
    public function issueTicket($data) {
        // Validate required fields
        if (empty($data['patientId']) || empty($data['serviceType'])) {
            return [
                'success' => false,
                'message' => 'Patient ID and Service Type are required'
            ];
        }
        
        // Set default values if not provided
        if (empty($data['priority'])) {
            $data['priority'] = 'NORMAL';
        }
        
        $data['status'] = 'WAITING';
        $data['issueTime'] = date('Y-m-d H:i:s');
        
        // Generate ticket number
        $data['ticketNumber'] = $this->generateTicketNumber($data['serviceType']);
        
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
        
        $sql = "INSERT INTO queue_tickets ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            $ticket = new QueueTicket($data);
            
            return [
                'success' => true,
                'ticket' => $ticket->toArray()
            ];
        }
        
        return [
            'success' => false,
            'message' => 'Failed to issue ticket'
        ];
    }
    
    public function getWaitingTickets($serviceType, $limit = 10) {
        $stmt = $this->db->prepare('
            SELECT * FROM queue_tickets 
            WHERE service_type = :service_type AND status = :status 
            ORDER BY 
                CASE priority 
                    WHEN \'EMERGENCY\' THEN 1 
                    WHEN \'URGENT\' THEN 2 
                    ELSE 3 
                END, 
                issue_time ASC
            LIMIT :limit
        ');
        $stmt->bindParam(':service_type', $serviceType, PDO::PARAM_STR);
        $status = 'WAITING';
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $tickets = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $ticket = new QueueTicket($row);
            $tickets[] = $ticket->toArray();
        }
        
        return $tickets;
    }
    
    public function getNextTicket($serviceType) {
        $tickets = $this->getWaitingTickets($serviceType, 1);
        
        if (!empty($tickets)) {
            return $tickets[0];
        }
        
        return null;
    }
    
    public function callTicket($ticketId, $servicePointId) {
        // Begin transaction
        $this->db->beginTransaction();
        
        try {
            // Get the ticket
            $stmt = $this->db->prepare('SELECT * FROM queue_tickets WHERE id = :id');
            $stmt->bindParam(':id', $ticketId, PDO::PARAM_INT);
            $stmt->execute();
            
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                throw new \Exception('Ticket not found');
            }
            
            $ticket = new QueueTicket($row);
            
            // Update ticket status and start time
            $updateStmt = $this->db->prepare('
                UPDATE queue_tickets 
                SET status = :status, start_time = :start_time, updated_at = NOW()
                WHERE id = :id
            ');
            $status = 'SERVING';
            $startTime = date('Y-m-d H:i:s');
            $updateStmt->bindParam(':status', $status);
            $updateStmt->bindParam(':start_time', $startTime);
            $updateStmt->bindParam(':id', $ticketId, PDO::PARAM_INT);
            
            if (!$updateStmt->execute()) {
                throw new \Exception('Failed to update ticket status');
            }
            
            // Update service point current ticket
            $updatePointStmt = $this->db->prepare('
                UPDATE service_points 
                SET current_ticket = :ticket_number, updated_at = NOW()
                WHERE id = :id
            ');
            $updatePointStmt->bindParam(':ticket_number', $ticket->getTicketNumber());
            $updatePointStmt->bindParam(':id', $servicePointId, PDO::PARAM_INT);
            
            if (!$updatePointStmt->execute()) {
                throw new \Exception('Failed to update service point');
            }
            
            // Commit transaction
            $this->db->commit();
            
            // Return the updated ticket
            $ticket->setStatus('SERVING');
            $ticket->setStartTime($startTime);
            
            return [
                'success' => true,
                'ticket' => $ticket->toArray()
            ];
        } catch (\Exception $e) {
            // Rollback transaction on error
            $this->db->rollBack();
            
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    
    public function completeTicket($ticketId) {
        // Update ticket status and end time
        $stmt = $this->db->prepare('
            UPDATE queue_tickets 
            SET status = :status, end_time = :end_time, updated_at = NOW()
            WHERE id = :id
        ');
        $status = 'COMPLETED';
        $endTime = date('Y-m-d H:i:s');
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':end_time', $endTime);
        $stmt->bindParam(':id', $ticketId, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            // Get the updated ticket
            $getStmt = $this->db->prepare('SELECT * FROM queue_tickets WHERE id = :id');
            $getStmt->bindParam(':id', $ticketId, PDO::PARAM_INT);
            $getStmt->execute();
            
            $row = $getStmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $ticket = new QueueTicket($row);
                return [
                    'success' => true,
                    'ticket' => $ticket->toArray()
                ];
            }
        }
        
        return [
            'success' => false,
            'message' => 'Failed to complete ticket'
        ];
    }
    
    public function cancelTicket($ticketId) {
        // Update ticket status
        $stmt = $this->db->prepare('
            UPDATE queue_tickets 
            SET status = :status, updated_at = NOW()
            WHERE id = :id
        ');
        $status = 'CANCELLED';
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $ticketId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Service Point Management
     */
    
    public function getAllServicePoints() {
        $stmt = $this->db->query('SELECT * FROM service_points');
        $points = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $point = new ServicePoint($row);
            $points[] = $point->toArray();
        }
        
        return $points;
    }
    
    public function getServicePointsByType($serviceType) {
        $stmt = $this->db->prepare('SELECT * FROM service_points WHERE service_type = :service_type');
        $stmt->bindParam(':service_type', $serviceType);
        $stmt->execute();
        
        $points = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $point = new ServicePoint($row);
            $points[] = $point->toArray();
        }
        
        return $points;
    }
    
    public function createServicePoint($data) {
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
        
        $sql = "INSERT INTO service_points ($fieldStr) VALUES ($placeholderStr)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $field => $value) {
            if ($field !== 'id') {  // Skip ID field
                $stmt->bindValue(":" . $this->snakeCase($field), $value);
            }
        }
        
        if ($stmt->execute()) {
            $data['id'] = $this->db->lastInsertId();
            $point = new ServicePoint($data);
            return $point->toArray();
        }
        
        return null;
    }
    
    /**
     * Helper Methods
     */
    
    private function generateTicketNumber($serviceType) {
        // Get service type prefix
        $prefix = strtoupper(substr($serviceType, 0, 1));
        
        // Get current date
        $date = date('ymd');
        
        // Get current sequence number for this service type and date
        $stmt = $this->db->prepare('
            SELECT COUNT(*) as count 
            FROM queue_tickets 
            WHERE service_type = :service_type 
            AND DATE(issue_time) = CURRENT_DATE
        ');
        $stmt->bindParam(':service_type', $serviceType);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $sequence = $row['count'] + 1;
        
        // Format ticket number: [PREFIX][DATE][SEQUENCE]
        // Example: C200801001 (Consultation ticket, 2020-08-01, 1st ticket)
        return $prefix . $date . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }
    
    /**
     * Convert camelCase to snake_case for database field names
     */
    private function snakeCase($input) {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $input));
    }
}
?>