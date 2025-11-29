<?php
// Load AI config with multiple path options
$configPath1 = __DIR__ . '/../../config/ai.php';
$configPath2 = dirname(__DIR__, 2) . '/config/ai.php';

if (file_exists($configPath1)) {
    require_once $configPath1;
} elseif (file_exists($configPath2)) {
    require_once $configPath2;
} else {
    throw new Exception('AI config file not found');
}

class AIService {
    private $apiKey;
    private $apiUrl;
    private $model;
    private $fallbackModels;
    
    public function __construct() {
        $this->apiKey = AIConfig::API_KEY;
        $this->apiUrl = AIConfig::API_URL;
        $this->model = AIConfig::MODEL;
        
        // Fallback models if primary doesn't work (ordered by reliability)
        $this->fallbackModels = [
            'mistralai/mistral-7b-instruct:free',
            'qwen/qwen-2-7b-instruct:free',
            'huggingface/meta-llama/Llama-3.2-3B-Instruct:free',
            'google/gemini-flash-1.5-8b:free'
        ];
    }
    
    /**
     * Make API call to OpenRouter with fallback models
     */
    private function makeRequest($messages, $maxTokens = null) {
        $modelsToTry = array_unique([$this->model, ...$this->fallbackModels]);
        
        foreach ($modelsToTry as $model) {
            $result = $this->tryModel($model, $messages, $maxTokens);
            if ($result !== null) {
                return $result;
            }
        }
        
        return null;
    }
    
    /**
     * Try a specific model
     */
    private function tryModel($model, $messages, $maxTokens = null) {
        $data = [
            'model' => $model,
            'messages' => $messages,
            'max_tokens' => $maxTokens ?? AIConfig::MAX_TOKENS,
            'temperature' => AIConfig::TEMPERATURE,
        ];
        
        $ch = curl_init($this->apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiKey,
                'HTTP-Referer: http://localhost:8000',
                'X-Title: Gestion Sportive'
            ],
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false, // For development only
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        // Log errors for debugging
        if ($curlError) {
            error_log("AI cURL Error ($model): " . $curlError);
            return null;
        }
        
        if ($httpCode !== 200) {
            $errorData = json_decode($response, true);
            $errorMsg = isset($errorData['error']['message']) 
                ? $errorData['error']['message'] 
                : "HTTP $httpCode";
            error_log("AI API Error ($model): $errorMsg");
            return null;
        }
        
        if (empty($response)) {
            return null;
        }
        
        $result = json_decode($response, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("AI JSON Decode Error ($model): " . json_last_error_msg());
            return null;
        }
        
        if (isset($result['choices'][0]['message']['content'])) {
            $content = trim($result['choices'][0]['message']['content']);
            
            // Clean up response - remove common formatting artifacts from LLM models
            $content = preg_replace('/<s>|<\/s>/i', '', $content);
            $content = preg_replace('/\[OUT\]|\[\/OUT\]/i', '', $content);
            $content = preg_replace('/\[INST\].*?\[\/INST\]/is', '', $content);
            $content = preg_replace('/^Bonjour.*?\/Bonjour/ims', '', $content); // Remove duplicate greetings
            $content = preg_replace('/^\s*[<\[].*?[>\]].*?$/m', '', $content); // Remove lines starting with tags
            $content = trim($content);
            
            // Remove empty lines
            $content = preg_replace('/\n\s*\n/', "\n", $content);
            $content = trim($content);
            
            if (!empty($content)) {
                return $content;
            }
        }
        
        return null;
    }
    
