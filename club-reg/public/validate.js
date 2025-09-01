// Form validation for registration
document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('registerForm');
    
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
            }
        });

        // Real-time validation
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');

        if (nameInput) {
            nameInput.addEventListener('blur', validateName);
            nameInput.addEventListener('input', clearNameError);
        }

        if (emailInput) {
            emailInput.addEventListener('blur', validateEmail);
            emailInput.addEventListener('input', clearEmailError);
        }

        if (passwordInput) {
            passwordInput.addEventListener('blur', validatePassword);
            passwordInput.addEventListener('input', clearPasswordError);
        }

        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener('blur', validateConfirmPassword);
            confirmPasswordInput.addEventListener('input', clearConfirmPasswordError);
        }
    }
});

function validateForm() {
    let isValid = true;
    
    isValid = validateName() && isValid;
    isValid = validateEmail() && isValid;
    isValid = validatePassword() && isValid;
    isValid = validateConfirmPassword() && isValid;
    
    return isValid;
}

function validateName() {
    const name = document.getElementById('name').value.trim();
    const nameError = document.getElementById('nameError');
    
    if (name === '') {
        showError(nameError, 'Name is required');
        return false;
    }
    
    if (name.length < 2) {
        showError(nameError, 'Name must be at least 2 characters long');
        return false;
    }
    
    if (!/^[a-zA-Z\s]+$/.test(name)) {
        showError(nameError, 'Name can only contain letters and spaces');
        return false;
    }
    
    clearError(nameError);
    return true;
}

function validateEmail() {
    const email = document.getElementById('email').value.trim();
    const emailError = document.getElementById('emailError');
    
    if (email === '') {
        showError(emailError, 'Email is required');
        return false;
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        showError(emailError, 'Please enter a valid email address');
        return false;
    }
    
    clearError(emailError);
    return true;
}

function validatePassword() {
    const password = document.getElementById('password').value;
    const passwordError = document.getElementById('passwordError');
    
    if (password === '') {
        showError(passwordError, 'Password is required');
        return false;
    }
    
    if (password.length < 6) {
        showError(passwordError, 'Password must be at least 6 characters long');
        return false;
    }
    
    if (!/(?=.*[a-z])/.test(password)) {
        showError(passwordError, 'Password must contain at least one lowercase letter');
        return false;
    }
    
    if (!/(?=.*[A-Z])/.test(password)) {
        showError(passwordError, 'Password must contain at least one uppercase letter');
        return false;
    }
    
    if (!/(?=.*\d)/.test(password)) {
        showError(passwordError, 'Password must contain at least one number');
        return false;
    }
    
    clearError(passwordError);
    return true;
}

function validateConfirmPassword() {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const confirmPasswordError = document.getElementById('confirmPasswordError');
    
    if (confirmPassword === '') {
        showError(confirmPasswordError, 'Please confirm your password');
        return false;
    }
    
    if (password !== confirmPassword) {
        showError(confirmPasswordError, 'Passwords do not match');
        return false;
    }
    
    clearError(confirmPasswordError);
    return true;
}

function showError(errorElement, message) {
    if (errorElement) {
        errorElement.textContent = message;
        errorElement.style.display = 'block';
    }
}

function clearError(errorElement) {
    if (errorElement) {
        errorElement.textContent = '';
        errorElement.style.display = 'none';
    }
}

function clearNameError() {
    clearError(document.getElementById('nameError'));
}

function clearEmailError() {
    clearError(document.getElementById('emailError'));
}

function clearPasswordError() {
    clearError(document.getElementById('passwordError'));
}

function clearConfirmPasswordError() {
    clearError(document.getElementById('confirmPasswordError'));
}

// Password strength indicator
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const strength = getPasswordStrength(password);
            updatePasswordStrengthIndicator(strength);
        });
    }
});

function getPasswordStrength(password) {
    let strength = 0;
    
    if (password.length >= 6) strength++;
    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^A-Za-z0-9]/.test(password)) strength++;
    
    if (strength <= 2) return 'weak';
    if (strength <= 4) return 'medium';
    return 'strong';
}

function updatePasswordStrengthIndicator(strength) {
    const passwordInput = document.getElementById('password');
    const existingIndicator = document.getElementById('passwordStrength');
    
    if (existingIndicator) {
        existingIndicator.remove();
    }
    
    const indicator = document.createElement('div');
    indicator.id = 'passwordStrength';
    indicator.style.marginTop = '5px';
    indicator.style.fontSize = '0.875rem';
    
    switch (strength) {
        case 'weak':
            indicator.textContent = 'Password strength: Weak';
            indicator.style.color = '#e74c3c';
            break;
        case 'medium':
            indicator.textContent = 'Password strength: Medium';
            indicator.style.color = '#f39c12';
            break;
        case 'strong':
            indicator.textContent = 'Password strength: Strong';
            indicator.style.color = '#27ae60';
            break;
    }
    
    passwordInput.parentNode.appendChild(indicator);
}
