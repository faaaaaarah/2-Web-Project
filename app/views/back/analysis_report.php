<div class="page-header">
    <div class="container">
        <h1 class="page-title">
            <i class="fas fa-chart-line me-3"></i>
            Rapport d'Analyse
        </h1>
        <p class="page-subtitle">
            Analyse détaillée des inscriptions et des activités sportives
        </p>
    </div>
</div>

<div class="container">
    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stats-number"><?php echo $stats['totalUsers']; ?></div>
                        <div class="stats-label">
                            <i class="fas fa-users me-1"></i>
                            Utilisateurs Total
                        </div>
                    </div>
                    <div style="font-size: 2.5rem; color: #667eea; opacity: 0.3;">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card" style="border-left-color: #10b981;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stats-number" style="color: #10b981;"><?php echo $stats['totalActivities']; ?></div>
                        <div class="stats-label">
                            <i class="fas fa-futbol me-1"></i>
                            Activités Total
                        </div>
                    </div>
                    <div style="font-size: 2.5rem; color: #10b981; opacity: 0.3;">
                        <i class="fas fa-futbol"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card" style="border-left-color: #f59e0b;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stats-number" style="color: #f59e0b;"><?php echo $stats['totalRegistrations']; ?></div>
                        <div class="stats-label">
                            <i class="fas fa-list-check me-1"></i>
                            Inscriptions Total
                        </div>
                    </div>
                    <div style="font-size: 2.5rem; color: #f59e0b; opacity: 0.3;">
                        <i class="fas fa-list-check"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card" style="border-left-color: #ef4444;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stats-number" style="color: #ef4444;"><?php echo $stats['totalCoaches']; ?></div>
                        <div class="stats-label">
                            <i class="fas fa-chalkboard-teacher me-1"></i>
                            Entraîneurs
                        </div>
                    </div>
                    <div style="font-size: 2.5rem; color: #ef4444; opacity: 0.3;">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-4 mb-4">
        <!-- Monthly Trends Chart -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>
                        Tendances Mensuelles des Inscriptions
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlyTrendsChart" height="80"></canvas>
                </div>
            </div>
        </div>

        <!-- Role Distribution Chart -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>
                        Distribution des Rôles
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="roleDistributionChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Popular Activities Table -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-trophy me-2"></i>
                        Activités Populaires
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Activité</th>
                                    <th>Capacité</th>
                                    <th>Inscriptions</th>
                                    <th>Taux de Remplissage</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($analysis['popularActivities'])): ?>
                                    <?php foreach ($analysis['popularActivities'] as $activity): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($activity['name']); ?></strong></td>
                                            <td><?php echo $activity['capacity']; ?></td>
                                            <td><?php echo $activity['registrations']; ?></td>
                                            <td>
                                                <div class="progress" style="height: 25px;">
                                                    <div class="progress-bar <?php 
                                                        echo $activity['fill_rate'] >= 90 ? 'bg-danger' : 
                                                            ($activity['fill_rate'] >= 70 ? 'bg-warning' : 'bg-success'); 
                                                    ?>" 
                                                    role="progressbar" 
                                                    style="width: <?php echo $activity['fill_rate']; ?>%"
                                                    aria-valuenow="<?php echo $activity['fill_rate']; ?>" 
                                                    aria-valuemin="0" 
                                                    aria-valuemax="100">
                                                        <?php echo $activity['fill_rate']; ?>%
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($activity['fill_rate'] >= 100): ?>
                                                    <span class="badge badge-danger">Complet</span>
                                                <?php elseif ($activity['fill_rate'] >= 90): ?>
                                                    <span class="badge badge-danger">Presque Complet</span>
                                                <?php elseif ($activity['fill_rate'] >= 70): ?>
                                                    <span class="badge" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">Bonne Fréquentation</span>
                                                <?php else: ?>
                                                    <span class="badge badge-success">Disponible</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">Aucune activité trouvée</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Registrations -->
    <div class="row g-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i>
                        Inscriptions Récentes
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Utilisateur</th>
                                    <th>Activité</th>
                                    <th>Date d'Inscription</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($stats['recentRegistrations'])): ?>
                                    <?php foreach ($stats['recentRegistrations'] as $registration): ?>
                                        <tr>
                                            <td>
                                                <i class="fas fa-user me-2"></i>
                                                <?php echo htmlspecialchars($registration['user_name']); ?>
                                            </td>
                                            <td>
                                                <i class="fas fa-futbol me-2"></i>
                                                <?php echo htmlspecialchars($registration['activity_name']); ?>
                                            </td>
                                            <td>
                                                <i class="fas fa-calendar me-2"></i>
                                                <?php echo date('d/m/Y H:i', strtotime($registration['registration_date'])); ?>
                                            </td>
                                            <td>
                                                <span class="badge badge-success">Confirmée</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Aucune inscription récente</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly Trends Chart
    const monthlyData = <?php echo json_encode(array_reverse($analysis['monthlyTrends'])); ?>;
    const monthlyLabels = monthlyData.map(item => item.month);
    const monthlyCounts = monthlyData.map(item => parseInt(item.count));
    
    new Chart(document.getElementById('monthlyTrendsChart'), {
        type: 'line',
        data: {
            labels: monthlyLabels,
            datasets: [{
                label: 'Inscriptions',
                data: monthlyCounts,
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
    
    // Role Distribution Chart
    const roleData = <?php echo json_encode($analysis['roleDistribution']); ?>;
    const roleLabels = roleData.map(item => {
        const labels = {
            'admin': 'Administrateurs',
            'coach': 'Entraîneurs',
            'member': 'Membres'
        };
        return labels[item.role] || item.role;
    });
    const roleCounts = roleData.map(item => parseInt(item.count));
    
    new Chart(document.getElementById('roleDistributionChart'), {
        type: 'doughnut',
        data: {
            labels: roleLabels,
            datasets: [{
                data: roleCounts,
                backgroundColor: [
                    '#667eea',
                    '#10b981',
                    '#f59e0b'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>
