<?php
/**
 * Configuration File
 * Contains all application settings and constants
 */

// Prevent direct access
if (!defined('SITE_ROOT')) {
    define('SITE_ROOT', dirname(__DIR__));
}

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'mens_fashion_store');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Site Configuration
define('SITE_NAME', 'Men\'s Fashion Store');
define('SITE_TITLE', 'Men\'s Fashion Store');
define('SITE_URL', 'http://localhost/ai-ecommerce-project');
define('SITE_EMAIL', 'support@mfstore.com');

// Social Media Links
define('SOCIAL_FACEBOOK', 'https://facebook.com/mfstore');
define('SOCIAL_TWITTER', 'https://twitter.com/mfstore');
define('SOCIAL_INSTAGRAM', 'https://instagram.com/mfstore');
define('SOCIAL_PINTEREST', 'https://pinterest.com/mfstore');
define('SOCIAL_YOUTUBE', 'https://youtube.com/mfstore');
define('SOCIAL_TIKTOK', 'https://tiktok.com/@mfstore');

// Path Configuration
define('INCLUDE_PATH', SITE_ROOT . '/includes');
define('ASSETS_PATH', SITE_ROOT . '/assets');
define('UPLOADS_PATH', SITE_ROOT . '/assets/images/uploads');

// Currency Configuration
define('CURRENCY_SYMBOL', 'Rs');
define('CURRENCY_CODE', 'PKR');
define('USD_TO_PKR', 280); // Exchange rate

// Tax and Shipping
define('TAX_RATE', 0.00); // No tax for local
define('SHIPPING_COST', 199); // Flat rate shipping Rs 199
define('FREE_SHIPPING_THRESHOLD', 2999); // Free shipping over Rs 2999

// Pagination
define('PRODUCTS_PER_PAGE', 12);
define('ADMIN_PER_PAGE', 20);

// Security
define('SESSION_LIFETIME', 86400); // 24 hours
define('CSRF_TOKEN_NAME', 'csrf_token');

// Timezone
date_default_timezone_set('America/New_York');

/**
 * Get PDO Database Connection
 * Uses singleton pattern to prevent multiple connections
 */
function getDBConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    return $pdo;
}

/**
 * Get Session ID (for cart)
 * Creates a unique session identifier for guests
 */
function getSessionId() {
    if (isset($_SESSION['user_id'])) {
        return 'user_' . $_SESSION['user_id'];
    }
    
    if (!isset($_SESSION['guest_id'])) {
        $_SESSION['guest_id'] = uniqid('guest_', true);
    }
    
    return $_SESSION['guest_id'];
}

/**
 * Generate CSRF Token
 */
function generateCSRFToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF Token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Sanitize Input
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Format Price
 */
function formatPrice($price) {
    return CURRENCY_SYMBOL . ' ' . number_format((float)$price, 0);
}

/**
 * Redirect Helper
 */
function redirect($url) {
    header("Location: " . SITE_URL . $url);
    exit();
}

/**
 * JSON Response
 */
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Require Login (redirect if not logged in)
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        redirect('/login.php');
    }
}

/**
 * Require Admin (redirect if not admin)
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        redirect('/');
    }
}
