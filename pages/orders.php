<?php
// Orders History Page
// EarthHardware - User Orders

$page_title = 'My Orders - EarthHardware';

include '../includes/header.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/cart.php';

// Check if user is logged in
if (!isUserLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$orders = getUserOrders($conn, $user_id);
?>

    <!-- Page Header -->
    <div style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-black) 100%); color: #fff; padding: 40px 15px; text-align: center;">
        <h1>My Orders</h1>
    </div>

    <!-- Orders Section -->
    <section style="padding: 40px 15px; background: var(--bg-light);">
        <div class="container-fluid">
            <?php if (empty($orders)): ?>
                <div style="text-align: center; padding: 60px 20px;">
                    <i class="fas fa-box" style="font-size: 48px; color: var(--text-light); margin-bottom: 20px; display: block;"></i>
                    <h3 style="color: var(--text-light); margin-bottom: 10px;">No orders yet</h3>
                    <p style="color: var(--text-light); margin-bottom: 20px;">Start shopping to place your first order</p>
                    <a href="../products.php" class="btn btn-primary">Browse Products</a>
                </div>
            <?php else: ?>
                <div style="max-width: 100%; overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: var(--shadow);">
                        <thead>
                            <tr style="background: var(--primary-blue); color: #fff;">
                                <th style="padding: 15px; text-align: left;">Order ID</th>
                                <th style="padding: 15px; text-align: left;">Order Date</th>
                                <th style="padding: 15px; text-align: left;">Total Amount</th>
                                <th style="padding: 15px; text-align: left;">Payment Status</th>
                                <th style="padding: 15px; text-align: left;">Delivery Status</th>
                                <th style="padding: 15px; text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr style="border-bottom: 1px solid var(--border-color);">
                                    <td style="padding: 15px; font-weight: 600;">
                                        #<?php echo str_pad($order['order_id'], 6, '0', STR_PAD_LEFT); ?>
                                    </td>
                                    <td style="padding: 15px;">
                                        <?php echo date('F d, Y', strtotime($order['order_date'])); ?>
                                    </td>
                                    <td style="padding: 15px; font-weight: bold; color: var(--primary-blue);">
                                        KES <?php echo number_format($order['total_amount'], 2); ?>
                                    </td>
                                    <td style="padding: 15px;">
                                        <span style="padding: 5px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; 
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
                                    </td>
                                    <td style="padding: 15px;">
                                        <span style="padding: 5px 10px; border-radius: 4px; font-size: 12px; font-weight: 600;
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
                                    </td>
                                    <td style="padding: 15px; text-align: center;">
                                        <a href="order-details.php?id=<?php echo $order['order_id']; ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 13px;">
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php
include '../includes/footer.php';
closeDB($conn);
?>
