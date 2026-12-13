<?php

$page_title = 'Shopping Cart';

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . SITE_URL . 'login.php');
    exit;
}

require_once __DIR__ . '/includes/header.php';

$user_id = $_SESSION['user_id'];
$cart_items = getCartItems($user_id);
$totals = calculateCartTotal($user_id);
?>

<section class="page-header">
        <div class="container">
            <h1>Shopping Cart</h1>
            <p>Review and manage your items before checkout</p>
        </div>
    </section>
    <section class="cart-section">
        <div class="container">
            <div class="cart-layout">

                <div class="cart-main">
                    <?php if (empty($cart_items)): ?>
                    <div id="emptyCart" class="empty-cart">
                        <div class="empty-illustration">🛒</div>
                        <h2>Your cart is empty</h2>
                        <p>Looks like you haven't added any items yet. Let's fix that!</p>
                        <a href="<?php echo SITE_URL; ?>products.php" class="btn btn-primary btn-large">Start Shopping</a>
                    </div>
                    <?php else: ?>
                    <div id="cartContent" class="cart-content">
                        <div class="cart-header">
                            <h2>Order Items</h2>
                            <span class="item-count" id="itemCount"><?php echo count($cart_items); ?> item<?php echo count($cart_items) !== 1 ? 's' : ''; ?></span>
                        </div>
                        
                        <div class="cart-items-wrapper">
                            <table class="cart-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="cartItems">
                                    <?php foreach ($cart_items as $item): ?>
                                    <tr>
                                        <td class="product-name" data-label="Product"><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td data-label="Price"><?php echo formatPrice($item['price']); ?></td>
                                        <td data-label="Quantity">
                                            <div class="quantity-control">
                                                <button onclick="decreaseQty(<?php echo $item['id']; ?>)">−</button>
                                                <input type="number" min="1" max="<?php echo $item['stock']; ?>" 
                                                       value="<?php echo $item['quantity']; ?>" 
                                                       onchange="updateQuantity(<?php echo $item['id']; ?>, this.value)">
                                                <button onclick="increaseQty(<?php echo $item['id']; ?>)">+</button>
                                            </div>
                                        </td>
                                        <td class="item-total" data-label="Total"><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                                        <td data-label="Action">
                                            <button class="btn btn-small btn-danger" onclick="removeFromCart(<?php echo $item['id']; ?>)">Remove</button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <aside class="cart-sidebar">
                    <div class="cart-summary">
                        <h2>Order Summary</h2>

                        <div class="summary-section">
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span id="subtotal"><?php echo formatPrice($totals['subtotal']); ?></span>
                            </div>

                            <div class="summary-row">
                                <span>Shipping</span>
                                <span id="shipping"><?php echo formatPrice($totals['shipping']); ?></span>
                            </div>

                            <div class="summary-row">
                                <span>Tax</span>
                                <span id="tax"><?php echo formatPrice($totals['tax']); ?></span>
                            </div>
                        </div>

                        <div class="summary-divider"></div>

                        <div class="summary-total">
                            <span>Total</span>
                            <span id="total"><?php echo formatPrice($totals['total']); ?></span>
                        </div>

                        <button class="btn btn-primary btn-large btn-block" onclick="proceedToCheckout()">
                            Proceed to Checkout
                        </button>
                        
                        <a href="<?php echo SITE_URL; ?>products.php" class="btn btn-secondary btn-large btn-block">
                            Continue Shopping
                        </a>

                        <div class="promo-section">
                            <label>Promo Code</label>
                            <div class="promo-input-group">
                                <input type="text" placeholder="Enter code" id="promoCode">
                                <button type="button" class="btn btn-small" onclick="applyPromo()">Apply</button>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>