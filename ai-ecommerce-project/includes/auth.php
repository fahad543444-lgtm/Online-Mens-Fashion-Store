<?php
/**
 * Authentication Functions
 * Handles user authentication and cart operations
 */

/**
 * Register a new user
 */
function registerUser($name, $email, $password, $phone = null, $address = null) {
    global $pdo;
    
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Email already registered'];
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user
    $stmt = $pdo->prepare("
        INSERT INTO users (name, email, password, phone, address, role) 
        VALUES (?, ?, ?, ?, ?, 'customer')
    ");
    
    try {
        $stmt->execute([$name, $email, $hashedPassword, $phone, $address]);
        $userId = $pdo->lastInsertId();
        
        // Log the user in
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = 'customer';
        
        // Merge guest cart with user cart if exists
        mergeGuestCart($userId);
        
        return ['success' => true, 'message' => 'Registration successful', 'user_id' => $userId];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
    }
}

/**
 * Login user
 */
function loginUser($email, $password) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if (!$user) {
        return ['success' => false, 'message' => 'Invalid email or password'];
    }
    
    if (!password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'Invalid email or password'];
    }
    
    // Set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['login_time'] = time();
    
    // Merge guest cart with user cart
    mergeGuestCart($user['id']);
    
    return ['success' => true, 'message' => 'Login successful', 'user' => $user];
}

/**
 * Logout user
 */
function logoutUser() {
    // Unset session variables
    unset($_SESSION['user_id']);
    unset($_SESSION['user_name']);
    unset($_SESSION['user_email']);
    unset($_SESSION['user_role']);
    unset($_SESSION['login_time']);
    
    // Destroy session if no other data
    if (empty($_SESSION)) {
        session_destroy();
    }
}

/**
 * Get user by ID
 */
function getUserById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Update user profile
 */
function updateUserProfile($id, $data) {
    global $pdo;
    
    $allowedFields = ['name', 'phone', 'address', 'city', 'postal_code'];
    $updates = [];
    $values = [];
    
    foreach ($allowedFields as $field) {
        if (isset($data[$field])) {
            $updates[] = "$field = ?";
            $values[] = $data[$field];
        }
    }
    
    if (empty($updates)) {
        return false;
    }
    
    $values[] = $id;
    $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    return $stmt->execute($values);
}

/**
 * Change password
 */
function changePassword($userId, $currentPassword, $newPassword) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    
    if (!password_verify($currentPassword, $user['password'])) {
        return ['success' => false, 'message' => 'Current password is incorrect'];
    }
    
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->execute([$hashedPassword, $userId]);
    
    return ['success' => true, 'message' => 'Password changed successfully'];
}

/**
 * Add product to cart
 */
