<?php
namespace App\Models\Facturation;

class InvoiceItem {
    private $id;
    private $invoiceId;
    private $itemType; // e.g., 'CONSULTATION', 'LAB_TEST', 'MEDICATION', 'PROCEDURE', etc.
    private $itemId;
    private $description;
    private $quantity;
    private $unitPrice;
    private $totalPrice;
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
    
    // Calculate the total price
    public function calculateTotalPrice() {
        $this->totalPrice = $this->quantity * $this->unitPrice;
        return $this;
    }

    // Getters and Setters
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; return $this; }
    
    public function getInvoiceId() { return $this->invoiceId; }
    public function setInvoiceId($invoiceId) { $this->invoiceId = $invoiceId; return $this; }
    
    public function getItemType() { return $this->itemType; }
    public function setItemType($itemType) { $this->itemType = $itemType; return $this; }
    
    public function getItemId() { return $this->itemId; }
    public function setItemId($itemId) { $this->itemId = $itemId; return $this; }
    
    public function getDescription() { return $this->description; }
    public function setDescription($description) { $this->description = $description; return $this; }
    
    public function getQuantity() { return $this->quantity; }
    public function setQuantity($quantity) { 
        $this->quantity = $quantity; 
        $this->calculateTotalPrice();
        return $this; 
    }
    
    public function getUnitPrice() { return $this->unitPrice; }
    public function setUnitPrice($unitPrice) { 
        $this->unitPrice = $unitPrice; 
        $this->calculateTotalPrice();
        return $this; 
    }
    
    public function getTotalPrice() { return $this->totalPrice; }
    public function setTotalPrice($totalPrice) { $this->totalPrice = $totalPrice; return $this; }
    
    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt($createdAt) { $this->createdAt = $createdAt; return $this; }
    
    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt($updatedAt) { $this->updatedAt = $updatedAt; return $this; }

    // Convert to array for API responses
    public function toArray() {
        return [
            'id' => $this->id,
            'invoiceId' => $this->invoiceId,
            'itemType' => $this->itemType,
            'itemId' => $this->itemId,
            'description' => $this->description,
            'quantity' => $this->quantity,
            'unitPrice' => $this->unitPrice,
            'totalPrice' => $this->totalPrice,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
?>