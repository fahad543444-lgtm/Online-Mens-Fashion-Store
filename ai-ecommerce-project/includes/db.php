<?php
/**
 * Database Connection File
 * Include this file to get database connection
 */

require_once __DIR__ . '/../config/config.php';

// Get database connection using the config function
$pdo = getDBConnection();

/**
 * Execute a query with parameters
 */
function query($sql, $params = []) {
    global $pdo;
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("Query Error: " . $e->getMessage());
        throw $e;
    }
}

/**
 * Fetch all rows from a query
 */
function fetchAll($sql, $params = []) {
    $stmt = query($sql, $params);
    return $stmt->fetchAll();
}

/**
 * Fetch single row from a query
 */
function fetchOne($sql, $params = []) {
    $stmt = query($sql, $params);
    return $stmt->fetch();
}

/**
 * Get last inserted ID
 */
function lastInsertId() {
    global $pdo;
    return $pdo->lastInsertId();
}

/**
 * Get all categories
 */
function getAllCategories() {
    return fetchAll("SELECT * FROM categories ORDER BY name");
}

/**
 * Get category by slug
 */
function getCategoryBySlug($slug) {
    return fetchOne("SELECT * FROM categories WHERE slug = ?", [$slug]);
}

/**
 * Get category by ID
 */
function getCategoryById($id) {
    return fetchOne("SELECT * FROM categories WHERE id = ?", [$id]);
}
