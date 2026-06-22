<?php
/**
 * Newsletter API
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

$email = isset($_POST['email']) ? sanitize($_POST['email']) : '';

if (empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Email is required']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

// Check if already subscribed
$existing = fetchOne("SELECT id FROM newsletter WHERE email = ?", [$email]);

if ($existing) {
    echo json_encode(['success' => true, 'message' => 'You are already subscribed!']);
    exit;
}

// Add to newsletter
$insert = query("INSERT INTO newsletter (email, subscribed_at) VALUES (?, NOW())", [$email]);

if ($insert) {
    echo json_encode(['success' => true, 'message' => 'Thank you for subscribing!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Something went wrong. Please try again.']);
}