<?php
include 'includes/config.php';
include 'includes/header.php';

// Get product ID from URL
$product_id = $_GET['id'] ?? 0;

// Fetch product details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$product) {
    echo "<div class='container' style='padding: 2rem; text-align: center;'><h2>Product not found</h2></div>";
    include 'includes/footer.php';
    exit;
}

// Define available colors for each iPhone model
if (stripos($product['name'], 'Pro') !== false) {
    $colorOptions = [
        ['value' => 'natural', 'name' => 'Titanium Natural', 'color' => '#8B8B8B'],
        ['value' => 'blue', 'name' => 'Titanium Blue', 'color' => '#0071e3'],
        ['value' => 'white', 'name' => 'Titanium White', 'color' => '#F5F5F7'],
        ['value' => 'black', 'name' => 'Titanium Black', 'color' => '#1D1D1F']
    ];
} else {
    $colorOptions = [
        ['value' => 'black', 'name' => 'Black', 'color' => '#1D1D1F'],
        ['value' => 'blue', 'name' => 'Blue', 'color' => '#0071e3'],
        ['value' => 'green', 'name' => 'Green', 'color' => '#4CD964'],
        ['value' => 'pink', 'name' => 'Pink', 'color' => '#FF2D55'],
        ['value' => 'yellow', 'name' => 'Yellow', 'color' => '#FFCC00']
    ];
}
?>

<div class="container" style="padding: 2rem 0;">
    <div class="product-detail">
        <div class="product-gallery" style="flex: 1;">
            <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>" 
                 style="width: 100%; max-width: 500px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        </div>
        
        <div class="product-info" style="flex: 1; padding: 0 2rem;">
            <h1 style="font-size: 2.5rem; margin-bottom: 1rem; color: var(--text-color);"><?php echo $product['name']; ?></h1>
            <p class="product-description" style="font-size: 1.2rem; margin-bottom: 1.5rem; color: var(--light-text);">
                <?php echo $product['description']; ?>
            </p>
            
            <div class="price-section" style="margin-bottom: 1.5rem;">
                <h2 style="font-size: 2rem; color: var(--primary-color);">Rs<?php echo number_format($product['price'], 2); ?></h2>
                <p style="color: var(--light-text);">In Stock: <?php echo $product['stock']; ?> units</p>
            </div>
            
            <!-- Color Customization Section -->
            <div class="color-customization" style="margin-bottom: 2rem; padding: 1.5rem; background: #f8f9fa; border-radius: 10px;">
                <h3 style="margin-bottom: 1rem; color: var(--text-color);">Choose Your Color</h3>
                <p style="color: var(--light-text); margin-bottom: 1.5rem;">Select a color to see how it looks</p>
                
                <div class="color-options" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
                    <?php foreach ($colorOptions as $index => $colorOption): ?>
                    <div class="color-option <?php echo $index === 0 ? 'active' : ''; ?>" 
                         data-color="<?php echo $colorOption['value']; ?>"
                         data-color-name="<?php echo $colorOption['name']; ?>"
                         style="text-align: center; cursor: pointer; transition: all 0.3s ease;">
                        <div class="color-swatch" 
                             style="width: 60px; height: 60px; background: <?php echo $colorOption['color']; ?>; border-radius: 50%; border: 3px solid <?php echo $index === 0 ? 'var(--primary-color)' : 'transparent'; ?>; margin-bottom: 0.5rem; transition: all 0.3s ease;"></div>
                        <div class="color-name" style="font-size: 0.8rem; color: var(--text-color);"><?php echo $colorOption['name']; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- iPhone Preview -->
                <div class="iphone-preview" style="text-align: center; padding: 2rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; margin-bottom: 1.5rem;">
                    <div class="iphone-mockup" 
                         style="width: 220px; height: 450px; background: <?php echo $colorOptions[0]['color']; ?>; margin: 0 auto; border-radius: 40px; padding: 20px; position: relative; box-shadow: 0 20px 40px rgba(0,0,0,0.3); transition: all 0.5s ease;">
                        
                        <!-- Screen -->
                        <div style="background: #1D1D1F; width: 100%; height: 100%; border-radius: 30px; display: flex; flex-direction: column; align-items: center; justify-content: center; color: white; overflow: hidden;">
                            <!-- Dynamic Wallpaper based on color -->
                            <div class="wallpaper" style="width: 100%; height: 100%; background: linear-gradient(45deg, #0071e3, #00c2ff); display: flex; align-items: center; justify-content: center; flex-direction: column;">
                                <div style="font-size: 1.5rem; font-weight: bold; margin-bottom: 1rem;"><?php echo $product['name']; ?></div>
                                <div style="font-size: 1rem; opacity: 0.9;" id="preview-color-name"><?php echo $colorOptions[0]['name']; ?></div>
                            </div>
                        </div>
                        
                        <!-- Dynamic Camera Bump Color -->
                        <div class="camera-bump" style="position: absolute; top: 20px; left: 50%; transform: translateX(-50%); width: 80px; height: 30px; background: <?php echo $colorOptions[0]['color']; ?>; border-radius: 15px; transition: all 0.5s ease;"></div>
                    </div>
                </div>
                
                <!-- Selected Color Display -->
                <div class="selected-color-info" style="text-align: center; padding: 1rem; background: white; border-radius: 8px; border: 2px solid var(--primary-color);">
                    <div style="font-size: 1.1rem; font-weight: bold; color: var(--primary-color);" id="selected-color-text">
                        Selected: <?php echo $colorOptions[0]['name']; ?>
                    </div>
                    <div style="font-size: 0.9rem; color: var(--light-text); margin-top: 0.5rem;">
                        This color will be added to your cart
                    </div>
                </div>
            </div>

            <!-- Product Actions -->
            <div class="product-actions" style="margin-bottom: 2rem;">
                <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 1rem;">
                    <label for="quantity" style="font-weight: bold;">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" 
                           style="padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px; width: 80px;">
                </div>
                <button class="btn btn-primary add-to-cart-detail" 
                        data-product-id="<?php echo $product['id']; ?>"
                        data-color="<?php echo $colorOptions[0]['value']; ?>"
                        data-color-name="<?php echo $colorOptions[0]['name']; ?>"
                        style="padding: 1rem 2rem; background: var(--primary-color); color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 1.1rem; margin-right: 1rem;">
                    Add to Cart with Selected Color
                </button>
                <a href="products.php" class="btn btn-secondary" 
                   style="padding: 1rem 2rem; background: #ccc; color: var(--text-color); text-decoration: none; border-radius: 5px; display: inline-block;">
                    Back to Products
                </a>
            </div>
            
            <!-- Product Specifications -->
            <div class="specifications">
                <h3 style="margin-bottom: 1rem; color: var(--text-color);">Specifications</h3>
                <div id="specifications-content">
                    <!-- Specifications will be loaded via AJAX -->
                    <p>Loading specifications...</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    <div class="related-products" style="margin-top: 4rem;">
        <h2 style="text-align: center; margin-bottom: 2rem; color: var(--text-color);">Related Products</h2>
        <div id="related-products-container" class="products-grid">
            <!-- Related products will be loaded via AJAX -->
        </div>
    </div>
