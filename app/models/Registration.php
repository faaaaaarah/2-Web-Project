<?php
require_once 'Model.php';

class Registration extends Model {
    public $id;
    public $activity_id;
    public $user_id;
    public $registration_date;
    
    public function __construct($db) {
        parent::__construct($db);
        $this->table = 'registrations';
    }
    
    // Create registration
    public function create() {
        $query = "INSERT INTO " . $this->table . " SET activity_id=:activity_id, user_id=:user_id, registration_date=:registration_date";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->activity_id = htmlspecialchars(strip_tags($this->activity_id));
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->registration_date = htmlspecialchars(strip_tags($this->registration_date));
        
        // Bind values
        $stmt->bindParam(":activity_id", $this->activity_id);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":registration_date", $this->registration_date);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    // Check if user is already registered for an activity
    public function isRegistered($activity_id, $user_id) {
        $query = "SELECT id FROM " . $this->table . " WHERE activity_id = ? AND user_id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $activity_id);
        $stmt->bindParam(2, $user_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get registrations by user
    public function getByUser($user_id) {
        $query = "SELECT r.id, r.registration_date, r.activity_id, a.name as activity_name, a.schedule, a.description, u.name as coach_name, u.id as coach_id
                  FROM " . $this->table . " r
                  JOIN activities a ON r.activity_id = a.id
                  JOIN users u ON a.coach_id = u.id
                  WHERE r.user_id = ?
                  ORDER BY a.schedule";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $user_id);
        $stmt->execute();
        return $stmt;
    }
    
    // Get registrations by activity
    public function getByActivity($activity_id) {
        $query = "SELECT r.id, r.registration_date, u.name as user_name, u.email
                  FROM " . $this->table . " r
                  JOIN users u ON r.user_id = u.id
                  WHERE r.activity_id = ?
                  ORDER BY r.registration_date";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $activity_id);
        $stmt->execute();
        return $stmt;
    }
    
    // Get registration count for an activity
    public function getCountByActivity($activity_id) {
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " WHERE activity_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $activity_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    }
    
    // Delete registration
    public function deleteRegistration($activity_id, $user_id) {
        $query = "DELETE FROM " . $this->table . " WHERE activity_id = ? AND user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $activity_id);
        $stmt->bindParam(2, $user_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>