<?php
// FAQ Page
// EarthHardware - Frequently Asked Questions

$page_title = 'FAQ - EarthHardware';

include '../includes/header.php';
?>

    <!-- Page Header -->
    <div style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-black) 100%); color: #fff; padding: 60px 15px; text-align: center;">
        <h1 style="margin-bottom: 10px;">Frequently Asked Questions</h1>
        <p style="font-size: 18px; color: var(--primary-green);">Find answers to common questions</p>
    </div>

    <!-- FAQ Section -->
    <section style="padding: 60px 15px; background: var(--bg-light);">
        <div class="container-fluid">
            <div style="max-width: 800px; margin: 0 auto;">
                
                <!-- FAQ Item -->
                <div style="background: #fff; margin-bottom: 15px; border-radius: 8px; overflow: hidden; box-shadow: var(--shadow);">
                    <div class="faq-question" onclick="toggleFAQ(this)" style="padding: 20px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; background: var(--primary-blue); color: #fff; font-weight: 600;">
                        <span>What payment methods do you accept?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" style="padding: 0; max-height: 0; overflow: hidden; transition: all 0.3s ease;">
                        <div style="padding: 20px; color: var(--text-light); line-height: 1.8;">
                            <p>We accept multiple payment methods:</p>
                            <ul style="list-style: none; margin-top: 10px;">
                                <li><i class="fas fa-check" style="color: var(--primary-green); margin-right: 10px;"></i> Cash on Delivery (COD)</li>
                                <li><i class="fas fa-check" style="color: var(--primary-green); margin-right: 10px;"></i> M-Pesa Mobile Payment</li>
                                <li><i class="fas fa-check" style="color: var(--primary-green); margin-right: 10px;"></i> Bank Transfer</li>
                                <li><i class="fas fa-check" style="color: var(--primary-green); margin-right: 10px;"></i> Credit/Debit Card</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- FAQ Item -->
                <div style="background: #fff; margin-bottom: 15px; border-radius: 8px; overflow: hidden; box-shadow: var(--shadow);">
                    <div class="faq-question" onclick="toggleFAQ(this)" style="padding: 20px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; background: var(--primary-blue); color: #fff; font-weight: 600;">
                        <span>How fast is your delivery?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" style="padding: 0; max-height: 0; overflow: hidden; transition: all 0.3s ease;">
                        <div style="padding: 20px; color: var(--text-light); line-height: 1.8;">
                            <p>We offer fast and reliable delivery services:</p>
                            <ul style="list-style: none; margin-top: 10px;">
                                <li><strong>Gatundu Town:</strong> Same day delivery for orders before 2 PM</li>
                                <li><strong>Kiambu County:</strong> 1-2 business days</li>
                                <li><strong>Nairobi Area:</strong> 2-3 business days</li>
                                <li><strong>Other Areas:</strong> 3-5 business days</li>
                            </ul>
                            <p style="margin-top: 10px;">Delivery charges apply based on location and order size.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ Item -->
                <div style="background: #fff; margin-bottom: 15px; border-radius: 8px; overflow: hidden; box-shadow: var(--shadow);">
                    <div class="faq-question" onclick="toggleFAQ(this)" style="padding: 20px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; background: var(--primary-blue); color: #fff; font-weight: 600;">
                        <span>Do you offer warranties on products?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" style="padding: 0; max-height: 0; overflow: hidden; transition: all 0.3s ease;">
                        <div style="padding: 20px; color: var(--text-light); line-height: 1.8;">
                            <p>Yes, we offer warranties on most of our products. The warranty period varies depending on the product type:</p>
                            <ul style="list-style: none; margin-top: 10px;">
                                <li><strong>Power Tools:</strong> 1-2 years warranty</li>
                                <li><strong>Hand Tools:</strong> Lifetime warranty against manufacturing defects</li>
                                <li><strong>Electrical Supplies:</strong> 6 months to 1 year warranty</li>
                                <li><strong>Plumbing Materials:</strong> 1 year warranty</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- FAQ Item -->
                <div style="background: #fff; margin-bottom: 15px; border-radius: 8px; overflow: hidden; box-shadow: var(--shadow);">
                    <div class="faq-question" onclick="toggleFAQ(this)" style="padding: 20px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; background: var(--primary-blue); color: #fff; font-weight: 600;">
                        <span>What is your return policy?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" style="padding: 0; max-height: 0; overflow: hidden; transition: all 0.3s ease;">
                        <div style="padding: 20px; color: var(--text-light); line-height: 1.8;">
                            <p>We have a customer-friendly return policy:</p>
                            <ul style="list-style: none; margin-top: 10px;">
                                <li><i class="fas fa-check" style="color: var(--primary-green); margin-right: 10px;"></i> 30-day money-back guarantee on defective products</li>
                                <li><i class="fas fa-check" style="color: var(--primary-green); margin-right: 10px;"></i> Full refund if product is damaged on delivery</li>
                                <li><i class="fas fa-check" style="color: var(--primary-green); margin-right: 10px;"></i> Easy exchange process for wrong items</li>
                                <li><i class="fas fa-check" style="color: var(--primary-green); margin-right: 10px;"></i> No questions asked return for unopened items</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- FAQ Item -->
                <div style="background: #fff; margin-bottom: 15px; border-radius: 8px; overflow: hidden; box-shadow: var(--shadow);">
                    <div class="faq-question" onclick="toggleFAQ(this)" style="padding: 20px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; background: var(--primary-blue); color: #fff; font-weight: 600;">
                        <span>Do you offer bulk discounts?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" style="padding: 0; max-height: 0; overflow: hidden; transition: all 0.3s ease;">
                        <div style="padding: 20px; color: var(--text-light); line-height: 1.8;">
                            <p>Yes! We offer attractive bulk discounts for businesses and contractors:</p>
                            <ul style="list-style: none; margin-top: 10px;">
                                <li>10+ items: 5% discount</li>
                                <li>50+ items: 10% discount</li>
                                <li>100+ items: 15% discount</li>
                                <li>Custom discounts for large orders</li>
                            </ul>
                            <p style="margin-top: 10px;">Contact us for more information on bulk orders and corporate accounts.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ Item -->
                <div style="background: #fff; margin-bottom: 15px; border-radius: 8px; overflow: hidden; box-shadow: var(--shadow);">
                    <div class="faq-question" onclick="toggleFAQ(this)" style="padding: 20px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; background: var(--primary-blue); color: #fff; font-weight: 600;">
                        <span>Do you provide advice on product selection?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" style="padding: 0; max-height: 0; overflow: hidden; transition: all 0.3s ease;">
                        <div style="padding: 20px; color: var(--text-light); line-height: 1.8;">
                            <p>Absolutely! Our team of experienced professionals is always happy to help:</p>
                            <ul style="list-style: none; margin-top: 10px;">
                                <li><i class="fas fa-phone" style="color: var(--primary-blue); margin-right: 10px;"></i> Call us: +254 (0) 123 456 789</li>
                                <li><i class="fab fa-whatsapp" style="color: var(--primary-blue); margin-right: 10px;"></i> WhatsApp: +254 (0) 123 456 789</li>
                                <li><i class="fas fa-envelope" style="color: var(--primary-blue); margin-right: 10px;"></i> Email: info@earthhardware.com</li>
                                <li><i class="fas fa-store" style="color: var(--primary-blue); margin-right: 10px;"></i> Visit our store in Gatundu Town</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script>
        function toggleFAQ(element) {
            const answer = element.nextElementSibling;
            const icon = element.querySelector('i');
            
            // Close all other FAQs
            document.querySelectorAll('.faq-answer').forEach(item => {
                if (item !== answer) {
                    item.style.maxHeight = '0';
                    item.previousElementSibling.querySelector('i').style.transform = 'rotate(0deg)';
                }
            });
            
            // Toggle current FAQ
            if (answer.style.maxHeight === '0px' || answer.style.maxHeight === '') {
                answer.style.maxHeight = answer.scrollHeight + 'px';
                icon.style.transform = 'rotate(180deg)';
            } else {
                answer.style.maxHeight = '0';
                icon.style.transform = 'rotate(0deg)';
            }
        }
    </script>

    <style>
        .faq-answer {
            transition: max-height 0.3s ease;
        }
        
        .faq-question i {
            transition: transform 0.3s ease;
        }
    </style>

<?php
include '../includes/footer.php';
?>
