<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Sportive - Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="/public/css/login.css" rel="stylesheet">
</head>
<body>
    <!-- Animated Background Blobs -->
    <div class="background-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>
    
    <!-- Main Login Container -->
    <div class="login-wrapper">
        <!-- Left Side Branding -->
        <div class="brand-section">
            <div class="brand-content">
                <div class="brand-logo">
                    <i class="fas fa-dumbbell"></i>
                    <i class="fas fa-futbol"></i>
                </div>
                <h1 class="brand-title">Gestion<br>Sportive</h1>
                <p class="brand-subtitle">Gérez vos activités sportives<br>en toute simplicité</p>
            </div>
        </div>
        
        <!-- Right Side Login Card -->
        <div class="login-container">
            <div class="login-card">
                <!-- Card Header -->
                <div class="login-header">
                    <div class="header-icon">
                        <i class="fas fa-dumbbell"></i>
                        <i class="fas fa-futbol"></i>
                    </div>
                    <h2 class="header-title">Connexion</h2>
                </div>
                
                <!-- Card Body -->
                <div class="login-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="/login/process" method="POST" id="loginForm" class="login-form">
                        <!-- Email Input -->
                        <div class="input-group-custom">
                            <label for="email" class="input-label">
                                <i class="fas fa-envelope"></i>
                                Email
                            </label>
                            <div class="input-wrapper">
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    class="input-field"
                                    placeholder="votre@email.com"
                                    required
                                    autocomplete="email">
                                <span class="input-icon">
                                    <i class="fas fa-envelope"></i>
                                </span>
                            </div>
                        </div>
                        
                        <!-- Password Input -->
                        <div class="input-group-custom">
                            <label for="password" class="input-label">
                                <i class="fas fa-lock"></i>
                                Mot de passe
                            </label>
                            <div class="input-wrapper">
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    class="input-field"
                                    placeholder="••••••••"
                                    required
                                    autocomplete="current-password">
                                <span class="input-icon">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <button type="button" class="password-toggle" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="btn-submit">
                            <span class="btn-text">Se connecter</span>
                            <span class="btn-icon">
                                <i class="fas fa-arrow-right"></i>
                            </span>
                            <span class="btn-loader" style="display: none;">
                                <i class="fas fa-spinner fa-spin"></i>
                            </span>
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="login-footer">
                <p class="footer-text">
                    <i class="fas fa-dumbbell me-2"></i>
                    <strong>Gestion Sportive</strong> © <?php echo date('Y'); ?>
                </p>
                <p class="footer-subtext">Système de gestion des activités sportives</p>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password toggle
        document.getElementById('togglePassword')?.addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
        
        // Form submission loading state
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = this.querySelector('.btn-submit');
            const btnText = btn.querySelector('.btn-text');
            const btnIcon = btn.querySelector('.btn-icon');
            const btnLoader = btn.querySelector('.btn-loader');
            
            btnText.style.display = 'none';
            btnIcon.style.display = 'none';
            btnLoader.style.display = 'inline-block';
            btn.disabled = true;
        });
    </script>
</body>
</html>
