<?php
// Shopping Cart Page
// EarthHardware - User Shopping Cart

$page_title = 'Shopping Cart - EarthHardware';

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
$cart_items = getCartItems($conn, $user_id);
$cart_total = getCartTotal($conn, $user_id);
?>

    <!-- Page Header -->
    <div style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-black) 100%); color: #fff; padding: 40px 15px; text-align: center;">
        <h1>Shopping Cart</h1>
    </div>

    <!-- Cart Section -->
    <section style="padding: 40px 15px; background: var(--bg-light);">
        <div class="container-fluid">
            <?php if (empty($cart_items)): ?>
                <div style="text-align: center; padding: 60px 20px;">
                    <i class="fas fa-shopping-cart" style="font-size: 48px; color: var(--text-light); margin-bottom: 20px; display: block;"></i>
                    <h3 style="color: var(--text-light); margin-bottom: 10px;">Your cart is empty</h3>
                    <p style="color: var(--text-light); margin-bottom: 20px;">Start shopping to add items to your cart</p>
                    <a href="../products.php" class="btn btn-primary">Continue Shopping</a>
                </div>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px;">
                    <!-- Cart Items -->
                    <div>
                        <div style="background: #fff; border-radius: 12px; overflow: hidden;">
                            <div style="padding: 20px; background: var(--primary-blue); color: #fff; font-weight: bold;">
                                Cart Items (<?php echo count($cart_items); ?>)
                            </div>

                            <div style="display: flex; flex-direction: column;">
                                <?php foreach ($cart_items as $item): ?>
                                    <div style="border-bottom: 1px solid var(--border-color); padding: 20px; display: flex; gap: 15px;">
                                        <img src="<?php echo htmlspecialchars($item['product_image']); ?>" 
                                             alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                             style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                        
                                        <div style="flex: 1;">
                                            <h4 style="margin-bottom: 5px;"><?php echo htmlspecialchars($item['product_name']); ?></h4>
                                            <p style="color: var(--text-light); font-size: 13px; margin-bottom: 10px;">SKU: #<?php echo $item['product_id']; ?></p>
                                            <p style="color: var(--primary-blue); font-weight: bold;">KES <?php echo number_format($item['price'], 2); ?></p>
                                        </div>

                                        <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 10px;">
                                            <input type="number" value="<?php echo $item['quantity']; ?>" 
                                                   min="1" 
                                                   class="quantity-input" 
                                                   data-product-id="<?php echo $item['product_id']; ?>"
                                                   style="width: 60px; padding: 6px; border: 2px solid var(--border-color); border-radius: 4px;">
                                            <button class="btn btn-danger remove-cart-btn" 
                                                    data-product-id="<?php echo $item['product_id']; ?>"
                                                    style="padding: 8px 12px; font-size: 13px;">
                                                Remove
                                            </button>
                                            <p style="font-weight: bold; color: var(--primary-blue);">
                                                KES <?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Cart Summary -->
                    <div>
                        <div style="background: #fff; border-radius: 12px; padding: 20px; box-shadow: var(--shadow);">
                            <h3 style="margin-bottom: 20px; color: var(--primary-blue);">Order Summary</h3>

                            <div style="display: flex; justify-content: space-between; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 2px solid var(--border-color);">
                                <span>Subtotal:</span>
                                <span>KES <?php echo number_format($cart_total, 2); ?></span>
                            </div>

                            <div style="display: flex; justify-content: space-between; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 2px solid var(--border-color);">
                                <span>Shipping:</span>
                                <span>KES 500.00</span>
                            </div>

                            <div style="display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 18px; font-weight: bold;">
                                <span>Total:</span>
                                <span style="color: var(--primary-blue);">KES <?php echo number_format($cart_total + 500, 2); ?></span>
                            </div>

                            <a href="checkout.php" class="btn btn-success" style="width: 100%; display: block; text-align: center; padding: 12px;">
                                Proceed to Checkout
                            </a>

                            <a href="../products.php" class="btn btn-outline" style="width: 100%; display: block; text-align: center; padding: 12px; margin-top: 10px;">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php
include '../includes/footer.php';
closeDB($conn);
?>
