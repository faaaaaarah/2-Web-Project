<div class="page-header">
    <div class="container">
        <h1 class="page-title">
            <i class="fas fa-user me-3"></i>
            Tableau de bord Adhérent
        </h1>
        <p class="page-subtitle">
            Bienvenue, <?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Utilisateur'; ?> ! Gérez vos activités sportives
        </p>
    </div>
</div>

<div class="container">
    <div class="row g-4">
        <!-- Browse Activities Card -->
        <div class="col-md-4">
            <div class="dashboard-card dashboard-card-primary" onclick="window.location.href='/member/activities'">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h3 class="mb-2">
                            <i class="fas fa-calendar-alt dashboard-card-icon"></i>
                        </h3>
                        <h4 class="mb-2">Activités disponibles</h4>
                        <p class="mb-0" style="opacity: 0.9;">
                            Parcourez et inscrivez-vous aux activités sportives
                        </p>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="btn btn-light">
                        Voir les activités <i class="fas fa-arrow-right ms-2"></i>
                    </span>
                </div>
            </div>
        </div>
        
        <!-- My Registrations Card -->
        <div class="col-md-4">
            <div class="dashboard-card dashboard-card-success" onclick="window.location.href='/member/registrations'">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h3 class="mb-2">
                            <i class="fas fa-list-check dashboard-card-icon"></i>
                        </h3>
                        <h4 class="mb-2">Mes inscriptions</h4>
                        <p class="mb-0" style="opacity: 0.9;">
                            Consultez toutes vos inscriptions et votre planning
                        </p>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="btn btn-light">
                        Mes inscriptions <i class="fas fa-arrow-right ms-2"></i>
                    </span>
                </div>
            </div>
        </div>
        
        <!-- AI Recommendations Card -->
        <div class="col-md-4">
            <div class="dashboard-card dashboard-card-info" onclick="showAIRecommendations()">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h3 class="mb-2">
                            <i class="fas fa-robot dashboard-card-icon"></i>
                        </h3>
                        <h4 class="mb-2">Recommandations IA</h4>
                        <p class="mb-0" style="opacity: 0.9;">
                            Recevez des suggestions personnalisées d'activités
                        </p>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="btn btn-light">
                        Voir les suggestions <i class="fas fa-arrow-right ms-2"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- AI Recommendations Modal -->
<div class="modal fade" id="recommendationsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-robot me-2"></i>
                    Recommandations d'Activités par IA
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Décrivez vos préférences sportives :</label>
                    <textarea class="form-control" id="preferencesInput" rows="3" placeholder="Ex: J'aime les sports d'endurance, je préfère les activités le matin..."></textarea>
                </div>
                <button class="btn btn-primary w-100" onclick="getRecommendations()">
                    <i class="fas fa-magic me-2"></i>
                    Obtenir des recommandations
                </button>
                <div id="recommendationsResult" class="mt-4" style="display: none;"></div>
            </div>
        </div>
    </div>
</div>

<script>
function showAIRecommendations() {
    const modal = new bootstrap.Modal(document.getElementById('recommendationsModal'));
    modal.show();
}

function getRecommendations() {
    const preferences = document.getElementById('preferencesInput').value.trim() || 'Je cherche des activités sportives variées';
    const resultDiv = document.getElementById('recommendationsResult');
    const btn = event.target;
    
    resultDiv.style.display = 'block';
    resultDiv.innerHTML = '<div class="text-center"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Analyse en cours...</p></div>';
    btn.disabled = true;
    const originalBtnText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Analyse...';
    
    fetch('/ai/recommendations', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            preferences: preferences
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = originalBtnText;
        
        if (data.recommendations) {
            // Format the recommendations nicely
            let formattedText = data.recommendations
                .replace(/\n/g, '<br>')
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.*?)\*/g, '<em>$1</em>');
            
            resultDiv.innerHTML = `
                <div class="alert alert-success">
                    <h6><i class="fas fa-lightbulb me-2"></i>Recommandations personnalisées :</h6>
                    <div class="mt-3">${formattedText}</div>
                </div>
            `;
        } else if (data.error) {
            resultDiv.innerHTML = `
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    ${data.error}
                </div>
            `;
        } else {
            resultDiv.innerHTML = '<div class="alert alert-info">Aucune recommandation disponible pour le moment. Parcourez les activités disponibles dans le menu.</div>';
        }
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = originalBtnText;
        console.error('Recommendations Error:', error);
        resultDiv.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                Une erreur est survenue. Veuillez réessayer ou parcourir les activités disponibles dans le menu.
            </div>
        `;
    });
}
</script>
