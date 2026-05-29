<?php
// Checkout Page
// EarthHardware - Order Checkout

$page_title = 'Checkout - EarthHardware';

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
$user = getUserById($conn, $user_id);
$cart_items = getCartItems($conn, $user_id);
$cart_total = getCartTotal($conn, $user_id);

// Handle checkout form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_address = sanitize($_POST['shipping_address'] ?? '');
    $phone_number = sanitize($_POST['phone_number'] ?? '');
    $notes = sanitize($_POST['notes'] ?? '');

    if (empty($shipping_address) || empty($phone_number)) {
        $error = 'Shipping address and phone number are required';
    } else {
        $result = createOrder($conn, $user_id, $cart_total + 500, $shipping_address, $phone_number, $notes);
        if ($result['success']) {
            $_SESSION['order_success'] = true;
            $_SESSION['order_id'] = $result['order_id'];
            header("Location: order-confirmation.php?id=" . $result['order_id']);
            exit();
        } else {
            $error = $result['message'];
        }
    }
}

// Redirect if cart is empty
if (empty($cart_items)) {
    header("Location: cart.php");
    exit();
}
?>

    <!-- Page Header -->
    <div style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-black) 100%); color: #fff; padding: 40px 15px; text-align: center;">
        <h1>Checkout</h1>
    </div>

    <!-- Checkout Section -->
    <section style="padding: 40px 15px; background: var(--bg-light);">
        <div class="container-fluid">
            <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px;">
                <!-- Checkout Form -->
                <div style="background: #fff; padding: 30px; border-radius: 12px;">
                    <h2 style="margin-bottom: 30px; color: var(--primary-blue);">Shipping Information</h2>

                    <?php if (isset($error)): ?>
                        <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>" disabled>
                            </div>
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>" disabled>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                        </div>

                        <div class="form-group">
                            <label for="phone_number">Phone Number *</label>
                            <input type="tel" id="phone_number" name="phone_number" 
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="shipping_address">Shipping Address *</label>
                            <textarea id="shipping_address" name="shipping_address" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" 
                                       value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="postal_code">Postal Code</label>
                                <input type="text" id="postal_code" name="postal_code" 
                                       value="<?php echo htmlspecialchars($user['postal_code'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes">Special Instructions (Optional)</label>
                            <textarea id="notes" name="notes" style="resize: vertical; min-height: 80px;"></textarea>
                        </div>

                        <h2 style="margin-top: 40px; margin-bottom: 20px; color: var(--primary-blue);">Payment Method</h2>

                        <div style="background: var(--light-green); padding: 20px; border-radius: 8px; margin-bottom: 30px;">
                            <p style="font-weight: 600; margin-bottom: 10px;">Payment Options Available:</p>
                            <ul style="list-style: none; gap: 10px; display: flex; flex-direction: column;">
                                <li><i class="fas fa-check" style="color: var(--primary-blue); margin-right: 10px;"></i> Cash on Delivery (COD)</li>
                                <li><i class="fas fa-check" style="color: var(--primary-blue); margin-right: 10px;"></i> M-Pesa Payment</li>
                                <li><i class="fas fa-check" style="color: var(--primary-blue); margin-right: 10px;"></i> Bank Transfer</li>
                            </ul>
                        </div>

                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; margin-bottom: 20px;">
                            <input type="checkbox" name="terms" required>
                            <span>I agree to the <a href="#" style="color: var(--primary-blue);">Terms and Conditions</a></span>
                        </label>

                        <button type="submit" class="btn btn-success" style="width: 100%; padding: 12px; font-size: 16px;">
                            Complete Order
                        </button>
                    </form>
                </div>

                <!-- Order Summary -->
                <div>
                    <div style="background: #fff; border-radius: 12px; padding: 20px; box-shadow: var(--shadow); position: sticky; top: 80px;">
                        <h3 style="margin-bottom: 20px; color: var(--primary-blue);">Order Summary</h3>

                        <div style="max-height: 300px; overflow-y: auto; margin-bottom: 20px;">
                            <?php foreach ($cart_items as $item): ?>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px;">
                                    <span>
                                        <?php echo htmlspecialchars(substr($item['product_name'], 0, 20)); ?>
                                        <br><span style="color: var(--text-light); font-size: 12px;">x<?php echo $item['quantity']; ?></span>
                                    </span>
                                    <span style="font-weight: 600;">
                                        KES <?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div style="border-top: 2px solid var(--border-color); padding-top: 15px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                <span>Subtotal:</span>
                                <span>KES <?php echo number_format($cart_total, 2); ?></span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 2px solid var(--border-color);">
                                <span>Shipping:</span>
                                <span>KES 500.00</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 18px; font-weight: bold;">
                                <span>Total:</span>
                                <span style="color: var(--primary-blue);">
                                    KES <?php echo number_format($cart_total + 500, 2); ?>
                                </span>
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
