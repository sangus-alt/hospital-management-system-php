<?php
namespace App\Models\Patient;

class Patient {
    private $id;
    private $uniqueId;
    private $firstName;
    private $lastName;
    private $gender;
    private $dateOfBirth;
    private $age;
    private $nationality;
    private $idType;
    private $idNumber;
    private $address;
    private $phone;
    private $email;
    private $emergencyContactPhone;
    private $photoPath;
    private $departmentId;

    // Constructor
    public function __construct(array $data = []) {
        if (!empty($data)) {
            $this->hydrate($data);
        }
        
        if (empty($this->uniqueId)) {
            $this->generateUniqueId();
        }
    }

    // Generate a unique ID for new patients
    private function generateUniqueId() {
        $this->uniqueId = uniqid('P', true);
    }

    // Calculate age based on date of birth
    public function getAge() {
        if (!empty($this->dateOfBirth)) {
            $dob = new \DateTime($this->dateOfBirth);
            $now = new \DateTime();
            return $dob->diff($now)->y;
        }
        return $this->age;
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
    
    public function getUniqueId() { return $this->uniqueId; }
    public function setUniqueId($uniqueId) { $this->uniqueId = $uniqueId; return $this; }
    
    public function getFirstName() { return $this->firstName; }
    public function setFirstName($firstName) { $this->firstName = $firstName; return $this; }
    
    public function getLastName() { return $this->lastName; }
    public function setLastName($lastName) { $this->lastName = $lastName; return $this; }
    
    public function getGender() { return $this->gender; }
    public function setGender($gender) { $this->gender = $gender; return $this; }
    
    public function getDateOfBirth() { return $this->dateOfBirth; }
    public function setDateOfBirth($dateOfBirth) { $this->dateOfBirth = $dateOfBirth; return $this; }
    
    public function setAge($age) { $this->age = $age; return $this; }
    
    public function getNationality() { return $this->nationality; }
    public function setNationality($nationality) { $this->nationality = $nationality; return $this; }
    
    public function getIdType() { return $this->idType; }
    public function setIdType($idType) { $this->idType = $idType; return $this; }
    
    public function getIdNumber() { return $this->idNumber; }
    public function setIdNumber($idNumber) { $this->idNumber = $idNumber; return $this; }
    
    public function getAddress() { return $this->address; }
    public function setAddress($address) { $this->address = $address; return $this; }
    
    public function getPhone() { return $this->phone; }
    public function setPhone($phone) { $this->phone = $phone; return $this; }
    
    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; return $this; }
    
    public function getEmergencyContactPhone() { return $this->emergencyContactPhone; }
    public function setEmergencyContactPhone($emergencyContactPhone) { $this->emergencyContactPhone = $emergencyContactPhone; return $this; }
    
    public function getPhotoPath() { return $this->photoPath; }
    public function setPhotoPath($photoPath) { $this->photoPath = $photoPath; return $this; }
    
    public function getDepartmentId() { return $this->departmentId; }
    public function setDepartmentId($departmentId) { $this->departmentId = $departmentId; return $this; }

    // Convert to array for API responses
    public function toArray() {
        return [
            'id' => $this->id,
            'uniqueId' => $this->uniqueId,
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'gender' => $this->gender,
            'dateOfBirth' => $this->dateOfBirth,
            'age' => $this->getAge(),
            'nationality' => $this->nationality,
            'idType' => $this->idType,
            'idNumber' => $this->idNumber,
            'address' => $this->address,
            'phone' => $this->phone,
            'email' => $this->email,
            'emergencyContactPhone' => $this->emergencyContactPhone,
            'photoPath' => $this->photoPath,
            'departmentId' => $this->departmentId,
        ];
    }
}
?>