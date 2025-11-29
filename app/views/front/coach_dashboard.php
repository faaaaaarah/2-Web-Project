<div class="page-header">
    <div class="container">
        <h1 class="page-title">
            <i class="fas fa-chalkboard-teacher me-3"></i>
            Tableau de bord Entraîneur
        </h1>
        <p class="page-subtitle">
            Bienvenue, <?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Entraîneur'; ?> ! Gérez vos activités sportives
        </p>
    </div>
</div>

<div class="container">
    <div class="row g-4">
        <!-- Manage Activities Card -->
        <div class="col-md-6">
            <div class="dashboard-card dashboard-card-primary" onclick="window.location.href='/coach/activities'">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h3 class="mb-2">
                            <i class="fas fa-futbol dashboard-card-icon"></i>
                        </h3>
                        <h4 class="mb-2">Gérer mes activités</h4>
                        <p class="mb-0" style="opacity: 0.9;">
                            Créez, modifiez et supprimez vos activités sportives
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
        
        <!-- View Registrations Card -->
        <div class="col-md-6">
            <div class="dashboard-card dashboard-card-success" onclick="window.location.href='/coach/registrations'">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h3 class="mb-2">
                            <i class="fas fa-users dashboard-card-icon"></i>
                        </h3>
                        <h4 class="mb-2">Suivre les inscriptions</h4>
                        <p class="mb-0" style="opacity: 0.9;">
                            Consultez les inscriptions à vos activités
                        </p>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="btn btn-light">
                        Voir les inscriptions <i class="fas fa-arrow-right ms-2"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
