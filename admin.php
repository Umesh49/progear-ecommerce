<?php

$page_title = 'Admin Dashboard';

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Verify admin access
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: ' . SITE_URL . 'login.php');
    exit;
}

$admin_id = $_SESSION['user_id'];
$error_message = '';
$success_message = '';

// Handle add product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = sanitize($_POST['product_name'] ?? '');
    $category = sanitize($_POST['product_category'] ?? '');
    $price = floatval($_POST['product_price'] ?? 0);
    $stock = intval($_POST['product_stock'] ?? 0);
    $description = sanitize($_POST['product_description'] ?? '');
    
    // Validate inputs
    if (empty($name) || empty($category) || $price <= 0) {
        $error_message = 'Please fill in all required fields with valid data';
    } else {
        // Insert new product
        $sql = "INSERT INTO products (name, description, category, price, stock, status) VALUES (?, ?, ?, ?, ?, 'active')";
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("sssdi", $name, $description, $category, $price, $stock);
            if ($stmt->execute()) {
                $success_message = 'Product added successfully!';
            } else {
                $error_message = 'Failed to add product';
            }
            $stmt->close();
        }
    }
}

// Handle edit product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_product'])) {
    $product_id = intval($_POST['product_id']);
    $name = sanitize($_POST['product_name'] ?? '');
    $category = sanitize($_POST['product_category'] ?? '');
    $price = floatval($_POST['product_price'] ?? 0);
    $stock = intval($_POST['product_stock'] ?? 0);
    $description = sanitize($_POST['product_description'] ?? '');
    
    // Validate inputs
    if (empty($name) || empty($category) || $price <= 0) {
        $error_message = 'Please fill in all required fields with valid data';
    } else {
        // Update product
        $sql = "UPDATE products SET name=?, description=?, category=?, price=?, stock=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("sssdii", $name, $description, $category, $price, $stock, $product_id);
            if ($stmt->execute()) {
                $success_message = 'Product updated successfully!';
            } else {
                $error_message = 'Failed to update product';
            }
            $stmt->close();
        }
    }
}

// Handle delete product
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['delete_product'])) {
    $product_id = intval($_GET['delete_product']);
    // Soft delete - mark as inactive
    $sql = "UPDATE products SET status = 'inactive' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("i", $product_id);
        if ($stmt->execute()) {
            $success_message = 'Product deleted successfully!';
        } else {
            $error_message = 'Failed to delete product';
        }
        $stmt->close();
    }
}

// Get all products
$all_products = getAllProducts();
$categories = getCategories();

// Get recent orders
$sql = "SELECT o.id, o.total, o.status, o.order_date, u.email FROM orders o 
        JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC LIMIT 10";
$orders_result = $conn->query($sql);
$orders = $orders_result ? $orders_result->fetch_all(MYSQLI_ASSOC) : [];

// Get top customers
$sql = "SELECT u.id, u.email, u.first_name, COUNT(o.id) as orders, SUM(o.total) as total_spent, u.created_at
        FROM users u LEFT JOIN orders o ON u.id = o.user_id WHERE u.is_admin = FALSE 
        GROUP BY u.id ORDER BY total_spent DESC LIMIT 10";
$customers_result = $conn->query($sql);
$customers = $customers_result ? $customers_result->fetch_all(MYSQLI_ASSOC) : [];

// Get sales statistics
$sql = "SELECT COALESCE(SUM(total), 0) as total_sales FROM orders WHERE status != 'cancelled'";
$sales_result = $conn->query($sql);
$sales = $sales_result ? $sales_result->fetch_assoc() : ['total_sales' => 0];
$sales['total_sales'] = floatval($sales['total_sales'] ?? 0);

// Get total orders count
$sql = "SELECT COUNT(*) as total_orders FROM orders";
$orders_count_result = $conn->query($sql);
$orders_count = $orders_count_result ? $orders_count_result->fetch_assoc() : ['total_orders' => 0];

// Get total customers count
$sql = "SELECT COUNT(*) as total_customers FROM users WHERE is_admin = FALSE";
$customers_count_result = $conn->query($sql);
$customers_count = $customers_count_result ? $customers_count_result->fetch_assoc() : ['total_customers' => 0];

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

