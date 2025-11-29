<div class="page-header">
    <div class="container">
        <h1 class="page-title">
            <i class="fas fa-plus-circle me-3"></i>
            Créer une Activité
        </h1>
        <p class="page-subtitle">Ajoutez une nouvelle activité sportive</p>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-futbol me-2"></i>
                        Informations de l'activité
                    </h5>
                </div>
                <div class="card-body">
                    <form action="/admin/activities/create/process" method="POST" id="activityForm">
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-tag me-2"></i>Nom de l'activité
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="name" 
                                   name="name" 
                                   placeholder="Ex: Yoga Matin"
                                   required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left me-2"></i>Description
                                <button type="button" 
                                        class="btn btn-sm btn-outline-primary ms-2" 
                                        onclick="generateDescription()"
                                        id="generateBtn">
                                    <i class="fas fa-magic me-1"></i>
                                    Générer avec IA
                                </button>
                            </label>
                            <textarea class="form-control" 
                                      id="description" 
                                      name="description" 
                                      rows="5" 
                                      placeholder="Décrivez votre activité..."
                                      required></textarea>
                            <small class="text-muted">L'IA peut vous aider à créer une description attractive</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="coach_id" class="form-label">
                                <i class="fas fa-chalkboard-teacher me-2"></i>Entraîneur
                            </label>
                            <select class="form-select" id="coach_id" name="coach_id" required>
                                <option value="">Sélectionner un entraîneur</option>
                                <?php if (isset($coaches) && is_array($coaches)): ?>
                                    <?php foreach ($coaches as $coach): ?>
                                        <option value="<?php echo $coach['id']; ?>">
                                            <?php echo htmlspecialchars($coach['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="schedule" class="form-label">
                                <i class="fas fa-calendar-alt me-2"></i>Date et Heure
                            </label>
                            <input type="datetime-local" 
                                   class="form-control" 
                                   id="schedule" 
                                   name="schedule" 
                                   required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="capacity" class="form-label">
                                <i class="fas fa-users me-2"></i>Capacité
                            </label>
                            <input type="number" 
                                   class="form-control" 
                                   id="capacity" 
                                   name="capacity" 
                                   min="1" 
                                   placeholder="Nombre maximum de participants"
                                   required>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/admin/activities" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check me-2"></i>Créer l'activité
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function generateDescription() {
    const activityName = document.getElementById('name').value.trim();
    const generateBtn = document.getElementById('generateBtn');
    const descriptionField = document.getElementById('description');
    
    if (!activityName) {
        alert('Veuillez d\'abord saisir le nom de l\'activité');
        document.getElementById('name').focus();
        return;
    }
    
    // Disable button and show loading
    generateBtn.disabled = true;
    const originalHtml = generateBtn.innerHTML;
    generateBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Génération...';
    
    fetch('/ai/generate-description', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            activity_name: activityName
        })
    })
    .then(response => response.json())
    .then(data => {
        generateBtn.disabled = false;
        generateBtn.innerHTML = originalHtml;
        
        if (data.description) {
            descriptionField.value = data.description;
            descriptionField.focus();
            
            // Show success message
            const alert = document.createElement('div');
            alert.className = 'alert alert-success alert-dismissible fade show mt-3';
            alert.innerHTML = '<i class="fas fa-check-circle me-2"></i>Description générée avec succès ! Vous pouvez la modifier si nécessaire. <button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            descriptionField.parentElement.appendChild(alert);
        } else {
            alert('Impossible de générer la description. Veuillez réessayer.');
        }
    })
    .catch(error => {
        generateBtn.disabled = false;
        generateBtn.innerHTML = originalHtml;
        alert('Une erreur est survenue. Veuillez réessayer.');
    });
}
</script>
