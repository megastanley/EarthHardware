<?php
// Order Confirmation Page
// EarthHardware - Order Confirmation

$page_title = 'Order Confirmation - EarthHardware';

include '../includes/header.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/cart.php';

// Check if user is logged in
if (!isUserLoggedIn()) {
    header("Location: login.php");
    exit();
}

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if (!$order_id) {
    header("Location: ../index.php");
    exit();
}

// Get order details
$stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    header("Location: ../index.php");
    exit();
}

$order_items = getOrderDetails($conn, $order_id);
?>

    <!-- Page Header -->
    <div style="background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-blue) 100%); color: #fff; padding: 40px 15px; text-align: center;">
        <h1>Order Confirmed!</h1>
    </div>

    <!-- Confirmation Section -->
    <section style="padding: 40px 15px; background: var(--bg-light);">
        <div class="container-fluid">
            <div style="max-width: 700px; margin: 0 auto;">
                <!-- Success Message -->
                <div style="background: var(--light-green); padding: 30px; border-radius: 12px; text-align: center; margin-bottom: 30px;">
                    <i class="fas fa-check-circle" style="font-size: 48px; color: var(--primary-blue); margin-bottom: 15px; display: block;"></i>
                    <h2 style="color: var(--primary-blue); margin-bottom: 10px;">Thank You for Your Order!</h2>
                    <p style="color: var(--text-dark); font-size: 16px;">
                        Your order has been successfully placed. We'll process it right away and keep you updated.
                    </p>
                </div>

                <!-- Order Details -->
                <div style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: var(--shadow); margin-bottom: 30px;">
                    <h3 style="color: var(--primary-blue); margin-bottom: 20px;">Order Details</h3>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                        <div>
                            <p style="color: var(--text-light); font-size: 14px; margin-bottom: 5px;">Order Number</p>
                            <p style="font-weight: bold; font-size: 18px; color: var(--primary-blue);">
                                #<?php echo str_pad($order['order_id'], 6, '0', STR_PAD_LEFT); ?>
                            </p>
                        </div>
                        <div>
                            <p style="color: var(--text-light); font-size: 14px; margin-bottom: 5px;">Order Date</p>
                            <p style="font-weight: bold;">
                                <?php echo date('F d, Y', strtotime($order['order_date'])); ?>
                            </p>
                        </div>
                    </div>

                    <div style="border-top: 2px solid var(--border-color); padding-top: 20px;">
                        <h4 style="margin-bottom: 15px; color: var(--primary-blue);">Items Ordered</h4>
                        <?php foreach ($order_items as $item): ?>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid var(--border-color);">
                                <div>
                                    <p style="font-weight: 600;"><?php echo htmlspecialchars($item['product_name']); ?></p>
                                    <p style="color: var(--text-light); font-size: 13px;">Quantity: <?php echo $item['quantity']; ?></p>
                                </div>
                                <p style="font-weight: bold;">
                                    KES <?php echo number_format($item['unit_price'] * $item['quantity'], 2); ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Order Summary -->
                <div style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: var(--shadow); margin-bottom: 30px;">
                    <h3 style="color: var(--primary-blue); margin-bottom: 20px;">Order Summary</h3>

                    <div style="display: flex; justify-content: space-between; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 2px solid var(--border-color);">
                        <span>Subtotal:</span>
                        <span>KES <?php echo number_format($order['total_amount'] - 500, 2); ?></span>
                    </div>

                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 2px solid var(--border-color);">
                        <span>Shipping:</span>
                        <span>KES 500.00</span>
                    </div>

                    <div style="display: flex; justify-content: space-between; font-size: 18px; font-weight: bold;">
                        <span>Total Amount:</span>
                        <span style="color: var(--primary-blue);">
                            KES <?php echo number_format($order['total_amount'], 2); ?>
                        </span>
                    </div>
                </div>

                <!-- Shipping Info -->
                <div style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: var(--shadow); margin-bottom: 30px;">
                    <h3 style="color: var(--primary-blue); margin-bottom: 20px;">Shipping Information</h3>

                    <div style="margin-bottom: 20px;">
                        <p style="color: var(--text-light); font-size: 14px; margin-bottom: 5px;">Delivery Address</p>
                        <p><?php echo htmlspecialchars($order['shipping_address']); ?></p>
                    </div>

                    <div>
                        <p style="color: var(--text-light); font-size: 14px; margin-bottom: 5px;">Contact Number</p>
                        <p><?php echo htmlspecialchars($order['phone_number']); ?></p>
                    </div>

                    <div style="background: var(--light-green); padding: 15px; border-radius: 8px; margin-top: 20px;">
                        <p style="color: var(--primary-blue); font-weight: 600;">
                            <i class="fas fa-truck"></i> Expected Delivery: 2-3 business days
                        </p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="../index.php" class="btn btn-primary" style="flex: 1; text-align: center; padding: 12px;">
                        <i class="fas fa-home"></i> Continue Shopping
                    </a>
                    <a href="orders.php" class="btn btn-outline" style="flex: 1; text-align: center; padding: 12px;">
                        <i class="fas fa-box"></i> View My Orders
                    </a>
                </div>

                <!-- Contact Info -->
                <div style="background: var(--bg-light); padding: 20px; border-radius: 8px; margin-top: 30px; text-align: center;">
                    <p style="color: var(--text-light); margin-bottom: 10px;">Need help with your order?</p>
                    <p>
                        <a href="tel:+254123456789" style="color: var(--primary-blue); font-weight: bold;">Call us</a> or 
                        <a href="https://wa.me/254123456789" style="color: var(--primary-blue); font-weight: bold;">Chat on WhatsApp</a>
                    </p>
                </div>
            </div>
        </div>
    </section>

<?php
include '../includes/footer.php';
closeDB($conn);
?>
