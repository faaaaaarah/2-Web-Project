<?php
/**
 * Test script for AI service
 * Run this to verify AI configuration and connection
 */

require_once 'config/ai.php';
require_once 'app/services/AIService.php';

echo "<h2>Test du Service IA</h2>";
echo "<pre>";

try {
    $aiService = new AIService();
    
    echo "1. Test de configuration...\n";
    echo "   API Key: " . substr(AIConfig::API_KEY, 0, 20) . "...\n";
    echo "   Model: " . AIConfig::MODEL . "\n";
    echo "   API URL: " . AIConfig::API_URL . "\n\n";
    
    echo "2. Test de connexion cURL...\n";
    $ch = curl_init(AIConfig::API_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $testResponse = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    if ($curlError) {
        echo "   ❌ Erreur cURL: $curlError\n\n";
    } else {
        echo "   ✓ Connexion OK (HTTP $httpCode)\n\n";
    }
    
    echo "3. Test de requête simple...\n";
    $response = $aiService->chatAssistant("Bonjour, peux-tu me dire bonjour en retour ?");
    
    if ($response) {
        echo "   ✓ Réponse reçue:\n";
        echo "   " . $response . "\n\n";
    } else {
        echo "   ❌ Aucune réponse reçue\n";
        echo "   Vérifiez les logs PHP pour plus de détails\n\n";
    }
    
    echo "4. Résumé:\n";
    if ($response) {
        echo "   ✅ Le service IA fonctionne correctement !\n";
    } else {
        echo "   ⚠️ Le service IA ne répond pas. Vérifiez:\n";
        echo "      - Votre clé API OpenRouter\n";
        echo "      - La disponibilité du modèle gratuit\n";
        echo "      - Votre connexion internet\n";
        echo "      - Les logs d'erreur PHP\n";
    }
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "</pre>";
?>


