<?php
/**
 * Wishlist Handler
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

header('Content-Type: application/json');

// Handle POST request (add to wishlist)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Please login to add items to wishlist', 'login' => true]);
        exit;
    }
    
    $productId = (int)($_POST['product_id'] ?? 0);
    
    if ($productId <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product']);
        exit;
    }
    
    // Check if product exists
    $product = fetchOne("SELECT id, name FROM products WHERE id = ? AND active = 1", [$productId]);
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }
    
    // Check if already in wishlist
    $existing = fetchOne("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?", [$_SESSION['user_id'], $productId]);
    
    if ($existing) {
        // Remove from wishlist
        $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?")->execute([$_SESSION['user_id'], $productId]);
        $count = fetchOne("SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?", [$_SESSION['user_id']])['count'];
        echo json_encode(['success' => true, 'message' => 'Removed from wishlist', 'removed' => true, 'count' => $count]);
    } else {
        // Add to wishlist
        $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)")->execute([$_SESSION['user_id'], $productId]);
        $count = fetchOne("SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?", [$_SESSION['user_id']])['count'];
        echo json_encode(['success' => true, 'message' => 'Added to wishlist!', 'count' => $count]);
    }
    exit;
}

// Handle GET request (get wishlist count)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $userId = $_SESSION['user_id'] ?? 0;
    $count = fetchOne("SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?", [$userId])['count'];
    echo json_encode(['success' => true, 'count' => $count]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
