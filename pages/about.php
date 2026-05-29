<?php
// About Us Page
// EarthHardware - About Us

$page_title = 'About Us - EarthHardware';

include '../includes/header.php';
require_once '../includes/db.php';
?>

    <!-- Page Header -->
    <div style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-black) 100%); color: #fff; padding: 60px 15px; text-align: center;">
        <h1 style="margin-bottom: 10px;">About EarthHardware</h1>
        <p style="font-size: 18px; color: var(--primary-green);">Your Trusted Hardware Shop in Gatundu Town.</p>
    </div>

    <!-- About Section -->
    <section style="padding: 60px 15px;">
        <div class="container-fluid">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: center;">
                <div>
                    <h2 style="color: var(--primary-blue); margin-bottom: 20px; font-size: 32px;">Who We Are</h2>
                    <p style="color: var(--text-light); margin-bottom: 15px; line-height: 1.8;">
                        EarthHardware is a leading hardware shop located in the heart of Gatundu Town, Kiambu, Kenya. 
                        We have been serving the local community for over a decade, providing quality tools and materials 
                        for construction, farming, home improvement, and electrical projects.
                    </p>
                    <p style="color: var(--text-light); margin-bottom: 15px; line-height: 1.8;">
                        Our mission is to provide affordable, quality hardware products and exceptional customer service 
                        to help our customers complete their projects successfully. Whether you're a professional contractor, 
                        a farmer, or a homeowner, we have everything you need.
                    </p>
                    <p style="color: var(--text-light); line-height: 1.8;">
                        We pride ourselves on our knowledgeable staff, competitive pricing, and commitment to customer satisfaction.
                    </p>
                </div>
                <div>
                    <img src="https://images.pexels.com/photos/8447781/pexels-photo-8447781.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800" 
                         alt="Hardware Store" 
                         style="width: 100%; border-radius: 12px; box-shadow: var(--shadow-lg);">
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section style="background: var(--light-green); padding: 60px 15px;">
        <div class="container-fluid">
            <div class="section-title" style="color: var(--primary-blue);">
                <h2>Why Choose EarthHardware?</h2>
                <p>We're committed to excellence in everything we do</p>
            </div>

            <div class="products-grid" style="margin-bottom: 0;">
                <div style="background: #fff; padding: 30px; border-radius: 12px; text-align: center; box-shadow: var(--shadow);">
                    <i class="fas fa-award" style="font-size: 40px; color: var(--primary-blue); margin-bottom: 15px; display: block;"></i>
                    <h3 style="margin-bottom: 10px; color: var(--primary-blue);">Quality Products</h3>
                    <p style="color: var(--text-light);">All our products are carefully selected and verified for quality and durability</p>
                </div>

                <div style="background: #fff; padding: 30px; border-radius: 12px; text-align: center; box-shadow: var(--shadow);">
                    <i class="fas fa-dollar-sign" style="font-size: 40px; color: var(--primary-blue); margin-bottom: 15px; display: block;"></i>
                    <h3 style="margin-bottom: 10px; color: var(--primary-blue);">Affordable Prices</h3>
                    <p style="color: var(--text-light);">We offer competitive pricing with regular discounts and special offers</p>
                </div>

                <div style="background: #fff; padding: 30px; border-radius: 12px; text-align: center; box-shadow: var(--shadow);">
                    <i class="fas fa-users" style="font-size: 40px; color: var(--primary-blue); margin-bottom: 15px; display: block;"></i>
                    <h3 style="margin-bottom: 10px; color: var(--primary-blue);">Expert Staff</h3>
                    <p style="color: var(--text-light);">Our knowledgeable team is always ready to help you find the right products</p>
                </div>

                <div style="background: #fff; padding: 30px; border-radius: 12px; text-align: center; box-shadow: var(--shadow);">
                    <i class="fas fa-shipping-fast" style="font-size: 40px; color: var(--primary-blue); margin-bottom: 15px; display: block;"></i>
                    <h3 style="margin-bottom: 10px; color: var(--primary-blue);">Fast Delivery</h3>
                    <p style="color: var(--text-light);">Quick and reliable delivery to all locations in Gatundu and surrounding areas</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section style="padding: 60px 15px;">
        <div class="container-fluid">
            <div class="section-title">
                <h2>Our Team</h2>
                <p>Dedicated professionals committed to your satisfaction</p>
            </div>

            <div class="products-grid" style="margin-bottom: 0;">
                <div style="text-align: center;">
                    <div style="width: 150px; height: 150px; background: var(--bg-light); border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user" style="font-size: 60px; color: var(--text-light);"></i>
                    </div>
                    <h4 style="color: var(--primary-blue); margin-bottom: 5px;">John Kariuki</h4>
                    <p style="color: var(--text-light);">Store Manager</p>
                </div>

                <div style="text-align: center;">
                    <div style="width: 150px; height: 150px; background: var(--bg-light); border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user" style="font-size: 60px; color: var(--text-light);"></i>
                    </div>
                    <h4 style="color: var(--primary-blue); margin-bottom: 5px;">Mary Wanjiru</h4>
                    <p style="color: var(--text-light);">Sales Associate</p>
                </div>

                <div style="text-align: center;">
                    <div style="width: 150px; height: 150px; background: var(--bg-light); border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user" style="font-size: 60px; color: var(--text-light);"></i>
                    </div>
                    <h4 style="color: var(--primary-blue); margin-bottom: 5px;">Peter Muigai</h4>
                    <p style="color: var(--text-light);">Delivery Manager</p>
                </div>

                <div style="text-align: center;">
                    <div style="width: 150px; height: 150px; background: var(--bg-light); border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user" style="font-size: 60px; color: var(--text-light);"></i>
                    </div>
                    <h4 style="color: var(--primary-blue); margin-bottom: 5px;">Grace Mwangi</h4>
                    <p style="color: var(--text-light);">Customer Service</p>
                </div>
            </div>
        </div>
    </section>

<?php
include '../includes/footer.php';
?>
