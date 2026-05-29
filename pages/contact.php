<?php
// Contact Us Page
// EarthHardware - Contact Information & Form

$page_title = 'Contact Us - EarthHardware';

include '../includes/header.php';
require_once '../includes/db.php';

$success = '';
$error = '';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'Please fill in all required fields';
    } else {
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);

        if ($stmt->execute()) {
            $success = 'Your message has been sent successfully. We will get back to you soon!';
        } else {
            $error = 'Failed to send message. Please try again.';
        }
    }
}
?>

    <!-- Page Header -->
    <div style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-black) 100%); color: #fff; padding: 60px 15px; text-align: center;">
        <h1 style="margin-bottom: 10px;">Contact Us</h1>
        <p style="font-size: 18px; color: var(--primary-green);">We'd love to hear from you. Get in touch with us today!</p>
    </div>

    <!-- Contact Section -->
    <section style="padding: 60px 15px; background: var(--bg-light);">
        <div class="container-fluid">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px;">
                <!-- Contact Information -->
                <div>
                    <div style="border-radius: 16px; overflow: hidden; margin-bottom: 30px; box-shadow: var(--shadow-lg);">
                        <img src="https://images.pexels.com/photos/6920074/pexels-photo-6920074.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=1200" alt="Hardware store team" style="width: 100%; display: block;">
                    </div>

                    <h2 style="color: var(--primary-blue); margin-bottom: 30px;">Get In Touch</h2>

                    <div style="margin-bottom: 30px;">
                        <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                            <i class="fas fa-map-marker-alt" style="font-size: 24px; color: var(--primary-blue); min-width: 30px;"></i>
                            <div>
                                <h4 style="color: var(--text-dark); margin-bottom: 5px;">Address</h4>
                                <p style="color: var(--text-light);">Gatundu Town, Kiambu, Kenya</p>
                            </div>
                        </div>

                        <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                            <i class="fas fa-phone" style="font-size: 24px; color: var(--primary-blue); min-width: 30px;"></i>
                            <div>
                                <h4 style="color: var(--text-dark); margin-bottom: 5px;">Phone</h4>
                                <p style="color: var(--text-light);">+254 (0) 123 456 789</p>
                                <p style="color: var(--text-light);">+254 (0) 987 654 321</p>
                            </div>
                        </div>

                        <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                            <i class="fas fa-envelope" style="font-size: 24px; color: var(--primary-blue); min-width: 30px;"></i>
                            <div>
                                <h4 style="color: var(--text-dark); margin-bottom: 5px;">Email</h4>
                                <p style="color: var(--text-light);">info@earthhardware.com</p>
                                <p style="color: var(--text-light);">support@earthhardware.com</p>
                            </div>
                        </div>

                        <div style="display: flex; gap: 15px;">
                            <i class="fas fa-clock" style="font-size: 24px; color: var(--primary-blue); min-width: 30px;"></i>
                            <div>
                                <h4 style="color: var(--text-dark); margin-bottom: 5px;">Business Hours</h4>
                                <p style="color: var(--text-light);">Monday - Friday: 8:00 AM - 6:00 PM</p>
                                <p style="color: var(--text-light);">Saturday: 8:00 AM - 5:00 PM</p>
                                <p style="color: var(--text-light);">Sunday: 9:00 AM - 4:00 PM</p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <h4 style="color: var(--primary-blue); margin-bottom: 15px;">Follow Us</h4>
                    <div class="social-links" style="margin-top: 15px;">
                        <a href="#" style="display: inline-flex;"><i class="fab fa-facebook"></i></a>
                        <a href="#" style="display: inline-flex;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="display: inline-flex;"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" style="display: inline-flex;"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <!-- Contact Form -->
                <div style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: var(--shadow);">
                    <h2 style="color: var(--primary-blue); margin-bottom: 20px;">Send us a Message</h2>

                    <?php if ($success): ?>
                        <div style="background: var(--light-green); color: var(--primary-blue); padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="name">Your Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Your Email *</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" required style="resize: vertical; min-height: 120px;"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section style="padding: 40px 15px;">
        <div class="container-fluid">
            <h2 style="text-align: center; margin-bottom: 30px; color: var(--primary-blue);">Visit Us</h2>
            <div style="border-radius: 12px; overflow: hidden; box-shadow: var(--shadow-lg);">
                <iframe 
                    width="100%" 
                    height="450" 
                    style="border: none;"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.791913846401!2d37.046900774607634!3d-1.2166666267389998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f5e5c5c5c5c5d%3A0x5c5c5c5c5c5c5c5c!2sGatundu%20Town%2C%20Kiambu%20County!5e0!3m2!1sen!2ske!4v1234567890" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </section>

<?php
include '../includes/footer.php';
closeDB($conn);
?>
