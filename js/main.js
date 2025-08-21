/**
 * C.Tech E-commerce Website
 * Main JavaScript File
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Product quantity increment/decrement
    const quantityInputs = document.querySelectorAll('.quantity-input');
    
    if (quantityInputs.length > 0) {
        quantityInputs.forEach(input => {
            const decrementBtn = input.previousElementSibling;
            const incrementBtn = input.nextElementSibling;
            
            if (decrementBtn && incrementBtn) {
                decrementBtn.addEventListener('click', function() {
                    let value = parseInt(input.value);
                    if (value > 1) {
                        input.value = value - 1;
                        if (input.hasAttribute('data-product-id')) {
                            updateCartQuantity(input);
                        }
                    }
                });
                
                incrementBtn.addEventListener('click', function() {
                    let value = parseInt(input.value);
                    let max = input.hasAttribute('max') ? parseInt(input.getAttribute('max')) : 100;
                    if (value < max) {
                        input.value = value + 1;
                        if (input.hasAttribute('data-product-id')) {
                            updateCartQuantity(input);
                        }
                    }
                });
                
                input.addEventListener('change', function() {
                    let value = parseInt(input.value);
                    let min = parseInt(input.getAttribute('min') || 1);
                    let max = parseInt(input.getAttribute('max') || 100);
                    
                    if (value < min) {
                        input.value = min;
                    } else if (value > max) {
                        input.value = max;
                    }
                    
                    if (input.hasAttribute('data-product-id')) {
                        updateCartQuantity(input);
                    }
                });
            }
        });
    }
    
    // Update cart quantity via AJAX
    function updateCartQuantity(input) {
        const productId = input.getAttribute('data-product-id');
        const quantity = input.value;
        
        fetch('update_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}&quantity=${quantity}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update subtotal
                const subtotalElement = document.querySelector(`#subtotal-${productId}`);
                if (subtotalElement) {
                    subtotalElement.textContent = data.subtotal;
                }
                
                // Update cart total
                const cartTotalElement = document.querySelector('#cart-total');
                if (cartTotalElement) {
                    cartTotalElement.textContent = data.total;
                }
                
                // Update cart count in header
                const cartCountElement = document.querySelector('.cart-icon .badge');
                if (cartCountElement) {
                    cartCountElement.textContent = data.count;
                }
            }
        })
        .catch(error => {
            console.error('Error updating cart:', error);
        });
    }
    
    // Remove item from cart
    const removeButtons = document.querySelectorAll('.remove-from-cart');
    
    if (removeButtons.length > 0) {
        removeButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const productId = this.getAttribute('data-product-id');
                
                fetch('remove_from_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `product_id=${productId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove the row from the table
                        const row = document.querySelector(`#cart-row-${productId}`);
                        if (row) {
                            row.remove();
                        }
                        
                        // Update cart total
                        const cartTotalElement = document.querySelector('#cart-total');
                        if (cartTotalElement) {
                            cartTotalElement.textContent = data.total;
                        }
                        
                        // Update cart count in header
                        const cartCountElement = document.querySelector('.cart-icon .badge');
                        if (cartCountElement) {
                            cartCountElement.textContent = data.count;
                        }
                        
                        // If cart is empty, show empty message
                        if (data.count === 0) {
                            const cartTable = document.querySelector('.cart-table');
                            const cartSummary = document.querySelector('.cart-summary');
                            
                            if (cartTable && cartSummary) {
                                cartTable.remove();
                                cartSummary.remove();
                                
                                const emptyMessage = document.createElement('div');
                                emptyMessage.className = 'alert alert-info';
                                emptyMessage.textContent = 'Your cart is empty.';
                                
                                const backButton = document.createElement('a');
                                backButton.href = 'products.php';
                                backButton.className = 'btn btn-orangered mt-3';
                                backButton.textContent = 'Continue Shopping';
                                
                                const container = document.querySelector('.container');
                                container.appendChild(emptyMessage);
                                container.appendChild(backButton);
                            }
                        }
                    }
                })
                .catch(error => {
                    console.error('Error removing item from cart:', error);
                });
            });
        });
    }
    
    // Product image preview
    const productThumbnails = document.querySelectorAll('.product-thumbnail');
    
    if (productThumbnails.length > 0) {
        productThumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
                const mainImage = document.querySelector('.product-main-image');
                const imageUrl = this.getAttribute('data-image');
                
                if (mainImage && imageUrl) {
                    mainImage.src = imageUrl;
                    
                    // Remove active class from all thumbnails
                    productThumbnails.forEach(thumb => {
                        thumb.classList.remove('active');
                    });
                    
                    // Add active class to clicked thumbnail
                    this.classList.add('active');
                }
            });
        });
    }
    
    // Form validation
    const forms = document.querySelectorAll('.needs-validation');
    
    if (forms.length > 0) {
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                
                form.classList.add('was-validated');
            }, false);
        });
    }
    
    // Password toggle
    const passwordToggles = document.querySelectorAll('.password-toggle');
    
    if (passwordToggles.length > 0) {
        passwordToggles.forEach(toggle => {
            toggle.addEventListener('click', function() {
                const passwordInput = document.querySelector(this.getAttribute('data-target'));
                
                if (passwordInput) {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    
                    // Toggle icon
                    this.querySelector('i').classList.toggle('fa-eye');
                    this.querySelector('i').classList.toggle('fa-eye-slash');
                }
            });
        });
    }
    
    // Admin product image preview
    const productImageInput = document.querySelector('#product-image');
    
    if (productImageInput) {
        productImageInput.addEventListener('change', function() {
            const preview = document.querySelector('#image-preview');
            
            if (preview) {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                    
                    reader.readAsDataURL(this.files[0]);
                }
            }
        });
    }
    
    // Confirm delete
    const confirmDeleteButtons = document.querySelectorAll('.confirm-delete');
    
    if (confirmDeleteButtons.length > 0) {
        confirmDeleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        });
    }
});