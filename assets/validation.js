/**
 * Form Validation Utility
 * Provides reusable validation functions for all forms
 */

class FormValidator {
    constructor(formSelector) {
        this.form = document.querySelector(formSelector);
        this.errors = {};
        this.init();
    }

    init() {
        if (this.form) {
            this.form.addEventListener('submit', (e) => this.validateForm(e));
            this.attachFieldListeners();
        }
    }

    attachFieldListeners() {
        const inputs = this.form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', () => this.validateField(input));
            input.addEventListener('change', () => this.validateField(input));
        });
    }

    validateForm(e) {
        this.errors = {};
        const formData = new FormData(this.form);
        
        const inputs = this.form.querySelectorAll('input, select, textarea');
        let isValid = true;

        inputs.forEach(input => {
            if (!this.validateField(input)) {
                isValid = false;
            }
        });

        if (!isValid) {
            e.preventDefault();
            this.showFormError('Please fix the errors below.');
        } else {
            this.clearFormError();
        }

        return isValid;
    }

    validateField(field) {
        const value = field.value.trim();
        const fieldName = field.getAttribute('data-validate') || field.name;
        const type = field.getAttribute('data-type') || field.type;

        // Clear previous error
        this.clearFieldError(field);

        // Check required
        if (field.hasAttribute('required')) {
            if (!value) {
                this.setFieldError(field, `${fieldName} is required.`);
                return false;
            }
        }

        // Skip validation if field is empty and not required
        if (!value && !field.hasAttribute('required')) {
            return true;
        }

        // Type-specific validations
        switch(type) {
            case 'email':
                if (!this.isValidEmail(value)) {
                    this.setFieldError(field, 'Please enter a valid email address.');
                    return false;
                }
                break;
            case 'password':
                if (value.length < 6) {
                    this.setFieldError(field, 'Password must be at least 6 characters.');
                    return false;
                }
                break;
            case 'number':
                if (isNaN(value) || value === '') {
                    this.setFieldError(field, `${fieldName} must be a number.`);
                    return false;
                }
                break;
            case 'text':
                if (value.length < 3) {
                    this.setFieldError(field, `${fieldName} must be at least 3 characters.`);
                    return false;
                }
                break;
        }

        // Custom validation rules
        const customRule = field.getAttribute('data-validate-rule');
        if (customRule) {
            if (!this.validateCustomRule(customRule, value)) {
                const customMsg = field.getAttribute('data-validate-msg');
                this.setFieldError(field, customMsg || `Invalid ${fieldName}.`);
                return false;
            }
        }

        return true;
    }

    validateCustomRule(rule, value) {
        switch(rule) {
            case 'alphanumeric':
                return /^[a-zA-Z0-9\s\-_.]+$/.test(value);
            case 'alpha':
                return /^[a-zA-Z\s]+$/.test(value);
            case 'phone':
                return /^[0-9\s\+\-()]+$/.test(value) && value.length >= 10;
            case 'url':
                try {
                    new URL(value);
                    return true;
                } catch {
                    return false;
                }
            default:
                return true;
        }
    }

    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    setFieldError(field, message) {
        field.classList.add('is-invalid');
        field.classList.remove('is-valid');
        
        let errorDiv = field.nextElementSibling;
        if (!errorDiv || !errorDiv.classList.contains('invalid-feedback')) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback d-block';
            field.parentNode.insertBefore(errorDiv, field.nextSibling);
        }
        errorDiv.textContent = message;
    }

    clearFieldError(field) {
        field.classList.remove('is-invalid');
        field.classList.add('is-valid');
        
        const errorDiv = field.nextElementSibling;
        if (errorDiv && errorDiv.classList.contains('invalid-feedback')) {
            errorDiv.textContent = '';
        }
    }

    showFormError(message) {
        let alertDiv = this.form.previousElementSibling;
        if (!alertDiv || !alertDiv.classList.contains('alert-validation-form')) {
            alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-danger alert-validation-form';
            this.form.parentNode.insertBefore(alertDiv, this.form);
        }
        alertDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
        alertDiv.style.display = 'block';
    }

    clearFormError() {
        const alertDiv = this.form.previousElementSibling;
        if (alertDiv && alertDiv.classList.contains('alert-validation-form')) {
            alertDiv.style.display = 'none';
        }
    }
}

// Utility function to validate specific fields
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function validatePassword(password) {
    return password && password.length >= 6;
}

function validateRequired(value) {
    return value && value.trim().length > 0;
}

function validateMinLength(value, min) {
    return value && value.length >= min;
}

// Initialize validators on page load
document.addEventListener('DOMContentLoaded', function() {
    // This will be called individually on each form page
});
