<?php
// Fix passwords in database - hash plain text passwords
require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<h2>Fixing Passwords in Database</h2>";
        echo "Database connection successful!<br><br>";
        
        // Get all users
        $stmt = $db->query("SELECT id, email, password, role, name FROM users");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "Found " . count($users) . " user(s) in database<br><br>";
        
        // Password mappings for default users
        $defaultPasswords = [
            'admin@example.com' => 'admin123',
            'coach@example.com' => 'coach123',
            'member@example.com' => 'member123'
        ];
        
        foreach ($users as $user) {
            $email = $user['email'];
            $currentPassword = $user['password'];
            $userId = $user['id'];
            $userName = $user['name'];
            
            echo "Processing user: {$userName} ({$email})<br>";
            
            // Check if password is already hashed (bcrypt hashes start with $2y$)
            $isHashed = (strlen($currentPassword) > 20 && (substr($currentPassword, 0, 4) === '$2y$' || substr($currentPassword, 0, 4) === '$2a$' || substr($currentPassword, 0, 4) === '$2b$'));
            
            if (!$isHashed) {
                // Password is plain text, need to hash it
                // Use default password if it's a known user, otherwise use the current value
                $plainPassword = isset($defaultPasswords[$email]) ? $defaultPasswords[$email] : $currentPassword;
                $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
                
                // Update the user
                $updateStmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
                $updateStmt->execute([$hashedPassword, $userId]);
                
                echo "✓ Updated password for {$email} (ID: {$userId}) - converted from plain text to hash<br><br>";
            } else {
                // Check if it's a default user and verify/update with known password
                if (isset($defaultPasswords[$email])) {
                    // Verify current hash works with default password
                    if (password_verify($defaultPasswords[$email], $currentPassword)) {
                        echo "✓ Password already correct for {$email}<br><br>";
                    } else {
                        // Hash doesn't match, update it
                        $hashedPassword = password_hash($defaultPasswords[$email], PASSWORD_DEFAULT);
                        $updateStmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
                        $updateStmt->execute([$hashedPassword, $userId]);
                        echo "✓ Updated password hash for {$email} (ID: {$userId})<br><br>";
                    }
                } else {
                    echo "✓ Password already hashed for {$email}<br><br>";
                }
            }
        }
        
        echo "<hr>";
        echo "<h3>✓ Password fix completed!</h3>";
        echo "<p>You can now log in with:</p>";
        echo "<ul>";
        echo "<li><strong>admin@example.com</strong> / <strong>admin123</strong></li>";
        echo "<li><strong>coach@example.com</strong> / <strong>coach123</strong></li>";
        echo "<li><strong>member@example.com</strong> / <strong>member123</strong></li>";
        echo "</ul>";
        echo "<p><a href='/login'>Go to Login Page</a></p>";
    }
} catch (Exception $e) {
    echo "<h3>Error:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
