<?php
require_once 'Controller.php';

// Load AI Service
$aiServicePath = __DIR__ . '/../services/AIService.php';
if (file_exists($aiServicePath)) {
    require_once $aiServicePath;
} else {
    // Fallback path
    require_once 'app/services/AIService.php';
}

require_once 'app/models/SportActivity.php';
require_once 'app/models/Registration.php';

class AIController extends Controller {
    private $aiService;
    
    public function __construct($db) {
        parent::__construct($db);
        $this->aiService = new AIService();
    }
    
    /**
     * Chat assistant endpoint (AJAX)
     */
    public function chat() {
        header('Content-Type: application/json');
        
        if (!$this->isLoggedIn()) {
            echo json_encode(['error' => 'Not authenticated']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            $question = $input['message'] ?? '';
            
            if (empty($question)) {
                echo json_encode(['error' => 'Question is required']);
                return;
            }
            
            // Get user context
            $context = [
                'role' => $this->getCurrentUserRole(),
                'user_id' => $this->getCurrentUserId()
            ];
            
            try {
                $response = $this->aiService->chatAssistant($question, $context);
                
                if ($response && !empty(trim($response))) {
                    echo json_encode(['response' => $response]);
                } else {
                    // Try to provide a helpful default response based on keywords
                    $questionLower = strtolower($question);
                    $defaultResponse = $this->getDefaultResponse($questionLower);
                    
                    if ($defaultResponse) {
                        echo json_encode(['response' => $defaultResponse]);
                    } else {
                        // Generic fallback message
                        echo json_encode([
                            'response' => 'Je suis désolé, je n\'ai pas pu obtenir de réponse de l\'IA pour le moment. Voici comment je peux vous aider :<br><br>• Parcourez les <strong>activités disponibles</strong> dans la section "Activités"<br>• Consultez votre <strong>planning</strong> dans "Mes inscriptions"<br>• Pour toute question, contactez l\'administration'
                        ]);
                    }
                }
            } catch (Exception $e) {
                error_log("AI Controller Error: " . $e->getMessage());
                
                // Try default response even on error
                $questionLower = strtolower($question);
                $defaultResponse = $this->getDefaultResponse($questionLower);
                
                if ($defaultResponse) {
                    echo json_encode(['response' => $defaultResponse]);
                } else {
                    echo json_encode([
                        'response' => 'Une erreur technique est survenue. Veuillez réessayer plus tard ou contactez le support.'
                    ]);
                }
            }
        } else {
            echo json_encode(['error' => 'Invalid request method']);
        }
    }
    
    /**
     * Generate activity description
     */
    public function generateDescription() {
        header('Content-Type: application/json');
        
        if (!$this->isLoggedIn()) {
            echo json_encode(['error' => 'Not authenticated']);
            return;
        }
        
        $role = $this->getCurrentUserRole();
        if ($role !== 'admin' && $role !== 'coach') {
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            $activityName = $input['activity_name'] ?? '';
            $additionalInfo = $input['additional_info'] ?? '';
            
            if (empty($activityName)) {
                echo json_encode(['error' => 'Activity name is required']);
                return;
            }
            
            $description = $this->aiService->generateActivityDescription($activityName, $additionalInfo);
            
            if ($description) {
                echo json_encode(['description' => $description]);
            } else {
                echo json_encode(['error' => 'Unable to generate description. Please try again.']);
            }
        } else {
            echo json_encode(['error' => 'Invalid request method']);
        }
    }
    
    /**
     * Get activity recommendations
     */
    public function getRecommendations() {
        header('Content-Type: application/json');
        
        if (!$this->isLoggedIn() || $this->getCurrentUserRole() !== 'member') {
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            $preferences = $input['preferences'] ?? 'Je cherche des activités sportives variées';
            
            // Get available activities
            $activity = new SportActivity($this->db);
            $stmt = $activity->getAllWithCoach();
            $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get registration counts
            $registration = new Registration($this->db);
            foreach ($activities as &$act) {
                $act['registered_count'] = $registration->getCountByActivity($act['id']);
            }
            
            // Filter out full activities
            $availableActivities = array_filter($activities, function($act) {
                return ($act['registered_count'] ?? 0) < $act['capacity'];
            });
            
            if (empty($availableActivities)) {
                echo json_encode([
                    'error' => 'Aucune activité disponible pour le moment. Toutes les activités sont complètes.'
                ]);
                return;
            }
            
            try {
                $recommendations = $this->aiService->recommendActivities($preferences, array_values($availableActivities));
                
                if ($recommendations && !empty(trim($recommendations))) {
                    echo json_encode(['recommendations' => $recommendations]);
                } else {
                    // Provide manual recommendations based on available activities
                    $manualRecommendations = $this->getManualRecommendations($preferences, array_values($availableActivities));
                    echo json_encode(['recommendations' => $manualRecommendations]);
                }
            } catch (Exception $e) {
                error_log("Recommendations Error: " . $e->getMessage());
                // Provide manual recommendations as fallback
                $manualRecommendations = $this->getManualRecommendations($preferences, array_values($availableActivities));
                echo json_encode(['recommendations' => $manualRecommendations]);
            }
        } else {
            echo json_encode(['error' => 'Invalid request method']);
        }
    }
    
    /**
     * Get default response for common questions when AI is unavailable
     */
    private function getDefaultResponse($question) {
        $question = strtolower($question);
        
        if (strpos($question, 'activit') !== false || strpos($question, 'sport') !== false) {
            return 'Pour voir les activités disponibles, cliquez sur <strong>"Activités"</strong> dans le menu. Vous pouvez ensuite vous inscrire aux activités qui vous intéressent.';
        }
        
        if (strpos($question, 'inscription') !== false || strpos($question, 'inscri') !== false) {
            return 'Pour vous inscrire à une activité :<br>1. Allez dans <strong>"Activités"</strong><br>2. Cliquez sur <strong>"Voir les détails"</strong> d\'une activité<br>3. Cliquez sur <strong>"S\'inscrire"</strong> si des places sont disponibles';
        }
        
        if (strpos($question, 'planning') !== false || strpos($question, 'horaire') !== false || strpos($question, 'heure') !== false) {
            return 'Pour consulter votre planning, allez dans <strong>"Mes inscriptions"</strong> dans le menu. Vous y verrez toutes vos activités avec leurs dates et horaires.';
        }
        
        if (strpos($question, 'bonjour') !== false || strpos($question, 'salut') !== false || strpos($question, 'hello') !== false) {
            return 'Bonjour ! 👋 Je suis votre assistant virtuel pour le système de gestion sportive. Je peux vous aider avec les activités, les inscriptions, les plannings et plus encore. Posez-moi votre question !';
        }
        
        if (strpos($question, 'aide') !== false || strpos($question, 'help') !== false) {
            return 'Je peux vous aider avec :<br>• Les activités sportives disponibles<br>• Les inscriptions aux activités<br>• Votre planning personnel<br>• Les horaires des séances<br><br>Posez-moi une question spécifique !';
        }
        
        return null;
    }
    
    /**
     * Get manual recommendations when AI is unavailable
     */
    private function getManualRecommendations($preferences, $availableActivities) {
        $preferencesLower = strtolower($preferences);
        $recommendations = [];
        
        // Simple keyword matching
        $keywords = [
            'endurance' => ['course', 'running', 'cardio', 'vélo'],
            'force' => ['musculation', 'fitness', 'poids'],
            'souplesse' => ['yoga', 'stretching', 'pilates'],
            'collectif' => ['football', 'basket', 'volley'],
            'individuel' => ['tennis', 'natation', 'badminton']
        ];
        
        // Score activities based on preferences
        $scoredActivities = [];
        foreach ($availableActivities as $activity) {
            $score = 0;
            $activityNameLower = strtolower($activity['name'] ?? '');
            $activityDescLower = strtolower($activity['description'] ?? '');
            
            foreach ($keywords as $pref => $terms) {
                if (strpos($preferencesLower, $pref) !== false) {
                    foreach ($terms as $term) {
                        if (strpos($activityNameLower, $term) !== false || 
                            strpos($activityDescLower, $term) !== false) {
                            $score += 2;
                        }
                    }
                }
            }
            
            // Boost score for activities with available spots
            $availableSpots = ($activity['capacity'] ?? 0) - ($activity['registered_count'] ?? 0);
            if ($availableSpots > 0) {
                $score += 1;
            }
            
            $scoredActivities[] = [
                'activity' => $activity,
                'score' => $score
            ];
        }
        
        // Sort by score and get top 3
        usort($scoredActivities, function($a, $b) {
            return $b['score'] - $a['score'];
        });
        
        $topActivities = array_slice($scoredActivities, 0, 3);
        
        if (empty($topActivities)) {
            $topActivities = array_slice($scoredActivities, 0, min(3, count($scoredActivities)));
        }
        
        // Build recommendation text
        $text = "Basé sur vos préférences, voici mes recommandations :\n\n";
        
        foreach ($topActivities as $index => $item) {
            $act = $item['activity'];
            $schedule = 'Date à définir';
            if (isset($act['schedule']) && !empty($act['schedule'])) {
                $scheduleTimestamp = strtotime($act['schedule']);
                if ($scheduleTimestamp !== false) {
                    $schedule = date('d/m/Y à H:i', $scheduleTimestamp);
                }
            }
            
            $text .= ($index + 1) . ". **" . ($act['name'] ?? 'Activité') . "**\n";
            $text .= "   - Entraîneur : " . ($act['coach_name'] ?? 'N/A') . "\n";
            $text .= "   - Date : " . $schedule . "\n";
            $text .= "   - Places disponibles : " . 
                    (($act['capacity'] ?? 0) - ($act['registered_count'] ?? 0)) . "\n\n";
        }
        
        $text .= "Ces activités correspondent le mieux à vos préférences. N'hésitez pas à consulter les détails pour en savoir plus !";
        
        return $text;
    }
}

