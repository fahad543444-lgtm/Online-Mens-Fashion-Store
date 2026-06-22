<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Track Your Order';
$orderNumber = $_GET['order'] ?? '';
$order = null;
$orderItems = [];

if (!empty($orderNumber)) {
    require_once __DIR__ . '/includes/db.php';
    $order = fetchOne("SELECT * FROM orders WHERE order_number = ?", [$orderNumber]);
    if ($order) {
        $orderItems = fetchAll("SELECT * FROM order_items WHERE order_id = ?", [$order['id']]);
    }
}

$statusSteps = ['pending', 'processing', 'shipped', 'delivered'];
$statusLabels = [
    'pending' => 'Order Placed',
    'processing' => 'Processing',
    'shipped' => 'Shipped',
    'delivered' => 'Delivered'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/styles.css">
    <style>
        .page-header { background: linear-gradient(135deg, #1a1a1a 0%, #2c2c2c 100%); color: #fff; padding: 100px 0 60px; text-align: center; }
        .page-header h1 { font-size: 2.5rem; margin-bottom: 10px; }
        .track-section { padding: 80px 0; }
        .track-container { max-width: 700px; margin: 0 auto; }
        .search-box { background: var(--bg-secondary); border-radius: 12px; padding: 30px; margin-bottom: 30px; }
        .search-box h3 { margin-bottom: 15px; }
        .search-box form { display: flex; gap: 10px; }
        .search-box input { flex: 1; padding: 14px 18px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 1rem; }
        .search-box button { padding: 14px 30px; background: var(--accent-color); color: #fff; border: none; border-radius: 8px; cursor: pointer; }
        .order-details { background: var(--bg-secondary); border-radius: 12px; padding: 30px; }
        .order-header { display: flex; justify-content: space-between; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid var(--border-color); }
        .order-header h3 { color: var(--accent-color); }
        .tracking-progress { display: flex; justify-content: space-between; margin: 40px 0; position: relative; }
        .tracking-progress::before { content: ''; position: absolute; top: 20px; left: 40px; right: 40px; height: 4px; background: var(--border-color); }
        .step { text-align: center; position: relative; z-index: 1; }
        .step-icon { width: 40px; height: 40px; border-radius: 50%; background: var(--border-color); display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; color: #fff; }
        .step.active .step-icon { background: var(--accent-color); }
        .step.completed .step-icon { background: #28a745; }
        .step span { font-size: 0.85rem; color: var(--text-muted); }
        .step.active span, .step.completed span { color: var(--heading-color); font-weight: 500; }
        .order-items { margin-top: 30px; }
        .order-item { display: flex; gap: 15px; padding: 15px 0; border-bottom: 1px solid var(--border-color); }
        .order-item img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
        .order-item-info { flex: 1; }
        .order-item-info h4 { margin-bottom: 5px; }
        .order-item-info p { color: var(--text-muted); font-size: 0.9rem; }
        .not-found { text-align: center; padding: 40px; color: var(--text-muted); }
        .not-found i { font-size: 4rem; color: var(--border-color); margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>
    
    <section class="page-header">
        <div class="container">
            <h1>Track Your Order</h1>
            <p>Enter your order number to check delivery status</p>
        </div>
    </section>
    
    <section class="track-section">
        <div class="container">
            <div class="track-container">
                <div class="search-box">
                    <h3>Search Order</h3>
                    <form method="GET" action="">
                        <input type="text" name="order" placeholder="Enter order number (e.g., MF20260400123)" value="<?php echo htmlspecialchars($orderNumber); ?>" required>
                        <button type="submit"><i class="fas fa-search"></i> Track</button>
                    </form>
                </div>
                
                <?php if (!empty($orderNumber)): ?>
                    <?php if ($order): ?>
                        <div class="order-details">
                            <div class="order-header">
                                <div>
                                    <h3>Order #<?php echo $order['order_number']; ?></h3>
                                    <p style="color: var(--text-muted); margin-top: 5px;">Placed on <?php echo date('M d, Y', strtotime($order['created_at'])); ?></p>
                                </div>
                                <div style="text-align: right;">
                                    <span style="background: var(--accent-color); color: #fff; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem;">
                                        <?php echo ucfirst($order['order_status']); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="tracking-progress">
                                <?php 
                                $currentIndex = array_search($order['order_status'], $statusSteps);
                                foreach ($statusSteps as $index => $status): 
                                    $class = '';
                                    if ($index < $currentIndex) $class = 'completed';
                                    elseif ($index === $currentIndex) $class = 'active';
                                ?>
                                    <div class="step <?php echo $class; ?>">
                                        <div class="step-icon">
                                            <?php if ($class === 'completed'): ?>
                                                <i class="fas fa-check"></i>
                                            <?php elseif ($class === 'active'): ?>
                                                <i class="fas fa-circle"></i>
                                            <?php else: ?>
                                                <i class="fas fa-circle"></i>
                                            <?php endif; ?>
                                        </div>
                                        <span><?php echo $statusLabels[$status]; ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div style="background: var(--bg-primary); padding: 20px; border-radius: 8px; margin-top: 20px;">
                                <p style="margin-bottom: 0;"><strong>Delivery Address:</strong></p>
                                <p style="color: var(--text-muted); margin-top: 5px;">
                                    <?php echo $order['first_name'] . ' ' . $order['last_name']; ?><br>
                                    <?php echo $order['address']; ?><br>
                                    <?php echo $order['city'] . ', ' . $order['postal_code']; ?>
                                </p>
                            </div>
                            
                            <div class="order-items">
                                <h4 style="margin-bottom: 15px;">Order Items</h4>
                                <?php foreach ($orderItems as $item): ?>
                                    <div class="order-item">
                                        <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $item['product_image'] ?: 'placeholder.svg'; ?>" alt="<?php echo $item['product_name']; ?>">
                                        <div class="order-item-info">
                                            <h4><?php echo $item['product_name']; ?></h4>
                                            <p>Qty: <?php echo $item['quantity']; ?> × Rs <?php echo number_format($item['price']); ?></p>
                                        </div>
                                        <div style="text-align: right;">
                                            <strong>Rs <?php echo number_format($item['price'] * $item['quantity']); ?></strong>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="order-details not-found">
                            <i class="fas fa-search"></i>
                            <h3>Order Not Found</h3>
                            <p>No order found with number "<?php echo htmlspecialchars($orderNumber); ?>"</p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
    
    <?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
