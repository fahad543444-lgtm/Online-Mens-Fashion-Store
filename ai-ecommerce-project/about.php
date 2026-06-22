<?php
/**
 * About Page - MFStore Men's Fashion
 */
require_once __DIR__ . '/config/config.php';

$pageTitle = 'About Us';
$pageDescription = "Learn about MFStore's mission to provide premium men's fashion. Quality craftsmanship meets timeless design.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/styles.css">
    <style>
        .about-hero { padding: 150px 0 80px; background: linear-gradient(135deg, #1a1a1a 0%, #2c2c2c 100%); color: #fff; text-align: center; }
        .about-hero h1 { font-size: 3rem; margin-bottom: 20px; }
        .about-hero p { max-width: 600px; margin: 0 auto; color: rgba(255,255,255,0.8); font-size: 1.1rem; }
        .about-section { padding: 80px 0; }
        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
        .about-content h2 { font-size: 2rem; margin-bottom: 20px; }
        .about-content p { color: var(--text-muted); margin-bottom: 20px; line-height: 1.8; }
        .about-image { border-radius: 12px; overflow: hidden; background: var(--bg-secondary); min-height: 400px; display: flex; align-items: center; justify-content: center; }
        .about-image i { font-size: 5rem; color: var(--accent-color); }
        .values-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; margin-top: 60px; }
        .value-card { text-align: center; padding: 40px 20px; background: var(--bg-secondary); border-radius: 12px; }
        .value-card i { font-size: 2.5rem; color: var(--accent-color); margin-bottom: 20px; }
        .value-card h4 { margin-bottom: 10px; }
        .value-card p { color: var(--text-muted); font-size: 0.9rem; }
        @media (max-width: 992px) { .about-grid { grid-template-columns: 1fr; } .values-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 576px) { .values-grid { grid-template-columns: 1fr; } .about-hero h1 { font-size: 2rem; } }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>

    <section class="about-hero">
        <div class="container">
            <h1>About <span style="color: var(--accent-color);">MFStore</span></h1>
            <p>Elevating men's fashion since 2018. We believe quality craftsmanship and timeless design go hand in hand.</p>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="about-grid">
                <div class="about-content">
                    <h2>Our Story</h2>
                    <p>MFStore was founded with a simple mission: to provide men with high-quality, stylish clothing that stands the test of time. We started as a small boutique in New York and have grown into a trusted online destination for premium menswear.</p>
                    <p>We partner with the finest manufacturers and designers to bring you clothing made from premium materials. Every piece in our collection is carefully curated to ensure it meets our standards for quality, fit, and style.</p>
                    <p>Our team is passionate about fashion and dedicated to helping you look and feel your best. Whether you're dressing for the boardroom, a casual weekend, or a special occasion, we've got you covered.</p>
                </div>
                <div class="about-image">
                    <i class="fas fa-store"></i>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section bg-light">
        <div class="container">
            <div class="text-center" style="margin-bottom: 50px;">
                <h2>Our Values</h2>
                <p style="color: var(--text-muted);">What drives us every day</p>
            </div>
            <div class="values-grid">
                <div class="value-card">
                    <i class="fas fa-gem"></i>
                    <h4>Quality First</h4>
                    <p>We source only the finest materials and work with skilled craftsmen.</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-leaf"></i>
                    <h4>Sustainability</h4>
                    <p>Committed to reducing our environmental footprint through responsible practices.</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-heart"></i>
                    <h4>Customer Love</h4>
                    <p>Your satisfaction is our priority. We're here to help you every step of the way.</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-truck-fast"></i>
                    <h4>Fast Shipping</h4>
                    <p>Quick and reliable delivery so you can enjoy your new wardrobe sooner.</p>
                </div>
            </div>
        </div>
    </section>

    <?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
