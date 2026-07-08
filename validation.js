

document.addEventListener('DOMContentLoaded', function() {
    
    const validators = {
        email: function(value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(value);
        },
        
        phone: function(value) {
            const phoneRegex = /^[0-9]{10,15}$/;
            return phoneRegex.test(value.replace(/\D/g, ''));
        },
        
        taxId: function(value) {
            const taxIdRegex = /^[A-Z0-9]{8,12}$/i;
            return taxIdRegex.test(value);
        },
        
        password: function(value) {
            return value.length >= 8;
        },
        
        required: function(value) {
            return value.trim() !== '';
        },
        
        amount: function(value) {
            return parseFloat(value) > 0;
        }
    };
    
    
    function showError(input, message) {
        input.classList.add('error');
        const errorElement = document.getElementById(input.id + '_error');
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.style.display = 'block';
        }
    }
    
    
    function clearError(input) {
        input.classList.remove('error');
        const errorElement = document.getElementById(input.id + '_error');
        if (errorElement) {
            errorElement.style.display = 'none';
        }
    }
    
    
    function validateField(input) {
        const value = input.value;
        const id = input.id;
        let isValid = true;
        
        
        clearError(input);
        
        
        if (input.hasAttribute('required') && !validators.required(value)) {
            showError(input, 'This field is required');
            return false;
        }
        
        
        switch(id) {
            case 'email':
                if (value && !validators.email(value)) {
                    showError(input, 'Please enter a valid email address');
                    isValid = false;
                }
                break;
                
            case 'phone':
                if (value && !validators.phone(value)) {
                    showError(input, 'Please enter a valid phone number (10-15 digits)');
                    isValid = false;
                }
                break;
                
            case 'tax_id':
                if (value && !validators.taxId(value)) {
                    showError(input, 'Please enter a valid Tax ID (8-12 alphanumeric characters)');
                    isValid = false;
                }
                break;
                
            case 'password':
                if (value && !validators.password(value)) {
                    showError(input, 'Password must be at least 8 characters');
                    isValid = false;
                }
                break;
                
            case 'confirm_password':
                const password = document.getElementById('password');
                if (password && value !== password.value) {
                    showError(input, 'Passwords do not match');
                    isValid = false;
                }
                break;
                
            case 'amount':
                if (value && !validators.amount(value)) {
                    showError(input, 'Please enter a valid amount greater than zero');
                    isValid = false;
                }
                break;
        }
        
        return isValid;
    }
    
    
    function validateForm(form) {
        let isValid = true;
        const inputs = form.querySelectorAll('input, select, textarea');
        
        inputs.forEach(function(input) {
            if (!validateField(input)) {
                isValid = false;
            }
        });
        
        return isValid;
    }
    
    
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
        
        
        const inputs = registerForm.querySelectorAll('input, select, textarea');
        inputs.forEach(function(input) {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                clearError(this);
            });
        });
    }
    
    
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
        
        const inputs = loginForm.querySelectorAll('input');
        inputs.forEach(function(input) {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                clearError(this);
            });
        });
    }
    
    
    const paymentForm = document.getElementById('paymentForm');
    if (paymentForm) {
        paymentForm.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
        
        const inputs = paymentForm.querySelectorAll('input, select');
        inputs.forEach(function(input) {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                clearError(this);
            });
            
            input.addEventListener('change', function() {
                validateField(this);
            });
        });
        
        
        const amountInput = document.getElementById('amount');
        if (amountInput) {
            amountInput.addEventListener('blur', function() {
                if (this.value) {
                    this.value = parseFloat(this.value).toFixed(2);
                }
            });
        }
    }
    
    
    const taxIdInput = document.getElementById('tax_id');
    if (taxIdInput) {
        taxIdInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }
    
    
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '');
        });
    }
});