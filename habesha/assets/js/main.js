/**
 * Habesha House Rental System - Main JavaScript
 * Handles form validation, image previews, and UI interactions
 */

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    
    // ===== Image Preview for House Forms =====
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('image-preview');
    
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            
            if (file) {
                // Check if file is an image
                if (!file.type.startsWith('image/')) {
                    alert('Please select a valid image file');
                    imageInput.value = '';
                    imagePreview.innerHTML = '';
                    return;
                }
                
                // Check file size (max 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Image size must be less than 5MB');
                    imageInput.value = '';
                    imagePreview.innerHTML = '';
                    return;
                }
                
                // Create preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.innerHTML = `
                        <img src="${e.target.result}" alt="Preview">
                        <p style="margin-top: 0.5rem; color: #666; font-size: 0.9rem;">Image Preview</p>
                    `;
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.innerHTML = '';
            }
        });
    }
    
    // ===== Form Validation =====
    const registerForm = document.querySelector('.auth-form');
    if (registerForm && registerForm.querySelector('#password_confirm')) {
        registerForm.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const passwordConfirm = document.getElementById('password_confirm').value;
            
            if (password !== passwordConfirm) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
            
            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long!');
                return false;
            }
        });
    }
    
    // ===== House Form Validation =====
    const houseForm = document.querySelector('.house-form');
    if (houseForm) {
        houseForm.addEventListener('submit', function(e) {
            const title = document.getElementById('title');
            const location = document.getElementById('location');
            const price = document.getElementById('price_etb');
            const rooms = document.getElementById('rooms');
            const description = document.getElementById('description');
            
            let isValid = true;
            let errorMessage = '';
            
            // Validate required fields
            if (!title || !title.value.trim()) {
                isValid = false;
                errorMessage += 'House title is required.\n';
            }
            
            if (!location || !location.value.trim()) {
                isValid = false;
                errorMessage += 'Location is required.\n';
            }
            
            if (!price || !price.value || parseFloat(price.value) <= 0) {
                isValid = false;
                errorMessage += 'Valid price is required.\n';
            }
            
            if (!rooms || !rooms.value || parseInt(rooms.value) <= 0) {
                isValid = false;
                errorMessage += 'Valid number of rooms is required.\n';
            }
            
            if (!description || !description.value.trim()) {
                isValid = false;
                errorMessage += 'Description is required.\n';
            }
            
            if (!isValid) {
                e.preventDefault();
                alert(errorMessage);
                return false;
            }
        });
    }
    
    // ===== Confirm Delete Actions =====
    const deleteLinks = document.querySelectorAll('a[href*="delete"]');
    deleteLinks.forEach(link => {
        if (!link.onclick) {
            link.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                    e.preventDefault();
                    return false;
                }
            });
        }
    });
    
    // ===== Auto-format Price Input =====
    const priceInputs = document.querySelectorAll('input[name="price_etb"]');
    priceInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            // Remove any non-numeric characters except decimal point
            let value = e.target.value.replace(/[^0-9.]/g, '');
            
            // Ensure only one decimal point
            const parts = value.split('.');
            if (parts.length > 2) {
                value = parts[0] + '.' + parts.slice(1).join('');
            }
            
            e.target.value = value;
        });
        
        // Format on blur
        input.addEventListener('blur', function(e) {
            const value = parseFloat(e.target.value);
            if (!isNaN(value) && value >= 0) {
                e.target.value = value.toFixed(2);
            }
        });
    });
    
    // ===== Search Enhancement =====
    const searchInput = document.getElementById('search');
    if (searchInput) {
        // Add debounce for better performance
        let searchTimeout;
        searchInput.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            // Optional: Auto-submit search after 500ms of no typing
            // Uncomment if you want this feature
            /*
            searchTimeout = setTimeout(function() {
                if (e.target.value.trim()) {
                    e.target.form.submit();
                }
            }, 500);
            */
        });
    }
    
    // ===== Smooth Scroll for Anchor Links =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href.length > 1) {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    // ===== Show/Hide Password =====
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    passwordInputs.forEach(input => {
        const wrapper = document.createElement('div');
        wrapper.style.position = 'relative';
        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);
        
        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.textContent = '👁️';
        toggle.style.cssText = 'position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 1.2rem;';
        
        toggle.addEventListener('click', function() {
            if (input.type === 'password') {
                input.type = 'text';
                toggle.textContent = '🙈';
            } else {
                input.type = 'password';
                toggle.textContent = '👁️';
            }
        });
        
        wrapper.appendChild(toggle);
    });
    
    // ===== Format Currency Display =====
    function formatCurrency(amount) {
        return 'ETB ' + parseFloat(amount).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
    
    // Apply currency formatting to price displays
    document.querySelectorAll('.house-price, .price-large').forEach(element => {
        const text = element.textContent;
        const match = text.match(/[\d,]+\.?\d*/);
        if (match) {
            const formatted = formatCurrency(match[0].replace(/,/g, ''));
            element.textContent = formatted + ' / month';
        }
    });
    
    // ===== Loading States =====
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Processing...';
                
                // Re-enable after 5 seconds as fallback (in case of error)
                setTimeout(function() {
                    submitBtn.disabled = false;
                    submitBtn.textContent = submitBtn.dataset.originalText || 'Submit';
                }, 5000);
            }
        });
    });
    
    // Store original button text
    document.querySelectorAll('button[type="submit"]').forEach(btn => {
        btn.dataset.originalText = btn.textContent;
    });
    
    console.log('Habesha House Rental System - JavaScript loaded successfully!');
});

