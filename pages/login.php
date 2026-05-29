<?php
// User Login Page
// EarthHardware - User Login

$page_title = 'Login - EarthHardware';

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
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username and password are required';
    } else {
        $result = loginUser($conn, $username, $password);
        if ($result['success']) {
            $_SESSION['login_success'] = true;
            header("Location: ../index.php");
            exit();
        } else {
            $error = $result['message'];
        }
    }
}
?>

    <!-- Page Header -->
    <div style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-black) 100%); color: #fff; padding: 40px 15px; text-align: center;">
        <h1>Login to Your Account</h1>
    </div>

    <!-- Login Form -->
    <section style="padding: 60px 15px; background: var(--bg-light);">
        <div style="max-width: 400px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 12px; box-shadow: var(--shadow-lg);">
            
            <?php if ($error): ?>
                <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username or Email</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="remember_me">
                        <span>Remember me</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Login</button>
            </form>

            <div style="text-align: center; margin-top: 20px;">
                <p><a href="#" style="color: var(--text-light);">Forgot password?</a></p>
                <p>Don't have an account? <a href="register.php" style="color: var(--primary-blue); font-weight: bold;">Register here</a></p>
            </div>

            <!-- Demo Login Info -->
            <div style="background: var(--light-green); padding: 15px; border-radius: 8px; margin-top: 20px; font-size: 13px;">
                <strong>Demo Credentials:</strong><br>
                Username: <code style="background: rgba(0,0,0,0.1); padding: 2px 6px; border-radius: 3px;">admin</code><br>
                Password: <code style="background: rgba(0,0,0,0.1); padding: 2px 6px; border-radius: 3px;">admin123</code>
            </div>
        </div>
    </section>

<?php
include '../includes/footer.php';
closeDB($conn);
?>
