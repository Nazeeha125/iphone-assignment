<?php
include 'includes/config.php';
include 'includes/header.php';

// Initialize cart if not exists
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart_items = [];
$total_amount = 0;

// Get cart items details
if(!empty($_SESSION['cart'])) {
    $placeholders = str_repeat('?,', count($_SESSION['cart']) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute(array_keys($_SESSION['cart']));
    $cart_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($cart_products as $product) {
        $quantity = $_SESSION['cart'][$product['id']];
        $subtotal = $product['price'] * $quantity;
        $total_amount += $subtotal;
        
        $cart_items[] = [
            'product' => $product,
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }
}
?>

<div class="container" style="padding: 2rem 0;">
    <h1 style="text-align: center; margin-bottom: 2rem; color: var(--text-color);">Shopping Cart</h1>
    
    <?php if(empty($cart_items)): ?>
        <div style="text-align: center; padding: 3rem; background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
            <h2 style="color: var(--light-text); margin-bottom: 1rem;">Your cart is empty</h2>
            <p style="color: var(--light-text); margin-bottom: 2rem;">Discover our amazing iPhone collection!</p>
            <a href="products.php" class="btn btn-primary" 
               style="padding: 1rem 2rem; background: var(--primary-color); color: white; text-decoration: none; border-radius: 5px; display: inline-block;">
                Browse Products
            </a>
        </div>
    <?php else: ?>
        <div class="cart-container">
            <div class="cart-items">
                <?php foreach($cart_items as $item): ?>
                    <div class="cart-item" data-product-id="<?php echo $item['product']['id']; ?>"
                         style="display: flex; align-items: center; padding: 1.5rem; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 1rem;">
                        <div class="product-image" style="flex: 0 0 100px;">
                            <img src="<?php echo $item['product']['image_url']; ?>" alt="<?php echo $item['product']['name']; ?>" 
                                 style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px;">
                        </div>
                        <div class="product-info" style="flex: 1; padding: 0 1.5rem;">
                            <h3 style="margin-bottom: 0.5rem; color: var(--text-color);"><?php echo $item['product']['name']; ?></h3>
                            <p style="color: var(--light-text); margin-bottom: 0.5rem;">$<?php echo number_format($item['product']['price'], 2); ?></p>
                        </div>
                        <div class="quantity-controls" style="flex: 0 0 150px;">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <button class="quantity-btn decrease" 
                                        style="padding: 0.5rem; background: #f0f0f0; border: none; border-radius: 5px; cursor: pointer; width: 35px; height: 35px;">-</button>
                                <span class="quantity" style="padding: 0.5rem 1rem; border: 1px solid #ddd; border-radius: 5px; min-width: 50px; text-align: center;">
                                    <?php echo $item['quantity']; ?>
                                </span>
                                <button class="quantity-btn increase" 
                                        style="padding: 0.5rem; background: #f0f0f0; border: none; border-radius: 5px; cursor: pointer; width: 35px; height: 35px;">+</button>
                            </div>
                        </div>
                        <div class="subtotal" style="flex: 0 0 100px; text-align: right;">
                            <p style="font-weight: bold; color: var(--text-color);">Rs<?php echo number_format($item['subtotal'], 2); ?></p>
                        </div>
                        <div class="remove-item" style="flex: 0 0 50px; text-align: right;">
                            <button class="remove-btn" 
                                    style="padding: 0.5rem; background: #ff3b30; color: white; border: none; border-radius: 5px; cursor: pointer; width: 35px; height: 35px;">×</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="cart-summary" 
                 style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-top: 2rem;">
                <h2 style="margin-bottom: 1.5rem; color: var(--text-color);">Order Summary</h2>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span>Subtotal:</span>
                    <span id="cart-subtotal">Rs<?php echo number_format($total_amount, 2); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span>Shipping:</span>
                    <span>Rs0.00</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem; font-weight: bold; font-size: 1.2rem;">
                    <span>Total:</span>
                    <span id="cart-total">Rs<?php echo number_format($total_amount, 2); ?></span>
                </div>
                
                <div class="cart-actions" style="display: flex; gap: 1rem;">
                    <a href="products.php" class="btn btn-secondary" 
                       style="flex: 1; padding: 1rem; background: #ccc; color: var(--text-color); text-decoration: none; text-align: center; border-radius: 5px;">
                        Continue Shopping
                    </a>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="checkout.php" class="btn btn-primary" 
                           style="flex: 1; padding: 1rem; background: var(--primary-color); color: white; text-decoration: none; text-align: center; border-radius: 5px;">
                            Proceed to Checkout
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary" 
                           style="flex: 1; padding: 1rem; background: var(--primary-color); color: white; text-decoration: none; text-align: center; border-radius: 5px;">
                            Login to Checkout
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// Cart quantity management
document.querySelectorAll('.quantity-btn').forEach(button => {
    button.addEventListener('click', function() {
        const cartItem = this.closest('.cart-item');
        const productId = cartItem.getAttribute('data-product-id');
        const quantityElement = cartItem.querySelector('.quantity');
        let quantity = parseInt(quantityElement.textContent);
        
        if(this.classList.contains('increase')) {
            quantity++;
        } else if(this.classList.contains('decrease') && quantity > 1) {
            quantity--;
        }
        
        // Update quantity via AJAX
        updateCartQuantity(productId, quantity);
    });
});

// Remove item from cart
document.querySelectorAll('.remove-btn').forEach(button => {
    button.addEventListener('click', function() {
        const cartItem = this.closest('.cart-item');
        const productId = cartItem.getAttribute('data-product-id');
        
        if(confirm('Are you sure you want to remove this item from your cart?')) {
            removeFromCart(productId);
        }
    });
});

function updateCartQuantity(productId, quantity) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'cart-handler.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if(this.status === 200) {
            const response = JSON.parse(this.responseText);
            if(response.success) {
                // Update the UI
                location.reload(); // Simple reload for demonstration
            } else {
                showNotification('Failed to update quantity', 'error');
            }
        }
    };
    
    xhr.send('action=update&product_id=' + productId + '&quantity=' + quantity);
}

function removeFromCart(productId) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'cart-handler.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if(this.status === 200) {
            const response = JSON.parse(this.responseText);
            if(response.success) {
                showNotification('Item removed from cart', 'success');
                updateCartCount(response.cartCount);
                // Remove the item from UI
                document.querySelector('.cart-item[data-product-id="' + productId + '"]').remove();
                
                // Check if cart is empty
                if(response.cartCount === 0) {
                    location.reload();
                } else {
                    // Update totals
                    document.getElementById('cart-subtotal').textContent = '$' + response.total.toFixed(2);
                    document.getElementById('cart-total').textContent = '$' + response.total.toFixed(2);
                }
            } else {
                showNotification('Failed to remove item', 'error');
            }
        }
    };
    
    xhr.send('action=remove&product_id=' + productId);
}
</script>

<style>
@media (max-width: 768px) {
    .cart-item {
        flex-direction: column;
        text-align: center;
    }
    
    .product-info {
        padding: 1rem 0 !important;
    }
    
    .cart-actions {
        flex-direction: column;
    }
}
</style>

<?php include 'includes/footer.php'; ?>