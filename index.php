<?php
// Homepage
// EarthHardware - Main Homepage

$page_title = 'EarthHardware - Your Trusted Hardware Shop';

include 'includes/header.php';
require_once 'includes/db.php';
require_once 'includes/products.php';

// Get featured products and categories
$featured_products = getFeaturedProducts($conn);
$categories = getAllCategories($conn);
?>

    <!-- Hero Section with Sliding Images -->
    <section class="hero" id="heroSection">
        <div class="hero-background-slider">
            <div class="hero-slide" style="background-image: url('https://images.pexels.com/photos/7484796/pexels-photo-7484796.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=1200')"></div>
            <div class="hero-slide" style="background-image: url('https://images.pexels.com/photos/8447781/pexels-photo-8447781.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=1200')"></div>
            <div class="hero-slide" style="background-image: url('https://images.pexels.com/photos/10016886/pexels-photo-10016886.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=1200')"></div>
            <div class="hero-slide" style="background-image: url('https://images.pexels.com/photos/8130011/pexels-photo-8130011.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=1200')"></div>
            <div class="hero-slide" style="background-image: url('https://images.pexels.com/photos/16195410/pexels-photo-16195410/free-photo-of-clean-steel-shovel.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=1200')"></div>
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Welcome to EarthHardware</h1>
            <p>Your trusted hardware shop in Gatundu Town, Kiambu, Kenya</p>
            <p style="font-size: 16px; margin-bottom: 30px; color: #fff;">Quality tools and materials for all your hardware needs</p>
            <div class="hero-buttons">
                <a href="products.php" class="btn btn-success">Shop Now</a>
                <a href="pages/about.php" class="btn btn-outline">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="featured-products">
        <div class="container-fluid">
            <div class="section-title">
                <h2>Featured Products</h2>
                <p>Check out our best-selling products</p>
            </div>

            <div class="products-grid">
                <?php foreach ($featured_products as $product): ?>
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
                                <?php echo str_replace(' ', '-', strtolower($product['availability_status'])) ? 'availability-' . str_replace(' ', '-', strtolower($product['availability_status'])) : 'availability-in-stock'; ?>">
                                <?php echo htmlspecialchars($product['availability_status']); ?>
                            </span>

                            <div class="product-actions">
                                <button class="btn btn-primary add-to-cart-btn" 
                                        data-product-id="<?php echo $product['product_id']; ?>"
                                        <?php echo isset($_SESSION['user_id']) ? '' : 'disabled'; ?>>
                                    <i class="fas fa-cart-plus"></i> Add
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

            <div style="text-align: center; margin-top: 40px;">
                <a href="products.php" class="btn btn-primary">View All Products</a>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <div class="container-fluid">
            <div class="section-title">
                <h2>Shop by Category</h2>
                <p>Browse our wide range of products by category</p>
            </div>

            <div class="categories-grid">
                <?php foreach ($categories as $category): ?>
                    <div class="category-card" onclick="window.location.href='products.php?category=<?php echo $category['category_id']; ?>'">
                        <?php if (!empty($category['category_image'])): ?>
                            <img src="<?php echo htmlspecialchars($category['category_image']); ?>" 
                                 alt="<?php echo htmlspecialchars($category['category_name']); ?>" 
                                 class="category-image">
                        <?php else: ?>
                            <?php
                                $icons = [
                                    1 => 'fas fa-hammer',
                                    2 => 'fas fa-shovel',
                                    3 => 'fas fa-hard-hat',
                                    4 => 'fas fa-pipe',
                                    5 => 'fas fa-lightbulb'
                                ];
                                $icon = $icons[$category['category_id']] ?? 'fas fa-box';
                            ?>
                            <i class="<?php echo $icon; ?>"></i>
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($category['category_name']); ?></h3>
                        <p><?php echo htmlspecialchars($category['description']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Store Tour Video Section -->
    <section class="video-tour-section">
        <div class="container-fluid">
            <div class="section-title">
                <h2>Watch Our Store Tour</h2>
                <p>Take a quick tour of our shop and see what makes EarthHardware the trusted choice in Gatundu.</p>
            </div>

            <div class="video-grid">
                <div class="video-card">
                    <iframe width="100%" height="420" src="https://www.youtube.com/embed/aqz-KE-bpKQ" title="EarthHardware Store Tour" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="video-card video-info-card">
                    <h3>Meet our team and products</h3>
                    <p>Discover the tools, materials, and expert service we offer for construction, farming, and home improvement projects.</p>
                    <img src="https://images.pexels.com/photos/7484796/pexels-photo-7484796.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=900" alt="Hardware store interior" style="width: 100%; border-radius: 12px; margin-top: 20px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section style="background: var(--bg-light);">
        <div class="container-fluid">
            <div class="section-title">
                <h2>Why Choose EarthHardware?</h2>
                <p>We're committed to providing the best quality products and services</p>
            </div>

            <div class="products-grid" style="margin-bottom: 0;">
                <div class="category-card" style="background: var(--primary-blue);">
                    <i class="fas fa-shipping-fast" style="font-size: 48px; margin-bottom: 20px;"></i>
                    <h3>Fast Delivery</h3>
                    <p>Quick delivery to all locations in Gatundu and surrounding areas</p>
                </div>

                <div class="category-card" style="background: var(--primary-black);">
                    <i class="fas fa-check-circle" style="font-size: 48px; margin-bottom: 20px;"></i>
                    <h3>Quality Assurance</h3>
                    <p>All our products are tested and verified for quality</p>
                </div>

                <div class="category-card" style="background: var(--primary-blue);">
                    <i class="fas fa-headset" style="font-size: 48px; margin-bottom: 20px;"></i>
                    <h3>Expert Support</h3>
                    <p>Our team is ready to help you find the right products</p>
                </div>

                <div class="category-card" style="background: var(--primary-black);">
                    <i class="fas fa-tag" style="font-size: 48px; margin-bottom: 20px;"></i>
                    <h3>Best Prices</h3>
                    <p>Competitive pricing with regular discounts and offers</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section Preview -->
    <section class="contact-section">
        <div class="container-fluid">
            <div class="section-title" style="color: var(--primary-blue);">
                <h2>Get In Touch</h2>
                <p>Have questions? We'd love to hear from you</p>
            </div>

            <div class="contact-container">
                <div class="contact-info">
                    <h3>Contact Information</h3>
                    
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Location</strong><br>
                            Gatundu Town, Kiambu, Kenya
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <strong>Phone</strong><br>
                            +254 (0) 123 456 789
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong>Email</strong><br>
                            info@earthhardware.com
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <strong>Business Hours</strong><br>
                            Monday - Saturday: 8:00 AM - 6:00 PM<br>
                            Sunday: 9:00 AM - 4:00 PM
                        </div>
                    </div>
                </div>

                <form class="contact-form" action="pages/contact.php" method="POST">
                    <input type="text" name="name" placeholder="Your Name" required>
                    <input type="email" name="email" placeholder="Your Email" required>
                    <textarea name="message" placeholder="Your Message" required></textarea>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>

            <!-- Google Maps -->
            <div style="margin-top: 50px; border-radius: 12px; overflow: hidden; box-shadow: var(--shadow-lg);">
                <iframe 
                    width="100%" 
                    height="400" 
                    style="border: none;"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.791913846401!2d37.046900774607634!3d-1.2166666267389998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f5e5c5c5c5c5d%3A0x5c5c5c5c5c5c5c5c!2sGatundu%20Town%2C%20Kiambu%20County!5e0!3m2!1sen!2ske!4v1234567890" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </section>

    <script>
        // Hero background image slider
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.hero-slide');
            let currentSlide = 0;

            if (slides.length > 0) {
                // Set initial active slide
                slides[0].classList.add('active');

                // Rotate slides every 5 seconds
                setInterval(function() {
                    slides[currentSlide].classList.remove('active');
                    currentSlide = (currentSlide + 1) % slides.length;
                    slides[currentSlide].classList.add('active');
                }, 5000);
            }
        });
    </script>

<?php
include 'includes/footer.php';
closeDB($conn);
?>
