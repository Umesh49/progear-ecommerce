<?php

$page_title = 'Login';

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: ' . SITE_URL . 'index.php');
    exit;
}

$error_message = '';
$success_message = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    // Validate form inputs
    if (empty($email) || empty($password)) {
        $error_message = 'Email and password are required';
    } elseif (!validateEmail($email)) {
        $error_message = 'Invalid email format';
    } else {
        // Get user from database
        $sql = "SELECT id, password, first_name, is_admin FROM users WHERE email = ? AND status = 'active'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $is_valid = false;
            $needs_rehash = false;
             
            // Check if password uses bcrypt
            if (substr($user['password'], 0, 2) === '$2') {
                $is_valid = verifyPassword($password, $user['password']);
            } else {
                if ($password === $user['password']) {
                    $is_valid = true;
                    $needs_rehash = true;
                }
            }
            
            if ($is_valid) {
                // Rehash plain text passwords to bcrypt
                if ($needs_rehash) {
                    $hashed_password = hashPassword($password);
                    $update_sql = "UPDATE users SET password = ? WHERE id = ?";
                    $update_stmt = $conn->prepare($update_sql);
                    $update_stmt->bind_param("si", $hashed_password, $user['id']);
                    $update_stmt->execute();
                    $update_stmt->close();
                }
                
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $user['first_name'];
                $_SESSION['is_admin'] = $user['is_admin'];
                
                $success_message = 'Login successful! Redirecting...';
                header('Refresh: 2; URL=' . SITE_URL . 'index.php');
            } else {
                $error_message = 'Invalid email or password';
            }
        } else {
            $error_message = 'Invalid email or password';
        }
        $stmt->close();
    }
}

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['reg_email']);
    $password = $_POST['reg_password'];
    $confirm_password = $_POST['reg_confirm_password'];
    
    // Validate registration inputs
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_message = 'All fields are required';
    } elseif (!validateName($first_name) || !validateName($last_name)) {
        $error_message = 'Names must be between 2 and 100 characters';
    } elseif (!validateEmail($email)) {
        $error_message = 'Invalid email format';
    } elseif (!validatePassword($password)) {
        $error_message = 'Password must be at least 8 characters';
    } elseif ($password !== $confirm_password) {
        $error_message = 'Passwords do not match';
    } else {
        // Check if email already exists
        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        if ($result->num_rows > 0) {
            $error_message = 'Email already registered';
        } else {
            // Hash password and insert new user
            $hashed_password = hashPassword($password);
            $sql = "INSERT INTO users (first_name, last_name, email, password, status) VALUES (?, ?, ?, ?, 'active')";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $first_name, $last_name, $email, $hashed_password);
            
            if ($stmt->execute()) {
                // Set session for new user
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $first_name;
                $_SESSION['is_admin'] = false;
                
                $success_message = 'Registration successful! Redirecting...';
                header('Refresh: 2; URL=' . SITE_URL . 'index.php');
            } else {
                $error_message = 'Registration failed. Please try again.';
            }
            $stmt->close();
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

    <div class="page-header">
        <div class="container">
            <h1 id="pageTitle">Login to ProGear</h1>
            <p id="pageSubtitle">Access your account and explore premium sports gear</p>
        </div>
    </div>

    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <div class="auth-card">
                    <div class="auth-header">
                        <h2 id="authTitle">Welcome Back</h2>
                        <p id="authSubtitle">Login to your ProGear account</p>
                    </div>

                    <form class="auth-form" id="loginForm" method="POST">
                        <input type="hidden" name="login" value="1">
                        
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="your@email.com" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        </div>

                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox" id="remember" name="remember">
                                <span>Remember me</span>
                            </label>
                            <a href="#" class="forgot-link">Forgot password?</a>
                        </div>

                        <button type="submit" class="btn btn-primary btn-large">Login</button>
                    </form>

                    <form class="auth-form hidden" id="registerForm" method="POST">
                        <input type="hidden" name="register" value="1">
                        
                        <div class="form-group">
                            <label for="first_name">First Name *</label>
                            <input type="text" id="first_name" name="first_name" placeholder="John" required minlength="2" maxlength="100">
                        </div>

                        <div class="form-group">
                            <label for="last_name">Last Name *</label>
                            <input type="text" id="last_name" name="last_name" placeholder="Smith" required minlength="2" maxlength="100">
                        </div>

                        <div class="form-group">
                            <label for="reg_email">Email Address *</label>
                            <input type="email" id="reg_email" name="reg_email" placeholder="your@email.com" required>
                        </div>

                        <div class="form-group">
                            <label for="reg_password">Password *</label>
                            <input type="password" id="reg_password" name="reg_password" placeholder="Create a password (min 8 characters)" required minlength="8">
                        </div>

                        <div class="form-group">
                            <label for="reg_confirm_password">Confirm Password *</label>
                            <input type="password" id="reg_confirm_password" name="reg_confirm_password" placeholder="Confirm your password" required minlength="8">
                        </div>

                        <label class="checkbox-label">
                            <input type="checkbox" name="terms" required>
                            <span>I agree to the Terms & Conditions</span>
                        </label>

                        <button type="submit" class="btn btn-primary btn-large">Create Account</button>
                    </form>

                    <div class="auth-toggle">
                        <p id="toggleText">Don't have an account? <a href="#" id="toggleLink">Register here</a></p>
                    </div>
                </div>

                <div class="auth-image">
                    <img src="<?php echo IMAGES_PATH; ?>authenication.jpg" alt="Authentication">
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>