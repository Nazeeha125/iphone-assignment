// AJAX-specific functionality for iPhone Store

// Global AJAX settings
const AJAX_CONFIG = {
    timeout: 10000, // 10 seconds
    retryAttempts: 3
};

// Generic AJAX request function
function makeAjaxRequest(url, options = {}) {
    return new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest();
        const method = options.method || 'GET';
        const data = options.data || null;
        
        xhr.open(method, url, true);
        xhr.timeout = options.timeout || AJAX_CONFIG.timeout;
        
        // Set headers
        if(options.headers) {
            Object.keys(options.headers).forEach(key => {
                xhr.setRequestHeader(key, options.headers[key]);
            });
        }
        
        if(options.responseType) {
            xhr.responseType = options.responseType;
        }
        
        xhr.onload = function() {
            if(this.status >= 200 && this.status < 300) {
                try {
                    const response = options.responseType === 'json' ? 
                        JSON.parse(this.responseText) : this.responseText;
                    resolve(response);
                } catch(e) {
                    reject(new Error('Failed to parse response'));
                }
            } else {
                reject(new Error(`Request failed with status ${this.status}`));
            }
        };
        
        xhr.onerror = function() {
            reject(new Error('Network error occurred'));
        };
        
        xhr.ontimeout = function() {
            reject(new Error('Request timeout'));
        };
        
        xhr.send(data);
    });
}

// Product-related AJAX functions
const ProductAPI = {
    // Search products
    search: function(searchTerm) {
        return makeAjaxRequest(`ajax-handler.php?action=search_products&term=${encodeURIComponent(searchTerm)}`);
    },
    
    // Get product details
    getDetails: function(productId) {
        return makeAjaxRequest(`ajax-handler.php?action=get_product_details&id=${productId}`);
    },
    
    // Get related products
    getRelated: function(productId, category) {
        return makeAjaxRequest(`ajax-handler.php?action=get_related_products&current_id=${productId}&category=${category}`);
    },
    
    // Get specifications
    getSpecifications: function(productId) {
        return makeAjaxRequest(`ajax-handler.php?action=get_specifications&product_id=${productId}`);
    }
};

// Cart-related AJAX functions
const CartAPI = {
    // Add item to cart
    addItem: function(productId, quantity = 1) {
        const data = `action=add&product_id=${productId}&quantity=${quantity}`;
        return makeAjaxRequest('cart-handler.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            data: data
        });
    },
    
    // Update item quantity
    updateItem: function(productId, quantity) {
        const data = `action=update&product_id=${productId}&quantity=${quantity}`;
        return makeAjaxRequest('cart-handler.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            data: data
        });
    },
    
    // Remove item from cart
    removeItem: function(productId) {
        const data = `action=remove&product_id=${productId}`;
        return makeAjaxRequest('cart-handler.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            data: data
        });
    },
    
    // Get cart count
    getCount: function() {
        return makeAjaxRequest('cart-handler.php?action=get_count', {
            responseType: 'json'
        });
    }
};

// Data export/import functions
const DataAPI = {
    // Load XML data
    loadXML: function() {
        return makeAjaxRequest('ajax-handler.php?action=load_xml');
    },
    
    // Load JSON data
    loadJSON: function() {
        return makeAjaxRequest('ajax-handler.php?action=load_json');
    },
    
    // Export products as XML
    exportXML: function() {
        return makeAjaxRequest('admin/export-xml.php');
    },
    
    // Export products as JSON
    exportJSON: function() {
        return makeAjaxRequest('admin/export-json.php');
    }
};

// Error handling utility
function handleAjaxError(error, userMessage = 'An error occurred') {
    console.error('AJAX Error:', error);
    
    let message = userMessage;
    
    if(error.message.includes('Network error')) {
        message = 'Network error. Please check your connection.';
    } else if(error.message.includes('timeout')) {
        message = 'Request timeout. Please try again.';
    } else if(error.message.includes('status')) {
        message = 'Server error. Please try again later.';
    }
    
    if(typeof window.showNotification === 'function') {
        window.showNotification(message, 'error');
    } else {
        alert(message);
    }
}

// Retry mechanism for failed requests
function retryAjaxRequest(requestFn, retries = AJAX_CONFIG.retryAttempts) {
    return requestFn().catch(error => {
        if(retries > 0) {
            console.log(`Retrying request... ${retries} attempts left`);
            return new Promise(resolve => {
                setTimeout(() => {
                    resolve(retryAjaxRequest(requestFn, retries - 1));
                }, 1000);
            });
        }
        throw error;
    });
}

// Progress tracking for file uploads
function uploadWithProgress(file, url, onProgress, onComplete, onError) {
    const xhr = new XMLHttpRequest();
    const formData = new FormData();
    formData.append('file', file);
    
    xhr.upload.addEventListener('progress', function(e) {
        if(e.lengthComputable) {
            const percentComplete = (e.loaded / e.total) * 100;
            onProgress(percentComplete);
        }
    });
    
    xhr.addEventListener('load', function() {
        if(xhr.status === 200) {
            onComplete(xhr.responseText);
        } else {
            onError(new Error(`Upload failed with status ${xhr.status}`));
        }
    });
    
    xhr.addEventListener('error', function() {
        onError(new Error('Upload failed'));
    });
    
    xhr.open('POST', url);
    xhr.send(formData);
}

// Export APIs for global use
window.AJAX = {
    makeRequest: makeAjaxRequest,
    Product: ProductAPI,
    Cart: CartAPI,
    Data: DataAPI,
    handleError: handleAjaxError,
    retry: retryAjaxRequest,
    uploadWithProgress: uploadWithProgress
};

// Initialize AJAX error handling
window.addEventListener('unhandledrejection', function(event) {
    if(event.reason && event.reason.message) {
        handleAjaxError(event.reason);
    }
});