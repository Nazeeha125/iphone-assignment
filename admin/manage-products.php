<?php
include '../includes/config.php';

// Check if user is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

// Handle product actions
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch($action) {
        case 'add_product':
            addProduct();
            break;
        case 'update_product':
            updateProduct();
            break;
        case 'delete_product':
            deleteProduct();
            break;
    }
}

function addProduct() {
    global $pdo;
    
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category = $_POST['category'];
    $stock = intval($_POST['stock']);
    $image_url = $_POST['image_url'] ?? 'images/default-iphone.jpg';
    
    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, category, stock, image_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $description, $price, $category, $stock, $image_url]);
    
    header('Location: manage-products.php?success=Product added successfully');
    exit();
}

function updateProduct() {
    global $pdo;
    
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category = $_POST['category'];
    $stock = intval($_POST['stock']);
    $image_url = $_POST['image_url'];
    
    $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, category = ?, stock = ?, image_url = ? WHERE id = ?");
    $stmt->execute([$name, $description, $price, $category, $stock, $image_url, $id]);
    
    header('Location: manage-products.php?success=Product updated successfully');
    exit();
}

function deleteProduct() {
    global $pdo;
    
    $id = intval($_POST['id']);
    
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    
    header('Location: manage-products.php?success=Product deleted successfully');
    exit();
}

