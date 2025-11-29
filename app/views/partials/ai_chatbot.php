<!-- AI Chatbot Widget -->
<div class="ai-chatbot-container" id="aiChatbotContainer" style="display: none;">
    <div class="ai-chatbot-header">
        <h5 class="mb-0">
            <i class="fas fa-robot me-2"></i>
            Assistant IA
        </h5>
        <button class="btn-close btn-close-white" onclick="toggleAIChatbot()"></button>
    </div>
    <div class="ai-chatbot-body" id="chatMessages">
        <div class="message bot-message">
            <div class="message-content">
                <i class="fas fa-robot me-2"></i>
                Bonjour ! Je suis votre assistant virtuel. Comment puis-je vous aider aujourd'hui ?
            </div>
        </div>
    </div>
    <div class="ai-chatbot-input">
        <input type="text" 
               id="chatInput" 
               class="form-control" 
               placeholder="Posez votre question..."
               onkeypress="if(event.key === 'Enter') sendAIMessage()">
        <button class="btn btn-primary" onclick="sendAIMessage()">
            <i class="fas fa-paper-plane"></i>
        </button>
    </div>
</div>

<!-- Chatbot Toggle Button -->
<button class="ai-chatbot-toggle btn btn-primary rounded-circle" onclick="toggleAIChatbot()" title="Ouvrir l'assistant IA">
    <i class="fas fa-comments"></i>
</button>

<style>
.ai-chatbot-container {
    position: fixed;
    bottom: 80px;
    right: 20px;
    width: 350px;
    max-height: 500px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    z-index: 1000;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.ai-chatbot-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.ai-chatbot-body {
    flex: 1;
    overflow-y: auto;
    padding: 1rem;
    max-height: 350px;
    background: #f8fafc;
}

.message {
    margin-bottom: 1rem;
    animation: fadeIn 0.3s ease;
}

.message-content {
    padding: 0.75rem 1rem;
    border-radius: 12px;
    max-width: 85%;
    word-wrap: break-word;
}

.user-message {
    display: flex;
    justify-content: flex-end;
}

.user-message .message-content {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.bot-message {
    display: flex;
    justify-content: flex-start;
}

.bot-message .message-content {
    background: white;
    border: 1px solid #e2e8f0;
    color: #1e293b;
}

.ai-chatbot-input {
    padding: 1rem;
    border-top: 1px solid #e2e8f0;
    display: flex;
    gap: 0.5rem;
    background: white;
}

.ai-chatbot-input input {
    flex: 1;
    border-radius: 20px;
}

.ai-chatbot-toggle {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 60px;
    height: 60px;
    z-index: 999;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    border: none;
}

.ai-chatbot-toggle:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
}

.ai-chatbot-toggle i {
    font-size: 1.5rem;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.typing-indicator {
    display: inline-flex;
    gap: 4px;
}

.typing-indicator span {
    width: 8px;
    height: 8px;
    background: #667eea;
    border-radius: 50%;
    animation: typing 1.4s infinite;
}

.typing-indicator span:nth-child(2) {
    animation-delay: 0.2s;
}

.typing-indicator span:nth-child(3) {
    animation-delay: 0.4s;
}

@keyframes typing {
    0%, 60%, 100% {
        transform: translateY(0);
    }
    30% {
        transform: translateY(-10px);
    }
}
</style>

<script>
function toggleAIChatbot() {
    const container = document.getElementById('aiChatbotContainer');
    if (container.style.display === 'none') {
        container.style.display = 'flex';
    } else {
        container.style.display = 'none';
    }
}

function sendAIMessage() {
    const input = document.getElementById('chatInput');
    const message = input.value.trim();
    
    if (!message) return;
    
    // Add user message
    addMessage(message, 'user');
    input.value = '';
    
    // Show typing indicator
    const typingId = addTypingIndicator();
    
    // Send to AI
    fetch('/ai/chat', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ message: message })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        removeTypingIndicator(typingId);
        
        // Always show a response - prioritize AI response, then error message, then default
        if (data.response && data.response.trim()) {
            addMessage(data.response, 'bot');
        } else if (data.error) {
            // Treat error message as a helpful response
            const errorMsg = typeof data.error === 'string' ? data.error : 'Une erreur est survenue.';
            addMessage(errorMsg, 'bot');
        } else {
            // Provide helpful default response
            const helpfulMsg = 'Je peux vous aider avec :<br>' +
                '• Les activités sportives disponibles<br>' +
                '• Les inscriptions aux activités<br>' +
                '• Votre planning personnel<br><br>' +
                'Posez-moi une question ou consultez le menu pour naviguer !';
            addMessage(helpfulMsg, 'bot');
        }
    })
    .catch(error => {
        removeTypingIndicator(typingId);
        console.error('AI Chat Error:', error);
        
        // Always provide a helpful message even on error
        const helpfulMsg = 'Je rencontre une difficulté technique pour le moment. ' +
            'Mais je peux quand même vous aider !<br><br>' +
            '• Consultez les <strong>activités</strong> dans le menu<br>' +
            '• Voyez vos <strong>inscriptions</strong> dans "Mes inscriptions"<br>' +
            '• Ou réessayez votre question dans un instant';
        addMessage(helpfulMsg, 'bot');
    });
}

function addMessage(text, type) {
    const messagesContainer = document.getElementById('chatMessages');
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${type}-message`;
    
    const contentDiv = document.createElement('div');
    contentDiv.className = 'message-content';
    
    if (type === 'bot') {
        // Clean HTML tags and format text
        let cleanText = text
            .replace(/<s>/g, '')
            .replace(/<\/s>/g, '')
            .replace(/\[OUT\]/g, '')
            .replace(/\[\/OUT\]/g, '')
            .replace(/\[INST\].*?\[\/INST\]/gis, '')
            .trim();
        // Convert line breaks and escape HTML
        cleanText = cleanText.replace(/\n/g, '<br>').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        cleanText = cleanText.replace(/&lt;br&gt;/g, '<br>');
        contentDiv.innerHTML = '<i class="fas fa-robot me-2"></i>' + cleanText;
    } else {
        contentDiv.textContent = text;
    }
    
    messageDiv.appendChild(contentDiv);
    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function addTypingIndicator() {
    const messagesContainer = document.getElementById('chatMessages');
    const messageDiv = document.createElement('div');
    messageDiv.className = 'message bot-message';
    messageDiv.id = 'typing-indicator';
    
    const contentDiv = document.createElement('div');
    contentDiv.className = 'message-content typing-indicator';
    contentDiv.innerHTML = '<span></span><span></span><span></span>';
    
    messageDiv.appendChild(contentDiv);
    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
    
    return 'typing-indicator';
}

function removeTypingIndicator(id) {
    const indicator = document.getElementById(id);
    if (indicator) {
        indicator.remove();
    }
}
</script>