</div>

<script>
// Color Customization Functionality
function initializeColorCustomizer() {
    const colorOptions = document.querySelectorAll('.color-option');
    const iphoneMockup = document.querySelector('.iphone-mockup');
    const cameraBump = document.querySelector('.camera-bump');
    const previewColorName = document.getElementById('preview-color-name');
    const selectedColorText = document.getElementById('selected-color-text');
    
    // Wallpaper colors for different iPhone colors
    const wallpaperColors = {
        'natural': ['#8B8B8B', '#A0A0A0'],
        'blue': ['#0071e3', '#00c2ff'],
        'white': ['#F5F5F7', '#E8E8E8'],
        'black': ['#1D1D1F', '#2C2C2E'],
        'green': ['#4CD964', '#34C759'],
        'pink': ['#FF2D55', '#FF375F'],
        'yellow': ['#FFCC00', '#FFD60A']
    };
    
    colorOptions.forEach(option => {
        option.addEventListener('click', function() {
            // Remove active class from all options
            colorOptions.forEach(opt => {
                const swatch = opt.querySelector('.color-swatch');
                swatch.style.borderColor = 'transparent';
                opt.style.transform = 'scale(1)';
            });
            
            // Add active class to clicked option
            const swatch = this.querySelector('.color-swatch');
            swatch.style.borderColor = 'var(--primary-color)';
            this.style.transform = 'scale(1.05)';
            
            // Get selected color data
            const color = this.getAttribute('data-color');
            const colorName = this.getAttribute('data-color-name');
            const colorValue = swatch.style.backgroundColor;
            
            // Update iPhone mockup with smooth animation
            iphoneMockup.style.transform = 'scale(1.02) rotate(2deg)';
            cameraBump.style.transform = 'translateX(-50%) scale(1.1)';
            
            // Change iPhone body color
            iphoneMockup.style.background = colorValue;
            cameraBump.style.background = colorValue;
            
            // Change wallpaper based on color
            const wallpaperGradient = wallpaperColors[color] || ['#0071e3', '#00c2ff'];
            const wallpaper = document.querySelector('.wallpaper');
            wallpaper.style.background = `linear-gradient(45deg, ${wallpaperGradient[0]}, ${wallpaperGradient[1]})`;
            
            // Update text displays
            previewColorName.textContent = colorName;
            selectedColorText.textContent = `Selected: ${colorName}`;
            
            // Add subtle animation
            setTimeout(() => {
                iphoneMockup.style.transform = 'scale(1) rotate(0deg)';
                cameraBump.style.transform = 'translateX(-50%) scale(1)';
            }, 300);
            
            // Add to cart with color information
            updateAddToCartButton(color, colorName);
        });
    });
}

