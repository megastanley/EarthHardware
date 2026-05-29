<?php
// User Registration Page
// EarthHardware - User Registration

$page_title = 'Register - EarthHardware';

include '../includes/header.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

// Check if already logged in
if (isUserLoggedIn()) {
    header("Location: ../index.php");
    exit();
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name = sanitize($_POST['last_name'] ?? '');

    // Validate input
    if (empty($username) || empty($email) || empty($password) || empty($first_name) || empty($last_name)) {
        $error = 'All fields are required';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address';
    } else {
        $result = registerUser($conn, $username, $email, $password, $first_name, $last_name);
        if ($result['success']) {
            $success = $result['message'];
            // Redirect to login after 2 seconds
            header("Refresh: 2; URL=login.php");
        } else {
            $error = $result['message'];
        }
    }
}
?>

    <!-- Page Header -->
    <div style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-black) 100%); color: #fff; padding: 40px 15px; text-align: center;">
        <h1>Create Account</h1>
    </div>

    <!-- Registration Form -->
    <section style="padding: 60px 15px; background: var(--bg-light);">
        <div style="max-width: 500px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 12px; box-shadow: var(--shadow-lg);">
            
            <?php if ($error): ?>
                <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" required>
                </div>

                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Create Account</button>
            </form>

            <div style="text-align: center; margin-top: 20px;">
                <p>Already have an account? <a href="login.php" style="color: var(--primary-blue); font-weight: bold;">Login here</a></p>
            </div>
        </div>
    </section>

<?php
include '../includes/footer.php';
closeDB($conn);
?>
