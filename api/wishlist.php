<?php
// Wishlist API Endpoint
// EarthHardware - Wishlist Operations

header('Content-Type: application/json');

require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/cart.php';

// Check if user is logged in
if (!isUserLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$action = $_GET['action'] ?? '';
$user_id = $_SESSION['user_id'];

switch ($action) {
    case 'add':
        $data = json_decode(file_get_contents('php://input'), true);
        $product_id = $data['product_id'] ?? 0;
        
        if ($product_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product']);
            exit;
        }
        
        $result = addToWishlist($conn, $user_id, $product_id);
        echo json_encode($result);
        break;

    case 'remove':
        $data = json_decode(file_get_contents('php://input'), true);
        $product_id = $data['product_id'] ?? 0;
        
        if ($product_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product']);
            exit;
        }
        
        $result = removeFromWishlist($conn, $user_id, $product_id);
        echo json_encode(['success' => $result, 'message' => $result ? 'Removed from wishlist' : 'Failed']);
        break;

    case 'get':
        $wishlist_items = getWishlistItems($conn, $user_id);
        echo json_encode(['success' => true, 'items' => $wishlist_items]);
        break;

    case 'count':
        $wishlist_items = getWishlistItems($conn, $user_id);
        echo json_encode(['count' => count($wishlist_items)]);
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

closeDB($conn);
?>