function updateAddToCartButton(color, colorName) {
    const addToCartButton = document.querySelector('.add-to-cart-detail');
    addToCartButton.setAttribute('data-color', color);
    addToCartButton.setAttribute('data-color-name', colorName);
}

// Enhanced add to cart function with color
function addToCartWithColor(productId, quantity = 1) {
    const addToCartButton = document.querySelector('.add-to-cart-detail');
    const color = addToCartButton.getAttribute('data-color') || 'default';
    const colorName = addToCartButton.getAttribute('data-color-name') || 'Default Color';
    const productName = '<?php echo $product['name']; ?>';
    
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'cart-handler.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if(this.status === 200) {
            try {
                const response = JSON.parse(this.responseText);
                if(response.success) {
                    showNotification(`✅ ${colorName} ${productName} added to cart!`, 'success');
                    updateCartCount(response.cartCount);
                } else {
                    showNotification(response.message || 'Failed to add product to cart', 'error');
                }
            } catch(e) {
                console.error('Error:', e);
                showNotification('An error occurred', 'error');
            }
        }
    };
    
    xhr.send('action=add&product_id=' + productId + '&quantity=' + quantity + '&color=' + encodeURIComponent(color));
}

function loadProductSpecifications(productId) {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'ajax-handler.php?action=get_specifications&product_id=' + productId, true);
    
    xhr.onload = function() {
        if(this.status === 200) {
            document.getElementById('specifications-content').innerHTML = this.responseText;
        }
    }
    
    xhr.send();
}

function loadRelatedProducts(currentProductId, category) {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'ajax-handler.php?action=get_related_products&current_id=' + currentProductId + '&category=' + category, true);
    
    xhr.onload = function() {
        if(this.status === 200) {
            document.getElementById('related-products-container').innerHTML = this.responseText;
            
            // Add event listeners to new add to cart buttons
            document.querySelectorAll('#related-products-container .add-to-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.getAttribute('data-product-id');
                    addToCart(productId);
                });
            });
        }
    }
    
    xhr.send();
}

// Enhanced add to cart function with quantity
function addToCart(productId, quantity = 1) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'cart-handler.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if(this.status === 200) {
            const response = JSON.parse(this.responseText);
            if(response.success) {
                showNotification('Product added to cart!', 'success');
                updateCartCount(response.cartCount);
            } else {
                showNotification(response.message || 'Failed to add product to cart', 'error');
            }
        }
    };
    
    xhr.send('action=add&product_id=' + productId + '&quantity=' + quantity);
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Initialize color customizer
    initializeColorCustomizer();
    
    // Load product specifications via AJAX
    loadProductSpecifications(<?php echo $product_id; ?>);
    
    // Load related products
    loadRelatedProducts(<?php echo $product_id; ?>, '<?php echo $product['category']; ?>');
    
    // Add to cart functionality with color
    document.querySelector('.add-to-cart-detail').addEventListener('click', function() {
        const productId = this.getAttribute('data-product-id');
        const quantity = document.getElementById('quantity').value;
        addToCartWithColor(productId, quantity);
    });
});
</script>

<style>
.product-detail {
    display: flex;
    flex-wrap: wrap;
    gap: 2rem;
}

.color-option:hover {
    transform: translateY(-2px);
    transition: all 0.3s ease;
}

@media (max-width: 768px) {
    .product-detail {
        flex-direction: column;
    }
    
    .product-info {
        padding: 0 !important;
    }
    
    .color-options {
        justify-content: center;
    }
    
    .iphone-mockup {
        width: 180px !important;
        height: 360px !important;
    }
}
</style>

<?php include 'includes/footer.php'; ?>