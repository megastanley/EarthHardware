<?php
// Wishlist Page
// EarthHardware - User Wishlist

$page_title = 'My Wishlist - EarthHardware';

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
$wishlist_items = getWishlistItems($conn, $user_id);
?>

    <!-- Page Header -->
    <div style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-black) 100%); color: #fff; padding: 40px 15px; text-align: center;">
        <h1>My Wishlist</h1>
    </div>

    <!-- Wishlist Section -->
    <section style="padding: 40px 15px; background: var(--bg-light);">
        <div class="container-fluid">
            <?php if (empty($wishlist_items)): ?>
                <div style="text-align: center; padding: 60px 20px;">
                    <i class="fas fa-heart" style="font-size: 48px; color: var(--text-light); margin-bottom: 20px; display: block;"></i>
                    <h3 style="color: var(--text-light); margin-bottom: 10px;">Your wishlist is empty</h3>
                    <p style="color: var(--text-light); margin-bottom: 20px;">Add items to your wishlist to save them for later</p>
                    <a href="../products.php" class="btn btn-primary">Browse Products</a>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($wishlist_items as $product): ?>
                        <div class="product-card">
                            <img src="<?php echo htmlspecialchars($product['product_image']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['product_name']); ?>" 
                                 class="product-image">
                            
                            <div class="product-info">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></h3>
                                
                                <div class="product-price">
                                    KES <?php echo number_format($product['price'], 2); ?>
                                </div>

                                <p class="product-description">
                                    <?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...
                                </p>

                                <span class="product-availability 
                                    <?php 
                                        $status = strtolower(str_replace(' ', '-', $product['availability_status']));
                                        echo 'availability-' . $status;
                                    ?>">
                                    <?php echo htmlspecialchars($product['availability_status']); ?>
                                </span>

                                <div class="product-actions">
                                    <button class="btn btn-primary add-to-cart-btn" 
                                            data-product-id="<?php echo $product['product_id']; ?>">
                                        <i class="fas fa-cart-plus"></i> Add
                                    </button>
                                    <button class="btn btn-danger" 
                                            onclick="removeFromWishlist(<?php echo $product['product_id']; ?>)"
                                            style="flex: 1; padding: 10px;">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php
include '../includes/footer.php';
closeDB($conn);
?>
