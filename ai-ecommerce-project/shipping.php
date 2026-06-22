<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Shipping Information';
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
        .page-header p { color: rgba(255,255,255,0.7); }
        .shipping-section { padding: 80px 0; }
        .shipping-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .shipping-card { background: var(--bg-secondary); border-radius: 12px; padding: 30px; text-align: center; }
        .shipping-card i { font-size: 3rem; color: var(--accent-color); margin-bottom: 20px; }
        .shipping-card h3 { margin-bottom: 15px; }
        .shipping-card p { color: var(--text-muted); }
        .shipping-table { background: var(--bg-secondary); border-radius: 12px; padding: 30px; margin-top: 40px; }
        .shipping-table table { width: 100%; border-collapse: collapse; }
        .shipping-table th, .shipping-table td { padding: 15px; text-align: left; border-bottom: 1px solid var(--border-color); }
        .shipping-table th { color: var(--accent-color); }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>
    
    <section class="page-header">
        <div class="container">
            <h1>Shipping Information</h1>
            <p>Fast and reliable delivery across Pakistan</p>
        </div>
    </section>
    
    <section class="shipping-section">
        <div class="container">
            <div class="shipping-grid">
                <div class="shipping-card">
                    <i class="fas fa-truck"></i>
                    <h3>Standard Delivery</h3>
                    <p>Rs 199 delivery charge. Arrives in 3-5 business days for major cities, 5-7 days for other areas.</p>
                </div>
                
                <div class="shipping-card">
                    <i class="fas fa-bolt"></i>
                    <h3>Express Delivery</h3>
                    <p>Rs 399 delivery charge. Arrives in 1-2 business days for select cities.</p>
                </div>
                
                <div class="shipping-card">
                    <i class="fas fa-gift"></i>
                    <h3>Free Shipping</h3>
                    <p>Free delivery on orders over Rs 2,999. No hidden charges!</p>
                </div>
            </div>
            
            <div class="shipping-table">
                <h3 style="margin-bottom: 20px;">Delivery Times by City</h3>
                <table>
                    <tr><th>City</th><th>Standard</th><th>Express</th></tr>
                    <tr><td>Karachi</td><td>2-3 Days</td><td>Next Day</td></tr>
                    <tr><td>Lahore</td><td>2-3 Days</td><td>Next Day</td></tr>
                    <tr><td>Islamabad</td><td>3-4 Days</td><td>1-2 Days</td></tr>
                    <tr><td>Rawalpindi</td><td>3-4 Days</td><td>1-2 Days</td></tr>
                    <tr><td>Peshawar</td><td>4-5 Days</td><td>2-3 Days</td></tr>
                    <tr><td>Other Cities</td><td>5-7 Days</td><td>3-4 Days</td></tr>
                </table>
            </div>
        </div>
    </section>
    
    <?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
