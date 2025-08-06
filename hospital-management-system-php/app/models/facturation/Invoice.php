<?php
namespace App\Models\Facturation;

class Invoice {
    private $id;
    private $invoiceNumber;
    private $patientId;
    private $totalAmount;
    private $discount;
    private $tax;
    private $insuranceAmount;
    private $patientAmount;
    private $paymentStatus;
    private $invoiceDate;
    private $dueDate;
    private $notes;
    private $createdBy;
    private $createdAt;
    private $updatedAt;

    // Constructor
    public function __construct(array $data = []) {
        if (!empty($data)) {
            $this->hydrate($data);
        }
        
        if (empty($this->invoiceNumber)) {
            $this->generateInvoiceNumber();
        }
        
        if (empty($this->createdAt)) {
            $this->createdAt = date('Y-m-d H:i:s');
        }
        
        $this->updatedAt = date('Y-m-d H:i:s');
    }
    
    // Generate a unique invoice number
    private function generateInvoiceNumber() {
        $prefix = 'INV-';
        $date = date('Ymd');
        $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 5));
        $this->invoiceNumber = $prefix . $date . '-' . $random;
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

    // Calculate amounts
    public function calculateAmounts() {
        // Calculate total after discount
        $discountedAmount = $this->totalAmount - ($this->totalAmount * ($this->discount / 100));
        
        // Add tax if applicable
        $totalWithTax = $discountedAmount + ($discountedAmount * ($this->tax / 100));
        
        // Calculate insurance and patient amounts
        if (isset($this->insuranceAmount)) {
            $this->patientAmount = $totalWithTax - $this->insuranceAmount;
        } else {
            $this->patientAmount = $totalWithTax;
            $this->insuranceAmount = 0;
        }
        
        return $this;
    }

    // Getters and Setters
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; return $this; }
    
    public function getInvoiceNumber() { return $this->invoiceNumber; }
    public function setInvoiceNumber($invoiceNumber) { $this->invoiceNumber = $invoiceNumber; return $this; }
    
    public function getPatientId() { return $this->patientId; }
    public function setPatientId($patientId) { $this->patientId = $patientId; return $this; }
    
    public function getTotalAmount() { return $this->totalAmount; }
    public function setTotalAmount($totalAmount) { $this->totalAmount = $totalAmount; return $this; }
    
    public function getDiscount() { return $this->discount; }
    public function setDiscount($discount) { $this->discount = $discount; return $this; }
    
    public function getTax() { return $this->tax; }
    public function setTax($tax) { $this->tax = $tax; return $this; }
    
    public function getInsuranceAmount() { return $this->insuranceAmount; }
    public function setInsuranceAmount($insuranceAmount) { $this->insuranceAmount = $insuranceAmount; return $this; }
    
    public function getPatientAmount() { return $this->patientAmount; }
    public function setPatientAmount($patientAmount) { $this->patientAmount = $patientAmount; return $this; }
    
    public function getPaymentStatus() { return $this->paymentStatus; }
    public function setPaymentStatus($paymentStatus) { $this->paymentStatus = $paymentStatus; return $this; }
    
    public function getInvoiceDate() { return $this->invoiceDate; }
    public function setInvoiceDate($invoiceDate) { $this->invoiceDate = $invoiceDate; return $this; }
    
    public function getDueDate() { return $this->dueDate; }
    public function setDueDate($dueDate) { $this->dueDate = $dueDate; return $this; }
    
    public function getNotes() { return $this->notes; }
    public function setNotes($notes) { $this->notes = $notes; return $this; }
    
    public function getCreatedBy() { return $this->createdBy; }
    public function setCreatedBy($createdBy) { $this->createdBy = $createdBy; return $this; }
    
    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt($createdAt) { $this->createdAt = $createdAt; return $this; }
    
    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt($updatedAt) { $this->updatedAt = $updatedAt; return $this; }

    // Convert to array for API responses
    public function toArray() {
        return [
            'id' => $this->id,
            'invoiceNumber' => $this->invoiceNumber,
            'patientId' => $this->patientId,
            'totalAmount' => $this->totalAmount,
            'discount' => $this->discount,
            'tax' => $this->tax,
            'insuranceAmount' => $this->insuranceAmount,
            'patientAmount' => $this->patientAmount,
            'paymentStatus' => $this->paymentStatus,
            'invoiceDate' => $this->invoiceDate,
            'dueDate' => $this->dueDate,
            'notes' => $this->notes,
            'createdBy' => $this->createdBy,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>