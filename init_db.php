<?php
// Initialize database with sample data
require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "Database connection successful!<br><br>";
        
        // Check if tables exist
        $tables = ['users', 'activities', 'registrations'];
        $existingTables = [];
        
        foreach ($tables as $table) {
            $stmt = $db->prepare("SHOW TABLES LIKE ?");
            $stmt->execute([$table]);
            if ($stmt->rowCount() > 0) {
                $existingTables[] = $table;
            }
        }
        
        if (count($existingTables) == count($tables)) {
            echo "All tables already exist. Ensuring sample users are set up...<br>";
            echo "Existing tables: " . implode(', ', $existingTables) . "<br><br>";
            
            // Even if tables exist, ensure users are set up with correct passwords
            $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE password = VALUES(password), name = VALUES(name), role = VALUES(role)");
            $stmt->execute(['Admin User', 'admin@example.com', $adminPassword, 'admin']);
            
            $coachPassword = password_hash('coach123', PASSWORD_DEFAULT);
            $stmt->execute(['Coach User', 'coach@example.com', $coachPassword, 'coach']);
            
            $memberPassword = password_hash('member123', PASSWORD_DEFAULT);
            $stmt->execute(['Member User', 'member@example.com', $memberPassword, 'member']);
            
            echo "Sample users verified/updated with correct passwords.<br><br>";
        } else {
            echo "Creating tables and inserting sample data...<br><br>";
            
            // Create users table
            $sql = "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                role ENUM('admin', 'coach', 'member') NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            
            $db->exec($sql);
            echo "Created users table<br>";
            
            // Create activities table
            $sql = "CREATE TABLE IF NOT EXISTS activities (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                description TEXT NOT NULL,
                coach_id INT NOT NULL,
                schedule DATETIME NOT NULL,
                capacity INT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (coach_id) REFERENCES users(id) ON DELETE CASCADE
            )";
            
            $db->exec($sql);
            echo "Created activities table<br>";
            
            // Create registrations table
            $sql = "CREATE TABLE IF NOT EXISTS registrations (
                id INT AUTO_INCREMENT PRIMARY KEY,
                activity_id INT NOT NULL,
                user_id INT NOT NULL,
                registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                UNIQUE KEY unique_registration (activity_id, user_id)
            )";
            
            $db->exec($sql);
            echo "Created registrations table<br><br>";
            
            // Insert or update sample admin user (password is 'admin123')
            $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE password = VALUES(password), name = VALUES(name), role = VALUES(role)");
            $stmt->execute([
                'Admin User', 
                'admin@example.com', 
                $adminPassword, 
                'admin'
            ]);
            echo "Inserted/updated admin user<br>";
            
            // Insert or update sample coach user (password is 'coach123')
            $coachPassword = password_hash('coach123', PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE password = VALUES(password), name = VALUES(name), role = VALUES(role)");
            $stmt->execute([
                'Coach User', 
                'coach@example.com', 
                $coachPassword, 
                'coach'
            ]);
            echo "Inserted/updated coach user<br>";
            
            // Insert or update sample member user (password is 'member123')
            $memberPassword = password_hash('member123', PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE password = VALUES(password), name = VALUES(name), role = VALUES(role)");
            $stmt->execute([
                'Member User', 
                'member@example.com', 
                $memberPassword, 
                'member'
            ]);
            echo "Inserted/updated member user<br><br>";
            
            echo "Database initialization completed successfully!";
        }
    }
} catch (Exception $e) {
    echo "Database initialization failed: " . $e->getMessage();
}
?>