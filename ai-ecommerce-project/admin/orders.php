<?php
/**
 * Admin Orders Page
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
requireAdmin();

// Handle status update
if (isset($_POST['update_status'])) {
    $orderId = (int)$_POST['order_id'];
    $status = sanitize($_POST['status']);
    
    query("UPDATE orders SET order_status = ? WHERE id = ?", [$status, $orderId]);
    header("Location: orders.php?success=updated");
    exit;
}

// View single order
$viewOrder = isset($_GET['view']) ? (int)$_GET['view'] : 0;
if ($viewOrder) {
    $order = fetchOne("SELECT o.*, u.name as user_name FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id = ?", [$viewOrder]);
    $orderItems = fetchAll("SELECT * FROM order_items WHERE order_id = ?", [$viewOrder]);
}

// Get all orders with pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

$orders = fetchAll("
    SELECT o.*, u.name as user_name 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC 
    LIMIT $perPage OFFSET $offset
");

$totalOrders = fetchOne("SELECT COUNT(*) as count FROM orders")['count'];
$totalPages = ceil($totalOrders / $perPage);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders | Admin Dashboard</title>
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
                    <span class="logo-text">MF<span class="logo-accent">STORE</span></span>
                    <span class="admin-badge">Admin</span>
                </a>
            </div>
            <nav class="admin-nav">
                <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
                <a href="products.php"><i class="fas fa-box"></i> Products</a>
                <a href="orders.php" class="active"><i class="fas fa-shopping-cart"></i> Orders</a>
                <a href="users.php"><i class="fas fa-users"></i> Users</a>
                <div class="nav-divider"></div>
                <a href="<?php echo SITE_URL; ?>/" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a>
                <a href="<?php echo SITE_URL; ?>/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <div>
                    <h1><?php echo $viewOrder ? 'Order Details' : 'Orders'; ?></h1>
                    <p class="text-muted"><?php echo $totalOrders; ?> orders total</p>
                </div>
                <?php if ($viewOrder): ?>
                    <a href="orders.php" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i> Back to Orders
                    </a>
                <?php endif; ?>
            </header>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Order status updated successfully!
                </div>
            <?php endif; ?>
            
            <?php if ($viewOrder && $order): ?>
                <!-- Order Details View -->
                <div class="admin-form-grid">
                    <div class="admin-form-main">
                        <div class="admin-card">
                            <h3>Order Information</h3>
                            <div class="detail-grid">
                                <div class="detail-item">
                                    <label>Order Number</label>
                                    <p><strong><?php echo $order['order_number']; ?></strong></p>
                                </div>
                                <div class="detail-item">
                                    <label>Date</label>
                                    <p><?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?></p>
                                </div>
                                <div class="detail-item">
                                    <label>Customer</label>
                                    <p><?php echo $order['user_name'] ?? $order['first_name'] . ' ' . $order['last_name']; ?></p>
                                </div>
                                <div class="detail-item">
                                    <label>Email</label>
                                    <p><?php echo $order['email']; ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="admin-card">
                            <h3>Order Items</h3>
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orderItems as $item): ?>
                                        <tr>
                                            <td>
                                                <div style="display: flex; align-items: center; gap: 10px;">
                                                    <?php if ($item['product_image']): ?>
                                                        <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $item['product_image']; ?>" 
                                                             alt="" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                                                    <?php endif; ?>
                                                    <div>
                                                        <strong><?php echo $item['product_name']; ?></strong>
                                                        <?php if ($item['size'] || $item['color']): ?>
                                                            <br><small class="text-muted">
                                                                <?php if ($item['size']) echo 'Size: ' . $item['size']; ?>
                                                                <?php if ($item['color']) echo ' | Color: ' . $item['color']; ?>
                                                            </small>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo formatPrice($item['price']); ?></td>
                                            <td><?php echo $item['quantity']; ?></td>
                                            <td><strong><?php echo formatPrice($item['price'] * $item['quantity']); ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" style="text-align: right;"><strong>Subtotal:</strong></td>
                                        <td><?php echo formatPrice($order['subtotal']); ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" style="text-align: right;"><strong>Shipping:</strong></td>
                                        <td><?php echo $order['shipping_cost'] > 0 ? formatPrice($order['shipping_cost']) : 'FREE'; ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" style="text-align: right;"><strong>Tax:</strong></td>
                                        <td><?php echo formatPrice($order['tax']); ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" style="text-align: right;"><strong>Total:</strong></td>
                                        <td><strong style="color: var(--accent-color);"><?php echo formatPrice($order['total']); ?></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    
                    <div class="admin-form-sidebar">
                        <div class="admin-card">
                            <h3>Update Status</h3>
                            <form method="POST">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <div class="form-group">
                                    <label class="form-label">Order Status</label>
                                    <select name="status" class="form-control">
                                        <option value="pending" <?php echo $order['order_status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="processing" <?php echo $order['order_status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                        <option value="shipped" <?php echo $order['order_status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                        <option value="delivered" <?php echo $order['order_status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                        <option value="cancelled" <?php echo $order['order_status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                </div>
                                <button type="submit" name="update_status" class="btn btn-primary btn-block">
                                    <i class="fas fa-save"></i> Update Status
                                </button>
                            </form>
                        </div>
                        
                        <div class="admin-card">
                            <h3>Shipping Address</h3>
                            <address style="line-height: 1.6;">
                                <?php echo $order['first_name'] . ' ' . $order['last_name']; ?><br>
                                <?php echo $order['address']; ?><br>
                                <?php echo $order['city']; ?>, <?php echo $order['postal_code']; ?><br>
                                <?php echo $order['country']; ?><br>
                                <br>
                                <strong>Phone:</strong> <?php echo $order['phone']; ?>
                            </address>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Orders List -->
                <div class="admin-card">
                    <div class="card-body">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $o): 
                                    $itemCount = fetchOne("SELECT SUM(quantity) as count FROM order_items WHERE order_id = ?", [$o['id']])['count'];
                                ?>
                                    <tr>
                                        <td><strong><?php echo $o['order_number']; ?></strong></td>
                                        <td><?php echo $o['user_name'] ?? $o['first_name'] . ' ' . $o['last_name']; ?></td>
                                        <td><?php echo $itemCount; ?></td>
                                        <td><?php echo formatPrice($o['total']); ?></td>
                                        <td><span class="status-badge status-<?php echo $o['payment_status']; ?>"><?php echo ucfirst($o['payment_status']); ?></span></td>
                                        <td><span class="status-badge status-<?php echo $o['order_status']; ?>"><?php echo ucfirst($o['order_status']); ?></span></td>
                                        <td><?php echo date('M j, Y', strtotime($o['created_at'])); ?></td>
                                        <td>
                                            <a href="?view=<?php echo $o['id']; ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                        <?php if ($totalPages > 1): ?>
                            <div class="pagination-admin">
                                <?php if ($page > 1): ?>
                                    <a href="?page=<?php echo $page - 1; ?>" class="pagination-btn">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <a href="?page=<?php echo $i; ?>" 
                                       class="pagination-btn <?php echo $i === $page ? 'active' : ''; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endfor; ?>
                                
                                <?php if ($page < $totalPages): ?>
                                    <a href="?page=<?php echo $page + 1; ?>" class="pagination-btn">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
