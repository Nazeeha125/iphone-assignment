// Main JavaScript file for iPhone Store

document.addEventListener('DOMContentLoaded', function() {
    console.log('iPhone Store loaded successfully');
    
    // Initialize all functionality
    initSmoothScrolling();
    initCartFunctionality();
    initFormValidations();
    initProductFilters();
    
    // Show welcome message for first-time visitors
    if(!localStorage.getItem('welcomeShown')) {
        showNotification('Welcome to iPhone Store! Discover the latest iPhones.', 'info');
        localStorage.setItem('welcomeShown', 'true');
    }
});

// Smooth scrolling for anchor links
function initSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if(target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Cart functionality
function initCartFunctionality() {
    // Add to cart buttons
    document.addEventListener('click', function(e) {
        if(e.target.classList.contains('add-to-cart')) {
            const productId = e.target.getAttribute('data-product-id');
            addToCart(productId);
        }
    });
    
    // Update cart count on page load
    updateCartCountDisplay();
}

// Form validations
function initFormValidations() {
    const forms = document.querySelectorAll('form[data-validate]');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if(!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
}

// Product filters
function initProductFilters() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            filterProducts(category);
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
        });
    });
}

// Add to cart function
function addToCart(productId, quantity = 1) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'cart-handler.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if(this.status === 200) {
            try {
                const response = JSON.parse(this.responseText);
                if(response.success) {
                    showNotification('Product added to cart! 🛒', 'success');
                    updateCartCountDisplay(response.cartCount);
                    
                    // Add animation to cart icon
                    animateCartIcon();
                } else {
                    showNotification(response.message || 'Failed to add product to cart', 'error');
                }
            } catch(e) {
                console.error('Error parsing response:', e);
                showNotification('An error occurred', 'error');
            }
        }
    };
    
    xhr.onerror = function() {
        showNotification('Network error. Please try again.', 'error');
    };
    
    xhr.send('action=add&product_id=' + productId + '&quantity=' + quantity);
}

// Update cart count display
function updateCartCountDisplay(count = null) {
    const cartCountElement = document.getElementById('cart-count');
    if(cartCountElement) {
        if(count !== null) {
            cartCountElement.textContent = count;
        } else {
            // Get current count from server if not provided
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'cart-handler.php?action=get_count', true);
            xhr.onload = function() {
                if(this.status === 200) {
                    try {
                        const response = JSON.parse(this.responseText);
                        cartCountElement.textContent = response.cartCount || 0;
                    } catch(e) {
                        console.error('Error updating cart count:', e);
                    }
                }
            };
            xhr.send();
        }
    }
}

// Animate cart icon
function animateCartIcon() {
    const cartCount = document.getElementById('cart-count');
    if(cartCount) {
        cartCount.style.transform = 'scale(1.5)';
        setTimeout(() => {
            cartCount.style.transform = 'scale(1)';
        }, 300);
    }
}

// Show notification
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <span>${getNotificationIcon(type)}</span>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if(notification.parentNode) {
            notification.style.animation = 'slideIn 0.3s ease reverse';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
    
    // Add click to dismiss
    notification.addEventListener('click', function() {
        this.style.animation = 'slideIn 0.3s ease reverse';
        setTimeout(() => this.remove(), 300);
    });
}

// Get notification icon
function getNotificationIcon(type) {
    switch(type) {
        case 'success': return '✅';
        case 'error': return '❌';
        case 'warning': return '⚠️';
        default: return 'ℹ️';
    }
}

// Form validation
function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        if(!field.value.trim()) {
            markFieldInvalid(field, 'This field is required');
            isValid = false;
        } else {
            markFieldValid(field);
            
            // Additional validations
            if(field.type === 'email' && !isValidEmail(field.value)) {
                markFieldInvalid(field, 'Please enter a valid email address');
                isValid = false;
            }
            
            if(field.type === 'number' && field.min && parseFloat(field.value) < parseFloat(field.min)) {
                markFieldInvalid(field, `Value must be at least ${field.min}`);
                isValid = false;
            }
        }
    });
    
    // Password confirmation validation
    const password = form.querySelector('#password');
    const confirmPassword = form.querySelector('#confirm_password');
    if(password && confirmPassword && password.value !== confirmPassword.value) {
        markFieldInvalid(confirmPassword, 'Passwords do not match');
        isValid = false;
    }
    
    if(!isValid) {
        showNotification('Please check the form for errors', 'error');
    }
    
    return isValid;
}

// Mark field as invalid
function markFieldInvalid(field, message) {
    field.style.borderColor = 'var(--error-color)';
    field.style.background = '#fff5f5';
    
    // Remove existing error message
    const existingError = field.parentNode.querySelector('.field-error');
    if(existingError) existingError.remove();
    
    // Add error message
    const errorElement = document.createElement('div');
    errorElement.className = 'field-error';
    errorElement.style.color = 'var(--error-color)';
    errorElement.style.fontSize = '0.8rem';
    errorElement.style.marginTop = '0.25rem';
    errorElement.textContent = message;
    
    field.parentNode.appendChild(errorElement);
}

// Mark field as valid
function markFieldValid(field) {
    field.style.borderColor = 'var(--success-color)';
    field.style.background = '#f8fff8';
    
    // Remove error message
    const existingError = field.parentNode.querySelector('.field-error');
    if(existingError) existingError.remove();
}

// Email validation
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Filter products by category
function filterProducts(category) {
    const products = document.querySelectorAll('.product-card');
    
    products.forEach(product => {
        if(category === 'all' || product.getAttribute('data-category') === category) {
            product.style.display = 'block';
            setTimeout(() => {
                product.style.opacity = '1';
                product.style.transform = 'translateY(0)';
            }, 100);
        } else {
            product.style.opacity = '0';
            product.style.transform = 'translateY(20px)';
            setTimeout(() => {
                product.style.display = 'none';
            }, 300);
        }
    });
}

// Debounce function for search
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Lazy loading for images
function initLazyLoading() {
    const lazyImages = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                const img = entry.target;
                img.src = img.getAttribute('data-src');
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });
    
    lazyImages.forEach(img => imageObserver.observe(img));
}

// Initialize lazy loading when DOM is ready
if('IntersectionObserver' in window) {
    initLazyLoading();
}

// Export functions for use in other files
window.iPhoneStore = {
    addToCart,
    showNotification,
    validateForm,
    filterProducts
};