<?php

// Notification Functions
function showNotification($message, $type = 'success') {
    $_SESSION['notification'] = [
        'message' => $message,
        'type' => $type
    ];
}

function getNotification() {
    if (isset($_SESSION['notification'])) {
        $notification = $_SESSION['notification'];
        unset($_SESSION['notification']);
        return $notification;
    }
    return null;
}

// Sanitize user input 
function sanitize($data) {
    global $conn;
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return $conn->real_escape_string(trim($data));
}

// Validate email format
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? true : false;
}

// Validate password - minimum 8 characters
function validatePassword($password) {
    return strlen($password) >= 8;
}

// Validate phone number format
function validatePhone($phone) {
    return preg_match('/^[0-9\s\-\+\(\)]{10,}$/', $phone);
}

// Validate address length
function validateAddress($address) {
    return strlen(trim($address)) > 0;
}

// Validate zip code format
function validateZipCode($zip) {
    return strlen(trim($zip)) > 0;
}

// Validate name length and format  
function validateName($name) {
    return strlen(trim($name)) > 0;
}

// Hash password using bcrypt
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Verify hashed password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Get all active products with pagination
function getAllProducts($limit = null, $offset = 0) {
    global $conn;
    $sql = "SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT " . intval($limit) . " OFFSET " . intval($offset);
    }
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// Get single product by ID
function getProductById($id) {
    global $conn;
    $id = intval($id);
    $sql = "SELECT * FROM products WHERE id = ? AND status = 'active'";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
    return $product;
}

// Get products by category
function getProductsByCategory($category) {
    global $conn;
    $category = sanitize($category);
    $sql = "SELECT * FROM products WHERE category = ? AND status = 'active' ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return [];
    }
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $products;
}

// Get all unique product categories
function getCategories() {
    global $conn;
    $sql = "SELECT DISTINCT category FROM products WHERE status = 'active' ORDER BY category ASC";
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// Add product to cart or update quantity if already exists
function addToCart($user_id, $product_id, $quantity = 1) {
    global $conn;
    $user_id = intval($user_id);
    $product_id = intval($product_id);
    $quantity = intval($quantity);

    if ($quantity <= 0) {
        return false;
    }

    $product = getProductById($product_id);
    if (!$product) {
        return false;
    }

    if ($product['stock'] < $quantity) {
        return false;
    }

    $sql = "SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $new_quantity = $row['quantity'] + $quantity;
        $sql = "UPDATE cart SET quantity = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $new_quantity, $row['id']);
    } else {
        $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iii", $user_id, $product_id, $quantity);
    }
    
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

// Get all cart items for user with product details
function getCartItems($user_id) {
    global $conn;
    $user_id = intval($user_id);
    $sql = "SELECT c.id, c.quantity, p.id as product_id, p.name, p.price, p.image, p.stock
            FROM cart c 
            JOIN products p ON c.product_id = p.id 
            WHERE c.user_id = ?
            ORDER BY c.added_at DESC";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return [];
    }
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $items = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $items;
}

// Calculate cart totals 
function calculateCartTotal($user_id) {
    $items = getCartItems($user_id);
    $subtotal = 0;
    
    foreach ($items as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    
    $shipping = $subtotal > 100 ? 0 : 10;
    $tax = $subtotal * 0.08;
    $total = $subtotal + $shipping + $tax;
    
    return [
        'subtotal' => $subtotal,
        'shipping' => $shipping,
        'tax' => $tax,
        'total' => $total
    ];
}

// Remove item from cart by cart ID
function removeFromCart($cart_id) {
    global $conn;
    $cart_id = intval($cart_id);
    $sql = "DELETE FROM cart WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param("i", $cart_id);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

// Update quantity of cart item
function updateCartQuantity($cart_id, $quantity) {
    global $conn;
    $cart_id = intval($cart_id);
    $quantity = intval($quantity);
    
    if ($quantity <= 0) {
        return removeFromCart($cart_id);
    }
    
    $sql = "UPDATE cart SET quantity = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param("ii", $quantity, $cart_id);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

// Clear entire cart for user
function clearCart($user_id) {
    global $conn;
    $user_id = intval($user_id);
    $sql = "DELETE FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param("i", $user_id);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

// Create order from cart and save shipping information
function createOrder($user_id, $shipping_info) {
    global $conn;
    $user_id = intval($user_id);
    $items = getCartItems($user_id);
    
    if (empty($items)) {
        return false;
    }
    
    $totals = calculateCartTotal($user_id);
    $order_date = date('Y-m-d H:i:s');
    
    $sql = "INSERT INTO orders (user_id, subtotal, shipping, tax, total, status, order_date) 
            VALUES (?, ?, ?, ?, ?, 'pending', ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param("idddds", 
        $user_id, 
        $totals['subtotal'], 
        $totals['shipping'], 
        $totals['tax'], 
        $totals['total'],
        $order_date
    );
    $stmt->execute();
    $order_id = $conn->insert_id;
    $stmt->close();
    
    if (!$order_id) {
        return false;
    }
    
    foreach ($items as $item) {
        $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiii", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $stmt->execute();
        $stmt->close();
    }
    
    $sql = "INSERT INTO shipping_info (order_id, first_name, last_name, email, address, city, state, zip) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param("isssssss", 
        $order_id,
        $shipping_info['first_name'],
        $shipping_info['last_name'],
        $shipping_info['email'],
        $shipping_info['address'],
        $shipping_info['city'],
        $shipping_info['state'],
        $shipping_info['zip']
    );
    $stmt->execute();
    $stmt->close();
    
    clearCart($user_id);
    
    return $order_id;
}

// Format price with currency symbol
function formatPrice($price) {
    return '€' . number_format($price, 2);
}

?>