<?php
/**
 * Product API
 * Returns single product details for quick view
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

$slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';

if (empty($slug)) {
    echo json_encode(['error' => 'Product slug required']);
    exit;
}

$product = fetchOne("
    SELECT p.*, c.name as category
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.slug = ? AND p.active = 1
", [$slug]);

if (!$product) {
    http_response_code(404);
    echo json_encode(['error' => 'Product not found']);
    exit;
}

// Get reviews count
$product['reviews_count'] = fetchOne(
    "SELECT COUNT(*) as count FROM reviews WHERE product_id = ? AND status = 'approved'",
    [$product['id']]
)['count'];

echo json_encode($product);
