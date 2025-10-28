<?php
include 'includes/config.php';
include 'includes/header.php';

// Get products from database
$stmt = $pdo->query("SELECT * FROM products ORDER BY price DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container" style="padding: 2rem 0;">
    <h1 style="text-align: center; margin-bottom: 2rem; color: var(--text-color);">All iPhone Models</h1>
    
    <!-- Filter Section -->
    <div class="filters" style="margin-bottom: 2rem; display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
        <button class="filter-btn active" data-category="all" style="padding: 0.75rem 1.5rem; background: var(--primary-color); color: white; border: none; border-radius: 5px; cursor: pointer;">All Products</button>
        <button class="filter-btn" data-category="flagship" style="padding: 0.75rem 1.5rem; background: #ccc; color: var(--text-color); border: none; border-radius: 5px; cursor: pointer;">Flagship</button>
        <button class="filter-btn" data-category="standard" style="padding: 0.75rem 1.5rem; background: #ccc; color: var(--text-color); border: none; border-radius: 5px; cursor: pointer;">Standard</button>
        <button class="filter-btn" data-category="budget" style="padding: 0.75rem 1.5rem; background: #ccc; color: var(--text-color); border: none; border-radius: 5px; cursor: pointer;">Budget</button>
    </div>
    
    <div id="products-container" class="products-grid">
        <?php foreach($products as $product): ?>
            <div class="product-card" data-category="<?php echo $product['category']; ?>">
                <div class="product-image">
                    <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>" onerror="this.src='https://via.placeholder.com/300x300?text=iPhone'">
                </div>
                <div class="product-info">
                    <h3><?php echo $product['name']; ?></h3>
                    <p class="product-description"><?php echo $product['description']; ?></p>
                    <p class="price">Rs<?php echo number_format($product['price'], 2); ?></p>
                    <p class="stock">In Stock: <?php echo $product['stock']; ?></p>
                    <div class="product-actions">
                        <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">View Details</a>
                        <button class="btn btn-secondary add-to-cart" data-product-id="<?php echo $product['id']; ?>">Add to Cart</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
// Filter products by category
document.querySelectorAll('.filter-btn').forEach(button => {
    button.addEventListener('click', function() {
        const category = this.getAttribute('data-category');
        
        // Update active button
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.style.background = '#ccc';
            btn.style.color = 'var(--text-color)';
        });
        this.style.background = 'var(--primary-color)';
        this.style.color = 'white';
        
        // Filter products
        const products = document.querySelectorAll('.product-card');
        products.forEach(product => {
            if(category === 'all' || product.getAttribute('data-category') === category) {
                product.style.display = 'block';
            } else {
                product.style.display = 'none';
            }
        });
    });
});

// Add to cart functionality
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function() {
        const productId = this.getAttribute('data-product-id');
        addToCart(productId);
    });
});
</script>

<?php include 'includes/footer.php'; ?>