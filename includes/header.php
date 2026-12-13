<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $sql = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $cart_count = $row['total'] ?? 0;
        $stmt->close();
    }
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - ' . SITE_NAME : SITE_TITLE; ?></title>
    <link rel="stylesheet" href="<?php echo CSS_PATH; ?>styles.css">
    <?php if (isset($additional_css)): ?>
        <link rel="stylesheet" href="<?php echo CSS_PATH . $additional_css; ?>">
    <?php endif; ?>
</head>
<body data-page="<?php echo str_replace('.php', '', $current_page); ?>">
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <a href="<?php echo SITE_URL; ?>index.php" class="logo">ProGear</a>
            </div>

            <div class="navbar-mobile-actions">
                <a href="<?php echo SITE_URL; ?>cart.php" class="cart-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span class="cart-count" id="cartCount"><?php echo $cart_count; ?></span>
                </a>
                <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?php echo SITE_URL; ?>logout.php" class="logout-icon" title="Logout">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                </a>
                <?php endif; ?>
                <button class="menu-toggle" id="menuToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>

            <ul class="nav-menu" id="navMenu">
                <li><a href="<?php echo SITE_URL; ?>index.php" class="nav-link <?php echo $current_page === 'index.php' ? 'active' : ''; ?>">Home</a></li>
                <li><a href="<?php echo SITE_URL; ?>products.php" class="nav-link <?php echo $current_page === 'products.php' ? 'active' : ''; ?>">Products</a></li>
                <li><a href="<?php echo SITE_URL; ?>about.php" class="nav-link <?php echo $current_page === 'about.php' ? 'active' : ''; ?>">About</a></li>
                <li><a href="<?php echo SITE_URL; ?>contact.php" class="nav-link <?php echo $current_page === 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
                <li><a href="<?php echo SITE_URL; ?>faq.php" class="nav-link <?php echo $current_page === 'faq.php' ? 'active' : ''; ?>">FAQ</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="<?php echo SITE_URL; ?>account.php" class="nav-link <?php echo $current_page === 'account.php' ? 'active' : ''; ?>">Account</a></li>
                <?php else: ?>
                    <li><a href="<?php echo SITE_URL; ?>login.php" class="nav-link <?php echo $current_page === 'login.php' ? 'active' : ''; ?>">Login</a></li>
                <?php endif; ?>
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                    <li><a href="<?php echo SITE_URL; ?>admin.php" class="nav-link <?php echo $current_page === 'admin.php' ? 'active' : ''; ?>">Admin Panel</a></li>
                <?php endif; ?>
            </ul>

            <div class="navbar-actions">
                <a href="<?php echo SITE_URL; ?>cart.php" class="cart-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span class="cart-count" id="cartCount"><?php echo $cart_count; ?></span>
                </a>
                <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?php echo SITE_URL; ?>logout.php" class="logout-icon" title="Logout">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <script src="<?php echo JS_PATH; ?>main.js"></script>