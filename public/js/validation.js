// ============================================
// Modern Form Validation Script
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alerts with animation
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert) {
                alert.style.transition = 'opacity 0.5s ease-out';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        }, 5000);
    });

    // Add loading states to all forms
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.disabled = true;
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Traitement...';
                
                // Re-enable after 10 seconds as fallback
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }, 10000);
            }
        });
    });

    // User form validation
    const userForm = document.querySelector('form[action*="/users/create/process"], form[action*="/users/update"]');
    if (userForm) {
        userForm.addEventListener('submit', function(e) {
            const name = document.getElementById('name')?.value.trim();
            const email = document.getElementById('email')?.value.trim();
            const password = document.getElementById('password')?.value;
            const role = document.getElementById('role')?.value;
            
            let isValid = true;
            let errors = [];
            
            if (!name || name === '') {
                errors.push('Le nom est requis');
                isValid = false;
                highlightField('name', true);
            } else {
                highlightField('name', false);
            }
            
            if (!email || email === '') {
                errors.push('L\'email est requis');
                isValid = false;
                highlightField('email', true);
            } else if (!isValidEmail(email)) {
                errors.push('Format d\'email invalide');
                isValid = false;
                highlightField('email', true);
            } else {
                highlightField('email', false);
            }
            
            // Password validation only for creation or when updating and password is provided
            if (password !== null && password !== undefined) {
                if ((userForm.action.includes('create') || password !== '') && (password === '' || password.length < 6)) {
                    errors.push('Le mot de passe doit contenir au moins 6 caractères');
                    isValid = false;
                    highlightField('password', true);
                } else {
                    highlightField('password', false);
                }
            }
            
            if (!role || role === '') {
                errors.push('Le rôle est requis');
                isValid = false;
                highlightField('role', true);
            } else {
                highlightField('role', false);
            }
            
            if (!isValid) {
                e.preventDefault();
                showErrors(errors);
            }
        });
    }
    
    // Activity form validation
    const activityForm = document.querySelector('form[action*="/activities/create/process"], form[action*="/activities/update"]');
    if (activityForm) {
        activityForm.addEventListener('submit', function(e) {
            const name = document.getElementById('name')?.value.trim();
            const description = document.getElementById('description')?.value.trim();
            const schedule = document.getElementById('schedule')?.value;
            const capacity = document.getElementById('capacity')?.value;
            
            let isValid = true;
            let errors = [];
            
            if (!name || name === '') {
                errors.push('Le nom de l\'activité est requis');
                isValid = false;
                highlightField('name', true);
            } else {
                highlightField('name', false);
            }
            
            if (!description || description === '') {
                errors.push('La description est requise');
                isValid = false;
                highlightField('description', true);
            } else {
                highlightField('description', false);
            }
            
            if (!schedule || schedule === '') {
                errors.push('Le planning est requis');
                isValid = false;
                highlightField('schedule', true);
            } else {
                highlightField('schedule', false);
            }
            
            if (!capacity || capacity === '' || parseInt(capacity) <= 0) {
                errors.push('La capacité doit être un nombre positif');
                isValid = false;
                highlightField('capacity', true);
            } else {
                highlightField('capacity', false);
            }
            
            if (!isValid) {
                e.preventDefault();
                showErrors(errors);
            }
        });
    }

    // Real-time validation feedback
    const inputs = document.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
    });
});

function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function highlightField(fieldId, hasError) {
    const field = document.getElementById(fieldId);
    if (!field) return;
    
    if (hasError) {
        field.classList.add('is-invalid');
        field.classList.remove('is-valid');
    } else {
        field.classList.add('is-valid');
        field.classList.remove('is-invalid');
    }
}

function validateField(field) {
    const value = field.value.trim();
    
    // Remove existing feedback
    const existingFeedback = field.parentElement.querySelector('.invalid-feedback, .valid-feedback');
    if (existingFeedback) {
        existingFeedback.remove();
    }
    
    // Email validation
    if (field.type === 'email' && value !== '') {
        if (!isValidEmail(value)) {
            highlightField(field.id, true);
            showFieldFeedback(field, 'Format d\'email invalide', false);
            return false;
        } else {
            highlightField(field.id, false);
            showFieldFeedback(field, 'Email valide', true);
            return true;
        }
    }
    
    // Required validation
    if (field.hasAttribute('required') && value === '') {
        highlightField(field.id, true);
        return false;
    }
    
    highlightField(field.id, false);
    return true;
}

function showFieldFeedback(field, message, isValid) {
    const feedback = document.createElement('div');
    feedback.className = isValid ? 'valid-feedback' : 'invalid-feedback';
    feedback.textContent = message;
    field.parentElement.appendChild(feedback);
}

function showErrors(errors) {
    // Remove existing error alerts
    const existingAlert = document.querySelector('.alert-danger[role="alert"]');
    if (existingAlert) {
        existingAlert.remove();
    }
    
    // Create error alert
    const errorDiv = document.createElement('div');
    errorDiv.className = 'alert alert-danger alert-dismissible fade show';
    errorDiv.setAttribute('role', 'alert');
    errorDiv.innerHTML = `
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Erreurs détectées :</strong>
        <ul class="mb-0 mt-2">
            ${errors.map(error => `<li>${error}</li>`).join('')}
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insert at the top of the container
    const container = document.querySelector('main, .container, .container-fluid');
    if (container) {
        container.insertBefore(errorDiv, container.firstChild);
    } else {
        document.body.insertBefore(errorDiv, document.body.firstChild);
    }
    
    // Scroll to top to see errors
    window.scrollTo({ top: 0, behavior: 'smooth' });
    
    // Shake animation
    errorDiv.style.animation = 'shake 0.5s ease-in-out';
}

// Add shake animation if not exists
if (!document.getElementById('shake-animation')) {
    const style = document.createElement('style');
    style.id = 'shake-animation';
    style.textContent = `
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
    `;
    document.head.appendChild(style);
}
