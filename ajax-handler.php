<?php
include 'includes/config.php';

header('Content-Type: text/html; charset=utf-8');

$action = $_GET['action'] ?? '';

switch($action) {
    case 'get_featured_products':
        getFeaturedProducts();
        break;
    case 'load_xml':
        loadXMLData();
        break;
    case 'load_json':
        loadJSONData();
        break;
    case 'search_products':
        searchProducts();
        break;
    case 'get_specifications':
        getProductSpecifications();
        break;
    case 'get_related_products':
        getRelatedProducts();
        break;
    case 'export_products_xml':
        exportProductsXML();
        break;
    case 'export_products_json':
        exportProductsJSON();
        break;
    default:
        echo "Invalid action";
        break;
}

function getFeaturedProducts() {
    global $pdo;
    
    $stmt = $pdo->query("SELECT * FROM products ORDER BY price DESC LIMIT 3");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $html = '';
    foreach($products as $product) {
        $html .= '
        <div class="product-card">
            <div class="product-image">
                <img src="' . $product['image_url'] . '" alt="' . $product['name'] . '" onerror="this.src=\'https://via.placeholder.com/300x300/0071e3/ffffff?text=iPhone\'">
            </div>
            <div class="product-info">
                <h3>' . $product['name'] . '</h3>
                <p class="product-description">' . substr($product['description'], 0, 100) . '...</p>
                <p class="price">Rs' . number_format($product['price'], 2) . '</p>
                <div class="product-actions">
                    <a href="product-detail.php?id=' . $product['id'] . '" class="btn btn-primary">View Details</a>
                    <button class="btn btn-secondary add-to-cart" data-product-id="' . $product['id'] . '">Add to Cart</button>
                </div>
            </div>
        </div>
        ';
    }
    
    echo $html;
}

function loadXMLData() {
    if(!file_exists('data/products.xml')) {
        echo '<p style="color: red;">XML file not found</p>';
        return;
    }
    
    $xml = simplexml_load_file('data/products.xml');
    
    if(!$xml) {
        echo '<p style="color: red;">Error loading XML file</p>';
        return;
    }
    
    $html = '<h3 style="color: var(--primary-color); margin-bottom: 1.5rem;">Product Data from XML</h3><div class="xml-products">';
    
    foreach($xml->product as $product) {
        // FIXED: Check if specs exist before accessing them
        $display = 'Super Retina XDR Display';
        $chip = 'A-series Bionic Chip';
        $storage = '128GB/256GB/512GB';
        $camera = 'Advanced Camera System';
        
        // Check if specs exist and get values
        if(isset($product->specs) && $product->specs->count() > 0) {
            $display = isset($product->specs->display) ? (string)$product->specs->display : $display;
            $chip = isset($product->specs->chip) ? (string)$product->specs->chip : $chip;
            $storage = isset($product->specs->storage) ? (string)$product->specs->storage : $storage;
            $camera = isset($product->specs->camera) ? (string)$product->specs->camera : $camera;
        }
        
        $html .= '
        <div class="data-product" style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 1.5rem; margin-bottom: 1rem; background: #fafafa;">
            <h4 style="color: var(--text-color); margin-bottom: 1rem;">' . $product->name . ' <span style="background: var(--primary-color); color: white; padding: 0.25rem 0.5rem; border-radius: 3px; font-size: 0.8rem; margin-left: 0.5rem;">XML</span></h4>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div>
                    <p><strong>Price:</strong> Rs' . $product->price . '</p>
                    <p><strong>Category:</strong> <span style="text-transform: capitalize;">' . $product['category'] . '</span></p>
                    <p><strong>Stock:</strong> ' . $product->stock . ' units</p>
                </div>
                <div class="specs">
                    <h5 style="margin-bottom: 0.5rem; color: var(--text-color);">Specifications:</h5>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="padding: 0.25rem 0;">📱 Display: ' . $display . '</li>
                        <li style="padding: 0.25rem 0;">⚡ Chip: ' . $chip . '</li>
                        <li style="padding: 0.25rem 0;">💾 Storage: ' . $storage . '</li>
                        <li style="padding: 0.25rem 0;">📸 Camera: ' . $camera . '</li>
                    </ul>
                </div>
            </div>
        </div>
        ';
    }
    
    $html .= '</div>';
    echo $html;
}

