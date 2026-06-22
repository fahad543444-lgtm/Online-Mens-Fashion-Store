<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'FAQ - Frequently Asked Questions';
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
        .faq-section { padding: 80px 0; max-width: 800px; margin: 0 auto; }
        .faq-item { background: var(--bg-secondary); border-radius: 12px; padding: 25px; margin-bottom: 20px; }
        .faq-item h3 { margin-bottom: 15px; color: var(--heading-color); display: flex; align-items: center; gap: 10px; }
        .faq-item h3 i { color: var(--accent-color); }
        .faq-item p { color: var(--text-muted); line-height: 1.7; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>
    
    <section class="page-header">
        <div class="container">
            <h1>Frequently Asked Questions</h1>
            <p>Find answers to common questions about our products and services</p>
        </div>
    </section>
    
    <section class="faq-section">
        <div class="container">
            <div class="faq-item">
                <h3><i class="fas fa-tshirt"></i> How do I find my size?</h3>
                <p>Each product page has a detailed size guide. You can also refer to our Size Guide page for measurement charts. If you're between sizes, we recommend sizing up for a comfortable fit.</p>
            </div>
            
            <div class="faq-item">
                <h3><i class="fas fa-truck"></i> How long does delivery take?</h3>
                <p>Standard delivery takes 3-5 business days within major cities and 5-7 days for other areas. Express delivery is available for an additional Rs 199.</p>
            </div>
            
            <div class="faq-item">
                <h3><i class="fas fa-rotate-left"></i> What is your return policy?</h3>
                <p>We offer a 7-day return policy for unused items in original packaging. Sale items can only be exchanged. Contact our support team to initiate a return.</p>
            </div>
            
            <div class="faq-item">
                <h3><i class="fas fa-credit-card"></i> What payment methods do you accept?</h3>
                <p>We accept Cash on Delivery (COD), JazzCash, EasyPaisa, and all major credit/debit cards. All online payments are securely processed.</p>
            </div>
            
            <div class="faq-item">
                <h3><i class="fas fa-undo"></i> How do I exchange an item?</h3>
                <p>Contact our support team via WhatsApp or email with your order number and exchange request. We'll arrange pickup and send the new item once we receive the original.</p>
            </div>
            
            <div class="faq-item">
                <h3><i class="fas fa-headset"></i> How can I track my order?</h3>
                <p>Once your order is shipped, you'll receive a tracking number via SMS and email. You can also track your order on our Track Order page.</p>
            </div>
        </div>
    </section>
    
    <?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
