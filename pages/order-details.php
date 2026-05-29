<?php
// Order Details Page
// EarthHardware - Order Details

$page_title = 'Order Details - EarthHardware';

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
    header("Location: orders.php");
    exit();
}

// Get order details
$stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    header("Location: orders.php");
    exit();
}

$order_items = getOrderDetails($conn, $order_id);
?>

    <!-- Page Header -->
    <div style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-black) 100%); color: #fff; padding: 40px 15px; text-align: center;">
        <h1>Order Details</h1>
    </div>

    <!-- Order Details Section -->
    <section style="padding: 40px 15px; background: var(--bg-light);">
        <div class="container-fluid">
            <div style="max-width: 900px; margin: 0 auto;">
                
                <!-- Back Button -->
                <a href="orders.php" class="btn btn-outline" style="margin-bottom: 20px; display: inline-block;">
                    <i class="fas fa-arrow-left"></i> Back to Orders
                </a>

                <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px;">
                    <!-- Order Info -->
                    <div>
                        <!-- Order Header -->
                        <div style="background: #fff; padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: var(--shadow);">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div>
                                    <p style="color: var(--text-light); font-size: 13px;">Order Number</p>
                                    <p style="font-weight: bold; font-size: 18px; color: var(--primary-blue);">
                                        #<?php echo str_pad($order['order_id'], 6, '0', STR_PAD_LEFT); ?>
                                    </p>
                                </div>
                                <div>
                                    <p style="color: var(--text-light); font-size: 13px;">Order Date</p>
                                    <p style="font-weight: bold;">
                                        <?php echo date('F d, Y', strtotime($order['order_date'])); ?>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Order Status -->
                        <div style="background: #fff; padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: var(--shadow);">
                            <h3 style="color: var(--primary-blue); margin-bottom: 15px;">Order Status</h3>
                            
                            <div style="margin-bottom: 15px;">
                                <p style="color: var(--text-light); font-size: 13px; margin-bottom: 5px;">Payment Status</p>
                                <span style="padding: 8px 12px; border-radius: 4px; font-size: 13px; font-weight: 600; 
                                    <?php 
                                        $payment_status = $order['payment_status'];
                                        if ($payment_status === 'Completed') {
                                            echo 'background: var(--light-green); color: var(--primary-blue);';
                                        } elseif ($payment_status === 'Pending') {
                                            echo 'background: #fef3c7; color: #92400e;';
                                        } else {
                                            echo 'background: #fee2e2; color: #991b1b;';
                                        }
                                    ?>">
                                    <?php echo htmlspecialchars($payment_status); ?>
                                </span>
                            </div>

                            <div>
                                <p style="color: var(--text-light); font-size: 13px; margin-bottom: 5px;">Delivery Status</p>
                                <span style="padding: 8px 12px; border-radius: 4px; font-size: 13px; font-weight: 600;
                                    <?php 
                                        $delivery_status = $order['delivery_status'];
                                        if ($delivery_status === 'Delivered') {
                                            echo 'background: var(--light-green); color: var(--primary-blue);';
                                        } elseif ($delivery_status === 'Shipped') {
                                            echo 'background: #dbeafe; color: #0c4a6e;';
                                        } elseif ($delivery_status === 'Processing') {
                                            echo 'background: #fef3c7; color: #92400e;';
                                        } else {
                                            echo 'background: #fee2e2; color: #991b1b;';
                                        }
                                    ?>">
                                    <?php echo htmlspecialchars($delivery_status); ?>
                                </span>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div style="background: #fff; padding: 20px; border-radius: 12px; box-shadow: var(--shadow);">
                            <h3 style="color: var(--primary-blue); margin-bottom: 15px;">Items Ordered</h3>
                            
                            <?php foreach ($order_items as $item): ?>
                                <div style="display: flex; gap: 15px; padding-bottom: 15px; margin-bottom: 15px; border-bottom: 1px solid var(--border-color);">
                                    <img src="<?php echo htmlspecialchars($item['product_image']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                         style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px;">
                                    
                                    <div style="flex: 1;">
                                        <h4 style="margin-bottom: 5px;"><?php echo htmlspecialchars($item['product_name']); ?></h4>
                                        <p style="color: var(--text-light); font-size: 13px;">Quantity: <?php echo $item['quantity']; ?></p>
                                        <p style="color: var(--primary-blue); font-weight: bold;">
                                            KES <?php echo number_format($item['unit_price'], 2); ?> each
                                        </p>
                                    </div>

                                    <div style="text-align: right;">
                                        <p style="font-weight: bold; color: var(--primary-blue);">
                                            KES <?php echo number_format($item['unit_price'] * $item['quantity'], 2); ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Order Summary Sidebar -->
                    <div>
                        <!-- Shipping Info -->
                        <div style="background: #fff; padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: var(--shadow);">
                            <h3 style="color: var(--primary-blue); margin-bottom: 15px;">Shipping Address</h3>
                            <p style="color: var(--text-light); line-height: 1.6;">
                                <?php echo htmlspecialchars($order['shipping_address']); ?>
                            </p>
                        </div>

                        <!-- Contact Info -->
                        <div style="background: #fff; padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: var(--shadow);">
                            <h3 style="color: var(--primary-blue); margin-bottom: 15px;">Contact Number</h3>
                            <p style="font-weight: bold; font-size: 16px;">
                                <?php echo htmlspecialchars($order['phone_number']); ?>
                            </p>
                        </div>

                        <!-- Order Summary -->
                        <div style="background: #fff; padding: 20px; border-radius: 12px; box-shadow: var(--shadow);">
                            <h3 style="color: var(--primary-blue); margin-bottom: 15px;">Order Summary</h3>

                            <div style="border-top: 2px solid var(--border-color); padding-top: 15px;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                    <span>Subtotal:</span>
                                    <span>KES <?php echo number_format($order['total_amount'] - 500, 2); ?></span>
                                </div>

                                <div style="display: flex; justify-content: space-between; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 2px solid var(--border-color);">
                                    <span>Shipping:</span>
                                    <span>KES 500.00</span>
                                </div>

                                <div style="display: flex; justify-content: space-between; font-size: 16px; font-weight: bold;">
                                    <span>Total:</span>
                                    <span style="color: var(--primary-blue);">
                                        KES <?php echo number_format($order['total_amount'], 2); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php
include '../includes/footer.php';
closeDB($conn);
?>
