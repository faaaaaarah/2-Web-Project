<?php
/**
 * Test script for recommendations
 */

require_once 'config/database.php';
require_once 'app/services/AIService.php';
require_once 'app/models/SportActivity.php';
require_once 'app/models/Registration.php';

echo "<h2>Test des Recommandations IA</h2>";
echo "<pre>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        echo "❌ Erreur de connexion à la base de données\n";
        exit;
    }
    
    echo "1. Connexion à la base de données... ✓\n\n";
    
    // Get activities
    $activity = new SportActivity($db);
    $stmt = $activity->getAllWithCoach();
    $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "2. Activités trouvées : " . count($activities) . "\n";
    foreach ($activities as $act) {
        echo "   - " . ($act['name'] ?? 'N/A') . "\n";
    }
    echo "\n";
    
    // Get registration counts
    $registration = new Registration($db);
    foreach ($activities as &$act) {
        $act['registered_count'] = $registration->getCountByActivity($act['id']);
    }
    
    // Filter available activities
    $availableActivities = array_filter($activities, function($act) {
        return ($act['registered_count'] ?? 0) < $act['capacity'];
    });
    
    echo "3. Activités disponibles : " . count($availableActivities) . "\n\n";
    
    if (empty($availableActivities)) {
        echo "⚠️ Aucune activité disponible pour les recommandations\n";
        exit;
    }
    
    // Test AI service
    echo "4. Test du service IA...\n";
    $aiService = new AIService();
    
    $preferences = "J'aime les sports d'endurance et les activités le matin";
    echo "   Préférences : $preferences\n";
    echo "   Envoi de la requête...\n";
    
    $recommendations = $aiService->recommendActivities($preferences, array_values($availableActivities));
    
    if ($recommendations) {
        echo "\n✅ Recommandations reçues :\n";
        echo str_repeat("-", 60) . "\n";
        echo $recommendations . "\n";
        echo str_repeat("-", 60) . "\n";
    } else {
        echo "\n❌ Aucune recommandation reçue\n";
        echo "   Vérifiez les logs PHP pour plus de détails\n";
    }
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "</pre>";
?>


