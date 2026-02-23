// Habesha House Rental JavaScript
// Student project - basic functionality

// Wait for page to load
document.addEventListener('DOMContentLoaded', function() {
    
    // Mobile menu toggle (basic implementation)
    const navToggle = document.querySelector('.nav-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (navToggle) {
        navToggle.addEventListener('click', function() {
            if (navMenu.style.display === 'none' || navMenu.style.display === '') {
                navMenu.style.display = 'block';
            } else {
                navMenu.style.display = 'none';
            }
        });
    }

    // Form validation - basic checks (skip registration forms)
    const forms = document.querySelectorAll('form:not(.registration-form)');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!checkForm(this)) {
                e.preventDefault();
                alert('Please fill in all required fields correctly.');
            }
        });
    });

    // Image preview for file uploads
    const imageInputs = document.querySelectorAll('input[type="file"]');
    imageInputs.forEach(function(input) {
        input.addEventListener('change', function(e) {
            showImagePreview(this, e);
        });
    });

    // Auto hide alerts after few seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.display = 'none';
        }, 5000);
    });

    // Confirm delete buttons
    const deleteButtons = document.querySelectorAll('.btn-danger');
    deleteButtons.forEach(function(button) {
        if (button.textContent.includes('Delete') || button.href && button.href.includes('delete')) {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this? This cannot be undone.')) {
                    e.preventDefault();
                }
            });
        }
    });

    // Price input formatting - only numbers
    const priceInputs = document.querySelectorAll('input[name="price"], input[name="max_price"]');
    priceInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            // Remove non-numeric characters
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });

    // Phone number formatting for Ethiopian numbers
    const phoneInputs = document.querySelectorAll('input[name="phone"]');
    phoneInputs.forEach(function(input) {
        input.addEventListener('blur', function() {
            formatEthiopianPhone(this);
        });
    });
});

// Basic form validation function
function checkForm(form) {
    let isValid = true;
    let errorMessages = [];
    
    // Check required fields
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(function(field) {
        if (!field.value.trim()) {
            field.style.borderColor = 'red';
            isValid = false;
            
            // Get field label or name for error message
            const label = form.querySelector('label[for="' + field.id + '"]');
            const fieldName = label ? label.textContent.replace('*', '').trim() : field.name;
            errorMessages.push(fieldName + ' is required');
        } else {
            field.style.borderColor = '#ddd';
        }
    });

    // Check email format
    const emailFields = form.querySelectorAll('input[type="email"]');
    emailFields.forEach(function(field) {
        if (field.value && !isValidEmail(field.value)) {
            field.style.borderColor = 'red';
            isValid = false;
            errorMessages.push('Please enter a valid email address');
        }
    });

    // Check password match
    const password = form.querySelector('input[name="password"]');
    const confirmPassword = form.querySelector('input[name="confirm_password"]');
    
    if (password && confirmPassword) {
        if (password.value !== confirmPassword.value) {
            confirmPassword.style.borderColor = 'red';
            isValid = false;
            errorMessages.push('Passwords do not match');
        }
        
        if (password.value && password.value.length < 6) {
            password.style.borderColor = 'red';
            isValid = false;
            errorMessages.push('Password must be at least 6 characters long');
        }
    }

    // Show specific error messages
    if (!isValid && errorMessages.length > 0) {
        alert('Please fix the following issues:\n\n• ' + errorMessages.join('\n• '));
    }

    return isValid;
}

// Simple email validation
function isValidEmail(email) {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailPattern.test(email);
}

// Ethiopian phone number formatting
function formatEthiopianPhone(input) {
    let phone = input.value.replace(/\D/g, ''); // Remove non-digits
    
    // Check if it starts with country code
    if (phone.startsWith('251')) {
        phone = '0' + phone.substring(3);
    }
    
    // Make sure it starts with 0
    if (!phone.startsWith('0') && phone.length === 9) {
        phone = '0' + phone;
    }
    
    // Basic validation for Ethiopian mobile numbers
    if (phone.length === 10 && phone.startsWith('09')) {
        input.style.borderColor = '#ddd';
    } else if (phone.length > 0) {
        input.style.borderColor = 'orange';
    }
    
    input.value = phone;
}

// Image preview function
function showImagePreview(input, event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // Remove existing preview
            const existingPreview = input.parentNode.querySelector('.image-preview');
            if (existingPreview) {
                existingPreview.remove();
            }
            
            // Create new preview
            const preview = document.createElement('img');
            preview.className = 'image-preview';
            preview.src = e.target.result;
            preview.style.maxWidth = '200px';
            preview.style.maxHeight = '150px';
            preview.style.marginTop = '10px';
            preview.style.border = '1px solid #ddd';
            preview.style.borderRadius = '4px';
            
            input.parentNode.appendChild(preview);
        };
        reader.readAsDataURL(file);
    }
}

// Simple search functionality
function searchHouses() {
    const location = document.getElementById('location').value;
    const maxPrice = document.getElementById('max_price').value;
    const propertyType = document.getElementById('property_type').value;
    
    let url = 'index.php?';
    
    if (location) url += 'location=' + encodeURIComponent(location) + '&';
    if (maxPrice) url += 'max_price=' + maxPrice + '&';
    if (propertyType) url += 'property_type=' + propertyType + '&';
    
    window.location.href = url;
}

// Format price display
function formatPrice(price) {
    return price.toLocaleString() + ' ETB';
}

// Simple loading function
function showLoading(button) {
    button.innerHTML = 'Loading...';
    button.disabled = true;
}

function hideLoading(button, originalText) {
    button.innerHTML = originalText;
    button.disabled = false;
}