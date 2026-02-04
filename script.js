document.addEventListener('DOMContentLoaded', () => {
    
    // Helper to show error
    function showError(input, message) {
        const formGroup = input.closest('.form-group');
        let errorDisplay = formGroup.querySelector('.error-message');
        
        if (!errorDisplay) {
            errorDisplay = document.createElement('div');
            errorDisplay.className = 'error-message';
            formGroup.appendChild(errorDisplay);
        }
        
        input.classList.add('input-error');
        errorDisplay.textContent = message;
        errorDisplay.style.display = 'block';
    }

    function clearError(input) {
        const formGroup = input.closest('.form-group');
        const errorDisplay = formGroup.querySelector('.error-message');
        
        input.classList.remove('input-error');
        if (errorDisplay) {
            errorDisplay.style.display = 'none';
        }
    }

    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    // Login Form Handling
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            let isValid = true;

            const username = document.getElementById('username');
            const password = document.getElementById('password');

            if (!username.value.trim()) {
                showError(username, 'Username is required');
                isValid = false;
            } else {
                clearError(username);
            }

            if (!password.value) {
                showError(password, 'Password is required');
                isValid = false;
            } else {
                clearError(password);
            }

            if (isValid) {
                // Submit to backend
                loginForm.submit();
            }
        });
        
        const inputs = loginForm.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('input', () => clearError(input));
        });
    }

    // Registration Form Handling
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            let isValid = true;

            const role = document.getElementById('role');
            const full_name = document.getElementById('full_name');
            const username = document.getElementById('username');
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            const specialization = document.getElementById('specialization');

            if (!role.value) {
                showError(role, 'Please select a user type');
                isValid = false;
            } else {
                clearError(role);
            }

            if (full_name && !full_name.value.trim()) {
                showError(full_name, 'Full name is required');
                isValid = false;
            } else if (full_name) {
                clearError(full_name);
            }

            if (!username.value.trim()) {
                showError(username, 'Username is required');
                isValid = false;
            } else {
                clearError(username);
            }

            if (!email.value.trim()) {
                showError(email, 'Email is required');
                isValid = false;
            } else if (!isValidEmail(email.value)) {
                showError(email, 'Please enter a valid email');
                isValid = false;
            } else {
                clearError(email);
            }

            if (!password.value) {
                showError(password, 'Password is required');
                isValid = false;
            } else if (password.value.length < 6) {
                showError(password, 'Password must be at least 6 characters');
                isValid = false;
            } else {
                clearError(password);
            }

            if (role.value === 'doctor' && specialization && !specialization.value.trim()) {
                showError(specialization, 'Specialization is required for doctors');
                isValid = false;
            } else if (specialization) {
                clearError(specialization);
            }

            if (isValid) {
                // Submit to backend
                registerForm.submit();
            }
        });

        const inputs = registerForm.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('input', () => clearError(input));
        });
    }
});