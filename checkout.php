<?php
include 'includes/config.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if cart is empty
if(empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

$error = '';
$success = '';

// Process checkout
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $zip = trim($_POST['zip']);
    $payment_method = $_POST['payment_method'];
    
    // Validation
    if(empty($name) || empty($email) || empty($address) || empty($city) || empty($zip)) {
        $error = "All fields are required";
    } else {
        // Calculate total
        $total = 0;
        $placeholders = str_repeat('?,', count($_SESSION['cart']) - 1) . '?';
        $stmt = $pdo->prepare("SELECT id, price, stock FROM products WHERE id IN ($placeholders)");
        $stmt->execute(array_keys($_SESSION['cart']));
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Check stock and calculate total
        $out_of_stock = [];
        foreach($products as $product) {
            $quantity = $_SESSION['cart'][$product['id']];
            if($quantity > $product['stock']) {
                $out_of_stock[] = $product['id'];
            }
            $total += $product['price'] * $quantity;
        }
        
        if(!empty($out_of_stock)) {
            $error = "Some items in your cart are out of stock. Please update your cart.";
        } else {
            // Create order
            try {
                $pdo->beginTransaction();
                
                // Insert order
                $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')");
                $stmt->execute([$_SESSION['user_id'], $total]);
                $order_id = $pdo->lastInsertId();
                
                // Insert order items and update stock
                foreach($products as $product) {
                    $quantity = $_SESSION['cart'][$product['id']];
                    $price = $product['price'];
                    
                    // Insert order item
                    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$order_id, $product['id'], $quantity, $price]);
                    
                    // Update product stock
                    $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                    $stmt->execute([$quantity, $product['id']]);
                }
                
                $pdo->commit();
                
                // Clear cart
                $_SESSION['cart'] = [];
                
                $success = "Order placed successfully! Order ID: #" . $order_id;
                
            } catch(Exception $e) {
                $pdo->rollBack();
                $error = "Order failed: " . $e->getMessage();
            }
        }
    }
}

include 'includes/header.php';

// Get cart items for display
$cart_items = [];
$total_amount = 0;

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
    <h1 style="text-align: center; margin-bottom: 2rem; color: var(--text-color);">Checkout</h1>
    
    <?php if($error): ?>
        <div class="error-message" style="background: #ffebee; color: #c62828; padding: 1rem; border-radius: 5px; margin-bottom: 2rem; text-align: center;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <?php if($success): ?>
        <div class="success-message" style="background: #e8f5e8; color: #2e7d32; padding: 2rem; border-radius: 10px; margin-bottom: 2rem; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
            <h2 style="margin-bottom: 1rem;">🎉 Order Successful!</h2>
            <p style="font-size: 1.2rem; margin-bottom: 1rem;"><?php echo $success; ?></p>
            <p style="margin-bottom: 2rem;">Thank you for your purchase. You will receive a confirmation email shortly.</p>
            <div class="success-actions" style="display: flex; gap: 1rem; justify-content: center;">
                <a href="products.php" class="btn btn-primary" 
                   style="padding: 1rem 2rem; background: var(--primary-color); color: white; text-decoration: none; border-radius: 5px;">
                    Continue Shopping
                </a>
                <a href="index.php" class="btn btn-secondary" 
                   style="padding: 1rem 2rem; background: #ccc; color: var(--text-color); text-decoration: none; border-radius: 5px;">
                    Back to Home
                </a>
            </div>
        </div>
    <?php else: ?>
    
    <div class="checkout-container" style="display: grid; grid-template-columns: 1fr 400px; gap: 3rem;">
        <!-- Checkout Form -->
        <div class="checkout-form">
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <h2 style="margin-bottom: 1.5rem; color: var(--text-color);">Shipping Information</h2>
                
                <form method="POST" action="checkout.php" id="checkout-form">
                    <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required 
                                   style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem; margin-top: 0.5rem;"
                                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required 
                                   style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem; margin-top: 0.5rem;"
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label for="address">Shipping Address *</label>
                        <textarea id="address" name="address" required 
                                  style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem; margin-top: 0.5rem; height: 100px; resize: vertical;"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                        <div class="form-group">
                            <label for="city">City *</label>
                            <input type="text" id="city" name="city" required 
                                   style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem; margin-top: 0.5rem;"
                                   value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="zip">ZIP Code *</label>
                            <input type="text" id="zip" name="zip" required 
                                   style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem; margin-top: 0.5rem;"
                                   value="<?php echo isset($_POST['zip']) ? htmlspecialchars($_POST['zip']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 2rem;">
                        <label for="payment_method">Payment Method *</label>
                        <select id="payment_method" name="payment_method" required 
                                style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem; margin-top: 0.5rem;">
                            <option value="">Select Payment Method</option>
                            <option value="credit_card" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'credit_card') ? 'selected' : ''; ?>>Credit Card</option>
                            <option value="paypal" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'paypal') ? 'selected' : ''; ?>>PayPal</option>
                            <option value="apple_pay" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'apple_pay') ? 'selected' : ''; ?>>Apple Pay</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" 
                            style="width: 100%; padding: 1.5rem; background: var(--primary-color); color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 1.2rem; font-weight: bold;">
                        Place Order - Rs<?php echo number_format($total_amount, 2); ?>
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="order-summary">
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); position: sticky; top: 2rem;">
                <h2 style="margin-bottom: 1.5rem; color: var(--text-color);">Order Summary</h2>
                
                <div class="order-items" style="margin-bottom: 1.5rem;">
                    <?php foreach($cart_items as $item): ?>
                        <div class="order-item" style="display: flex; justify-content: between; align-items: center; padding: 1rem 0; border-bottom: 1px solid #f0f0f0;">
                            <div style="flex: 1;">
                                <h4 style="margin: 0; color: var(--text-color); font-size: 0.9rem;"><?php echo $item['product']['name']; ?></h4>
                                <p style="margin: 0; color: var(--light-text); font-size: 0.8rem;">Qty: <?php echo $item['quantity']; ?></p>
                            </div>
                            <span style="font-weight: bold; color: var(--text-color);">$<?php echo number_format($item['subtotal'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="order-totals">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>Subtotal:</span>
                        <span>Rs<?php echo number_format($total_amount, 2); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>Shipping:</span>
                        <span>Rs0.00</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>Tax:</span>
                        <span>Rs0.00</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 1.2rem; padding-top: 1rem; border-top: 2px solid var(--accent-color);">
                        <span>Total:</span>
                        <span>Rs<?php echo number_format($total_amount, 2); ?></span>
                    </div>
                </div>
                
                <div style="margin-top: 2rem;">
                    <a href="cart.php" class="btn btn-secondary" 
                       style="display: block; text-align: center; padding: 1rem; background: #ccc; color: var(--text-color); text-decoration: none; border-radius: 5px;">
                        ← Back to Cart
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
@media (max-width: 968px) {
    .checkout-container {
        grid-template-columns: 1fr !important;
    }
    
    .order-summary {
        order: -1;
    }
}

.form-group label {
    font-weight: bold;
    color: var(--text-color);
    display: block;
}
</style>

<script>
// Form validation
document.getElementById('checkout-form').addEventListener('submit', function(e) {
    const requiredFields = this.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if(!field.value.trim()) {
            field.style.borderColor = 'red';
            isValid = false;
        } else {
            field.style.borderColor = '#ddd';
        }
    });
    
    if(!isValid) {
        e.preventDefault();
        alert('Please fill in all required fields');
    }
});
</script>

<?php include 'includes/footer.php'; ?>