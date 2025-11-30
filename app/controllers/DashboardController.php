<?php

class DashboardController {
    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    /**
     * Display admin dashboard with statistics
     */
    public function adminDashboard() {
        // Check if user is admin
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: /login");
            exit();
        }
        
        // Fetch statistics
        $stats = $this->getStatistics();
        
        // Render dashboard with stats
        ob_start();
        include 'app/views/back/dashboard.php';
        $content = ob_get_clean();
        
        include 'app/views/back/template.php';
    }
    
    /**
     * Get all statistics for dashboard
     */
    public function getStatistics() {
        $stats = [];
        
        // Total users
        $query = "SELECT COUNT(*) as total FROM users";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['totalUsers'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Total activities
        $query = "SELECT COUNT(*) as total FROM activities";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['totalActivities'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Total registrations
        $query = "SELECT COUNT(*) as total FROM registrations";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['totalRegistrations'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Total coaches
        $query = "SELECT COUNT(*) as total FROM users WHERE role = 'coach'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['totalCoaches'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Total members
        $query = "SELECT COUNT(*) as total FROM users WHERE role = 'member'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['totalMembers'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Recent activities (last 5)
        $query = "SELECT * FROM activities ORDER BY id DESC LIMIT 5";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['recentActivities'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Recent registrations (last 5)
        $query = "SELECT r.*, u.name as user_name, sa.name as activity_name 
                  FROM registrations r 
                  JOIN users u ON r.user_id = u.id 
                  JOIN activities sa ON r.activity_id = sa.id 
                  ORDER BY r.registration_date DESC 
                  LIMIT 5";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['recentRegistrations'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Activity statistics (registrations per activity)
        $query = "SELECT sa.name, COUNT(r.id) as registration_count 
                  FROM activities sa 
                  LEFT JOIN registrations r ON sa.id = r.activity_id 
                  GROUP BY sa.id, sa.name 
                  ORDER BY registration_count DESC 
                  LIMIT 10";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['activityStats'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return $stats;
    }
    
    /**
     * API endpoint to get statistics as JSON
     */
    public function getStatisticsAPI() {
        header('Content-Type: application/json');
        echo json_encode($this->getStatistics());
    }
    
    /**
     * Generate and display analysis report
     */
    public function analysisReport() {
        // Check if user is admin
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: /login");
            exit();
        }
        
        // Fetch comprehensive statistics
        $stats = $this->getStatistics();
        
        // Additional analysis data
        $analysis = [];
        
        // Monthly registration trends
        $query = "SELECT 
                    DATE_FORMAT(registration_date, '%Y-%m') as month,
                    COUNT(*) as count
                  FROM registrations
                  GROUP BY month
                  ORDER BY month DESC
                  LIMIT 12";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $analysis['monthlyTrends'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Most popular activities
        $query = "SELECT 
                    sa.name,
                    sa.capacity,
                    COUNT(r.id) as registrations,
                    ROUND((COUNT(r.id) / sa.capacity) * 100, 2) as fill_rate
                  FROM activities sa
                  LEFT JOIN registrations r ON sa.id = r.activity_id
                  GROUP BY sa.id, sa.name, sa.capacity
                  ORDER BY registrations DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $analysis['popularActivities'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // User role distribution
        $query = "SELECT role, COUNT(*) as count FROM users GROUP BY role";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $analysis['roleDistribution'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Render analysis report view
        ob_start();
        include 'app/views/back/analysis_report.php';
        $content = ob_get_clean();
        
        include 'app/views/back/template.php';
    }
}
