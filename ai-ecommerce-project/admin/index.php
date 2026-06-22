<?php
/**
 * Admin Dashboard - Index
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';

// Require admin access
requireAdmin();

// Get dashboard stats
$stats = [
    'products' => fetchOne("SELECT COUNT(*) as count FROM products")['count'],
    'orders' => fetchOne("SELECT COUNT(*) as count FROM orders")['count'],
    'users' => fetchOne("SELECT COUNT(*) as count FROM users WHERE role = 'customer'")['count'],
    'revenue' => fetchOne("SELECT COALESCE(SUM(total), 0) as total FROM orders WHERE payment_status = 'paid'")['total']
];

// Recent orders
$recentOrders = fetchAll("
    SELECT o.*, u.name as user_name 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC 
    LIMIT 5
");

// Low stock products
$lowStock = fetchAll("
    SELECT * FROM products 
    WHERE stock <= 5 AND active = 1 
    ORDER BY stock ASC 
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | MFStore</title>
    <link rel="icon" type="image/png" href="<?php echo SITE_URL; ?>/assets/images/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-logo">
                <a href="<?php echo SITE_URL; ?>/admin/">
                    <span class="logo-text"><?php echo SITE_NAME; ?></span>
                    <span class="admin-badge">Admin</span>
                </a>
            </div>
            <nav class="admin-nav">
                <a href="index.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
                <a href="products.php"><i class="fas fa-box"></i> Products</a>
                <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
                <a href="users.php"><i class="fas fa-users"></i> Users</a>
                <div class="nav-divider"></div>
                <a href="<?php echo SITE_URL; ?>/" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a>
                <a href="<?php echo SITE_URL; ?>/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <h1>Dashboard</h1>
                <div class="admin-user">
                    <span>Welcome, <?php echo $_SESSION['user_name']; ?></span>
                    <div class="admin-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
                </div>
            </header>
            
            <!-- Stats Cards -->
            <div class="admin-stats">
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(40, 167, 69, 0.1); color: var(--success-color);">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Total Revenue</p>
                        <h2 class="stat-value"><?php echo formatPrice($stats['revenue']); ?></h2>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(23, 162, 184, 0.1); color: var(--info-color);">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Total Orders</p>
                        <h2 class="stat-value"><?php echo $stats['orders']; ?></h2>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(255, 193, 7, 0.1); color: var(--warning-color);">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Products</p>
                        <h2 class="stat-value"><?php echo $stats['products']; ?></h2>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(0, 0, 0, 0.1); color: #000000;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Customers</p>
                        <h2 class="stat-value"><?php echo $stats['users']; ?></h2>
                    </div>
                </div>
            </div>
            
            <!-- Content Grid -->
            <div class="admin-content-grid">
                <!-- Recent Orders -->
                <div class="admin-card">
                    <div class="card-header">
                        <h3><i class="fas fa-shopping-cart"></i> Recent Orders</h3>
                        <a href="orders.php" class="btn btn-sm">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentOrders)): ?>
                            <p class="text-muted text-center">No orders yet</p>
                        <?php else: ?>
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $order): ?>
                                        <tr>
                                            <td><a href="orders.php?view=<?php echo $order['id']; ?>"><?php echo $order['order_number']; ?></a></td>
                                            <td><?php echo $order['user_name'] ?? $order['first_name'] . ' ' . $order['last_name']; ?></td>
                                            <td><?php echo formatPrice($order['total']); ?></td>
                                            <td><span class="status-badge status-<?php echo $order['order_status']; ?>"><?php echo ucfirst($order['order_status']); ?></span></td>
                                            <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Low Stock Alert -->
                <div class="admin-card">
                    <div class="card-header">
                        <h3><i class="fas fa-exclamation-triangle"></i> Low Stock Alert</h3>
                        <a href="products.php" class="btn btn-sm">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($lowStock)): ?>
                            <p class="text-muted text-center">All products are well stocked</p>
                        <?php else: ?>
                            <div class="low-stock-list">
                                <?php foreach ($lowStock as $product): ?>
                                    <div class="low-stock-item">
                                        <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $product['image']; ?>" 
                                             alt="<?php echo $product['name']; ?>"
                                             onerror="this.src='<?php echo SITE_URL; ?>/assets/images/uploads/placeholder.svg'">
                                        <div class="low-stock-info">
                                            <p class="low-stock-name"><?php echo $product['name']; ?></p>
                                            <p class="low-stock-stock">Only <?php echo $product['stock']; ?> left</p>
                                        </div>
                                        <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
