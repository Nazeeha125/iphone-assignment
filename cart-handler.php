<?php
include 'includes/config.php';

header('Content-Type: application/json');

// Initialize cart if not exists
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_POST['action'] ?? '';

switch($action) {
    case 'add':
        addToCart();
        break;
    case 'update':
        updateCart();
        break;
    case 'remove':
        removeFromCart();
        break;
    case 'clear':
        clearCart();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function addToCart() {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity'] ?? 1);
    
    if($product_id <= 0 || $quantity <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product or quantity']);
        return;
    }
    
    // Check if product exists and has stock
    global $pdo;
    $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if(!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        return;
    }
    
    // Check stock availability
    $current_quantity = $_SESSION['cart'][$product_id] ?? 0;
    $new_quantity = $current_quantity + $quantity;
    
    if($new_quantity > $product['stock']) {
        echo json_encode(['success' => false, 'message' => 'Not enough stock available']);
        return;
    }
    
    // Add to cart
    $_SESSION['cart'][$product_id] = $new_quantity;
    
    echo json_encode([
        'success' => true,
        'message' => 'Product added to cart',
        'cartCount' => array_sum($_SESSION['cart']),
        'productId' => $product_id,
        'quantity' => $new_quantity
    ]);
}

function updateCart() {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity'] ?? 1);
    
    if($product_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product']);
        return;
    }
    
    if($quantity <= 0) {
        // Remove if quantity is 0 or less
        unset($_SESSION['cart'][$product_id]);
    } else {
        // Check stock availability
        global $pdo;
        $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();
        
        if($product && $quantity <= $product['stock']) {
            $_SESSION['cart'][$product_id] = $quantity;
        } else {
            echo json_encode(['success' => false, 'message' => 'Not enough stock available']);
            return;
        }
    }
    
    // Calculate total
    $total = calculateCartTotal();
    
    echo json_encode([
        'success' => true,
        'cartCount' => array_sum($_SESSION['cart']),
        'total' => $total
    ]);
}

function removeFromCart() {
    $product_id = intval($_POST['product_id']);
    
    if($product_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product']);
        return;
    }
    
    // Remove from cart
    unset($_SESSION['cart'][$product_id]);
    
    // Calculate total
    $total = calculateCartTotal();
    
    echo json_encode([
        'success' => true,
        'message' => 'Product removed from cart',
        'cartCount' => array_sum($_SESSION['cart']),
        'total' => $total
    ]);
}

function clearCart() {
    $_SESSION['cart'] = [];
    
    echo json_encode([
        'success' => true,
        'message' => 'Cart cleared',
        'cartCount' => 0
    ]);
}

function calculateCartTotal() {
    if(empty($_SESSION['cart'])) {
        return 0;
    }
    
    global $pdo;
    $placeholders = str_repeat('?,', count($_SESSION['cart']) - 1) . '?';
    $stmt = $pdo->prepare("SELECT id, price FROM products WHERE id IN ($placeholders)");
    $stmt->execute(array_keys($_SESSION['cart']));
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $total = 0;
    foreach($products as $product) {
        $quantity = $_SESSION['cart'][$product['id']];
        $total += $product['price'] * $quantity;
    }
    
    return $total;
}
?>