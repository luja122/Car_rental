// Client-side form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    
    if(form) {
        form.addEventListener('submit', function(e) {
            // Get form values
            const name = document.getElementById('Name').value.trim();
            const email = document.getElementById('Email').value.trim();
            const password = document.getElementById('Password').value;
            const confirmPassword = document.getElementById('Confirm_Password').value;
            
            let errors = [];
            
            // Name validation
            if(name === '') {
                errors.push('Name is required');
            } else if(name.length < 2) {
                errors.push('Name must be at least 2 characters');
            }
            
            // Email validation
            if(email === '') {
                errors.push('Email is required');
            } else if(!isValidEmail(email)) {
                errors.push('Please enter a valid email address');
            }
            
            // Password validation
            if(password === '') {
                errors.push('Password is required');
            } else if(password.length < 6) {
                errors.push('Password must be at least 6 characters');
            } else if(!isStrongPassword(password)) {
                errors.push('Password should contain at least one uppercase letter, one lowercase letter, and one number');
            }
            
            // Confirm password validation
            if(confirmPassword === '') {
                errors.push('Please confirm your password');
            } else if(password !== confirmPassword) {
                errors.push('Passwords do not match');
            }
            
            // If there are errors, prevent form submission
            if(errors.length > 0) {
                e.preventDefault();
                alert(errors.join('\n'));
                return false;
            }
            
            return true;
        });
    }
});

// Email validation helper function
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Password strength validation
function isStrongPassword(password) {
    const hasUpperCase = /[A-Z]/.test(password);
    const hasLowerCase = /[a-z]/.test(password);
    const hasNumber = /[0-9]/.test(password);
    
    return hasUpperCase && hasLowerCase && hasNumber;
}

// Real-time password match feedback (optional enhancement)
document.addEventListener('DOMContentLoaded', function() {
    const password = document.getElementById('Password');
    const confirmPassword = document.getElementById('Confirm_Password');
    
    if(confirmPassword) {
        confirmPassword.addEventListener('input', function() {
            if(this.value !== '' && password.value !== this.value) {
                this.style.borderColor = '#ff4444';
            } else if(this.value === password.value && this.value !== '') {
                this.style.borderColor = '#44ff44';
            } else {
                this.style.borderColor = '';
            }
        });
    }
});