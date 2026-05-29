<?php
// Products Listing Page
// EarthHardware - Product Catalog with Filtering

$page_title = 'Products - EarthHardware';

include 'includes/header.php';
require_once 'includes/db.php';
require_once 'includes/products.php';

// Get filter parameters
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search_term = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$min_price = isset($_GET['min_price']) ? (float)$_GET['min_price'] : null;
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : null;

// Get products based on filters
if ($search_term) {
    $products = searchProducts($conn, $search_term, $category_id, $min_price, $max_price);
} elseif ($category_id) {
    $products = getProductsByCategory($conn, $category_id);
} else {
    $products = getFeaturedProducts($conn);
    // Get all products if no category
    $query = "SELECT * FROM products ORDER BY product_id DESC";
    $result = $conn->query($query);
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

$categories = getAllCategories($conn);
?>

    <!-- Page Header -->
    <div style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-black) 100%); color: #fff; padding: 40px 15px; text-align: center;">
        <div class="container-fluid">
            <h1 style="margin-bottom: 10px;">Our Products</h1>
            <p><?php echo count($products); ?> products found</p>
        </div>
    </div>

    <!-- Products Section -->
    <section style="background: var(--bg-light);">
        <div class="container-fluid">
            <div style="display: grid; grid-template-columns: 250px 1fr; gap: 30px;">
                
                <!-- Sidebar Filters -->
                <aside class="filters-sidebar">
                    <div class="filter-section">
                        <h3 style="margin-bottom: 20px; color: var(--primary-blue);">
                            <i class="fas fa-filter"></i> Filters
                        </h3>

                        <!-- Category Filter -->
                        <div class="filter-group" style="margin-bottom: 25px;">
                            <h4 style="margin-bottom: 15px; color: var(--text-dark);">Categories</h4>
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <a href="products.php" style="color: var(--text-dark); padding: 8px; border-radius: 4px; transition: all 0.3s;" 
                                   class="filter-link" <?php echo !$category_id ? 'style="background: var(--light-green); color: var(--primary-blue); font-weight: bold;"' : ''; ?>>
                                    All Categories
                                </a>
                                <?php foreach ($categories as $cat): ?>
                                    <a href="products.php?category=<?php echo $cat['category_id']; ?>" 
                                       style="color: var(--text-dark); padding: 8px; border-radius: 4px; transition: all 0.3s; display: flex; align-items: center; gap: 8px;"
                                       class="filter-link" <?php echo $category_id == $cat['category_id'] ? 'style="background: var(--light-green); color: var(--primary-blue); font-weight: bold;"' : ''; ?>>
                                        <?php if (!empty($cat['category_image'])): ?>
                                            <img src="<?php echo htmlspecialchars($cat['category_image']); ?>" alt="" class="filter-category-icon">
                                        <?php endif; ?>
                                        <?php echo htmlspecialchars($cat['category_name']); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Price Filter -->
                        <div class="filter-group" style="margin-bottom: 25px;">
                            <h4 style="margin-bottom: 15px; color: var(--text-dark);">Price Range</h4>
                            <form method="GET" action="products.php" style="display: flex; flex-direction: column; gap: 10px;">
                                <div>
                                    <label style="display: block; margin-bottom: 5px; font-size: 12px;">Min Price (KES)</label>
                                    <input type="number" name="min_price" placeholder="0" 
                                           value="<?php echo $min_price ?? ''; ?>" 
                                           style="width: 100%; padding: 8px; border: 2px solid var(--border-color); border-radius: 4px;">
                                </div>
                                <div>
                                    <label style="display: block; margin-bottom: 5px; font-size: 12px;">Max Price (KES)</label>
                                    <input type="number" name="max_price" placeholder="999999" 
                                           value="<?php echo $max_price ?? ''; ?>" 
                                           style="width: 100%; padding: 8px; border: 2px solid var(--border-color); border-radius: 4px;">
                                </div>
                                <button type="submit" class="btn btn-primary" style="width: 100%;">Apply Filter</button>
                                <a href="products.php" class="btn btn-outline" style="width: 100%; text-align: center;">Clear Filters</a>
                            </form>
                        </div>

                        <!-- Availability Filter -->
                        <div class="filter-group">
                            <h4 style="margin-bottom: 15px; color: var(--text-dark);">Availability</h4>
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                    <input type="checkbox" name="in_stock" id="in_stock">
                                    <span>In Stock</span>
                                </label>
                                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                    <input type="checkbox" name="limited_stock" id="limited_stock">
                                    <span>Limited Stock</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Products Grid -->
                <div>
                    <!-- Search and Sort Bar -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding: 20px; background: #fff; border-radius: 8px;">
                        <div style="flex: 1;">
                            <?php if ($search_term): ?>
                                <p style="color: var(--text-light);">
                                    Search results for: <strong><?php echo htmlspecialchars($search_term); ?></strong>
                                </p>
                            <?php elseif ($category_id): ?>
                                <p style="color: var(--text-light);">
                                    Category: <strong>
                                        <?php 
                                            foreach ($categories as $cat) {
                                                if ($cat['category_id'] == $category_id) {
                                                    echo htmlspecialchars($cat['category_name']);
                                                    break;
                                                }
                                            }
                                        ?>
                                    </strong>
                                </p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label style="font-weight: 600; margin-right: 10px;">Sort by:</label>
                            <select onchange="sortProducts(this.value)" 
                                    style="padding: 8px; border: 2px solid var(--border-color); border-radius: 4px; cursor: pointer;">
                                <option value="latest">Latest</option>
                                <option value="price-low">Price: Low to High</option>
                                <option value="price-high">Price: High to Low</option>
                                <option value="name">Name: A to Z</option>
                            </select>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <?php if (empty($products)): ?>
                        <div style="text-align: center; padding: 60px 20px;">
                            <i class="fas fa-search" style="font-size: 48px; color: var(--text-light); margin-bottom: 20px; display: block;"></i>
                            <h3 style="color: var(--text-light); margin-bottom: 10px;">No products found</h3>
                            <p style="color: var(--text-light); margin-bottom: 20px;">Try adjusting your filters or search terms</p>
                            <a href="products.php" class="btn btn-primary">View All Products</a>
                        </div>
                    <?php else: ?>
                        <div class="products-grid" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));">
                            <?php foreach ($products as $product): ?>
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
                                                    data-product-id="<?php echo $product['product_id']; ?>"
                                                    onclick="event.preventDefault(); window.location.href='pages/product-detail.php?id=<?php echo $product['product_id']; ?>'"
                                                    <?php echo isset($_SESSION['user_id']) ? '' : 'disabled'; ?>>
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <button class="btn btn-outline wishlist-btn" 
                                                    onclick="addToWishlist(<?php echo $product['product_id']; ?>)"
                                                    <?php echo isset($_SESSION['user_id']) ? '' : 'disabled'; ?>>
                                                <i class="fas fa-heart"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <script>
        function sortProducts(sortBy) {
            // Add sorting logic here
            console.log('Sorting by: ' + sortBy);
            // This would typically make an AJAX call or reload the page with sort parameters
        }
    </script>

<?php
include 'includes/footer.php';
closeDB($conn);
?>
