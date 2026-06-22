<?php
/**
 * Header Template
 * Include at the top of all frontend pages
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

// Get cart count
$cartCount = getCartCount();
$categories = getAllCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo isset($pageDescription) ? $pageDescription : "Premium Men's Fashion Store - Shop the latest trends in men's clothing, shoes, and accessories."; ?>">
    <script>const SITE_URL = '<?php echo SITE_URL; ?>';</script>
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_TITLE; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAYAAABzenr0AAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAAABhSURBVFhH7c4xDQAgEETRMhhBHdQjdRIngjZog8tBHRQjdZCLIk4fBQJ/zQYJ9j8B8lMkN8oG1UE6YA0Yp4O8C+fC6rF8sH6yF5pL5w76YV7w7vI3pF6kZ4wXc4L5UD5gXgAAHxQb3u8z4IAAAAASUVORK5CYII=">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/styles.css">
    
    <?php if (isset($extraHead)): ?>
        <?php echo $extraHead; ?>
    <?php endif; ?>
</head>
<body>
    <!-- Toast Notifications Container -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- Header -->
    <header class="header" id="header">
        <div class="header-top">
            <div class="container">
                <div class="header-top-content">
                    <p class="header-message">Free shipping on orders over Rs <?php echo number_format(FREE_SHIPPING_THRESHOLD); ?></p>
                    <div class="header-top-links">
                        <?php if (isLoggedIn()): ?>
                            <a href="<?php echo SITE_URL; ?>/account.php"><i class="fas fa-user"></i> My Account</a>
                            <a href="<?php echo SITE_URL; ?>/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        <?php else: ?>
                            <a href="<?php echo SITE_URL; ?>/login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                            <a href="<?php echo SITE_URL; ?>/register.php"><i class="fas fa-user-plus"></i> Register</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="header-main">
            <div class="container">
                <div class="header-main-content">
                    <!-- Logo -->
                    <a href="<?php echo SITE_URL; ?>/" class="logo">
                        <span class="logo-text"><?php echo SITE_NAME; ?></span>
                    </a>
                    
                    <!-- Navigation -->
                    <nav class="nav-menu" id="navMenu">
                        <ul class="nav-list">
                            <li class="nav-item"><a href="<?php echo SITE_URL; ?>/" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a></li>
                            <li class="nav-item nav-dropdown">
                                <a href="<?php echo SITE_URL; ?>/shop.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'shop.php' ? 'active' : ''; ?>">Shop <i class="fas fa-chevron-down"></i></a>
                                <div class="nav-dropdown-menu">
                                    <div class="dropdown-column">
                                        <h4>Categories</h4>
                                        <?php foreach ($categories as $cat): ?>
                                            <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo $cat['slug']; ?>"><?php echo ucfirst($cat['name']); ?></a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </li>
                            <li class="nav-item"><a href="<?php echo SITE_URL; ?>/shop.php?featured=1" class="nav-link">New Arrivals</a></li>
                            <li class="nav-item"><a href="<?php echo SITE_URL; ?>/about.php" class="nav-link">About</a></li>
                            <li class="nav-item"><a href="<?php echo SITE_URL; ?>/contact.php" class="nav-link">Contact</a></li>
                            <?php if (isAdmin()): ?>
                            <li class="nav-item"><a href="<?php echo SITE_URL; ?>/admin/" class="nav-link"><i class="fas fa-cog"></i> Admin</a></li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                    
                    <!-- Header Actions -->
                    <div class="header-actions">
                        <!-- Search -->
                        <div class="search-wrapper" id="searchWrapper">
                            <button type="button" class="header-btn" id="searchBtn" aria-label="Search">
                                <i class="fas fa-search"></i>
                            </button>
                            <div class="search-dropdown" id="searchDropdown">
                                <form action="<?php echo SITE_URL; ?>/shop.php" method="GET" class="search-form" onsubmit="return true;">
                                    <input type="text" name="search" placeholder="Search products..." id="searchInput" autocomplete="off">
                                    <button type="submit"><i class="fas fa-search"></i></button>
                                </form>
                                <div class="search-suggestions" id="searchSuggestions"></div>
                            </div>
                        </div>
                        
                        <!-- Wishlist -->
                        <a href="<?php echo SITE_URL; ?>/my-wishlist.php" class="header-btn" aria-label="Wishlist">
                            <i class="far fa-heart"></i>
                            <span class="btn-badge" id="wishlistBadge">0</span>
                        </a>
                        
                        <!-- Cart -->
                        <a href="<?php echo SITE_URL; ?>/cart.php" class="header-btn cart-btn" aria-label="Cart">
                            <i class="fas fa-shopping-bag"></i>
                            <span class="btn-badge" id="cartBadge"><?php echo $cartCount; ?></span>
                        </a>
                        
                        <!-- Mobile Menu Toggle -->
                        <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu">
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>
    
    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-header">
            <span class="logo-text">MF<span class="logo-accent">STORE</span></span>
            <button class="mobile-menu-close" id="mobileMenuClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav class="mobile-menu-nav">
            <a href="<?php echo SITE_URL; ?>/">Home</a>
            <a href="<?php echo SITE_URL; ?>/shop.php">Shop All</a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo $cat['slug']; ?>" class="mobile-submenu-trigger"><?php echo ucfirst($cat['name']); ?></a>
            <?php endforeach; ?>
            <a href="<?php echo SITE_URL; ?>/shop.php?featured=1">New Arrivals</a>
            <a href="<?php echo SITE_URL; ?>/about.php">About</a>
            <a href="<?php echo SITE_URL; ?>/contact.php">Contact</a>
            <?php if (isAdmin()): ?>
            <a href="<?php echo SITE_URL; ?>/admin/" style="color: var(--accent-color);"><i class="fas fa-cog"></i> Admin Panel</a>
            <?php endif; ?>
        </nav>
        <?php if (isLoggedIn()): ?>
            <div class="mobile-menu-footer">
                <a href="<?php echo SITE_URL; ?>/account.php" class="btn btn-outline btn-block"><i class="fas fa-user"></i> My Account</a>
                <a href="<?php echo SITE_URL; ?>/logout.php" class="btn btn-outline btn-block"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        <?php else: ?>
            <div class="mobile-menu-footer">
                <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-outline btn-block"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="<?php echo SITE_URL; ?>/register.php" class="btn btn-primary btn-block"><i class="fas fa-user-plus"></i> Register</a>
            </div>
        <?php endif; ?>
    </div>

<?php require_once __DIR__ . '/chat-widget.php'; ?>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
