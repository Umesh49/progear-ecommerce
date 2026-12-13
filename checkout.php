<?php

$page_title = 'Checkout';

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . SITE_URL . 'login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$cart_items = getCartItems($user_id);
$totals = calculateCartTotal($user_id);

// Redirect to cart if empty
if (empty($cart_items)) {
    header('Location: ' . SITE_URL . 'cart.php');
    exit;
}

$error_message = '';
$success_message = '';

// Handle order placement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name = sanitize($_POST['last_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $state = sanitize($_POST['state'] ?? '');
    $zip = sanitize($_POST['zip'] ?? '');
    
    // Validate required fields
    $required_fields = ['first_name', 'last_name', 'email', 'address', 'city', 'state', 'zip'];
    $all_filled = true;
    
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $all_filled = false;
            break;
        }
    }
    
    // Validate inputs
    if (!$all_filled) {
        $error_message = 'Please fill in all required fields';
    } elseif (!validateName($first_name) || !validateName($last_name)) {
        $error_message = 'Please enter a valid name';
    } elseif (!validateEmail($email)) {
        $error_message = 'Invalid email address';
    } elseif (!validateAddress($address)) {
        $error_message = 'Please enter a valid address';
    } elseif (!validateZipCode($zip)) {
        $error_message = 'Please enter a valid ZIP code';
    }
    
    if (empty($error_message)) {
        // Create order with shipping info
        $shipping_info = [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'address' => $address,
            'city' => $city,
            'state' => $state,
            'zip' => $zip
        ];
        
        $order_id = createOrder($user_id, $shipping_info);
        
        if ($order_id) {
            $success_message = 'Order placed successfully! Order ID: ' . $order_id;
            header('Refresh: 3; URL=' . SITE_URL . 'products.php');
        } else {
            $error_message = 'Failed to place order. Please try again.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';

$notifications = [];

if (!empty($error_message)) {
    $notifications[] = [
        'message' => $error_message,
        'type' => 'error'
    ];
}

if (!empty($success_message)) {
    $notifications[] = [
        'message' => $success_message,
        'type' => 'success'
    ];
}
?>

<?php if (!empty($notifications)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php foreach ($notifications as $notification): ?>
                showNotification('<?php echo addslashes(htmlspecialchars($notification['message'])); ?>', '<?php echo $notification['type']; ?>');
            <?php endforeach; ?>
        });
    </script>
<?php endif; ?>

    <section class="page-header">
        <div class="container">
            <h1>Checkout</h1>
            <p>Complete your purchase</p>
        </div>
    </section>

    <section class="checkout-section">
        <div class="container">
            <div class="checkout-layout">
                <div class="checkout-form">
                    <form id="checkoutForm" method="POST">
                        <input type="hidden" name="place_order" value="1">
                        
                        <div class="checkout-step">
                            <h2>Shipping Information</h2>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="first_name">First Name *</label>
                                    <input type="text" id="first_name" name="first_name" 
                                           required minlength="2" maxlength="100">
                                </div>
                                <div class="form-group">
                                    <label for="last_name">Last Name *</label>
                                    <input type="text" id="last_name" name="last_name" 
                                           required minlength="2" maxlength="100">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" required>
                            </div>

                            <div class="form-group">
                                <label for="address">Street Address *</label>
                                <input type="text" id="address" name="address" 
                                       placeholder="e.g., 123 Royal Mile" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="city">City *</label>
                                    <input type="text" id="city" name="city" 
                                           value="Edinburgh" required>
                                </div>
                                <div class="form-group">
                                    <label for="state">State/Region *</label>
                                    <input type="text" id="state" name="state" 
                                           value="Scotland" required>
                                </div>
                                <div class="form-group">
                                    <label for="zip">ZIP Code *</label>
                                    <input type="text" id="zip" name="zip" 
                                           placeholder="e.g., EH1 3AA" required>
                                </div>
                            </div>
                        </div>

                        <div class="checkout-step">
                            <h2>Shipping Method</h2>
                            <div class="shipping-options">
                                <label class="shipping-option">
                                    <input type="radio" name="shipping" value="standard" checked>
                                    <span class="option-label">
                                        <span class="option-title">Standard Shipping</span>
                                        <span class="option-price">€10.00 - 5-7 business days</span>
                                    </span>
                                </label>
                                <label class="shipping-option">
                                    <input type="radio" name="shipping" value="express">
                                    <span class="option-label">
                                        <span class="option-title">Express Shipping</span>
                                        <span class="option-price">€25.00 - 2-3 business days</span>
                                    </span>
                                </label>
                            </div>
                        </div>

                        <div class="checkout-step">
                            <h2>Payment Information</h2>
                            <div class="form-group">
                                <label for="cardName">Cardholder Name</label>
                                <input type="text" id="cardName" name="cardName" placeholder="John Smith">
                            </div>

                            <div class="form-group">
                                <label for="cardNumber">Card Number</label>
                                <input type="text" id="cardNumber" name="cardNumber" 
                                       placeholder="1234 5678 9012 3456" maxlength="19">
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="expiry">Expiry Date</label>
                                    <input type="text" id="expiry" name="expiry" 
                                           placeholder="MM/YY" maxlength="5">
                                </div>
                                <div class="form-group">
                                    <label for="cvv">CVV</label>
                                    <input type="text" id="cvv" name="cvv" 
                                           placeholder="123" maxlength="3">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-large">Place Order</button>
                    </form>
                </div>
                
                <aside class="order-summary">
                    <h2>Order Summary</h2>
                    
                    <div id="summaryItems">
                        <?php foreach ($cart_items as $item): ?>
                        <div class="summary-item-detail">
                            <span><?php echo htmlspecialchars($item['name']); ?> x<?php echo $item['quantity']; ?></span>
                            <span><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="summary-divider"></div>

                    <div class="summary-item">
                        <span>Subtotal</span>
                        <span><?php echo formatPrice($totals['subtotal']); ?></span>
                    </div>

                    <div class="summary-item">
                        <span>Shipping</span>
                        <span><?php echo formatPrice($totals['shipping']); ?></span>
                    </div>

                    <div class="summary-item">
                        <span>Tax</span>
                        <span><?php echo formatPrice($totals['tax']); ?></span>
                    </div>

                    <div class="summary-divider"></div>

                    <div class="summary-total">
                        <span>Total</span>
                        <span><?php echo formatPrice($totals['total']); ?></span>
                    </div>

                    <div class="security-badge">
                        <p>Secure checkout powered by industry-leading encryption</p>
                    </div>
                </aside>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>