function loadJSONData() {
    if(!file_exists('data/products.json')) {
        echo '<p style="color: red;">JSON file not found</p>';
        return;
    }
    
    $json = file_get_contents('data/products.json');
    $productsData = json_decode($json, true);
    
    if(!$productsData || !isset($productsData['products'])) {
        echo '<p style="color: red;">Error loading JSON file or invalid format</p>';
        return;
    }
    
    $html = '<h3 style="color: var(--primary-color); margin-bottom: 1.5rem;">Product Data from JSON</h3><div class="json-products">';
    
    foreach($productsData['products'] as $product) {
        // FIXED: Check if specs exist before accessing them
        $display = 'Super Retina XDR Display';
        $chip = 'A-series Bionic Chip';
        $storage = '128GB/256GB/512GB';
        $camera = 'Advanced Camera System';
        
        // Check if specs exist and get values
        if(isset($product['specs']) && is_array($product['specs'])) {
            $display = isset($product['specs']['display']) ? $product['specs']['display'] : $display;
            $chip = isset($product['specs']['chip']) ? $product['specs']['chip'] : $chip;
            $storage = isset($product['specs']['storage']) ? $product['specs']['storage'] : $storage;
            $camera = isset($product['specs']['camera']) ? $product['specs']['camera'] : $camera;
        }
        
        $html .= '
        <div class="data-product" style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 1.5rem; margin-bottom: 1rem; background: #fafafa;">
            <h4 style="color: var(--text-color); margin-bottom: 1rem;">' . $product['name'] . ' <span style="background: #34c759; color: white; padding: 0.25rem 0.5rem; border-radius: 3px; font-size: 0.8rem; margin-left: 0.5rem;">JSON</span></h4>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div>
                    <p><strong>Price:</strong> Rs' . $product['price'] . '</p>
                    <p><strong>Category:</strong> <span style="text-transform: capitalize;">' . $product['category'] . '</span></p>
                    <p><strong>Stock:</strong> ' . $product['stock'] . ' units</p>
                </div>
                <div class="specs">
                    <h5 style="margin-bottom: 0.5rem; color: var(--text-color);">Specifications:</h5>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="padding: 0.25rem 0;">📱 Display: ' . $display . '</li>
                        <li style="padding: 0.25rem 0;">⚡ Chip: ' . $chip . '</li>
                        <li style="padding: 0.25rem 0;">💾 Storage: ' . $storage . '</li>
                        <li style="padding: 0.25rem 0;">📸 Camera: ' . $camera . '</li>
                    </ul>
                </div>
            </div>
        </div>
        ';
    }
    
    $html .= '</div>';
    echo $html;
}

function searchProducts() {
    global $pdo;
    
    $searchTerm = $_GET['term'] ?? '';
    
    if(empty($searchTerm)) {
        echo '<p style="text-align: center; color: var(--light-text); padding: 2rem;">Please enter a search term</p>';
        return;
    }
    
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ?");
    $searchPattern = "%$searchTerm%";
    $stmt->execute([$searchPattern, $searchPattern]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo '<p style="margin-bottom: 1rem; color: var(--text-color);">Search results for: "<strong>' . htmlspecialchars($searchTerm) . '</strong>"</p>';
    
    if(empty($products)) {
        echo '<div style="text-align: center; padding: 2rem; color: var(--light-text);">No products found matching your search.</div>';
        return;
    }
    
    echo '<div class="products-grid">';
    foreach($products as $product) {
        echo '
        <div class="product-card">
            <div class="product-image">
                <img src="' . $product['image_url'] . '" alt="' . $product['name'] . '" onerror="this.src=\'https://via.placeholder.com/300x300/0071e3/ffffff?text=iPhone\'">
            </div>
            <div class="product-info">
                <h3>' . $product['name'] . '</h3>
                <p class="product-description">' . substr($product['description'], 0, 100) . '...</p>
                <p class="price">Rs' . number_format($product['price'], 2) . '</p>
                <div class="product-actions">
                    <a href="product-detail.php?id=' . $product['id'] . '" class="btn btn-primary">View Details</a>
                    <button class="btn btn-secondary add-to-cart" data-product-id="' . $product['id'] . '">Add to Cart</button>
                </div>
            </div>
        </div>
        ';
    }
    echo '</div>';
}

function getProductSpecifications() {
    global $pdo;
    
    $product_id = $_GET['product_id'] ?? 0;
    
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$product) {
        echo '<p>Specifications not available</p>';
        return;
    }
    
    // Generate specifications based on product name and category
    $specs = generateSpecifications($product);
    
    $html = '<div class="specs-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">';
    
    foreach($specs as $category => $items) {
        $html .= '
        <div class="spec-category">
            <h4 style="color: var(--primary-color); margin-bottom: 0.5rem; border-bottom: 2px solid var(--accent-color); padding-bottom: 0.5rem;">' . $category . '</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">';
        
        foreach($items as $key => $value) {
            $html .= '<li style="padding: 0.5rem 0; border-bottom: 1px solid #f0f0f0;"><strong>' . $key . ':</strong> ' . $value . '</li>';
        }
        
        $html .= '</ul></div>';
    }
    
    $html .= '</div>';
    
    echo $html;
}

