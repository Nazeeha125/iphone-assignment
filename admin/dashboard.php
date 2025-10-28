<?php
include '../includes/config.php';

// Check if user is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

include '../includes/header.php';

// Get statistics
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_revenue = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status = 'delivered'")->fetchColumn();

// Get recent orders
$recent_orders = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Get low stock products
$low_stock_products = $pdo->query("SELECT * FROM products WHERE stock < 10 ORDER BY stock ASC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="admin-container" style="padding: 2rem 0;">
    <h1 style="margin-bottom: 2rem; color: var(--text-color);">Admin Dashboard</h1>
    
    <!-- Statistics Cards -->
    <div class="admin-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <div class="stat-card" style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); text-align: center; border-left: 4px solid var(--primary-color);">
            <h3 style="color: var(--light-text); margin-bottom: 1rem;">Total Products</h3>
            <p style="font-size: 2.5rem; font-weight: bold; color: var(--primary-color); margin: 0;"><?php echo $total_products; ?></p>
        </div>
        
        <div class="stat-card" style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); text-align: center; border-left: 4px solid #34c759;">
            <h3 style="color: var(--light-text); margin-bottom: 1rem;">Total Orders</h3>
            <p style="font-size: 2.5rem; font-weight: bold; color: #34c759; margin: 0;"><?php echo $total_orders; ?></p>
        </div>
        
        <div class="stat-card" style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); text-align: center; border-left: 4px solid #ff9500;">
            <h3 style="color: var(--light-text); margin-bottom: 1rem;">Total Users</h3>
            <p style="font-size: 2.5rem; font-weight: bold; color: #ff9500; margin: 0;"><?php echo $total_users; ?></p>
        </div>
        
        <div class="stat-card" style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); text-align: center; border-left: 4px solid #ff3b30;">
            <h3 style="color: var(--light-text); margin-bottom: 1rem;">Total Revenue</h3>
            <p style="font-size: 2.5rem; font-weight: bold; color: #ff3b30; margin: 0;">Rs<?php echo number_format($total_revenue, 2); ?></p>
        </div>
    </div>
    
    <div class="admin-content" style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <!-- Left Column -->
        <div class="admin-left">
            <!-- Quick Actions -->
            <div class="admin-actions" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                <h2 style="margin-bottom: 1.5rem; color: var(--text-color);">Quick Actions</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                    <a href="manage-products.php" class="admin-btn" 
                       style="display: block; padding: 1.5rem; background: var(--primary-color); color: white; text-decoration: none; text-align: center; border-radius: 10px; transition: all 0.3s ease;">
                        <h3 style="margin: 0 0 0.5rem 0;">📱</h3>
                        Manage Products
                    </a>
                    <a href="manage-orders.php" class="admin-btn" 
                       style="display: block; padding: 1.5rem; background: #34c759; color: white; text-decoration: none; text-align: center; border-radius: 10px; transition: all 0.3s ease;">
                        <h3 style="margin: 0 0 0.5rem 0;">📦</h3>
                        Manage Orders
                    </a>
                    <a href="manage-users.php" class="admin-btn" 
                       style="display: block; padding: 1.5rem; background: #ff9500; color: white; text-decoration: none; text-align: center; border-radius: 10px; transition: all 0.3s ease;">
                        <h3 style="margin: 0 0 0.5rem 0;">👥</h3>
                        Manage Users
                    </a>
                </div>
            </div>
            
            <!-- Recent Orders -->
            <div class="recent-orders" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <h2 style="margin-bottom: 1.5rem; color: var(--text-color);">Recent Orders</h2>
                <?php if(empty($recent_orders)): ?>
                    <p style="color: var(--light-text); text-align: center; padding: 2rem;">No orders found</p>
                <?php else: ?>
                    <div class="orders-table">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background: var(--accent-color);">
                                    <th style="padding: 1rem; text-align: left;">Order ID</th>
                                    <th style="padding: 1rem; text-align: left;">Customer</th>
                                    <th style="padding: 1rem; text-align: left;">Amount</th>
                                    <th style="padding: 1rem; text-align: left;">Status</th>
                                    <th style="padding: 1rem; text-align: left;">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_orders as $order): ?>
                                    <tr style="border-bottom: 1px solid #f0f0f0;">
                                        <td style="padding: 1rem;">#<?php echo $order['id']; ?></td>
                                        <td style="padding: 1rem;"><?php echo $order['username']; ?></td>
                                        <td style="padding: 1rem;">$<?php echo number_format($order['total_amount'], 2); ?></td>
                                        <td style="padding: 1rem;">
                                            <span class="status-badge" style="padding: 0.25rem 0.5rem; border-radius: 15px; font-size: 0.8rem; 
                                                background: <?php echo getStatusColor($order['status']); ?>; color: white;">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                        <td style="padding: 1rem;"><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div style="text-align: center; margin-top: 1.5rem;">
                        <a href="manage-orders.php" class="btn btn-primary" 
                           style="padding: 0.75rem 1.5rem; background: var(--primary-color); color: white; text-decoration: none; border-radius: 5px;">
                            View All Orders
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Right Column -->
        <div class="admin-right">
            <!-- Low Stock Alert -->
            <div class="low-stock" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                <h2 style="margin-bottom: 1.5rem; color: var(--text-color);">Low Stock Alert</h2>
                <?php if(empty($low_stock_products)): ?>
                    <p style="color: var(--light-text); text-align: center; padding: 1rem;">All products are well stocked</p>
                <?php else: ?>
                    <div class="low-stock-list">
                        <?php foreach($low_stock_products as $product): ?>
                            <div class="low-stock-item" style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; border-bottom: 1px solid #f0f0f0;">
                                <div>
                                    <h4 style="margin: 0; color: var(--text-color);"><?php echo $product['name']; ?></h4>
                                    <p style="margin: 0; color: var(--light-text); font-size: 0.8rem;">Stock: <?php echo $product['stock']; ?></p>
                                </div>
                                <span style="color: #ff3b30; font-weight: bold;">Low</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div style="text-align: center; margin-top: 1.5rem;">
                        <a href="manage-products.php" class="btn btn-secondary" 
                           style="padding: 0.75rem 1.5rem; background: #ff3b30; color: white; text-decoration: none; border-radius: 5px;">
                            Manage Stock
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Data Management -->
            <div class="data-management" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <h2 style="margin-bottom: 1.5rem; color: var(--text-color);">Data Management</h2>
                
                <div class="data-actions">
                    <div style="margin-bottom: 1.5rem;">
                        <h4 style="margin-bottom: 0.5rem;">Export Products</h4>
                        <p style="color: var(--light-text); margin-bottom: 1rem; font-size: 0.9rem;">Export product data to different formats</p>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="export-xml.php" class="btn" 
                               style="flex: 1; padding: 0.75rem; background: var(--primary-color); color: white; text-decoration: none; text-align: center; border-radius: 5px; font-size: 0.9rem;">
                                Export XML
                            </a>
                            <a href="export-json.php" class="btn" 
                               style="flex: 1; padding: 0.75rem; background: #34c759; color: white; text-decoration: none; text-align: center; border-radius: 5px; font-size: 0.9rem;">
                                Export JSON
                            </a>
                        </div>
                    </div>
                    
                    <div>
                        <h4 style="margin-bottom: 0.5rem;">Import Products</h4>
                        <p style="color: var(--light-text); margin-bottom: 1rem; font-size: 0.9rem;">Import product data from XML file</p>
                        <form action="import-xml.php" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 0.5rem;">
                            <input type="file" name="xmlfile" accept=".xml" required 
                                   style="padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
                            <button type="submit" 
                                    style="padding: 0.75rem; background: #ff9500; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 0.9rem;">
                                Import XML
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.admin-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.orders-table table {
    width: 100%;
}

.orders-table th {
    font-weight: bold;
    color: var(--text-color);
}

@media (max-width: 968px) {
    .admin-content {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php
function getStatusColor($status) {
    switch($status) {
        case 'pending': return '#ff9500';
        case 'processing': return '#0071e3';
        case 'shipped': return '#5856d6';
        case 'delivered': return '#34c759';
        default: return '#8e8e93';
    }
}
?>

<?php include '../includes/footer.php'; ?>