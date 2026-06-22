<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Terms of Service';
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
        .terms-section { padding: 80px 0; }
        .terms-content { max-width: 800px; margin: 0 auto; }
        .terms-content h2 { font-size: 1.5rem; margin: 30px 0 15px; color: var(--accent-color); }
        .terms-content p { color: var(--text-muted); line-height: 1.8; margin-bottom: 15px; }
        .terms-content ul { color: var(--text-muted); margin-left: 25px; margin-bottom: 15px; }
        .terms-content li { margin-bottom: 8px; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>
    
    <section class="page-header">
        <div class="container">
            <h1>Terms of Service</h1>
            <p>Last updated: April 2026</p>
        </div>
    </section>
    
    <section class="terms-section">
        <div class="container">
            <div class="terms-content">
                <h2>Agreement to Terms</h2>
                <p>By accessing and using the MFStore website, you accept and agree to be bound by these Terms of Service. If you do not agree with any part of these terms, please do not use our website.</p>
                
                <h2>Products and Pricing</h2>
                <p>All products are subject to availability. We reserve the right to limit quantities or discontinue products at any time. Prices are listed in Pakistani Rupees (PKR) and are subject to change without notice.</p>
                
                <h2>Orders and Payment</h2>
                <ul>
                    <li>Orders are confirmed only after payment verification</li>
                    <li>We accept Cash on Delivery, JazzCash, EasyPaisa, and card payments</li>
                    <li>We reserve the right to cancel suspicious or fraudulent orders</li>
                    <li>Prices include applicable taxes unless stated otherwise</li>
                </ul>
                
                <h2>Shipping and Delivery</h2>
                <p>Delivery times are estimates and not guaranteed. We are not responsible for delays caused by courier services, weather conditions, or circumstances beyond our control.</p>
                
                <h2>Returns and Refunds</h2>
                <p>Returns are accepted within 7 days of delivery for eligible items. Sale items can only be exchanged. Refunds are processed within 3-5 business days after receiving returned items.</p>
                
                <h2>Intellectual Property</h2>
                <p>All content on this website including text, images, logos, and designs are the property of MFStore and protected by copyright laws.</p>
                
                <h2>Limitation of Liability</h2>
                <p>MFStore shall not be liable for any indirect, incidental, or consequential damages arising from the use of our website or products.</p>
                
                <h2>Contact</h2>
                <p>For questions about these terms, contact us at support@mfstore.com or call +92-321-1234567.</p>
            </div>
        </div>
    </section>
    
    <?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
