<?php

$page_title = 'Home';
$additional_css = 'index.css';

require_once __DIR__ . '/includes/header.php';

$featured_products = getAllProducts(4);
$categories = [
    ['name' => 'Running', 'image' => 'elite-running-shoes.jpeg'],
    ['name' => 'Basketball', 'image' => 'pro-basketball-shoes.webp'],
    ['name' => 'Fitness', 'image' => 'premium-yoga-mats.jpeg'],
    ['name' => 'Outdoor', 'image' => 'hiking-bagpacks.webp']
];
?>
    <section class="hero">
        <div class="hero-background">
            <div class="hero-shape hero-shape-1"></div>
            <div class="hero-shape hero-shape-2"></div>
        </div>
        <div class="container">
            <div class="hero-grid">
                <div class="hero-content">
                    <h1 class="hero-title">Elevate Your Performance</h1>
                    <p class="hero-subtitle">Discover premium sports equipment engineered for champions. Trusted by athletes worldwide.</p>
                    <div class="hero-features">
                        <span class="feature-tag">O World-Class Quality</span>
                        <span class="feature-tag">O Fast Shipping</span>
                        <span class="feature-tag">O Expert Support</span>
                    </div>
                    <div class="hero-buttons">
                        <a href="<?php echo SITE_URL; ?>products.php" class="btn btn-primary btn-large">Explore Collection</a>
                        <a href="<?php echo SITE_URL; ?>about.php" class="btn btn-secondary btn-large">Learn More</a>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="<?php echo IMAGES_PATH; ?>professional-athlete-with-sports-equipment.jpg" alt="Professional athlete with sports equipment">
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-icon">👥</div>
                    <div class="stat-number">50K+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">📦</div>
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Products Available</div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">🏆</div>
                    <div class="stat-number">15+</div>
                    <div class="stat-label">Years of Excellence</div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">🕐</div>
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Customer Support</div>
                </div>
            </div>
        </div>
    </section>

    <section class="categories">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Shop by Category</h2>
            </div>
            <div class="categories-grid">
                <?php foreach ($categories as $category): ?>
                <div class="category-card">
                    <div class="category-image">
                        <img src="<?php echo IMAGES_PATH . htmlspecialchars($category['image']); ?>" alt="<?php echo htmlspecialchars($category['name']); ?>">
                        <span class="category-badge"><?php echo htmlspecialchars($category['name']); ?></span>
                    </div>
                    <div class="category-content">
                        <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                        <p>Premium <?php echo strtolower($category['name']); ?> equipment</p>
                        <a href="<?php echo SITE_URL; ?>products.php?category=<?php echo strtolower($category['name']); ?>" class="btn btn-secondary btn-small">Explore</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="featured-products">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Featured Products</h2>
                <a href="<?php echo SITE_URL; ?>products.php" class="view-all-link">View All →</a>
            </div>
            <div class="products-grid">
                <?php foreach ($featured_products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo IMAGES_PATH . htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <span class="product-badge">Best Seller</span>
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-category"><?php echo htmlspecialchars($product['category']); ?></p>
                        <div class="product-rating">
                            <span class="stars">★★★★★</span>
                            <span class="rating-count">(<?php echo $product['rating_count']; ?>)</span>
                        </div>
                        <div class="product-footer">
                            <span class="price"><?php echo formatPrice($product['price']); ?></span>
                            <a href="<?php echo SITE_URL; ?>product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-small">View</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="why-choose-us">
        <div class="container">
            <h2 class="section-title">Why Choose ProGear</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">🚀</div>
                    <h3>Fast Shipping</h3>
                    <p>Free shipping on orders over €100. Delivered in 2-3 business days</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">🛡️</div>
                    <h3>Quality Guarantee</h3>
                    <p>100% authentic products with full warranty and money-back guarantee</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">💬</div>
                    <h3>Expert Support</h3>
                    <p>24/7 customer service with knowledgeable sports professionals</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">🔒</div>
                    <h3>Secure Payment</h3>
                    <p>100% secure transactions with multiple payment options available</p>
                </div>
            </div>
        </div>
    </section>

    <section class="newsletter">
        <div class="container">
            <div class="newsletter-content">
                <h2>Join Our Community</h2>
                <p>Get exclusive deals, new product launches, and athletic tips delivered to your inbox</p>
                <form class="newsletter-form" id="newsletterForm" method="POST" action="<?php echo SITE_URL; ?>subscribe.php">
                    <input type="email" placeholder="Enter your email" name="email" required>
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>