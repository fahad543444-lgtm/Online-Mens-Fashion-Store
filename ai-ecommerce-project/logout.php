<?php
/**
 * Logout Handler
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

// Logout user
logoutUser();

// Redirect to home page
redirect('/');
