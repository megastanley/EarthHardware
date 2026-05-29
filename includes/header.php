<?php
// Header & Navigation Template
// EarthHardware - Main Header File

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="EarthHardware - Your trusted hardware shop in Gatundu, Kiambu, Kenya">
    <title><?php echo $page_title ?? 'EarthHardware'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="/index.php" class="navbar-brand">
                    <i class="fas fa-tools"></i> EarthHardware
                </a>
                <button class="navbar-toggle" id="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>

            <div class="navbar-menu" id="navbar-menu">
                <ul class="nav-links">
                    <li><a href="/index.php">Home</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle">Products <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="/products.php?category=1">Home Tools</a></li>
                            <li><a href="/products.php?category=2">Farm Tools</a></li>
                            <li><a href="/products.php?category=3">Construction Tools</a></li>
                            <li><a href="/products.php?category=4">Plumbing Materials</a></li>
                            <li><a href="/products.php?category=5">Electrical Supplies</a></li>
                        </ul>
                    </li>
                    <li><a href="/pages/about.php">About Us</a></li>
                    <li><a href="/pages/contact.php">Contact</a></li>
                </ul>
            </div>

            <div class="navbar-search">
                <button class="search-toggle-btn" id="search-toggle-btn">
                    <i class="fas fa-search"></i>
                </button>
                <form method="GET" action="products.php" id="search-form" class="search-form-hidden">
                    <input type="text" name="search" placeholder="Search products..." id="search-input">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <div class="navbar-actions">
                <a href="pages/wishlist.php" class="action-btn" title="Wishlist">
                    <i class="fas fa-heart"></i>
                    <span class="badge" id="wishlist-count">0</span>
                </a>
                <a href="pages/cart.php" class="action-btn" title="Shopping Cart">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="badge" id="cart-count">0</span>
                </a>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="user-menu">
                        <button class="user-btn" id="user-btn">
                            <i class="fas fa-user-circle"></i>
                            <span><?php echo $_SESSION['username']; ?></span>
                        </button>
                        <div class="user-dropdown" id="user-dropdown">
                            <a href="pages/profile.php"><i class="fas fa-user"></i> My Profile</a>
                            <a href="pages/orders.php"><i class="fas fa-box"></i> My Orders</a>
                            <a href="pages/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="/pages/login.php" class="btn btn-primary">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Mobile Search Bar -->
    <div class="mobile-search" id="mobile-search">
        <form method="GET" action="products.php">
            <input type="text" name="search" placeholder="Search products...">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <script>
        // Toggle search input visibility
        document.addEventListener('DOMContentLoaded', function() {
            const searchToggleBtn = document.getElementById('search-toggle-btn');
            const searchForm = document.getElementById('search-form');
            const searchInput = document.getElementById('search-input');

            if (searchToggleBtn && searchForm && searchInput) {
                searchToggleBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    searchForm.classList.toggle('search-form-visible');
                    
                    // Focus input when visible
                    if (searchForm.classList.contains('search-form-visible')) {
                        searchInput.focus();
                    }
                });

                // Close search when clicking outside
                document.addEventListener('click', function(e) {
                    if (!searchToggleBtn.contains(e.target) && !searchForm.contains(e.target)) {
                        searchForm.classList.remove('search-form-visible');
                    }
                });

                // Close search on Escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        searchForm.classList.remove('search-form-visible');
                    }
                });
            }
        });
    </script>
</body>
</html>

