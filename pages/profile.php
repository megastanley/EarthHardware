<?php
// User Profile Page
// EarthHardware - User Profile

$page_title = 'My Profile - EarthHardware';

include '../includes/header.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

// Check if user is logged in
if (!isUserLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = getUserById($conn, $user_id);
$success = '';
$error = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $postal_code = $_POST['postal_code'] ?? '';

    $result = updateUserProfile($conn, $user_id, $first_name, $last_name, $phone, $address, $city, $postal_code);
    
    if ($result['success']) {
        $success = $result['message'];
        $user = getUserById($conn, $user_id);
    } else {
        $error = $result['message'];
    }
}
?>

    <!-- Page Header -->
    <div style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-black) 100%); color: #fff; padding: 40px 15px; text-align: center;">
        <h1>My Profile</h1>
    </div>

    <!-- Profile Section -->
    <section style="padding: 40px 15px; background: var(--bg-light);">
        <div class="container-fluid">
            <div style="max-width: 600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: var(--shadow-lg);">
                
                <?php if ($success): ?>
                    <div style="background: var(--light-green); color: var(--primary-blue); padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Email (Cannot be changed)</label>
                        <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" style="resize: vertical; min-height: 80px;"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label>City</label>
                            <input type="text" name="city" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Postal Code</label>
                            <input type="text" name="postal_code" value="<?php echo htmlspecialchars($user['postal_code'] ?? ''); ?>">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Update Profile</button>
                </form>

                <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid var(--border-color);">
                    <p style="color: var(--text-light); margin-bottom: 10px;">Account created on: <strong><?php echo date('F d, Y', strtotime($user['created_at'])); ?></strong></p>
                </div>
            </div>
        </div>
    </section>

<?php
include '../includes/footer.php';
closeDB($conn);
?>
