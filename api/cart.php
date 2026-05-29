<?php
// Cart API Endpoint
// EarthHardware - Shopping Cart Operations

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
        $quantity = $data['quantity'] ?? 1;
        
        if ($product_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product']);
            exit;
        }
        
        $result = addToCart($conn, $user_id, $product_id, $quantity);
        echo json_encode($result);
        break;

    case 'remove':
        $data = json_decode(file_get_contents('php://input'), true);
        $product_id = $data['product_id'] ?? 0;
        
        if ($product_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product']);
            exit;
        }
        
        $result = removeFromCart($conn, $user_id, $product_id);
        echo json_encode($result);
        break;

    case 'update':
        $data = json_decode(file_get_contents('php://input'), true);
        $product_id = $data['product_id'] ?? 0;
        $quantity = $data['quantity'] ?? 1;
        
        if ($product_id <= 0 || $quantity < 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid data']);
            exit;
        }
        
        $result = updateCartQuantity($conn, $user_id, $product_id, $quantity);
        echo json_encode($result);
        break;

    case 'get':
        $cart_items = getCartItems($conn, $user_id);
        echo json_encode(['success' => true, 'items' => $cart_items]);
        break;

    case 'count':
        $cart_items = getCartItems($conn, $user_id);
        $count = array_sum(array_column($cart_items, 'quantity'));
        echo json_encode(['count' => $count]);
        break;

    case 'total':
        $total = getCartTotal($conn, $user_id);
        echo json_encode(['total' => $total]);
        break;

    case 'clear':
        $result = clearCart($conn, $user_id);
        echo json_encode(['success' => $result, 'message' => $result ? 'Cart cleared' : 'Failed to clear cart']);
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

closeDB($conn);
?>
