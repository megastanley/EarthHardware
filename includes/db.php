<?php
// Database Connection and Utility Functions
// EarthHardware - Hardware Shop Database

// Database configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'earthhardware_db';

// Create connection with error handling
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8mb4");

// Prevent SQL Injection - Prepare statements helper
function executeQuery($conn, $query, $params = []) {
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    
    if (!empty($params)) {
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) $types .= 'i';
            elseif (is_float($param)) $types .= 'd';
            else $types .= 's';
        }
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    
    if ($stmt->error) {
        die("Execute failed: " . $stmt->error);
    }
    
    return $stmt;
}

// Sanitize input
function sanitize($input) {
    return htmlspecialchars(stripslashes(trim($input)), ENT_QUOTES, 'UTF-8');
}

// Close database connection (called at end of scripts)
function closeDB($conn) {
    if ($conn) {
        $conn->close();
    }
}
?>
