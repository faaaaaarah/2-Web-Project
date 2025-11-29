<div class="page-header">
    <div class="container">
        <h1 class="page-title">
            <i class="fas fa-futbol me-3"></i>
            Activités Disponibles
        </h1>
        <p class="page-subtitle">Parcourez et inscrivez-vous aux activités sportives</p>
    </div>
</div>

<div class="container">
    <?php if (isset($activities) && is_array($activities) && count($activities) > 0): ?>
        <div class="row g-4">
            <?php foreach ($activities as $activity): ?>
                <?php 
                $registered = $activity['registered_count'] ?? 0;
                $capacity = $activity['capacity'];
                $isFull = $registered >= $capacity;
                $percentage = $capacity > 0 ? ($registered / $capacity) * 100 : 0;
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 activity-card">
                        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                            <h5 class="mb-0">
                                <i class="fas fa-futbol me-2"></i>
                                <?php echo htmlspecialchars($activity['name']); ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text text-muted">
                                <?php echo htmlspecialchars(substr($activity['description'], 0, 100)); ?>
                                <?php if (strlen($activity['description']) > 100) echo '...'; ?>
                            </p>
                            
                            <div class="activity-info mb-3">
                                <div class="info-item mb-2">
                                    <i class="fas fa-chalkboard-teacher text-primary me-2"></i>
                                    <strong>Entraîneur :</strong> <?php echo htmlspecialchars($activity['coach_name']); ?>
                                </div>
                                <div class="info-item mb-2">
                                    <i class="fas fa-calendar-alt text-success me-2"></i>
                                    <strong>Planning :</strong> <?php echo date('d/m/Y H:i', strtotime($activity['schedule'])); ?>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-users text-info me-2"></i>
                                    <strong>Capacité :</strong> 
                                    <span class="badge <?php echo $isFull ? 'bg-danger' : 'bg-success'; ?>">
                                        <?php echo $registered; ?>/<?php echo $capacity; ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar <?php echo $isFull ? 'bg-danger' : 'bg-success'; ?>" 
                                     role="progressbar" 
                                     style="width: <?php echo $percentage; ?>%">
                                </div>
                            </div>
                            
                            <div class="d-grid">
                                <a href="/member/activities/detail?activity_id=<?php echo $activity['id']; ?>" 
                                   class="btn btn-primary">
                                    <i class="fas fa-eye me-2"></i>
                                    Voir les détails
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-futbol fa-3x text-muted mb-3"></i>
                <h4>Aucune activité disponible</h4>
                <p class="text-muted">Il n'y a actuellement aucune activité sportive disponible.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.activity-card {
    transition: all 0.3s ease;
    border: none;
    box-shadow: var(--shadow-md);
}

.activity-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-xl);
}

.activity-info {
    font-size: 0.9375rem;
}

.info-item {
    display: flex;
    align-items: center;
}
</style>
