<?php
/**
 * Checkout Page
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$cartItems = getCartItems();
$cartTotal = getCartTotal();

if (empty($cartItems)) {
    redirect('/cart.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/includes/auth.php';
    
    $orderData = [
        'first_name' => sanitize($_POST['first_name'] ?? ''),
        'last_name' => sanitize($_POST['last_name'] ?? ''),
        'email' => sanitize($_POST['email'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'address' => sanitize($_POST['address'] ?? ''),
        'city' => sanitize($_POST['city'] ?? ''),
        'postal_code' => sanitize($_POST['postal_code'] ?? ''),
        'country' => sanitize($_POST['country'] ?? 'United States'),
        'payment_method' => sanitize($_POST['payment_method'] ?? 'cod')
    ];
    
    // Validate required fields
    $errors = [];
    if (empty($orderData['first_name'])) $errors[] = 'First name is required';
    if (empty($orderData['last_name'])) $errors[] = 'Last name is required';
    if (empty($orderData['email']) || !filter_var($orderData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    if (empty($orderData['phone'])) $errors[] = 'Phone number is required';
    if (empty($orderData['address'])) $errors[] = 'Address is required';
    if (empty($orderData['city'])) $errors[] = 'City is required';
    if (empty($orderData['postal_code'])) $errors[] = 'Postal code is required';
    
    $paymentMethod = $orderData['payment_method'];
    
    if (empty($errors)) {
        // For JazzCash/EasyPaisa, redirect to payment verification page
        if ($paymentMethod === 'jazzcash' || $paymentMethod === 'easypaisa') {
            $_SESSION['pending_payment_method'] = $paymentMethod;
            $_SESSION['pending_order_data'] = $orderData;
            redirect('/payment-verification.php');
        }
        
        // For COD, create order directly
        if ($paymentMethod === 'cod') {
            $result = createOrder($orderData);
            
            if ($result['success']) {
                $_SESSION['order_number'] = $result['order_number'];
                redirect('/order-confirmation.php?order=' . $result['order_number']);
            } else {
                $errorMessage = $result['message'];
            }
        }
    } else {
        $errorMessage = implode(', ', $errors);
    }
}

$pageTitle = 'Checkout';

$shippingCost = $cartTotal >= FREE_SHIPPING_THRESHOLD ? 0 : SHIPPING_COST;
$tax = $cartTotal * TAX_RATE;
$total = $cartTotal + $shippingCost + $tax;

require_once __DIR__ . '/includes/header.php';
?>
<style>
#mobilePaymentPanel { display: none; }
</style>

<!-- Breadcrumb -->
<div class="bg-light py-3" style="margin-top: var(--header-height);">
    <div class="container">
        <nav style="font-size: 0.875rem; color: var(--text-muted);">
            <a href="<?php echo SITE_URL; ?>/" style="color: var(--text-muted);">Home</a>
            <span class="mx-2">/</span>
            <a href="<?php echo SITE_URL; ?>/cart.php" style="color: var(--text-muted);">Cart</a>
            <span class="mx-2">/</span>
            <span style="color: var(--text-color);">Checkout</span>
        </nav>
    </div>
</div>

<!-- Checkout Page -->
<section class="checkout-page">
    <div class="container">
        <h1 class="checkout-title">Checkout</h1>
        
        <?php if (isset($errorMessage)): ?>
            <div class="auth-error mb-3"><?php echo $errorMessage; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="checkout.php" id="checkoutForm">
            <div class="checkout-layout">
                <!-- Checkout Form -->
                <div class="checkout-form">
                    <!-- Contact Information -->
                    <div class="checkout-section">
                        <h3 class="checkout-section-title">
                            <i class="fas fa-user" style="color: var(--accent-color); margin-right: 10px;"></i>
                            Contact Information
                        </h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label required">First Name</label>
                                <input type="text" name="first_name" class="form-control" required
                                       value="<?php echo $_POST['first_name'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label required">Last Name</label>
                                <input type="text" name="last_name" class="form-control" required
                                       value="<?php echo $_POST['last_name'] ?? ''; ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label required">Email Address</label>
                                <input type="email" name="email" class="form-control" required
                                       value="<?php echo $_POST['email'] ?? ($_SESSION['user_email'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label required">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" required
                                       value="<?php echo $_POST['phone'] ?? ''; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Shipping Address -->
                    <div class="checkout-section">
                        <h3 class="checkout-section-title">
                            <i class="fas fa-map-marker-alt" style="color: var(--accent-color); margin-right: 10px;"></i>
                            Shipping Address
                        </h3>
                        <div class="form-group">
                            <label class="form-label required">Street Address</label>
                            <input type="text" name="address" class="form-control" required
                                   placeholder="123 Main Street, Apt 4B"
                                   value="<?php echo $_POST['address'] ?? ''; ?>">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label required">City</label>
                                <input type="text" name="city" class="form-control" required
                                       value="<?php echo $_POST['city'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label required">Postal Code</label>
                                <input type="text" name="postal_code" class="form-control" required
                                       value="<?php echo $_POST['postal_code'] ?? ''; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Country</label>
                            <select name="country" class="form-control">
                                <option value="Pakistan" selected>Pakistan</option>
                                <option value="United States">United States</option>
                                <option value="Canada">Canada</option>
                                <option value="United Kingdom">United Kingdom</option>
                                <option value="Australia">Australia</option>
                                <option value="Germany">Germany</option>
                                <option value="France">France</option>
                            </select>
                        </div>
                    </div>
                    
<!-- Payment Method -->
                    <div class="checkout-section">
                        <h3 class="checkout-section-title">
                            <i class="fas fa-credit-card" style="color: var(--accent-color); margin-right: 10px;"></i>
                            Payment Method
                        </h3>
                        <div class="payment-methods">
                            <div class="payment-method selected">
                                <input type="radio" name="payment_method" value="cod" checked>
                                <div class="payment-method-info">
                                    <h4>Cash on Delivery</h4>
                                    <p>Pay when you receive your order</p>
                                </div>
                            </div>
                            <div class="payment-method">
                                <input type="radio" name="payment_method" value="jazzcash">
                                <div class="payment-method-info">
                                    <h4>JazzCash</h4>
                                    <p>Pay via JazzCash - OTP Verification</p>
                                </div>
                            </div>
                            <div class="payment-method">
                                <input type="radio" name="payment_method" value="easypaisa">
                                <div class="payment-method-info">
                                    <h4>EasyPaisa</h4>
                                    <p>Pay via EasyPaisa - OTP Verification</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                
                <!-- Order Summary -->
                <div class="checkout-order-summary">
                    <h3>Order Summary</h3>
                    
                    <div class="checkout-items">
                        <?php foreach ($cartItems as $item): 
                            $itemPrice = $item['sale_price'] ?? $item['price'];
                        ?>
                            <div class="checkout-item">
                                <div class="checkout-item-image">
                                    <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $item['image']; ?>" 
                                         alt="<?php echo $item['name']; ?>"
                                         onerror="this.src='<?php echo SITE_URL; ?>/assets/images/uploads/placeholder.svg'">
                                    <span class="checkout-item-qty"><?php echo $item['quantity']; ?></span>
                                </div>
                                <div class="checkout-item-info">
                                    <h4><?php echo $item['name']; ?></h4>
                                    <p>
                                        <?php if ($item['size']) echo 'Size: ' . $item['size']; ?>
                                        <?php if ($item['color']) echo ' / ' . $item['color']; ?>
                                    </p>
                                </div>
                                <div class="checkout-item-price">
                                    <?php echo formatPrice($itemPrice * $item['quantity']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="checkout-totals">
                        <div class="checkout-total-row">
                            <span>Subtotal</span>
                            <span><?php echo formatPrice($cartTotal); ?></span>
                        </div>
                        <div class="checkout-total-row">
                            <span>Shipping</span>
                            <span>
                                <?php if ($shippingCost == 0): ?>
                                    <span style="color: var(--success-color);">FREE</span>
                                <?php else: ?>
                                    <?php echo formatPrice($shippingCost); ?>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="checkout-total-row">
                            <span>Tax (<?php echo (TAX_RATE * 100); ?>%)</span>
                            <span><?php echo formatPrice($tax); ?></span>
                        </div>
                        <div class="checkout-total-row total">
                            <span>Total</span>
                            <span class="amount"><?php echo formatPrice($total); ?></span>
                        </div>
                    </div>
                    
                    <div class="checkout-submit">
                        <button type="submit" class="btn btn-primary btn-lg btn-block">
                            <i class="fas fa-lock"></i> Place Order
                        </button>
                        <p style="text-align: center; font-size: 0.8125rem; color: var(--text-muted); margin-top: 15px;">
                            <i class="fas fa-shield-halved"></i> Your payment information is secure
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
