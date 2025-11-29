<?php
// Test database connection
require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "Database connection successful!";
        
        // Test query
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM users");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "<br><br>Number of users in database: " . $result['count'];
    }
} catch (Exception $e) {
    echo "Database connection failed: " . $e->getMessage();
}
?>