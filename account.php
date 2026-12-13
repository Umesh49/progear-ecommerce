<?php

$page_title = 'My Account';

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . SITE_URL . 'login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Get user information
$sql = "SELECT id, first_name, last_name, email, phone, created_at FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $phone = sanitize($_POST['phone'] ?? '');
    
    // Validate inputs
    if (empty($first_name) || empty($last_name)) {
        $error_message = 'First name and last name are required';
    } elseif (!validateName($first_name) || !validateName($last_name)) {
        $error_message = 'Names must be between 2 and 100 characters';
    } elseif (!empty($phone) && !validatePhone($phone)) {
        $error_message = 'Invalid phone number format';
    } else {
        // Update user profile
        $sql = "UPDATE users SET first_name = ?, last_name = ?, phone = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $first_name, $last_name, $phone, $user_id);
        
        if ($stmt->execute()) {
            $success_message = 'Profile updated successfully!';
            $_SESSION['user_name'] = $first_name;
            $user['first_name'] = $first_name;
            $user['last_name'] = $last_name;
            $user['phone'] = $phone;
        } else {
            $error_message = 'Failed to update profile. Please try again.';
        }
        $stmt->close();
    }
}

// Get user's order history
$sql = "SELECT o.id, o.total, o.status, o.order_date FROM orders o 
        WHERE o.user_id = ? ORDER BY o.order_date DESC LIMIT 10";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$orders = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

require_once __DIR__ . '/includes/header.php';
?>
    <section class="page-header">
        <div class="container">
            <h1>My Account</h1>
            <p>Manage your profile and view your orders</p>
        </div>
    </section>

    <section class="account-container">
        <div class="container">
            <div class="account-layout">
                
                <aside class="account-sidebar">
                    <div class="account-user-info">
                        <div class="account-avatar">👤</div>
                        <h3 class="account-username"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h3>
                        <p class="account-email"><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>

                    <nav class="account-menu">
                        <ul class="account-menu-list">
                            <li class="account-menu-item">
                                <a href="#profile" class="account-link">
                                    ✏️ Edit Profile
                                </a>
                            </li>
                            <li class="account-menu-item">
                                <a href="#orders" class="account-link">
                                    📦 Order History
                                </a>
                            </li>
                            <li class="account-menu-item">
                                <a href="<?php echo SITE_URL; ?>logout.php" class="account-link account-link-logout">
                                    🚪 Logout
                                </a>
                            </li>
                        </ul>
                    </nav>
                </aside>

                <main class="account-content">

                    <?php if (!empty($error_message)): ?>
                    <div class="alert alert-error">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($success_message); ?>
                    </div>
                    <?php endif; ?>

                    <div id="profile" class="account-section">
                        <h2 class="account-section-title">Edit Profile</h2>
                        
                        <form method="POST" class="account-form">
                            <input type="hidden" name="update_profile" value="1">
                            
                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input type="text" id="first_name" name="first_name" 
                                       value="<?php echo htmlspecialchars($user['first_name']); ?>" 
                                       required minlength="2" maxlength="100">
                            </div>

                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" id="last_name" name="last_name" 
                                       value="<?php echo htmlspecialchars($user['last_name']); ?>" 
                                       required minlength="2" maxlength="100">
                            </div>

                            <div class="form-group">
                                <label for="email">Email (Cannot be changed)</label>
                                <input type="email" id="email" 
                                       value="<?php echo htmlspecialchars($user['email']); ?>" 
                                       disabled>
                            </div>

                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" 
                                       value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" 
                                       placeholder="Enter your phone number">
                            </div>

                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </form>
                    </div>

                    <div id="orders" class="account-section">
                        <h2 class="account-section-title">Order History</h2>
                        
                        <?php if (empty($orders)): ?>
                            <p class="orders-empty">You haven't placed any orders yet.</p>
                            <div class="orders-empty-action">
                                <a href="<?php echo SITE_URL; ?>products.php" class="btn btn-primary">Start Shopping</a>
                            </div>
                        <?php else: ?>
                            <div class="orders-table-wrapper">
                                <table class="orders-table">
                                    <thead class="orders-table-head">
                                        <tr>
                                            <th class="orders-table-header">Order ID</th>
                                            <th class="orders-table-header">Total</th>
                                            <th class="orders-table-header">Status</th>
                                            <th class="orders-table-header">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="orders-table-body">
                                        <?php foreach ($orders as $order): ?>
                                        <tr class="orders-table-row">
                                            <td class="orders-table-cell">#<?php echo $order['id']; ?></td>
                                            <td class="orders-table-cell"><?php echo formatPrice($order['total']); ?></td>
                                            <td class="orders-table-cell">
                                                <span class="order-status order-status-<?php echo htmlspecialchars($order['status']); ?>">
                                                    <?php echo ucfirst(htmlspecialchars($order['status'])); ?>
                                                </span>
                                            </td>
                                            <td class="orders-table-cell"><?php echo date('d M Y', strtotime($order['order_date'])); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>

                </main>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>