function addToCart($productId, $quantity = 1, $size = null, $color = null) {
    global $pdo;
    $sessionId = getSessionId();
    
    // Check if product exists and get price
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND active = 1");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    
    if (!$product) {
        return ['success' => false, 'message' => 'Product not found'];
    }
    
    if ($product['stock'] < $quantity) {
        return ['success' => false, 'message' => 'Not enough stock available'];
    }
    
    // Check if item already in cart
    $stmt = $pdo->prepare("
        SELECT * FROM cart 
        WHERE session_id = ? AND product_id = ? AND size = ? AND color = ?
    ");
    $stmt->execute([$sessionId, $productId, $size, $color]);
    $existingItem = $stmt->fetch();
    
    if ($existingItem) {
        // Update quantity
        $newQuantity = $existingItem['quantity'] + $quantity;
        if ($newQuantity > $product['stock']) {
            $newQuantity = $product['stock'];
        }
        
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $stmt->execute([$newQuantity, $existingItem['id']]);
    } else {
        // Insert new item
        $stmt = $pdo->prepare("
            INSERT INTO cart (session_id, user_id, product_id, quantity, size, color)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        $stmt->execute([$sessionId, $userId, $productId, $quantity, $size, $color]);
    }
    
    return ['success' => true, 'message' => 'Product added to cart'];
}

/**
 * Update cart item quantity
 */
function updateCartItem($cartId, $quantity) {
    global $pdo;
    $sessionId = getSessionId();
    
    if ($quantity <= 0) {
        return removeFromCart($cartId);
    }
    
    // Get cart item
    $stmt = $pdo->prepare("SELECT * FROM cart WHERE id = ? AND session_id = ?");
    $stmt->execute([$cartId, $sessionId]);
    $item = $stmt->fetch();
    
    if (!$item) {
        return ['success' => false, 'message' => 'Cart item not found'];
    }
    
    // Check stock
    $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->execute([$item['product_id']]);
    $product = $stmt->fetch();
    
    if ($quantity > $product['stock']) {
        $quantity = $product['stock'];
    }
    
    $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $stmt->execute([$quantity, $cartId]);
    
    return ['success' => true, 'message' => 'Cart updated'];
}

/**
 * Remove item from cart
 */
function removeFromCart($cartId) {
    global $pdo;
    $sessionId = getSessionId();
    
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND session_id = ?");
    $stmt->execute([$cartId, $sessionId]);
    
    return ['success' => true, 'message' => 'Item removed from cart'];
}

/**
 * Get cart items
 */
function getCartItems() {
    global $pdo;
    $sessionId = getSessionId();
    
    // First try database cart
    $stmt = $pdo->prepare("
        SELECT c.*, p.name, p.price, p.sale_price, p.image, p.stock, p.sizes, p.slug
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.session_id = ?
        ORDER BY c.created_at DESC
    ");
    $stmt->execute([$sessionId]);
    $items = $stmt->fetchAll();
    
    // If empty, try session cart as fallback (for guests)
    if (empty($items) && isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        $items = [];
        foreach ($_SESSION['cart'] as $productId => $qty) {
            $product = fetchOne("SELECT * FROM products WHERE id = ?", [$productId]);
            if ($product) {
                $items[] = array_merge($product, ['quantity' => $qty]);
            }
        }
    }
    
    return $items;
}

/**
 * Get cart count
 */
function getCartCount() {
    global $pdo;
    $sessionId = getSessionId();
    
    $stmt = $pdo->prepare("SELECT SUM(quantity) as count FROM cart WHERE session_id = ?");
    $stmt->execute([$sessionId]);
    $result = $stmt->fetch();
    
    return $result['count'] ?? 0;
}

/**
 * Get cart total
 */
function getCartTotal() {
    global $pdo;
    $sessionId = getSessionId();
    
    $stmt = $pdo->prepare("
        SELECT SUM(CASE WHEN p.sale_price IS NOT NULL THEN p.sale_price ELSE p.price END * c.quantity) as total
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.session_id = ?
    ");
    $stmt->execute([$sessionId]);
    $result = $stmt->fetch();
    
    return $result['total'] ?? 0;
}

/**
 * Clear cart
 */
function clearCart() {
    global $pdo;
    $sessionId = getSessionId();
    
    $stmt = $pdo->prepare("DELETE FROM cart WHERE session_id = ?");
    $stmt->execute([$sessionId]);
}

/**
 * Merge guest cart with user cart after login
 */
function mergeGuestCart($userId) {
    global $pdo;
    $sessionId = getSessionId();
    
    // Get guest cart items
    $stmt = $pdo->prepare("SELECT * FROM cart WHERE session_id = ? AND user_id IS NULL");
    $stmt->execute([$sessionId]);
    $guestItems = $stmt->fetchAll();
    
    foreach ($guestItems as $item) {
        // Check if user already has this item
        $stmt = $pdo->prepare("
            SELECT * FROM cart 
            WHERE user_id = ? AND product_id = ? AND size = ? AND color = ?
        ");
        $stmt->execute([$userId, $item['product_id'], $item['size'], $item['color']]);
        $existingItem = $stmt->fetch();
        
        if ($existingItem) {
            // Update quantity
            $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE id = ?");
            $stmt->execute([$item['quantity'], $existingItem['id']]);
            
            // Delete guest item
            $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ?");
            $stmt->execute([$item['id']]);
        } else {
            // Update guest item to user
            $stmt = $pdo->prepare("UPDATE cart SET user_id = ?, session_id = CONCAT('user_', ?) WHERE id = ?");
            $stmt->execute([$userId, $userId, $item['id']]);
        }
    }
}

/**
 * Create order from cart
 */
function createOrder($orderData) {
    global $pdo;
    
    try {
        $pdo->beginTransaction();
        
        $sessionId = getSessionId();
        $cartItems = getCartItems();
        
        if (empty($cartItems)) {
            throw new Exception("Cart is empty");
        }
        
        // Calculate totals
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $price = $item['sale_price'] ?? $item['price'];
            $subtotal += $price * $item['quantity'];
        }
        
        $shippingCost = $subtotal >= FREE_SHIPPING_THRESHOLD ? 0 : SHIPPING_COST;
        $tax = $subtotal * TAX_RATE;
        $total = $subtotal + $shippingCost + $tax;
        
        // Generate order number
        $orderNumber = 'MF' . date('Ymd') . rand(1000, 9999);
        
        // Insert order
        $stmt = $pdo->prepare("
            INSERT INTO orders (
                user_id, order_number, first_name, last_name, email, phone,
                address, city, postal_code, country, subtotal, shipping_cost,
                tax, total, payment_method, payment_status, order_status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'pending')
        ");
        
        $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        
        $stmt->execute([
            $userId,
            $orderNumber,
            $orderData['first_name'],
            $orderData['last_name'],
            $orderData['email'],
            $orderData['phone'],
            $orderData['address'],
            $orderData['city'],
            $orderData['postal_code'],
            $orderData['country'] ?? 'United States',
            $subtotal,
            $shippingCost,
            $tax,
            $total,
            $orderData['payment_method'] ?? 'cod'
        ]);
        
        $orderId = $pdo->lastInsertId();
        
        // Insert order items
        foreach ($cartItems as $item) {
            $price = $item['sale_price'] ?? $item['price'];
            
            $stmt = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, product_name, product_image, quantity, price, size, color)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $orderId,
                $item['product_id'],
                $item['name'],
                $item['image'],
                $item['quantity'],
                $price,
                $item['size'],
                $item['color']
            ]);
            
            // Reduce stock
            $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$item['quantity'], $item['product_id']]);
        }
        
        // Clear cart
        clearCart();
        
        $pdo->commit();
        
        return [
            'success' => true,
            'order_id' => $orderId,
            'order_number' => $orderNumber,
            'total' => $total
        ];
    } catch (Exception $e) {
        $pdo->rollBack();
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

/**
 * Get user orders
 */
function getUserOrders($userId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT * FROM orders 
        WHERE user_id = ? 
        ORDER BY created_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

/**
 * Get order by ID
 */
function getOrderById($orderId, $userId = null) {
    global $pdo;
    
    if ($userId) {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
        $stmt->execute([$orderId, $userId]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$orderId]);
    }
    
    return $stmt->fetch();
}

/**
 * Get order items
 */
function getOrderItems($orderId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt->execute([$orderId]);
    return $stmt->fetchAll();
}
