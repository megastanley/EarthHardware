<?php
// Product Functions
// EarthHardware - Product Management Functions

require_once 'db.php';

// Get all categories
function getAllCategories($conn) {
    global $conn;
    
    $query = "SELECT * FROM categories ORDER BY category_name";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
        return $categories;
    }
    return [];
}

// Get products by category
function getProductsByCategory($conn, $category_id) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM products WHERE category_id = ? ORDER BY product_name");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    return $products;
}

// Get featured products (limit 6)
function getFeaturedProducts($conn) {
    global $conn;
    
    $query = "SELECT * FROM products WHERE stock_quantity > 0 ORDER BY product_id DESC LIMIT 6";
    $result = $conn->query($query);
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    return $products;
}

// Get single product by ID
function getProductById($conn, $product_id) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Search products
function searchProducts($conn, $search_term, $category_id = null, $min_price = null, $max_price = null) {
    global $conn;
    
    $search_term = '%' . sanitize($search_term) . '%';
    $query = "SELECT * FROM products WHERE (product_name LIKE ? OR description LIKE ?)";
    $params = [$search_term, $search_term];
    $types = "ss";
    
    if ($category_id) {
        $query .= " AND category_id = ?";
        $params[] = $category_id;
        $types .= "i";
    }
    
    if ($min_price !== null) {
        $query .= " AND price >= ?";
        $params[] = $min_price;
        $types .= "d";
    }
    
    if ($max_price !== null) {
        $query .= " AND price <= ?";
        $params[] = $max_price;
        $types .= "d";
    }
    
    $query .= " ORDER BY product_name";
    
    $stmt = $conn->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    return $products;
}

// Add product (Admin only)
function addProduct($conn, $product_name, $category_id, $description, $price, $stock_quantity, $specifications = '') {
    global $conn;
    
    $product_name = sanitize($product_name);
    $description = sanitize($description);
    $specifications = sanitize($specifications);
    
    $stmt = $conn->prepare("INSERT INTO products (product_name, category_id, description, price, stock_quantity, specifications) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sisidi", $product_name, $category_id, $description, $price, $stock_quantity, $specifications);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Product added successfully', 'product_id' => $conn->insert_id];
    } else {
        return ['success' => false, 'message' => 'Failed to add product'];
    }
}

// Update product (Admin only)
function updateProduct($conn, $product_id, $product_name, $category_id, $description, $price, $stock_quantity, $availability_status) {
    global $conn;
    
    $product_name = sanitize($product_name);
    $description = sanitize($description);
    $availability_status = sanitize($availability_status);
    
    $stmt = $conn->prepare("UPDATE products SET product_name=?, category_id=?, description=?, price=?, stock_quantity=?, availability_status=? WHERE product_id=?");
    $stmt->bind_param("sisidsi", $product_name, $category_id, $description, $price, $stock_quantity, $availability_status, $product_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Product updated successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to update product'];
    }
}

// Delete product (Admin only)
function deleteProduct($conn, $product_id) {
    global $conn;
    
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id=?");
    $stmt->bind_param("i", $product_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Product deleted successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to delete product'];
    }
}
?>