// Get all products
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="admin-container" style="padding: 2rem 0;">
    <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 2rem;">
        <h1 style="color: var(--text-color); margin: 0;">Manage Products</h1>
        <button id="add-product-btn" class="btn btn-primary" 
                style="padding: 1rem 1.5rem; background: var(--primary-color); color: white; border: none; border-radius: 5px; cursor: pointer;">
            + Add New Product
        </button>
    </div>
    
    <?php if(isset($_GET['success'])): ?>
        <div class="success-message" style="background: #e8f5e8; color: #2e7d32; padding: 1rem; border-radius: 5px; margin-bottom: 2rem;">
            <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php endif; ?>
    
    <!-- Add/Edit Product Form -->
    <div id="product-form-container" style="display: none; background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 2rem;">
        <h2 id="form-title" style="margin-bottom: 1.5rem; color: var(--text-color);">Add New Product</h2>
        <form id="product-form" method="POST">
            <input type="hidden" id="product-id" name="id">
            <input type="hidden" id="form-action" name="action" value="add_product">
            
            <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div class="form-group">
                    <label for="name">Product Name *</label>
                    <input type="text" id="name" name="name" required 
                           style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                </div>
                <div class="form-group">
                    <label for="price">Price (Rs) *</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required 
                           style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                </div>
            </div>
            
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="description">Description *</label>
                <textarea id="description" name="description" required 
                          style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem; height: 100px; resize: vertical;"></textarea>
            </div>
            
            <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" required 
                            style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                        <option value="">Select Category</option>
                        <option value="flagship">Flagship</option>
                        <option value="standard">Standard</option>
                        <option value="budget">Budget</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="stock">Stock Quantity *</label>
                    <input type="number" id="stock" name="stock" min="0" required 
                           style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                </div>
            </div>
            
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="image_url">Image URL</label>
                <input type="url" id="image_url" name="image_url" 
                       style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;"
                       placeholder="https://example.com/image.jpg">
            </div>
            
            <div class="form-actions" style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" 
                        style="padding: 1rem 2rem; background: var(--primary-color); color: white; border: none; border-radius: 5px; cursor: pointer;">
                    Save Product
                </button>
                <button type="button" id="cancel-form" class="btn btn-secondary" 
                        style="padding: 1rem 2rem; background: #ccc; color: var(--text-color); border: none; border-radius: 5px; cursor: pointer;">
                    Cancel
                </button>
            </div>
        </form>
    </div>
    
    <!-- Products Table -->
    <div class="products-table" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        <h2 style="margin-bottom: 1.5rem; color: var(--text-color);">All Products</h2>
        
        <?php if(empty($products)): ?>
            <p style="color: var(--light-text); text-align: center; padding: 2rem;">No products found</p>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
                    <thead>
                        <tr style="background: var(--accent-color);">
                            <th style="padding: 1rem; text-align: left;">ID</th>
                            <th style="padding: 1rem; text-align: left;">Image</th>
                            <th style="padding: 1rem; text-align: left;">Name</th>
                            <th style="padding: 1rem; text-align: left;">Category</th>
                            <th style="padding: 1rem; text-align: left;">Price</th>
                            <th style="padding: 1rem; text-align: left;">Stock</th>
                            <th style="padding: 1rem; text-align: left;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $product): ?>
                            <tr style="border-bottom: 1px solid #f0f0f0;">
                                <td style="padding: 1rem;"><?php echo $product['id']; ?></td>
                                <td style="padding: 1rem;">
                                    <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>" 
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                </td>
                                <td style="padding: 1rem;">
                                    <strong><?php echo $product['name']; ?></strong>
                                    <p style="margin: 0; color: var(--light-text); font-size: 0.8rem;">
                                        <?php echo substr($product['description'], 0, 50) . '...'; ?>
                                    </p>
                                </td>
                                <td style="padding: 1rem;">
                                    <span style="text-transform: capitalize; padding: 0.25rem 0.5rem; background: #f0f0f0; border-radius: 3px;">
                                        <?php echo $product['category']; ?>
                                    </span>
                                </td>
                                <td style="padding: 1rem; font-weight: bold;">Rs<?php echo number_format($product['price'], 2); ?></td>
                                <td style="padding: 1rem;">
                                    <span style="color: <?php echo $product['stock'] < 10 ? '#ff3b30' : '#34c759'; ?>; font-weight: bold;">
                                        <?php echo $product['stock']; ?>
                                    </span>
                                </td>
                                <td style="padding: 1rem;">
                                    <div style="display: flex; gap: 0.5rem;">
                                        <button class="edit-btn" data-product='<?php echo json_encode($product); ?>'
                                                style="padding: 0.5rem 1rem; background: #0071e3; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 0.8rem;">
                                            Edit
                                        </button>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="delete_product">
                                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" onclick="return confirm('Are you sure you want to delete this product?')"
                                                    style="padding: 0.5rem 1rem; background: #ff3b30; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 0.8rem;">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const formContainer = document.getElementById('product-form-container');
    const addButton = document.getElementById('add-product-btn');
    const cancelButton = document.getElementById('cancel-form');
    const form = document.getElementById('product-form');
    const formTitle = document.getElementById('form-title');
    const productId = document.getElementById('product-id');
    const formAction = document.getElementById('form-action');
    
    // Show add form
    addButton.addEventListener('click', function() {
        form.reset();
        formTitle.textContent = 'Add New Product';
        formAction.value = 'add_product';
        productId.value = '';
        formContainer.style.display = 'block';
    });
    
    // Hide form
    cancelButton.addEventListener('click', function() {
        formContainer.style.display = 'none';
    });
    
    // Edit product
    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', function() {
            const product = JSON.parse(this.getAttribute('data-product'));
            
            // Fill form with product data
            document.getElementById('name').value = product.name;
            document.getElementById('description').value = product.description;
            document.getElementById('price').value = product.price;
            document.getElementById('category').value = product.category;
            document.getElementById('stock').value = product.stock;
            document.getElementById('image_url').value = product.image_url;
            productId.value = product.id;
            
            // Update form
            formTitle.textContent = 'Edit Product';
            formAction.value = 'update_product';
            formContainer.style.display = 'block';
            
            // Scroll to form
            formContainer.scrollIntoView({ behavior: 'smooth' });
        });
    });
});
</script>

<style>
.form-group label {
    font-weight: bold;
    color: var(--text-color);
    display: block;
    margin-bottom: 0.5rem;
}

.products-table table {
    width: 100%;
}

.products-table th {
    font-weight: bold;
    color: var(--text-color);
}
</style>

<?php include '../includes/footer.php'; ?>