<?php
/**
 * User Account Page
 */
require_once __DIR__ . '/includes/header.php';
requireLogin();

$user = getUserById($_SESSION['user_id']);
$orders = getUserOrders($_SESSION['user_id']);

$pageTitle = 'My Account';
?>

<section class="auth-page" style="padding-top: 100px;">
    <div class="container" style="max-width: 1000px;">
        <h1 class="mb-4">My Account</h1>
        
        <div class="grid" style="grid-template-columns: 250px 1fr; gap: 40px;">
            <!-- Sidebar -->
            <div>
                <div class="admin-card" style="padding: 20px;">
                    <div class="text-center mb-3">
                        <div class="user-avatar" style="width: 80px; height: 80px; font-size: 2rem; margin: 0 auto;">
                            <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                        </div>
                        <h3 style="margin-top: 15px;"><?php echo $user['name']; ?></h3>
                        <p class="text-muted"><?php echo $user['email']; ?></p>
                    </div>
                    
                    <nav style="margin-top: 20px;">
                        <a href="#orders" style="display: block; padding: 10px 0; border-bottom: 1px solid var(--border-color);">
                            <i class="fas fa-shopping-bag" style="margin-right: 10px;"></i> My Orders
                        </a>
                        <a href="#profile" style="display: block; padding: 10px 0; border-bottom: 1px solid var(--border-color);">
                            <i class="fas fa-user" style="margin-right: 10px;"></i> Profile
                        </a>
                        <a href="<?php echo SITE_URL; ?>/wishlist.php" style="display: block; padding: 10px 0; border-bottom: 1px solid var(--border-color);">
                            <i class="fas fa-heart" style="margin-right: 10px;"></i> Wishlist
                        </a>
                        <a href="<?php echo SITE_URL; ?>/logout.php" style="display: block; padding: 10px 0; color: var(--error-color);">
                            <i class="fas fa-sign-out-alt" style="margin-right: 10px;"></i> Logout
                        </a>
                    </nav>
                </div>
            </div>
            
            <!-- Content -->
            <div>
                <!-- Orders Section -->
                <section id="orders" class="admin-card mb-3">
                    <div class="card-header">
                        <h3><i class="fas fa-shopping-bag"></i> My Orders</h3>
                    </div>
                    <div class="card-body">
                        <?php if (empty($orders)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-shopping-bag" style="font-size: 3rem; color: var(--border-color);"></i>
                                <p class="mt-3">You haven't placed any orders yet.</p>
                                <a href="<?php echo SITE_URL; ?>/shop.php" class="btn btn-primary mt-2">Start Shopping</a>
                            </div>
                        <?php else: ?>
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Date</th>
                                        <th>Items</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): 
                                        $itemCount = fetchOne("SELECT SUM(quantity) as count FROM order_items WHERE order_id = ?", [$order['id']])['count'];
                                    ?>
                                        <tr>
                                            <td><strong><?php echo $order['order_number']; ?></strong></td>
                                            <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                            <td><?php echo $itemCount; ?> items</td>
                                            <td><?php echo formatPrice($order['total']); ?></td>
                                            <td><span class="status-badge status-<?php echo $order['order_status']; ?>"><?php echo ucfirst($order['order_status']); ?></span></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline view-order" data-order="<?php echo $order['id']; ?>">
                                                    View
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </section>
                
                <!-- Profile Section -->
                <section id="profile" class="admin-card">
                    <div class="card-header">
                        <h3><i class="fas fa-user"></i> Profile Information</h3>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" class="form-control" value="<?php echo $user['name']; ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" value="<?php echo $user['email']; ?>" disabled>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" class="form-control" value="<?php echo $user['phone'] ?? ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" value="<?php echo $user['city'] ?? ''; ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" rows="2"><?php echo $user['address'] ?? ''; ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </div>
</section>

<style>
.user-avatar {
    width: 50px;
    height: 50px;
    background: var(--accent-color);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
