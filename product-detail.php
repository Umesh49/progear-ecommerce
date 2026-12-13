<?php

session_start();

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Validate product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: ' . SITE_URL . 'products.php');
    exit;
}

$product_id = intval($_GET['id']);
$product = getProductById($product_id);

// Redirect if product not found
if (!$product) {
    header('Location: ' . SITE_URL . 'products.php');
    exit;
}

$page_title = htmlspecialchars($product['name']);

// Get related products from same category
$related_products = getProductsByCategory($product['category']);
$related_products = array_filter($related_products, function($p) use ($product_id) {
    return $p['id'] !== $product_id;
});
$related_products = array_slice($related_products, 0, 4);

// Calculate grid fillers needed for related products 
$related_count = count($related_products);
$related_fillers_needed = 0;
if ($related_count > 0 && $related_count < 4) {
    $related_fillers_needed = 4 - $related_count;
}

require_once __DIR__ . '/includes/header.php';
?>

    <section class="page-header">
        <div class="container">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <p><?php echo htmlspecialchars($product['category']); ?> - Premium athletic equipment for serious athletes</p>
        </div>
    </section>

    <section class="product-detail">
        <div class="container">
            <div class="detail-layout">

                <div class="detail-images">
                    <div class="main-image">
                        <img src="<?php echo SITE_URL; ?>public/<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             id="mainImage">
                    </div>

                    <div class="thumbnail-images">
                        <img src="<?php echo SITE_URL; ?>public/<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="Thumbnail" class="thumbnail" onclick="changeImage(this)">
                        <img src="<?php echo SITE_URL; ?>public/<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="Thumbnail" class="thumbnail" onclick="changeImage(this)">
                        <img src="<?php echo SITE_URL; ?>public/<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="Thumbnail" class="thumbnail" onclick="changeImage(this)">
                        <img src="<?php echo SITE_URL; ?>public/<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="Thumbnail" class="thumbnail" onclick="changeImage(this)">
                    </div>
                </div>

                <div class="detail-info">

                    <div class="detail-header">
                        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                        <p class="product-category"><?php echo htmlspecialchars($product['category']); ?></p>
                    </div>

                    <div class="detail-rating">
                        <span class="stars">★★★★★</span>
                        <span class="rating-count">(<?php echo $product['rating_count']; ?> reviews)</span>
                        <a href="#reviews" class="view-reviews">View all reviews</a>
                    </div>

                    <div class="detail-price">
                        <span class="current-price"><?php echo formatPrice($product['price']); ?></span>
                        <?php if ($product['original_price']): ?>
                            <span class="original-price"><?php echo formatPrice($product['original_price']); ?></span>
                            <span class="discount">-<?php echo round(((($product['original_price'] - $product['price']) / $product['original_price']) * 100)); ?>%</span>
                        <?php endif; ?>
                    </div>

                    <p class="detail-description">
                        <?php echo htmlspecialchars($product['description']); ?>
                    </p>

                    <div class="detail-specs">
                        <h3>Key Features</h3>
                        <ul>
                            <li>Advanced cushioning technology for maximum comfort</li>
                            <li>Breathable mesh upper for ventilation</li>
                            <li>Lightweight design for enhanced performance</li>
                            <li>Durable rubber outsole for traction</li>
                            <li>Available in multiple colors and sizes</li>
                        </ul>
                    </div>

                    <div class="details-container">
                        <div class="detail-form" data-product-id="<?php echo $product_id; ?>">
                            <div class="form-group">
                                <label for="size">Size</label>
                                <select id="size" required>
                                    <option value="">Select Size</option>
                                    <option value="6">Size 6</option>
                                    <option value="7">Size 7</option>
                                    <option value="8">Size 8</option>
                                    <option value="9">Size 9</option>
                                    <option value="10">Size 10</option>
                                    <option value="11">Size 11</option>
                                    <option value="12">Size 12</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="color">Color</label>
                                <select id="color" required>
                                    <option value="">Select Color</option>
                                    <option value="black">Black</option>
                                    <option value="white">White</option>
                                    <option value="blue">Blue</option>
                                    <option value="red">Red</option>
                                    <option value="gray">Gray</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="quantity">Quantity</label>
                                <input type="number" id="quantity" min="1" max="<?php echo $product['stock']; ?>" value="1" required>
                            </div>
                        </div>

                        <div class="detail-actions">
                            <button class="btn btn-primary btn-large" onclick="addProductToCart()">Add to Cart</button>
                            <button type="button" class="btn btn-secondary btn-large">Add to Wishlist</button>
                        </div>
                    </div>

                    <div class="detail-meta">
                        <p><strong>SKU:</strong> PRO-RUN-<?php echo str_pad($product['id'], 3, '0', STR_PAD_LEFT); ?></p>
                        <p><strong>Availability:</strong> 
                            <span class="in-stock <?php echo $product['stock'] > 0 ? 'available' : 'unavailable'; ?>">
                                <?php echo $product['stock'] > 0 ? 'In Stock (' . $product['stock'] . ' available)' : 'Out of Stock'; ?>
                            </span>
                        </p>
                        <p><strong>Shipping:</strong> Free shipping on orders over €100</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="related-products">
        <div class="container">
            <h2 class="section-title">Related Products</h2>
            <div class="products-grid">
                <?php if (!empty($related_products)): ?>
                    <?php foreach ($related_products as $related): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?php echo SITE_URL; ?>public/<?php echo htmlspecialchars($related['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($related['name']); ?>">
                        </div>

                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($related['name']); ?></h3>
                            <p class="product-category"><?php echo htmlspecialchars($related['category']); ?></p>
                            
                            <div class="product-rating">
                                <span class="stars">★★★★★</span>
                                <span class="rating-count">(<?php echo $related['rating_count']; ?>)</span>
                            </div>

                            <div class="product-footer">
                                <span class="price"><?php echo formatPrice($related['price']); ?></span>
                                <a href="<?php echo SITE_URL; ?>product-detail.php?id=<?php echo $related['id']; ?>" 
                                   class="btn btn-small">View</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php for ($i = 0; $i < $related_fillers_needed; $i++): ?>
                    <div class="product-card-filler"></div>
                    <?php endfor; ?>
                <?php else: ?>
                    <div class="products-grid-empty">
                        <p>No related products found.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>