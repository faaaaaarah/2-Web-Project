<?php
class Controller {
    protected $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    // Redirect to a specific URL
    protected function redirect($url) {
        header("Location: " . $url);
        exit();
    }
    
    // Render a view with data
    protected function render($view, $data = []) {
        // Extract data to variables
        extract($data);
        
        // Determine template based on view path
        $template = 'front/template';
        if (strpos($view, 'back/') === 0) {
            $template = 'back/template';
        }
        
        // Store content in a variable for template to use
        ob_start();
        @include "app/views/" . $view . ".php";
        $content = ob_get_clean();
        
        // Include template which will output the content
        $templatePath = "app/views/" . $template . ".php";
        if (file_exists($templatePath)) {
            include $templatePath;
        } else {
            // Fallback to direct output if template doesn't exist
            echo $content;
        }
    }
    
    // Check if user is logged in
    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    // Check user role
    protected function checkRole($role) {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== $role) {
            $this->redirect('/login');
            return false;
        }
        return true;
    }
    
    // Get current user ID
    protected function getCurrentUserId() {
        return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    }
    
    // Get current user role
    protected function getCurrentUserRole() {
        return isset($_SESSION['user_role']) ? $_SESSION['user_role'] : null;
    }
    
    // Sanitize input
    protected function sanitizeInput($input) {
        return htmlspecialchars(strip_tags(trim($input)));
    }
}
?>