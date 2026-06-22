<?php
/**
 * Order Confirmation Page
 */
require_once __DIR__ . '/includes/header.php';

$orderNumber = isset($_GET['order']) ? sanitize($_GET['order']) : '';

if (!$orderNumber || !isset($_SESSION['order_number']) || $_SESSION['order_number'] !== $orderNumber) {
    redirect('/');
}

// Get order details
$order = fetchOne("SELECT * FROM orders WHERE order_number = ?", [$orderNumber]);
$orderItems = getOrderItems($order['id']);

// Clear session order number
unset($_SESSION['order_number']);

$pageTitle = 'Order Confirmed';
?>

<section class="checkout-page">
    <div class="container">
        <div class="checkout-form" style="max-width: 700px; margin: 0 auto;">
            <div class="order-confirmation">
                <div class="order-confirmation-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h1>Thank You for Your Order!</h1>
                <p>Your order has been placed successfully.</p>
                <div class="order-number">Order #<?php echo $orderNumber; ?></div>
                
                <div style="text-align: left; margin-top: 30px;">
                    <h3 style="margin-bottom: 20px;">Order Details</h3>
                    
                    <div style="background: var(--bg-secondary); padding: 20px; border-radius: var(--radius-md); margin-bottom: 20px;">
                        <div class="grid" style="grid-template-columns: repeat(2, 1fr); gap: 20px;">
                            <div>
                                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 5px;">Email</p>
                                <p><?php echo $order['email']; ?></p>
                            </div>
                            <div>
                                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 5px;">Order Date</p>
                                <p><?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
                            </div>
                            <div>
                                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 5px;">Shipping Address</p>
                                <p>
                                    <?php echo $order['address']; ?><br>
                                    <?php echo $order['city']; ?>, <?php echo $order['postal_code']; ?>
                                </p>
                            </div>
                            <div>
                                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 5px;">Payment Method</p>
                                <p><?php echo ucfirst($order['payment_method']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <h4 style="margin-bottom: 15px;">Items Ordered</h4>
                    <div style="border: 1px solid var(--border-color); border-radius: var(--radius-md); overflow: hidden;">
                        <?php foreach ($orderItems as $item): ?>
                            <div style="display: flex; justify-content: space-between; padding: 15px 20px; border-bottom: 1px solid var(--border-color);">
                                <div>
                                    <p style="font-weight: 500;"><?php echo $item['product_name']; ?></p>
                                    <p style="font-size: 0.875rem; color: var(--text-muted);">
                                        Qty: <?php echo $item['quantity']; ?> × <?php echo formatPrice($item['price']); ?>
                                        <?php if ($item['size']) echo ' | Size: ' . $item['size']; ?>
                                        <?php if ($item['color']) echo ' | Color: ' . $item['color']; ?>
                                    </p>
                                </div>
                                <p style="font-weight: 600;"><?php echo formatPrice($item['quantity'] * $item['price']); ?></p>
                            </div>
                        <?php endforeach; ?>
                        <div style="display: flex; justify-content: space-between; padding: 15px 20px; background: var(--bg-secondary); font-weight: 700;">
                            <span>Total</span>
                            <span style="color: var(--accent-color);"><?php echo formatPrice($order['total']); ?></span>
                        </div>
                    </div>
                </div>
                
                <div style="margin-top: 40px; display: flex; gap: 15px; justify-content: center;">
                    <a href="<?php echo SITE_URL; ?>/account.php" class="btn btn-outline">
                        <i class="fas fa-user"></i> My Account
                    </a>
                    <a href="<?php echo SITE_URL; ?>/shop.php" class="btn btn-primary">
                        <i class="fas fa-shopping-bag"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
