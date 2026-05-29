<?php
// Cart and Order Functions
// EarthHardware - Shopping Cart & Order Management

require_once 'db.php';
require_once 'auth.php';

// Add to cart
function addToCart($conn, $user_id, $product_id, $quantity = 1) {
    global $conn;
    
    // Check if product exists
    $product = getProductById($conn, $product_id);
    if (!$product) {
        return ['success' => false, 'message' => 'Product not found'];
    }
    
    // Check if item already in cart
    $stmt = $conn->prepare("SELECT cart_id FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Update quantity
        $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("iii", $quantity, $user_id, $product_id);
    } else {
        // Insert new item
        $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $user_id, $product_id, $quantity);
    }
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Added to cart'];
    } else {
        return ['success' => false, 'message' => 'Failed to add to cart'];
    }
}

// Get cart items
function getCartItems($conn, $user_id) {
    global $conn;
    
    $query = "SELECT c.cart_id, c.quantity, p.product_id, p.product_name, p.price, p.availability_status, p.product_image 
              FROM cart c 
              JOIN products p ON c.product_id = p.product_id 
              WHERE c.user_id = ? 
              ORDER BY c.added_at DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    return $items;
}

// Update cart item quantity
function updateCartQuantity($conn, $user_id, $product_id, $quantity) {
    global $conn;
    
    if ($quantity <= 0) {
        return removeFromCart($conn, $user_id, $product_id);
    }
    
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("iii", $quantity, $user_id, $product_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Cart updated'];
    } else {
        return ['success' => false, 'message' => 'Update failed'];
    }
}

// Remove from cart
function removeFromCart($conn, $user_id, $product_id) {
    global $conn;
    
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Removed from cart'];
    } else {
        return ['success' => false, 'message' => 'Failed to remove'];
    }
}

// Clear cart
function clearCart($conn, $user_id) {
    global $conn;
    
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    
    return $stmt->execute();
}

// Calculate cart total
function getCartTotal($conn, $user_id) {
    global $conn;
    
    $query = "SELECT SUM(p.price * c.quantity) as total 
              FROM cart c 
              JOIN products p ON c.product_id = p.product_id 
              WHERE c.user_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

// Create order
function createOrder($conn, $user_id, $total_amount, $shipping_address, $phone_number, $notes = '') {
    global $conn;
    
    $shipping_address = sanitize($shipping_address);
    $phone_number = sanitize($phone_number);
    $notes = sanitize($notes);
    
    // Get cart items
    $cart_items = getCartItems($conn, $user_id);
    
    if (empty($cart_items)) {
        return ['success' => false, 'message' => 'Cart is empty'];
    }
    
    // Create order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, phone_number, notes) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("idsss", $user_id, $total_amount, $shipping_address, $phone_number, $notes);
    
    if (!$stmt->execute()) {
        return ['success' => false, 'message' => 'Failed to create order'];
    }
    
    $order_id = $conn->insert_id;
    
    // Add order items
    foreach ($cart_items as $item) {
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $stmt->execute();
    }
    
    // Clear cart
    clearCart($conn, $user_id);
    
    return ['success' => true, 'message' => 'Order created successfully', 'order_id' => $order_id];
}

// Get user orders
function getUserOrders($conn, $user_id) {
    global $conn;
    
    $query = "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    return $orders;
}

// Get order details
function getOrderDetails($conn, $order_id) {
    global $conn;
    
    $query = "SELECT oi.*, p.product_name, p.product_image 
              FROM order_items oi 
              JOIN products p ON oi.product_id = p.product_id 
              WHERE oi.order_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    return $items;
}

// Add to wishlist
function addToWishlist($conn, $user_id, $product_id) {
    global $conn;
    
    $stmt = $conn->prepare("INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $product_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Added to wishlist'];
    } else {
        return ['success' => false, 'message' => 'Already in wishlist'];
    }
}

// Get wishlist items
function getWishlistItems($conn, $user_id) {
    global $conn;
    
    $query = "SELECT p.* FROM wishlist w 
              JOIN products p ON w.product_id = p.product_id 
              WHERE w.user_id = ? 
              ORDER BY w.added_at DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    return $items;
}

// Remove from wishlist
function removeFromWishlist($conn, $user_id, $product_id) {
    global $conn;
    
    $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    
    return $stmt->execute();
}

require_once 'products.php';
?>
