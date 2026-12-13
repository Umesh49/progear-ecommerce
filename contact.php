<?php

$page_title = 'Contact Us';

require_once __DIR__ . '/includes/header.php';

$success_message = '';
$error_message = '';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    // Validate form inputs
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_message = 'All fields are required';
    } elseif (!validateName($name)) {
        $error_message = 'Invalid name format';
    } elseif (!validateEmail($email)) {
        $error_message = 'Invalid email format';
    } elseif (strlen($subject) < 5 || strlen($subject) > 100) {
        $error_message = 'Subject must be between 5 and 100 characters';
    } elseif (strlen($message) < 10 || strlen($message) > 1000) {
        $error_message = 'Message must be between 10 and 1000 characters';
    } else {
        // Insert contact message into database
        $sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("ssss", $name, $email, $subject, $message);
            
            if ($stmt->execute()) {
                $success_message = 'Thank you for your message! We will get back to you soon.';
            } else {
                $error_message = 'Failed to send message. Please try again.';
            }
            $stmt->close();
        } else {
            $error_message = 'Database error. Please try again.';
        }
    }
}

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

    <section class="contact-hero">
        <div class="container">
            <h1>Contact Us</h1>
            <p>Get in touch with ProGear - we're here to help</p>
        </div>
    </section>

    <section class="quick-contact-section">
        <div class="container">
            <div class="quick-contact-grid">
                <div class="contact-card">
                    <span class="contact-icon">📞</span>
                    <h3>Call Us</h3>
                    <p><a href="tel:+441312213456">+44 (0)131 221 3456</a></p>
                    <p class="contact-info-small">Mon-Fri 9AM-6PM GMT</p>
                </div>

                <div class="contact-card">
                    <span class="contact-icon">✉️</span>
                    <h3>Email Us</h3>
                    <p><a href="mailto:info@progear.com">info@progear.com</a></p>
                    <p class="contact-info-small">Response within 24 hours</p>
                </div>

                <div class="contact-card">
                    <span class="contact-icon">📍</span>
                    <h3>Visit Us</h3>
                    <p>42 Royal Mile, Edinburgh</p>
                    <p class="contact-info-small">EH1 3AA, Scotland</p>
                </div>
            </div>
        </div>
    </section>

    <section class="main-contact-section">
        <div class="container">
            <div class="contact-grid">
                
                <div class="contact-form-box">
                    <div class="form-header">
                        <h2>Send us a Message</h2>
                        <p class="form-description">Fill out the form below and we'll get back to you as soon as possible.</p>
                    </div>

                    <div class="form-content">
                        <form class="contact-form" id="contactForm" method="POST">
                            <input type="hidden" name="submit_contact" value="1">
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="name">Full Name</label>
                                    <input type="text" id="name" name="name" 
                                           placeholder="John Smith" required 
                                           minlength="2" maxlength="100">
                                </div>
                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" id="email" name="email" 
                                           placeholder="john@example.co.uk" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="subject">Subject</label>
                                <select id="subject" name="subject" required>
                                    <option value="">Select a subject</option>
                                    <option value="Product Inquiry">Product Inquiry</option>
                                    <option value="Order Issue">Order Issue</option>
                                    <option value="Shipping Question">Shipping Question</option>
                                    <option value="Return/Exchange">Return/Exchange</option>
                                    <option value="Feedback">Feedback</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="message">Message</label>
                                <textarea id="message" name="message" 
                                          placeholder="Tell us how we can help..." required 
                                          minlength="10" maxlength="1000"></textarea>
                            </div>

                            <button type="submit" class="submit-btn btn btn-primary btn-large">Send Message</button>
                        </form>
                    </div>
                </div>

                <aside class="sidebar">
                    
                    <div class="info-box">
                        <h3>Business Hours</h3>
                        <div class="hours-list">
                            <div class="hour-item">
                                <span class="hour-day">Monday - Friday</span>
                                <span class="hour-time">9:00 AM - 6:00 PM</span>
                            </div>
                            <div class="hour-item">
                                <span class="hour-day">Saturday</span>
                                <span class="hour-time">10:00 AM - 4:00 PM</span>
                            </div>
                            <div class="hour-item">
                                <span class="hour-day">Sunday</span>
                                <span class="hour-time">Closed</span>
                            </div>
                        </div>
                    </div>

                    <div class="info-box">
                        <h3>Follow Us</h3>
                        <div class="social-links-box">
                            <a href="https://facebook.com" target="_blank" class="social-link">Facebook</a>
                            <a href="https://instagram.com" target="_blank" class="social-link">Instagram</a>
                            <a href="https://twitter.com" target="_blank" class="social-link">Twitter</a>
                            <a href="https://linkedin.com" target="_blank" class="social-link">LinkedIn</a>
                        </div>
                    </div>

                </aside>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>