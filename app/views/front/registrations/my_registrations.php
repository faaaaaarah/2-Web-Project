<div class="page-header">
    <div class="container">
        <h1 class="page-title">
            <i class="fas fa-list-check me-3"></i>
            Mes Inscriptions
        </h1>
        <p class="page-subtitle">Consultez votre planning et vos activités inscrites</p>
    </div>
</div>

<div class="container">
    <?php if (isset($registrations) && is_array($registrations) && count($registrations) > 0): ?>
        <div class="row g-4">
            <?php foreach ($registrations as $registration): ?>
                <?php 
                $scheduleDate = new DateTime($registration['schedule']);
                $now = new DateTime();
                $isPast = $scheduleDate < $now;
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 registration-card <?php echo $isPast ? 'past-activity' : ''; ?>">
                        <div class="card-header <?php echo $isPast ? 'bg-secondary' : 'bg-primary'; ?> text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-futbol me-2"></i>
                                <?php echo htmlspecialchars($registration['activity_name']); ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="registration-info mb-3">
                                <div class="info-item mb-2">
                                    <i class="fas fa-chalkboard-teacher text-primary me-2"></i>
                                    <small class="text-muted">Entraîneur</small>
                                    <div class="fw-bold"><?php echo htmlspecialchars($registration['coach_name']); ?></div>
                                </div>
                                <div class="info-item mb-2">
                                    <i class="fas fa-calendar-alt text-success me-2"></i>
                                    <small class="text-muted">Date et Heure</small>
                                    <div class="fw-bold">
                                        <?php echo $scheduleDate->format('d/m/Y à H:i'); ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-clock text-info me-2"></i>
                                    <small class="text-muted">Inscrit le</small>
                                    <div class="fw-bold">
                                        <?php 
                                        $regDate = new DateTime($registration['registration_date']);
                                        echo $regDate->format('d/m/Y');
                                        ?>
                                    </div>
                                </div>
                            </div>
                            
                            <?php if ($isPast): ?>
                                <div class="alert alert-secondary mb-0 py-2">
                                    <small><i class="fas fa-history me-1"></i> Activité passée</small>
                                </div>
                            <?php else: ?>
                                <div class="d-grid">
                                    <a href="/member/activities/cancel?activity_id=<?php echo $registration['activity_id']; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Êtes-vous sûr de vouloir annuler votre inscription ?')">
                                        <i class="fas fa-times-circle me-2"></i>
                                        Annuler
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Statistiques -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-bar me-2"></i>
                            Statistiques
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <div class="stat-item">
                                    <h3 class="text-primary mb-0"><?php echo count($registrations); ?></h3>
                                    <p class="text-muted mb-0">Total d'inscriptions</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-item">
                                    <h3 class="text-success mb-0">
                                        <?php 
                                        $upcoming = 0;
                                        foreach ($registrations as $reg) {
                                            $dt = new DateTime($reg['schedule']);
                                            if ($dt >= $now) $upcoming++;
                                        }
                                        echo $upcoming;
                                        ?>
                                    </h3>
                                    <p class="text-muted mb-0">À venir</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-item">
                                    <h3 class="text-secondary mb-0">
                                        <?php echo count($registrations) - $upcoming; ?>
                                    </h3>
                                    <p class="text-muted mb-0">Terminées</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h4>Aucune inscription</h4>
                <p class="text-muted mb-4">Vous n'êtes inscrit à aucune activité pour le moment.</p>
                <a href="/member/activities" class="btn btn-primary">
                    <i class="fas fa-search me-2"></i>
                    Parcourir les activités
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.registration-card {
    transition: all 0.3s ease;
    border: none;
    box-shadow: var(--shadow-md);
}

.registration-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-xl);
}

.past-activity {
    opacity: 0.8;
}

.registration-info {
    font-size: 0.9375rem;
}

.info-item {
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--border-color);
}

.info-item:last-child {
    border-bottom: none;
}

.stat-item {
    padding: 1rem;
}
</style>
