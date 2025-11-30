<div class="page-header">
    <div class="container">
        <h1 class="page-title">
            <i class="fas fa-tachometer-alt me-3"></i>
            Tableau de bord Administrateur
        </h1>
        <p class="page-subtitle">
            Bienvenue, <?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Administrateur'; ?> ! Supervisez le système de gestion sportive
        </p>
    </div>
</div>

<div class="container">
    <div class="row g-4 mb-4">
        <!-- Manage Users Card -->
        <div class="col-md-4">
            <div class="dashboard-card dashboard-card-primary" onclick="window.location.href='/admin/users'">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h3 class="mb-2">
                            <i class="fas fa-users dashboard-card-icon"></i>
                        </h3>
                        <h4 class="mb-2">Gérer les utilisateurs</h4>
                        <p class="mb-0" style="opacity: 0.9;">
                            Gérez les adhérents et les entraîneurs
                        </p>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="btn btn-light">
                        Gérer les utilisateurs <i class="fas fa-arrow-right ms-2"></i>
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Manage Activities Card -->
        <div class="col-md-4">
            <div class="dashboard-card dashboard-card-success" onclick="window.location.href='/admin/activities'">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h3 class="mb-2">
                            <i class="fas fa-futbol dashboard-card-icon"></i>
                        </h3>
                        <h4 class="mb-2">Gérer les activités</h4>
                        <p class="mb-0" style="opacity: 0.9;">
                            Supervisez les activités et les plannings
                        </p>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="btn btn-light">
                        Gérer les activités <i class="fas fa-arrow-right ms-2"></i>
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Reports Card -->
        <div class="col-md-4">
            <div class="dashboard-card dashboard-card-info" onclick="window.location.href='/admin/reports'">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h3 class="mb-2">
                            <i class="fas fa-chart-bar dashboard-card-icon"></i>
                        </h3>
                        <h4 class="mb-2">Rapports et statistiques</h4>
                        <p class="mb-0" style="opacity: 0.9;">
                            Consultez les rapports d'inscription
                        </p>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="btn btn-light">
                        Voir les rapports <i class="fas fa-arrow-right ms-2"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats Section -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>
                        Vue d'ensemble
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-3">
                            <div class="stats-card">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="stats-number" id="totalUsers">-</div>
                                        <div class="stats-label">
                                            <i class="fas fa-users me-1"></i>
                                            Utilisateurs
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
                                        <div class="stats-number" style="color: #10b981;" id="totalActivities">-</div>
                                        <div class="stats-label">
                                            <i class="fas fa-futbol me-1"></i>
                                            Activités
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
                                        <div class="stats-number" style="color: #f59e0b;" id="totalRegistrations">-</div>
                                        <div class="stats-label">
                                            <i class="fas fa-list-check me-1"></i>
                                            Inscriptions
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
                                        <div class="stats-number" style="color: #ef4444;" id="totalCoaches">-</div>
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
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Fetch real statistics from the server
document.addEventListener('DOMContentLoaded', function() {
    fetch('/admin/api/statistics')
        .then(response => response.json())
        .then(data => {
            document.getElementById('totalUsers').textContent = data.totalUsers || '0';
            document.getElementById('totalActivities').textContent = data.totalActivities || '0';
            document.getElementById('totalRegistrations').textContent = data.totalRegistrations || '0';
            document.getElementById('totalCoaches').textContent = data.totalCoaches || '0';
        })
        .catch(error => {
            console.error('Error fetching statistics:', error);
            // Show zeros on error
            document.getElementById('totalUsers').textContent = '0';
            document.getElementById('totalActivities').textContent = '0';
            document.getElementById('totalRegistrations').textContent = '0';
            document.getElementById('totalCoaches').textContent = '0';
        });
});
</script>
