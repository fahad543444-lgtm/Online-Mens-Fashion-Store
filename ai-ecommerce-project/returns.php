<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Returns & Exchanges';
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
        .returns-section { padding: 80px 0; }
        .returns-content { max-width: 800px; margin: 0 auto; }
        .returns-card { background: var(--bg-secondary); border-radius: 12px; padding: 30px; margin-bottom: 25px; }
        .returns-card h3 { margin-bottom: 15px; color: var(--accent-color); display: flex; align-items: center; gap: 10px; }
        .returns-card p, .returns-card li { color: var(--text-muted); line-height: 1.8; }
        .returns-card ul { margin-left: 20px; }
        .process-steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin: 40px 0; }
        .step { text-align: center; }
        .step-num { width: 40px; height: 40px; background: var(--accent-color); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-weight: bold; }
        .step h4 { margin-bottom: 8px; font-size: 0.95rem; }
        .step p { font-size: 0.85rem; color: var(--text-muted); }
        @media (max-width: 768px) { .process-steps { grid-template-columns: repeat(2, 1fr); } }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>
    
    <section class="page-header">
        <div class="container">
            <h1>Returns & Exchanges</h1>
            <p>Hassle-free returns within 7 days</p>
        </div>
    </section>
    
    <section class="returns-section">
        <div class="container">
            <div class="returns-content">
                <div class="process-steps">
                    <div class="step">
                        <div class="step-num">1</div>
                        <h4>Contact Us</h4>
                        <p>Email or WhatsApp with order number</p>
                    </div>
                    <div class="step">
                        <div class="step-num">2</div>
                        <h4>Get Approval</h4>
                        <p>We review and approve your request</p>
                    </div>
                    <div class="step">
                        <div class="step-num">3</div>
                        <h4>Ship Back</h4>
                        <p>Send item via our courier partner</p>
                    </div>
                    <div class="step">
                        <div class="step-num">4</div>
                        <h4>Get Refund</h4>
                        <p>Money transferred within 3-5 days</p>
                    </div>
                </div>
                
                <div class="returns-card">
                    <h3><i class="fas fa-check-circle"></i> Eligibility for Returns</h3>
                    <ul>
                        <li>Item unused, unworn, and with original tags attached</li>
                        <li>Returned within 7 days of delivery</li>
                        <li>Original packaging and receipt/invoice available</li>
                        <li>Reason for return clearly communicated</li>
                    </ul>
                </div>
                
                <div class="returns-card">
                    <h3><i class="fas fa-times-circle"></i> Items Not Eligible</h3>
                    <ul>
                        <li>Sale or discounted items (exchange only)</li>
                        <li>Innerwear, socks, and personal care items</li>
                        <li>Items damaged due to misuse or neglect</li>
                        <li>Items altered or customized per request</li>
                    </ul>
                </div>
                
                <div class="returns-card">
                    <h3><i class="fas fa-sync"></i> Exchange Process</h3>
                    <p>For size exchanges, simply contact us with your order number and the required size. We'll arrange pickup of the current item and send the new size at no extra delivery charge within Pakistan.</p>
                </div>
                
                <div class="returns-card">
                    <h3><i class="fas fa-money-bill"></i> Refund Timeline</h3>
                    <p>Once we receive and inspect your returned item, refunds are processed within 3-5 business days. Money will be transferred to your JazzCash, EasyPaisa, or bank account.</p>
                </div>
            </div>
        </div>
    </section>
    
    <?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
