<?php
/**
 * Payment Verification Page
 * OTP verification for JazzCash/EasyPaisa
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$cartItems = getCartItems();
$cartTotal = getCartTotal();

if (empty($cartItems)) {
    redirect('/cart.php');
}

$shippingCost = $cartTotal >= FREE_SHIPPING_THRESHOLD ? 0 : SHIPPING_COST;
$tax = $cartTotal * TAX_RATE;
$total = $cartTotal + $shippingCost + $tax;

$paymentMethod = $_SESSION['pending_payment_method'] ?? '';
$paymentMobile = $_SESSION['pending_mobile'] ?? '';

// Process OTP request
if (isset($_POST['request_otp'])) {
    $mobile = sanitize($_POST['mobile'] ?? '');
    
    if (empty($mobile) || strlen($mobile) != 11) {
        $error = 'Please enter valid 11-digit mobile number';
    } else {
        // Generate OTP (simulated - in real use JazzCash/EasyPaisa API)
        $otp = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
        
        // Store in session (in real app, send via SMS API)
        $_SESSION['payment_otp'] = $otp;
        $_SESSION['payment_mobile'] = $mobile;
        $_SESSION['otp_expires'] = time() + 300; // 5 minutes
        
        $otpSent = true;
        $error = ''; // Comment out to see real OTP for testing
        // $error = "Test OTP: $otp"; // Remove in production - FOR TESTING ONLY
    }
}

// Verify OTP
if (isset($_POST['verify_otp'])) {
    $enteredOtp = sanitize($_POST['otp'] ?? '');
    $mobile = sanitize($_POST['mobile'] ?? $_SESSION['payment_mobile'] ?? '');
    
    if (empty($enteredOtp)) {
        $error = 'Please enter OTP';
    } elseif (!isset($_SESSION['payment_otp']) || $_SESSION['payment_otp'] != $enteredOtp) {
        $error = 'Invalid OTP. Please try again.';
    } elseif (isset($_SESSION['otp_expires']) && time() > $_SESSION['otp_expires']) {
        $error = 'OTP expired. Please request new OTP.';
    } else {
        // OTP verified - create order
        $_SESSION['payment_verified'] = true;
        $_SESSION['verified_mobile'] = $mobile;
        
        // Create order now
        $orderData = $_SESSION['pending_order_data'] ?? [];
        $orderData['payment_method'] = $_SESSION['pending_payment_method'];
        $orderData['payment_mobile'] = $mobile;
        $orderData['payment_status'] = 'paid';
        
        if (!empty($orderData)) {
            $result = createOrder($orderData);
            if ($result['success']) {
                $_SESSION['order_number'] = $result['order_number'];
                unset($_SESSION['payment_otp'], $_SESSION['otp_expires'], $_SESSION['pending_payment_method'], $_SESSION['pending_order_data']);
                redirect('/order-confirmation.php?order=' . $result['order_number']);
            }
        }
        
        $error = 'Order data not found. Please try again.';
    }
}

$pageTitle = 'Payment Verification';
require_once __DIR__ . '/includes/header.php';
?>

<style>
.payment-verification-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 40px 20px;
}

.payment-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.15);
    max-width: 450px;
    width: 100%;
    overflow: hidden;
}

.payment-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    text-align: center;
}

.payment-header h1 {
    margin: 0 0 10px 0;
    font-size: 24px;
}

.payment-header p {
    margin: 0;
    opacity: 0.9;
}

.payment-body {
    padding: 30px;
}

.amount-display {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    margin-bottom: 25px;
}

.amount-display .label {
    font-size: 14px;
    color: #666;
    margin-bottom: 5px;
}

.amount-display .amount {
    font-size: 32px;
    font-weight: 700;
    color: #667eea;
}

.payment-method-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 36px;
    color: white;
}

.otp-input-group {
    display: flex;
    gap: 10px;
    margin: 20px 0;
}

.otp-input-group input {
    flex: 1;
    padding: 15px;
    font-size: 24px;
    text-align: center;
    letter-spacing: 8px;
    border: 2px solid #ddd;
    border-radius: 10px;
    transition: border-color 0.3s;
}

.otp-input-group input:focus {
    outline: none;
    border-color: #667eea;
}

.mobile-input {
    padding: 15px;
    font-size: 18px;
    border: 2px solid #ddd;
    border-radius: 10px;
    width: 100%;
    margin-bottom: 15px;
}

.mobile-input:focus {
    outline: none;
    border-color: #667eea;
}

.resend-link {
    text-align: center;
    margin-top: 15px;
}

.resend-link a {
    color: #667eea;
    text-decoration: none;
    font-size: 14px;
}

.resend-link a:hover {
    text-decoration: underline;
}

.timer {
    font-size: 14px;
    color: #666;
    text-align: center;
    margin-top: 10px;
}

.success-icon {
    width: 80px;
    height: 80px;
    background: #28a745;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 40px;
    color: white;
}
</style>

<div class="payment-verification-page">
    <div class="payment-card">
        <div class="payment-header">
            <div class="payment-method-icon">
                <i class="fas fa-mobile-alt"></i>
            </div>
            <h1>Payment Verification</h1>
            <p>Verify your payment with OTP</p>
        </div>
        
        <div class="payment-body">
            <?php if (isset($error)): ?>
                <div class="auth-error mb-3"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (isset($otpSent)): ?>
                <!-- OTP Verification Form -->
                <form method="POST" action="">
                    <div class="amount-display">
                        <div class="label">Amount to Pay</div>
                        <div class="amount">Rs <?php echo number_format($total); ?></div>
                    </div>
                    
                    <p style="text-align: center; color: #666; margin-bottom: 20px;">
                        <i class="fas fa-check-circle" style="color: #28a745;"></i>
                        OTP sent to <strong><?php echo $_SESSION['payment_mobile']; ?></strong>
                    </p>
                    
                    <div class="form-group">
                        <label class="form-label">Enter 4-digit OTP</label>
                        <input type="text" name="otp" class="otp-input-group" 
                               placeholder="----" maxlength="4" pattern="\d{4}"
                               inputmode="numeric" autocomplete="one-time-code" required>
                    </div>
                    
                    <input type="hidden" name="mobile" value="<?php echo $_SESSION['payment_mobile']; ?>">
                    
                    <button type="submit" name="verify_otp" class="btn btn-primary btn-lg btn-block">
                        <i class="fas fa-check"></i> Verify & Pay
                    </button>
                    
                    <div class="resend-link">
                        <p>Didn't receive OTP?</p>
                        <form method="POST" action="" style="display: inline;">
                            <button type="submit" name="request_otp" style="background: none; border: none; color: #667eea; cursor: pointer; text-decoration: underline;">
                                Resend OTP
                            </button>
                        </form>
                    </div>
                </form>
                
            <?php else: ?>
                <!-- Mobile Number Form -->
                <form method="POST" action="">
                    <div class="amount-display">
                        <div class="label">Amount to Pay</div>
                        <div class="amount">Rs <?php echo number_format($total); ?></div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Your Mobile Number (JazzCash/EasyPaisa registered)</label>
                        <input type="tel" name="mobile" class="mobile-input" 
                               placeholder="0312-3456789" maxlength="11" 
                               pattern="03[0-9]{9}" required>
                        <p style="font-size: 12px; color: #888; margin-top: 5px;">
                            Enter the mobile number registered with JazzCash or EasyPaisa
                        </p>
                    </div>
                    
                    <button type="submit" name="request_otp" class="btn btn-primary btn-lg btn-block">
                        <i class="fas fa-paper-plane"></i> Send OTP
                    </button>
                </form>
                
            <?php endif; ?>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="<?php echo SITE_URL; ?>/checkout.php" style="color: #666; text-decoration: none; font-size: 14px;">
                    <i class="fas fa-arrow-left"></i> Back to Checkout
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>