<?php
require_once 'Model.php';

class SportActivity extends Model {
    public $id;
    public $name;
    public $description;
    public $coach_id;
    public $schedule;
    public $capacity;
    public $created_at;
    
    public function __construct($db) {
        parent::__construct($db);
        $this->table = 'activities';
    }
    
    // Create activity
    public function create() {
        $query = "INSERT INTO " . $this->table . " SET name=:name, description=:description, coach_id=:coach_id, schedule=:schedule, capacity=:capacity";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->coach_id = htmlspecialchars(strip_tags($this->coach_id));
        $this->schedule = htmlspecialchars(strip_tags($this->schedule));
        $this->capacity = htmlspecialchars(strip_tags($this->capacity));
        
        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":coach_id", $this->coach_id);
        $stmt->bindParam(":schedule", $this->schedule);
        $stmt->bindParam(":capacity", $this->capacity);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    // Update activity
    public function update() {
        $query = "UPDATE " . $this->table . " SET name=:name, description=:description, coach_id=:coach_id, schedule=:schedule, capacity=:capacity WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->coach_id = htmlspecialchars(strip_tags($this->coach_id));
        $this->schedule = htmlspecialchars(strip_tags($this->schedule));
        $this->capacity = htmlspecialchars(strip_tags($this->capacity));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":coach_id", $this->coach_id);
        $stmt->bindParam(":schedule", $this->schedule);
        $stmt->bindParam(":capacity", $this->capacity);
        $stmt->bindParam(":id", $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    // Get all activities with coach information
    public function getAllWithCoach() {
        $query = "SELECT a.id, a.name, a.description, a.schedule, a.capacity, u.name as coach_name 
                  FROM " . $this->table . " a 
                  JOIN users u ON a.coach_id = u.id 
                  ORDER BY a.schedule";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    
    // Get activity by ID with coach information
    public function getByIdWithCoach($id) {
        $query = "SELECT a.id, a.name, a.description, a.schedule, a.capacity, u.name as coach_name, u.id as coach_id
                  FROM " . $this->table . " a 
                  JOIN users u ON a.coach_id = u.id 
                  WHERE a.id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get activities by coach
    public function getByCoach($coach_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE coach_id = ? ORDER BY schedule";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $coach_id);
        $stmt->execute();
        return $stmt;
    }
}
?>