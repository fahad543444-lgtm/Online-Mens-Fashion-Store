<?php
/**
 * Search API
 * Returns product suggestions for search autocomplete
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

$query = isset($_GET['q']) ? sanitize($_GET['q']) : '';

if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

try {
    $products = fetchAll("
        SELECT p.id, p.name, p.slug, p.price, p.sale_price, p.image, c.name as category
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.active = 1 AND (p.name LIKE CONCAT('%', ?, '%') OR p.description LIKE CONCAT('%', ?, '%'))
        ORDER BY p.name LIKE CONCAT('%', ?, '%') DESC, p.created_at DESC
        LIMIT 8
    ", [$query, $query, $query]);
    
    // Ensure image has default
    foreach ($products as &$product) {
        if (empty($product['image'])) {
            $product['image'] = 'default.jpg';
        }
    }
    
    echo json_encode($products);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