<div class="admin-layout">
    <aside class="admin-sidebar">
        <ul class="admin-menu">
            <li><a href="#dashboard" class="admin-link active" onclick="switchSection('dashboard', event)">Dashboard</a></li>
            <li><a href="#products" class="admin-link" onclick="switchSection('products', event)">Products</a></li>
            <li><a href="#orders" class="admin-link" onclick="switchSection('orders', event)">Orders</a></li>
            <li><a href="#customers" class="admin-link" onclick="switchSection('customers', event)">Customers</a></li>
            <li><a href="#analytics" class="admin-link" onclick="switchSection('analytics', event)">Analytics</a></li>
        </ul>
    </aside>

    <main class="admin-content">

        <section id="dashboard" class="admin-section active">
            <h1>Dashboard</h1>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>💰 Total Sales</h3>
                    <p class="stat-value"><?php echo formatPrice($sales['total_sales'] ?? 0); ?></p>
                    <p class="stat-change">All time sales</p>
                </div>

                <div class="stat-card">
                    <h3>📦 Total Orders</h3>
                    <p class="stat-value"><?php echo $orders_count['total_orders']; ?></p>
                    <p class="stat-change">Orders placed</p>
                </div>

                <div class="stat-card">
                    <h3>👥 Total Customers</h3>
                    <p class="stat-value"><?php echo $customers_count['total_customers']; ?></p>
                    <p class="stat-change">Registered users</p>
                </div>

                <div class="stat-card">
                    <h3>📊 Products</h3>
                    <p class="stat-value"><?php echo count($all_products); ?></p>
                    <p class="stat-change">In catalog</p>
                </div>
            </div>
        </section>

        <section id="products" class="admin-section">
            <div class="section-header">
                <h1>Product Management</h1>
                <button class="btn btn-primary" onclick="toggleProductForm()">Add New Product</button>
            </div>

            <form id="addProductForm" class="admin-form hidden" method="POST" action="admin.php">
                <input type="hidden" name="add_product" value="1">
                <h2>Add New Product</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label>Product Name *</label>
                        <input type="text" name="product_name" required minlength="2">
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="product_category" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat['category']); ?>">
                                <?php echo htmlspecialchars($cat['category']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Price (€) *</label>
                        <input type="number" name="product_price" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Stock Quantity *</label>
                        <input type="number" name="product_stock" min="0" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="product_description" maxlength="1000"></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Add Product</button>
                    <button type="button" class="btn btn-secondary" onclick="toggleProductForm()">Cancel</button>
                </div>
            </form>
        
            <form id="editProductForm" class="admin-form hidden" method="POST" action="admin.php">
                <input type="hidden" name="edit_product" value="1">
                <input type="hidden" name="product_id" id="editProductId">
                <h2>Edit Product</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label>Product Name *</label>
                        <input type="text" id="editProductName" name="product_name" required minlength="2">
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select id="editProductCategory" name="product_category" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat['category']); ?>">
                                <?php echo htmlspecialchars($cat['category']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Price (€) *</label>
                        <input type="number" id="editProductPrice" name="product_price" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Stock Quantity *</label>
                        <input type="number" id="editProductStock" name="product_stock" min="0" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="editProductDescription" name="product_description" maxlength="1000"></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Product</button>
                    <button type="button" class="btn btn-secondary" onclick="toggleEditForm()">Cancel</button>
                </div>
            </form>

            <div class="table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_products as $product): ?>
                        <tr>
                            <td data-label="Product Name"><?php echo htmlspecialchars($product['name']); ?></td>
                            <td data-label="Category"><?php echo htmlspecialchars($product['category']); ?></td>
                            <td data-label="Price"><?php echo formatPrice($product['price']); ?></td>
                            <td data-label="Stock"><?php echo $product['stock']; ?></td>
                            <td data-label="Actions">
                                <button class="btn btn-small" onclick='populateEditForm(<?php echo json_encode($product); ?>)'>Edit</button>
                                <a href="?delete_product=<?php echo $product['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="orders" class="admin-section">
            <h1>Recent Orders</h1>
            <div class="table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td data-label="Order ID">#<?php echo $order['id']; ?></td>
                            <td data-label="Customer"><?php echo htmlspecialchars($order['email']); ?></td>
                            <td data-label="Amount"><?php echo formatPrice($order['total']); ?></td>
                            <td data-label="Status"><span class="status-badge status-badge-<?php echo htmlspecialchars($order['status']); ?>"><?php echo ucfirst(htmlspecialchars($order['status'])); ?></span></td>
                            <td data-label="Date"><?php echo date('d M Y', strtotime($order['order_date'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="customers" class="admin-section">
            <h1>Customers</h1>
            <div class="table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Orders</th>
                            <th>Total Spent</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td data-label="Name"><?php echo htmlspecialchars($customer['first_name'] ?? 'N/A'); ?></td>
                            <td data-label="Email"><?php echo htmlspecialchars($customer['email']); ?></td>
                            <td data-label="Orders"><?php echo $customer['orders'] ?? 0; ?></td>
                            <td data-label="Total Spent"><?php echo formatPrice($customer['total_spent'] ?? 0); ?></td>
                            <td data-label="Joined"><?php echo date('d M Y', strtotime($customer['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="analytics" class="admin-section">
            <h1>Analytics</h1>
            <div class="analytics-grid">
                <div class="analytics-card">
                    <h3>📈 Sales Trend</h3>
                    <p>Total sales revenue is increasing steadily</p>
                    <p>Focus on popular categories: <?php echo htmlspecialchars(implode(', ', array_map(fn($c) => $c['category'], array_slice($categories, 0, 3)))); ?></p>
                </div>

                <div class="analytics-card">
                    <h3>🏆 Top Products</h3>
                    <ol>
                        <?php 
                        usort($all_products, fn($a,$b)=>$b['rating_count']-$a['rating_count']);
                        foreach (array_slice($all_products, 0, 3) as $p): ?>
                        <li><?php echo htmlspecialchars($p['name']); ?> - <?php echo $p['rating_count']; ?> ratings</li>
                        <?php endforeach; ?>
                    </ol>
                </div>

                <div class="analytics-card">
                    <h3>👥 Customer Insights</h3>
                    <p>Active customer base: <?php echo $customers_count['total_customers']; ?></p>
                    <p>Average orders per customer growing</p>
                </div>
            </div>
        </section>

    </main>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>