function getRelatedProducts() {
    global $pdo;
    
    $current_id = $_GET['current_id'] ?? 0;
    $category = $_GET['category'] ?? '';
    
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 3");
    $stmt->execute([$category, $current_id]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if(empty($products)) {
        // If no related products in same category, get random products
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id != ? ORDER BY RAND() LIMIT 3");
        $stmt->execute([$current_id]);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    if(empty($products)) {
        echo '<p style="text-align: center; color: var(--light-text); padding: 2rem;">No related products found.</p>';
        return;
    }
    
    foreach($products as $product) {
        echo '
        <div class="product-card">
            <div class="product-image">
                <img src="' . $product['image_url'] . '" alt="' . $product['name'] . '" onerror="this.src=\'https://via.placeholder.com/300x300/0071e3/ffffff?text=iPhone\'">
            </div>
            <div class="product-info">
                <h3>' . $product['name'] . '</h3>
                <p class="price">Rs' . number_format($product['price'], 2) . '</p>
                <div class="product-actions">
                    <a href="product-detail.php?id=' . $product['id'] . '" class="btn btn-primary">View Details</a>
                    <button class="btn btn-secondary add-to-cart" data-product-id="' . $product['id'] . '">Add to Cart</button>
                </div>
            </div>
        </div>
        ';
    }
}

function generateSpecifications($product) {
    $specs = [];
    
    // Display specs based on product category
    if(stripos($product['name'], 'Pro') !== false) {
        $specs['Display'] = [
            'Screen Size' => '6.1-inch (iPhone 15 Pro) / 6.7-inch (Pro Max)',
            'Technology' => 'Super Retina XDR display',
            'Resolution' => '2556x1179 pixels (Pro) / 2796x1290 pixels (Pro Max)',
            'Features' => 'ProMotion, Always-On, HDR'
        ];
        
        $specs['Chip'] = [
            'Processor' => 'A17 Pro chip',
            'CPU' => '6-core CPU',
            'GPU' => '6-core GPU',
            'Neural Engine' => '16-core Neural Engine'
        ];
        
        $specs['Camera'] = [
            'Main Camera' => '48MP Main camera',
            'Telephoto' => '12MP Telephoto (3x or 5x optical zoom)',
            'Ultra Wide' => '12MP Ultra Wide',
            'Features' => 'Night mode, ProRAW, ProRes video'
        ];
    } else {
        $specs['Display'] = [
            'Screen Size' => '6.1-inch',
            'Technology' => 'Super Retina XDR display',
            'Resolution' => '2556x1179 pixels',
            'Features' => 'HDR, True Tone'
        ];
        
        $specs['Chip'] = [
            'Processor' => 'A16 Bionic chip',
            'CPU' => '6-core CPU',
            'GPU' => '5-core GPU',
            'Neural Engine' => '16-core Neural Engine'
        ];
        
        $specs['Camera'] = [
            'Main Camera' => '48MP Main camera',
            'Ultra Wide' => '12MP Ultra Wide',
            'Features' => 'Night mode, Smart HDR'
        ];
    }
    
    $specs['Storage'] = [
        'Capacity' => '128GB / 256GB / 512GB / 1TB',
        'Type' => 'NVMe SSD'
    ];
    
    $specs['Battery'] = [
        'Type' => 'Built-in rechargeable lithium-ion',
        'Usage' => 'Up to 20 hours video playback',
        'Charging' => 'Fast charging, MagSafe, Qi wireless'
    ];
    
    return $specs;
}

function exportProductsXML() {
    global $pdo;
    
    $stmt = $pdo->query("SELECT * FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><products></products>');
    
    foreach($products as $product) {
        $productNode = $xml->addChild('product');
        $productNode->addAttribute('id', $product['id']);
        $productNode->addAttribute('category', $product['category']);
        
        $productNode->addChild('name', htmlspecialchars($product['name']));
        $productNode->addChild('description', htmlspecialchars($product['description']));
        $productNode->addChild('price', $product['price']);
        $productNode->addChild('image_url', $product['image_url']);
        $productNode->addChild('stock', $product['stock']);
        
        $specs = $productNode->addChild('specifications');
        $specs->addChild('display', 'Super Retina XDR Display');
        $specs->addChild('chip', 'A-series Bionic Chip');
        $specs->addChild('storage', '128GB/256GB/512GB');
        $specs->addChild('camera', 'Advanced Camera System');
    }
    
    header('Content-Type: application/xml');
    header('Content-Disposition: attachment; filename="products_export.xml"');
    echo $xml->asXML();
    exit;
}

function exportProductsJSON() {
    global $pdo;
    
    $stmt = $pdo->query("SELECT * FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $exportData = [
        'export_date' => date('Y-m-d H:i:s'),
        'total_products' => count($products),
        'products' => $products
    ];
    
    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="products_export.json"');
    echo json_encode($exportData, JSON_PRETTY_PRINT);
    exit;
}
?>