<?php
namespace App\Models\Cash;

class CashTransaction {
    private $id;
    private $transactionId;
    private $patientId;
    private $invoiceId;
    private $transactionType; // PAYMENT, REFUND, DEPOSIT, WITHDRAWAL
    private $amount;
    private $paymentMethod; // CASH, CARD, BANK_TRANSFER, INSURANCE, MOBILE_MONEY
    private $transactionDate;
    private $reference;
    private $notes;
    private $cashierId;
    private $createdAt;
    private $updatedAt;

    // Constructor
    public function __construct(array $data = []) {
        if (!empty($data)) {
            $this->hydrate($data);
        }
        
        if (empty($this->transactionId)) {
            $this->generateTransactionId();
        }
        
        if (empty($this->createdAt)) {
            $this->createdAt = date('Y-m-d H:i:s');
        }
        
        $this->updatedAt = date('Y-m-d H:i:s');
    }
    
    // Generate a unique transaction ID
    private function generateTransactionId() {
        $prefix = 'TXN-';
        $date = date('Ymd');
        $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 5));
        $this->transactionId = $prefix . $date . '-' . $random;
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
    
    public function getTransactionId() { return $this->transactionId; }
    public function setTransactionId($transactionId) { $this->transactionId = $transactionId; return $this; }
    
    public function getPatientId() { return $this->patientId; }
    public function setPatientId($patientId) { $this->patientId = $patientId; return $this; }
    
    public function getInvoiceId() { return $this->invoiceId; }
    public function setInvoiceId($invoiceId) { $this->invoiceId = $invoiceId; return $this; }
    
    public function getTransactionType() { return $this->transactionType; }
    public function setTransactionType($transactionType) { $this->transactionType = $transactionType; return $this; }
    
    public function getAmount() { return $this->amount; }
    public function setAmount($amount) { $this->amount = $amount; return $this; }
    
    public function getPaymentMethod() { return $this->paymentMethod; }
    public function setPaymentMethod($paymentMethod) { $this->paymentMethod = $paymentMethod; return $this; }
    
    public function getTransactionDate() { return $this->transactionDate; }
    public function setTransactionDate($transactionDate) { $this->transactionDate = $transactionDate; return $this; }
    
    public function getReference() { return $this->reference; }
    public function setReference($reference) { $this->reference = $reference; return $this; }
    
    public function getNotes() { return $this->notes; }
    public function setNotes($notes) { $this->notes = $notes; return $this; }
    
    public function getCashierId() { return $this->cashierId; }
    public function setCashierId($cashierId) { $this->cashierId = $cashierId; return $this; }
    
    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt($createdAt) { $this->createdAt = $createdAt; return $this; }
    
    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt($updatedAt) { $this->updatedAt = $updatedAt; return $this; }

    // Convert to array for API responses
    public function toArray() {
        return [
            'id' => $this->id,
            'transactionId' => $this->transactionId,
            'patientId' => $this->patientId,
            'invoiceId' => $this->invoiceId,
            'transactionType' => $this->transactionType,
            'amount' => $this->amount,
            'paymentMethod' => $this->paymentMethod,
            'transactionDate' => $this->transactionDate,
            'reference' => $this->reference,
            'notes' => $this->notes,
            'cashierId' => $this->cashierId,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>