<?php
/**
 * Cart Page
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

// Handle AJAX cart operations
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) || isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        
        switch ($action) {
            case 'add':
                $result = addToCart(
                    (int)$_POST['product_id'],
                    (int)($_POST['quantity'] ?? 1),
                    $_POST['size'] ?? null,
                    $_POST['color'] ?? null
                );
                echo json_encode([
                    'success' => $result['success'],
                    'message' => $result['message'],
                    'cart_count' => getCartCount()
                ]);
                exit;
                
            case 'update':
                $result = updateCartItem((int)$_POST['cart_id'], (int)$_POST['quantity']);
                echo json_encode([
                    'success' => $result['success'],
                    'items' => getCartItems(),
                    'subtotal' => getCartTotal(),
                    'total' => getCartTotal() + (getCartTotal() >= FREE_SHIPPING_THRESHOLD ? 0 : SHIPPING_COST)
                ]);
                exit;
                
            case 'remove':
                $result = removeFromCart((int)$_POST['cart_id']);
                echo json_encode([
                    'success' => $result['success'],
                    'message' => $result['message'],
                    'cart_count' => getCartCount(),
                    'subtotal' => getCartTotal(),
                    'total' => getCartTotal() + (getCartTotal() >= FREE_SHIPPING_THRESHOLD ? 0 : SHIPPING_COST)
                ]);
                exit;
        }
    }
    
    // AJAX GET request - return cart data
    echo json_encode([
        'items' => getCartItems(),
        'subtotal' => getCartTotal(),
        'shipping' => getCartTotal() >= FREE_SHIPPING_THRESHOLD ? 0 : SHIPPING_COST,
        'total' => getCartTotal() + (getCartTotal() >= FREE_SHIPPING_THRESHOLD ? 0 : SHIPPING_COST),
        'cart_count' => getCartCount()
    ]);
    exit;
}

// Regular page load
require_once __DIR__ . '/includes/header.php';

$cartItems = getCartItems();
$cartTotal = getCartTotal();
$shippingCost = $cartTotal >= FREE_SHIPPING_THRESHOLD ? 0 : SHIPPING_COST;
$total = $cartTotal + $shippingCost;

$pageTitle = 'Shopping Cart';
?>

<!-- Breadcrumb -->
<div class="bg-light py-3" style="margin-top: var(--header-height);">
    <div class="container">
        <nav style="font-size: 0.875rem; color: var(--text-muted);">
            <a href="<?php echo SITE_URL; ?>/" style="color: var(--text-muted);">Home</a>
            <span class="mx-2">/</span>
            <span style="color: var(--text-color);">Shopping Cart</span>
        </nav>
    </div>
</div>

<!-- Cart Page -->
<section class="cart-page">
    <div class="container">
        <h1 class="cart-page-title">Shopping Cart</h1>
        
        <?php if (empty($cartItems)): ?>
            <!-- Empty Cart -->
            <div class="cart-items">
                <div class="cart-empty">
                    <i class="fas fa-shopping-bag cart-empty-icon"></i>
                    <h3>Your cart is empty</h3>
                    <p>Looks like you haven't added any items to your cart yet.</p>
                    <a href="<?php echo SITE_URL; ?>/shop.php" class="btn btn-primary">
                        <i class="fas fa-shopping-bag"></i> Continue Shopping
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="cart-layout">
                <!-- Cart Items -->
                <div class="cart-items">
                    <div class="cart-header">
                        <span>Product</span>
                        <span>Price</span>
                        <span>Quantity</span>
                        <span>Total</span>
                        <span></span>
                    </div>
                    
                    <?php foreach ($cartItems as $item): 
                        $itemPrice = $item['sale_price'] ?? $item['price'];
                        $itemTotal = $itemPrice * $item['quantity'];
                    ?>
                        <div class="cart-item" data-cart-item="<?php echo $item['id']; ?>">
                            <div class="cart-item-product">
                                <div class="cart-item-image">
                                    <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $item['image']; ?>" 
                                         alt="<?php echo $item['name']; ?>"
                                         onerror="this.src='<?php echo SITE_URL; ?>/assets/images/uploads/placeholder.svg'">
                                </div>
                                <div class="cart-item-info">
                                    <h4><?php echo $item['name']; ?></h4>
                                    <p>
                                        <?php if ($item['size']): ?>Size: <?php echo $item['size']; ?><?php endif; ?>
                                        <?php if ($item['color']): ?> / Color: <?php echo $item['color']; ?><?php endif; ?>
                                    </p>
                                    <p style="color: var(--accent-color); font-size: 0.875rem; margin-top: 5px;">
                                        <?php echo $item['stock'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
                                    </p>
                                </div>
                            </div>
                            <div class="cart-item-price">
                                <?php echo formatPrice($itemPrice); ?>
                            </div>
                            <div class="cart-item-quantity">
                                <div class="quantity-wrapper">
                                    <button type="button" class="quantity-btn qty-minus" data-cart-id="<?php echo $item['id']; ?>">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" class="quantity-input" value="<?php echo $item['quantity']; ?>" 
                                           min="1" max="<?php echo $item['stock']; ?>" 
                                           data-cart-id="<?php echo $item['id']; ?>">
                                    <button type="button" class="quantity-btn qty-plus" data-cart-id="<?php echo $item['id']; ?>">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="cart-item-total" data-item-total="<?php echo $item['id']; ?>">
                                <?php echo formatPrice($itemTotal); ?>
                            </div>
                            <button class="cart-item-remove" data-cart-id="<?php echo $item['id']; ?>">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    <?php endforeach; ?>
                    
                    <div style="padding: 20px; display: flex; justify-content: space-between; align-items: center;">
                        <a href="<?php echo SITE_URL; ?>/shop.php" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                    </div>
                </div>
                
                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    
                    <div class="cart-summary-row">
                        <span>Subtotal (<?php echo count($cartItems); ?> items)</span>
                        <span class="cart-subtotal"><?php echo formatPrice($cartTotal); ?></span>
                    </div>
                    
                    <div class="cart-summary-row">
                        <span>Shipping</span>
                        <span class="cart-shipping">
                            <?php if ($shippingCost == 0): ?>
                                <span style="color: var(--success-color);">FREE</span>
                            <?php else: ?>
                                <?php echo formatPrice($shippingCost); ?>
                            <?php endif; ?>
                        </span>
                    </div>
                    
                    <?php if ($cartTotal < FREE_SHIPPING_THRESHOLD): ?>
                        <p style="font-size: 0.8125rem; color: var(--text-muted); margin-top: 10px;">
                            <i class="fas fa-truck"></i> 
                            Add <?php echo formatPrice(FREE_SHIPPING_THRESHOLD - $cartTotal); ?> more for free shipping
                        </p>
                    <?php endif; ?>
                    
                    <div class="cart-summary-row total">
                        <span>Total</span>
                        <span class="amount cart-total"><?php echo formatPrice($total); ?></span>
                    </div>
                    
                    <a href="<?php echo SITE_URL; ?>/checkout.php" class="btn btn-primary btn-block btn-lg">
                        <i class="fas fa-lock"></i> Proceed to Checkout
                    </a>
                    
                    <div class="cart-coupon">
                        <div class="cart-coupon-form">
                            <input type="text" placeholder="Coupon code">
                            <button type="button">Apply</button>
                        </div>
                    </div>
                    
                    <div class="cart-features">
                        <div class="cart-feature">
                            <i class="fas fa-shield-halved"></i>
                            <span>Secure 256-bit SSL encryption</span>
                        </div>
                        <div class="cart-feature">
                            <i class="fas fa-rotate-left"></i>
                            <span>30-day easy returns</span>
                        </div>
                        <div class="cart-feature">
                            <i class="fas fa-headset"></i>
                            <span>24/7 customer support</span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
// Quantity update handlers
document.querySelectorAll('.qty-plus, .qty-minus').forEach(btn => {
    btn.addEventListener('click', function() {
        const input = this.parentElement.querySelector('.quantity-input');
        const cartId = this.dataset.cartId;
        let value = parseInt(input.value);
        const max = parseInt(input.max) || 99;
        
        if (this.classList.contains('qty-plus')) {
            value = Math.min(value + 1, max);
        } else {
            value = Math.max(value - 1, 1);
        }
        
        input.value = value;
        updateCartItem(cartId, value);
    });
});

function updateCartItem(cartId, quantity) {
    const formData = new FormData();
    formData.append('action', 'update');
    formData.append('cart_id', cartId);
    formData.append('quantity', quantity);
    
    fetch('<?php echo SITE_URL; ?>/cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update item total
            const item = document.querySelector(`[data-cart-item="${cartId}"]`);
            if (item) {
                const priceEl = item.querySelector('.cart-item-price');
                const price = parseFloat(priceEl.textContent.replace('$', '').replace(',', ''));
                const newTotal = price * quantity;
                item.querySelector('.cart-item-total').textContent = '$' + newTotal.toFixed(2);
            }
            
            // Update subtotal and total
            document.querySelector('.cart-subtotal').textContent = '$' + data.subtotal.toFixed(2);
            
            if (data.total >= <?php echo FREE_SHIPPING_THRESHOLD; ?>) {
                document.querySelector('.cart-shipping').innerHTML = '<span style="color: var(--success-color);">FREE</span>';
            }
            
            document.querySelector('.cart-total').textContent = '$' + data.total.toFixed(2);
        }
    });
}

// Remove from cart
document.querySelectorAll('.cart-item-remove').forEach(btn => {
    btn.addEventListener('click', function() {
        const cartId = this.dataset.cartId;
        const item = this.closest('.cart-item');
        
        if (confirm('Are you sure you want to remove this item?')) {
            const formData = new FormData();
            formData.append('action', 'remove');
            formData.append('cart_id', cartId);
            
            fetch('<?php echo SITE_URL; ?>/cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    item.style.animation = 'slideOut 0.3s ease forwards';
                    setTimeout(() => {
                        item.remove();
                        location.reload();
                    }, 300);
                }
            });
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
