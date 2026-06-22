<?php
/**
 * Products API - For Chat Bot
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

$action = isset($_GET['action']) ? $_GET['action'] : 'all';
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

if ($action === 'new') {
    $products = fetchAll("
        SELECT id, name, slug, price, sale_price, image, category_id
        FROM products 
        WHERE active = 1 
        ORDER BY created_at DESC 
        LIMIT $limit
    ");
} elseif ($action === 'best') {
    $products = fetchAll("
        SELECT id, name, slug, price, sale_price, image, category_id
        FROM products 
        WHERE active = 1 
        ORDER BY views DESC 
        LIMIT $limit
    ");
} elseif ($action === 'search' && isset($_GET['q'])) {
    $q = '%' . sanitize($_GET['q']) . '%';
    $products = fetchAll("
        SELECT id, name, slug, price, sale_price, image, category_id
        FROM products 
        WHERE active = 1 AND name LIKE ?
        ORDER BY views DESC 
        LIMIT $limit
    ", [$q]);
} else {
    $products = fetchAll("
        SELECT id, name, slug, price, sale_price, image, category_id
        FROM products 
        WHERE active = 1 
        ORDER BY created_at DESC 
        LIMIT $limit
    ");
}

echo json_encode($products);