    /**
     * Assistant chatbot - answers questions about the sports management system
     */
    public function chatAssistant($question, $context = []) {
        $systemPrompt = "Tu es un assistant virtuel pour un système de gestion d'activités sportives. 
Tu aides les utilisateurs (adhérents, entraîneurs, administrateurs) avec leurs questions concernant :
- Les activités sportives disponibles
- Les horaires et plannings
- Les inscriptions aux activités
- Le système de gestion

Réponds de manière concise, amicale et professionnelle en français. Si tu ne connais pas la réponse exacte, guide l'utilisateur vers les bonnes sections du site.";

        $userContext = "";
        if (!empty($context)) {
            $userContext = "\n\nContexte actuel : " . json_encode($context, JSON_UNESCAPED_UNICODE);
        }
        
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $question . $userContext]
        ];
        
        return $this->makeRequest($messages);
    }
    
    /**
     * Generate activity description based on activity name and type
     */
    public function generateActivityDescription($activityName, $additionalInfo = '') {
        $systemPrompt = "Tu es un expert en activités sportives. Tu crées des descriptions attractives et informatives pour des activités sportives.
La description doit être :
- Accrocheuse et motivante
- Informative sur ce qui sera fait
- D'environ 100-150 mots
- En français, ton professionnel mais accessible";

        $userPrompt = "Crée une description attractive pour une activité sportive nommée : \"$activityName\"";
        
        if (!empty($additionalInfo)) {
            $userPrompt .= "\nInformations supplémentaires : $additionalInfo";
        }
        
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userPrompt]
        ];
        
        return $this->makeRequest($messages, 300);
    }
    
    /**
     * Recommend activities based on user preferences and available activities
     */
    public function recommendActivities($userPreferences, $availableActivities) {
        $systemPrompt = "Tu es un conseiller sportif intelligent. Tu recommandes des activités sportives aux adhérents en fonction de leurs préférences et des activités disponibles.
Analyse les préférences et les activités disponibles, puis recommande 2-3 activités qui correspondent le mieux.
Rédige une réponse courte et personnalisée en français (maximum 200 mots).";

        // Limit to first 10 activities to avoid token limits
        $activitiesToProcess = array_slice($availableActivities, 0, 10);
        
        // Build a concise activities list
        $activitiesList = "";
        $activityCount = 1;
        foreach ($activitiesToProcess as $activity) {
            // Truncate description to 100 chars max
            $description = isset($activity['description']) 
                ? substr($activity['description'], 0, 100) 
                : 'Activité sportive';
            if (strlen($activity['description'] ?? '') > 100) {
                $description .= '...';
            }
            
            // Format schedule nicely
            $schedule = 'Date à définir';
            if (isset($activity['schedule']) && !empty($activity['schedule'])) {
                $scheduleTimestamp = strtotime($activity['schedule']);
                if ($scheduleTimestamp !== false) {
                    $schedule = date('d/m/Y H:i', $scheduleTimestamp);
                }
            }
            
            $activitiesList .= "$activityCount. " . ($activity['name'] ?? 'Activité') . 
                             " - " . $description . 
                             " - " . $schedule . 
                             " (Entraîneur: " . ($activity['coach_name'] ?? 'N/A') . ")\n";
            $activityCount++;
        }
        
        // Build concise user prompt
        $userPrompt = "Préférences : $userPreferences\n\n";
        $userPrompt .= "Activités disponibles ($activityCount-1) :\n$activitiesList\n\n";
        $userPrompt .= "Recommandes 2-3 activités qui correspondent le mieux aux préférences et explique brièvement pourquoi.";
        
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userPrompt]
        ];
        
        return $this->makeRequest($messages, 500);
    }
    
    /**
     * Suggest optimal schedule times based on existing activities
     */
    public function suggestSchedule($activityName, $existingSchedules = []) {
        $systemPrompt = "Tu es un expert en planification d'activités sportives. Tu suggères les meilleurs horaires pour une nouvelle activité en évitant les conflits avec les activités existantes.
Suggère 2-3 créneaux horaires optimaux (jour de la semaine et heure) pour maximiser la participation.";

        $schedulesList = !empty($existingSchedules) 
            ? "Activités existantes :\n" . implode("\n", $existingSchedules)
            : "Aucune activité existante pour le moment.";
        
        $userPrompt = "Nouvelle activité : $activityName\n\n$schedulesList\n\nSuggère les meilleurs horaires.";
        
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userPrompt]
        ];
        
        return $this->makeRequest($messages, 200);
    }
    
    /**
     * Check if AI service is available
     */
    public function isAvailable() {
        $testResponse = $this->chatAssistant("Test");
        return $testResponse !== null;
    }
}

