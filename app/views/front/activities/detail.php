<div class="page-header">
    <div class="container">
        <h1 class="page-title">
            <i class="fas fa-info-circle me-3"></i>
            Détails de l'Activité
        </h1>
        <p class="page-subtitle">Informations complètes sur l'activité sportive</p>
    </div>
</div>

<div class="container">
    <?php if (isset($activity)): ?>
        <?php 
        $registered = $registered_count ?? 0;
        $capacity = $activity['capacity'];
        $isFull = $registered >= $capacity;
        $percentage = $capacity > 0 ? ($registered / $capacity) * 100 : 0;
        $isRegistered = $is_registered ?? false;
        ?>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <h3 class="mb-0">
                            <i class="fas fa-futbol me-2"></i>
                            <?php echo htmlspecialchars($activity['name']); ?>
                        </h3>
                    </div>
                    <div class="card-body">
                        <h5 class="mb-3">
                            <i class="fas fa-align-left text-primary me-2"></i>
                            Description
                        </h5>
                        <p class="text-muted mb-4">
                            <?php echo nl2br(htmlspecialchars($activity['description'])); ?>
                        </p>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="info-box">
                                    <i class="fas fa-chalkboard-teacher fa-2x text-primary mb-2"></i>
                                    <h6 class="text-muted mb-1">Entraîneur</h6>
                                    <p class="mb-0 fw-bold"><?php echo htmlspecialchars($activity['coach_name']); ?></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box">
                                    <i class="fas fa-calendar-alt fa-2x text-success mb-2"></i>
                                    <h6 class="text-muted mb-1">Date et Heure</h6>
                                    <p class="mb-0 fw-bold">
                                        <?php 
                                        $schedule = new DateTime($activity['schedule']);
                                        echo $schedule->format('d/m/Y à H:i');
                                        ?>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box">
                                    <i class="fas fa-users fa-2x text-info mb-2"></i>
                                    <h6 class="text-muted mb-1">Places disponibles</h6>
                                    <p class="mb-0 fw-bold">
                                        <span class="badge <?php echo $isFull ? 'bg-danger' : 'bg-success'; ?> fs-6">
                                            <?php echo ($capacity - $registered); ?> / <?php echo $capacity; ?>
                                        </span>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box">
                                    <i class="fas fa-percentage fa-2x text-warning mb-2"></i>
                                    <h6 class="text-muted mb-1">Taux d'occupation</h6>
                                    <p class="mb-0 fw-bold"><?php echo round($percentage); ?>%</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <h6 class="mb-2">Places occupées</h6>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar <?php echo $isFull ? 'bg-danger' : ($percentage > 80 ? 'bg-warning' : 'bg-success'); ?>" 
                                     role="progressbar" 
                                     style="width: <?php echo $percentage; ?>%"
                                     aria-valuenow="<?php echo $percentage; ?>" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    <?php echo $registered; ?>/<?php echo $capacity; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-tasks me-2"></i>
                            Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($isRegistered): ?>
                            <div class="alert alert-info mb-3">
                                <i class="fas fa-check-circle me-2"></i>
                                Vous êtes inscrit à cette activité
                            </div>
                            <a href="/member/activities/cancel?activity_id=<?php echo $activity['id']; ?>" 
                               class="btn btn-danger w-100 mb-2"
                               onclick="return confirm('Êtes-vous sûr de vouloir annuler votre inscription ?')">
                                <i class="fas fa-times-circle me-2"></i>
                                Annuler l'inscription
                            </a>
                        <?php elseif ($isFull): ?>
                            <div class="alert alert-warning mb-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Cette activité est complète
                            </div>
                            <button class="btn btn-secondary w-100" disabled>
                                <i class="fas fa-lock me-2"></i>
                                Activité complète
                            </button>
                        <?php else: ?>
                            <a href="/member/activities/register?activity_id=<?php echo $activity['id']; ?>" 
                               class="btn btn-success w-100 mb-2">
                                <i class="fas fa-check-circle me-2"></i>
                                S'inscrire à cette activité
                            </a>
                        <?php endif; ?>
                        
                        <a href="/member/activities" class="btn btn-outline-primary w-100">
                            <i class="fas fa-arrow-left me-2"></i>
                            Retour à la liste
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i>
            Activité non trouvée
        </div>
    <?php endif; ?>
</div>

<style>
.info-box {
    text-align: center;
    padding: 1.5rem;
    background: var(--bg-color);
    border-radius: 12px;
    transition: all 0.3s ease;
}

.info-box:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-md);
}

.card {
    border: none;
    box-shadow: var(--shadow-md);
}
</style>
