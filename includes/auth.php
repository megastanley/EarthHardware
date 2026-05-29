<?php
// Authentication Functions
// EarthHardware - User Authentication & Session Management

session_start();

require_once 'db.php';

// Register new user
function registerUser($conn, $username, $email, $password, $first_name, $last_name) {
    global $conn;
    
    // Validate input
    $username = sanitize($username);
    $email = sanitize($email);
    $first_name = sanitize($first_name);
    $last_name = sanitize($last_name);
    
    // Check if user already exists
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? OR username = ?");
    $stmt->bind_param("ss", $email, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return ['success' => false, 'message' => 'User already exists'];
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Generate verification token
    $verification_token = bin2hex(random_bytes(16));
    
    // Insert user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, first_name, last_name, verification_token) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $username, $email, $hashed_password, $first_name, $last_name, $verification_token);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Registration successful'];
    } else {
        return ['success' => false, 'message' => 'Registration failed: ' . $stmt->error];
    }
}

// Login user
function loginUser($conn, $username, $password) {
    global $conn;
    
    $username = sanitize($username);
    
    $stmt = $conn->prepare("SELECT user_id, username, password, email FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        return ['success' => false, 'message' => 'User not found'];
    }
    
    $user = $result->fetch_assoc();
    
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['is_admin'] = false;
        return ['success' => true, 'message' => 'Login successful'];
    } else {
        return ['success' => false, 'message' => 'Invalid password'];
    }
}

// Admin login
function adminLogin($conn, $username, $password) {
    global $conn;
    
    $username = sanitize($username);
    
    $stmt = $conn->prepare("SELECT admin_id, username, password, email, role FROM admins WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        return ['success' => false, 'message' => 'Admin not found'];
    }
    
    $admin = $result->fetch_assoc();
    
    if (password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['admin_role'] = $admin['role'];
        $_SESSION['is_admin'] = true;
        return ['success' => true, 'message' => 'Admin login successful'];
    } else {
        return ['success' => false, 'message' => 'Invalid password'];
    }
}

// Logout user
function logoutUser() {
    session_destroy();
    header("Location: index.php");
    exit();
}

// Check if user is logged in
function isUserLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Get user by ID
function getUserById($conn, $user_id) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Update user profile
function updateUserProfile($conn, $user_id, $first_name, $last_name, $phone, $address, $city, $postal_code) {
    global $conn;
    
    $first_name = sanitize($first_name);
    $last_name = sanitize($last_name);
    $phone = sanitize($phone);
    $address = sanitize($address);
    $city = sanitize($city);
    $postal_code = sanitize($postal_code);
    
    $stmt = $conn->prepare("UPDATE users SET first_name=?, last_name=?, phone=?, address=?, city=?, postal_code=? WHERE user_id=?");
    $stmt->bind_param("ssssssi", $first_name, $last_name, $phone, $address, $city, $postal_code, $user_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Profile updated successfully'];
    } else {
        return ['success' => false, 'message' => 'Update failed'];
    }
}
?>
