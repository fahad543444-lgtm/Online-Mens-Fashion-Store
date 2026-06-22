<?php
/**
 * 404 Not Found Page
 */
require_once __DIR__ . '/config/config.php';

$pageTitle = '404 - Page Not Found';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | <?php echo SITE_NAME; ?></title>
    <link rel="icon" type="image/png" href="<?php echo SITE_URL; ?>/assets/images/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/styles.css">
</head>
<body style="background: linear-gradient(135deg, #1a1a1a 0%, #2c2c2c 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0;">
    <div style="text-align: center; color: #fff; padding: 40px;">
        <h1 style="font-size: 8rem; font-weight: 700; margin: 0; color: #c5a47e;">404</h1>
        <h2 style="font-size: 2rem; margin: 20px 0; font-weight: 400;">Page Not Found</h2>
        <p style="color: rgba(255,255,255,0.7); margin-bottom: 40px; max-width: 400px;">
            Sorry, the page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
        </p>
        <a href="<?php echo SITE_URL; ?>/" style="display: inline-block; padding: 15px 40px; background: #c5a47e; color: #fff; text-decoration: none; border-radius: 4px; font-weight: 600; transition: background 0.3s;">
            <i class="fas fa-home"></i> Back to Home
        </a>
    </div>
</body>
</html>
