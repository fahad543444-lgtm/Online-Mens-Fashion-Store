<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Privacy Policy';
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
        .policy-section { padding: 80px 0; }
        .policy-content { max-width: 800px; margin: 0 auto; }
        .policy-content h2 { font-size: 1.5rem; margin: 30px 0 15px; color: var(--accent-color); }
        .policy-content p { color: var(--text-muted); line-height: 1.8; margin-bottom: 15px; }
        .policy-content ul { color: var(--text-muted); margin-left: 25px; margin-bottom: 15px; }
        .policy-content li { margin-bottom: 8px; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>
    
    <section class="page-header">
        <div class="container">
            <h1>Privacy Policy</h1>
            <p>Last updated: April 2026</p>
        </div>
    </section>
    
    <section class="policy-section">
        <div class="container">
            <div class="policy-content">
                <h2>Information We Collect</h2>
                <p>We collect information you provide directly including:</p>
                <ul>
                    <li>Name, email, phone number, and shipping address</li>
                    <li>Payment information (processed securely via third-party)</li>
                    <li>Account credentials when you register</li>
                    <li>Communication preferences and messages</li>
                </ul>
                
                <h2>How We Use Your Information</h2>
                <p>Your information is used to:</p>
                <ul>
                    <li>Process and deliver your orders</li>
                    <li>Send order updates and delivery notifications</li>
                    <li>Respond to your queries and support requests</li>
                    <li>Improve our products and services</li>
                    <li>Send promotional offers (only with your consent)</li>
                </ul>
                
                <h2>Information Protection</h2>
                <p>We implement industry-standard security measures to protect your personal information. All payment transactions are encrypted and processed through secure payment gateways.</p>
                
                <h2>Third-Party Disclosure</h2>
                <p>We do not sell, trade, or transfer your personal information to third parties except as necessary to fulfill your orders (courier services, payment processors).</p>
                
                <h2>Cookies</h2>
                <p>Our website uses cookies to enhance your browsing experience and remember your preferences. You can disable cookies in your browser settings.</p>
                
                <h2>Contact Us</h2>
                <p>For privacy-related concerns, contact us at support@mfstore.com or call +92-321-1234567.</p>
            </div>
        </div>
    </section>
    
    <?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
