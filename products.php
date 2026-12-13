<?php

$page_title = 'Products';

require_once __DIR__ . '/includes/header.php';

$category_filter = isset($_GET['category']) ? sanitize($_GET['category']) : '';
$price_filter = isset($_GET['price']) ? sanitize($_GET['price']) : '';
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'featured';

$sql = "SELECT * FROM products WHERE status = 'active'";
$params = [];
$types = '';

// Apply category filter
if (!empty($category_filter)) {
    $sql .= " AND category = ?";
    $params[] = $category_filter;
    $types .= 's';
}

// Apply price filter
if (!empty($price_filter)) {
    switch ($price_filter) {
        case '0-50':
            $sql .= " AND price < 50";
            break;
        case '50-100':
            $sql .= " AND price BETWEEN 50 AND 100";
            break;
        case '100-200':
            $sql .= " AND price BETWEEN 100 AND 200";
            break;
        case '200+':
            $sql .= " AND price >= 200";
            break;
    }
}

// Apply sorting
switch ($sort) {
    case 'price_low':
        $sql .= " ORDER BY price ASC";
        break;
    case 'price_high':
        $sql .= " ORDER BY price DESC";
        break;
    case 'newest':
        $sql .= " ORDER BY created_at DESC";
        break;
    case 'bestseller':
        $sql .= " ORDER BY rating_count DESC";
        break;
    default:
        $sql .= " ORDER BY created_at DESC";
}

// Execute query with parameters
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$products = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$categories = getCategories();

// Calculate grid fillers needed for layout consistency
$product_count = count($products);
$fillers_needed = 0;
if ($product_count > 0 && $product_count < 3) {
    $fillers_needed = 3 - $product_count;
}
?>
    <section class="page-header">
        <div class="container">
            <h1>Our Products</h1>
            <p>Discover our complete range of premium sports equipment</p>
        </div>
    </section>

    <section class="products-section">
        <div class="container">
            <div class="products-layout">

                <aside class="filters-sidebar">
                    <h3>Filters</h3>

                    <div class="filter-group">
                        <h4>Category</h4>
                        <?php foreach ($categories as $cat): ?>
                        <label class="filter-checkbox">
                            <input type="radio" 
                                   value="<?php echo htmlspecialchars($cat['category']); ?>" 
                                   class="category-filter" 
                                   <?php echo $category_filter === $cat['category'] ? 'checked' : ''; ?>>
                            <span><?php echo htmlspecialchars($cat['category']); ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="filter-group">
                        <h4>Price Range</h4>
                        <label class="filter-checkbox">
                            <input type="radio" name="price" value="0-50" class="price-filter" 
                                   <?php echo $price_filter === '0-50' ? 'checked' : ''; ?>>
                            <span>Under €50</span>
                        </label>
                        <label class="filter-checkbox">
                            <input type="radio" name="price" value="50-100" class="price-filter" 
                                   <?php echo $price_filter === '50-100' ? 'checked' : ''; ?>>
                            <span>€50 - €100</span>
                        </label>
                        <label class="filter-checkbox">
                            <input type="radio" name="price" value="100-200" class="price-filter" 
                                   <?php echo $price_filter === '100-200' ? 'checked' : ''; ?>>
                            <span>€100 - €200</span>
                        </label>
                        <label class="filter-checkbox">
                            <input type="radio" name="price" value="200+" class="price-filter" 
                                   <?php echo $price_filter === '200+' ? 'checked' : ''; ?>>
                            <span>€200+</span>
                        </label>
                    </div>

                    <button class="btn btn-secondary" onclick="resetFilters()">Reset Filters</button>
                </aside>

                <div class="products-main">

                    <div class="products-header">
                        <p class="product-count">Showing <?php echo count($products); ?> products</p>
                        <select class="sort-select" onchange="changeSort(this.value)">
                            <option value="featured" <?php echo $sort === 'featured' ? 'selected' : ''; ?>>Sort by: Featured</option>
                            <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest</option>
                            <option value="bestseller" <?php echo $sort === 'bestseller' ? 'selected' : ''; ?>>Best Sellers</option>
                        </select>
                    </div>

                    <div class="products-grid">
                        <?php if (!empty($products)): ?>
                            <?php foreach ($products as $product): ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="<?php echo IMAGES_PATH . htmlspecialchars($product['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <?php if ($product['original_price'] && $product['original_price'] > $product['price']): ?>
                                        <span class="product-badge sale">Sale</span>
                                    <?php else: ?>
                                        <span class="product-badge">New</span>
                                    <?php endif; ?>
                                </div>

                                <div class="product-info">
                                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                    <p class="product-category"><?php echo htmlspecialchars($product['category']); ?></p>
                                    
                                    <div class="product-rating">
                                        <span class="stars">★★★★★</span>
                                        <span class="rating-count">(<?php echo $product['rating_count']; ?>)</span>
                                    </div>

                                    <div class="product-footer">
                                        <span class="price">
                                            <?php if ($product['original_price']): ?>
                                                <span class="original-price"><?php echo formatPrice($product['original_price']); ?></span>
                                            <?php endif; ?>
                                            <?php echo formatPrice($product['price']); ?>
                                        </span>
                                        <a href="<?php echo SITE_URL; ?>product-detail.php?id=<?php echo $product['id']; ?>" 
                                           class="btn btn-small">View</a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            
                            <?php for ($i = 0; $i < $fillers_needed; $i++): ?>
                            <div class="product-card-filler"></div>
                            <?php endfor; ?>
                        <?php else: ?>
                            <div class="products-grid-empty">
                                <p>No products found matching your criteria.</p>
                                <a href="<?php echo SITE_URL; ?>products.php" class="btn btn-primary">View All Products</a>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>