<?php

$page_title = 'FAQ';

require_once __DIR__ . '/includes/header.php';
?>

    <section class="faq-hero">
        <div class="container">
            <h1>Frequently Asked Questions</h1>
            <p>Everything you need to know about ProGear</p>
        </div>
    </section>

    <section class="faq-container">
        <div class="container">
            
            <div class="faq-categories">
                
                <div class="faq-category">
                    <div class="faq-category-header">
                        <span class="faq-category-icon">🚚</span>
                        <h3>Shipping & Delivery</h3>
                    </div>
                    <div class="faq-items">
                        <div class="faq-item">
                            <div class="faq-item-question">How long does shipping take?</div>
                            <div class="faq-item-answer">Standard shipping takes 5-7 business days. Express (2-3 days) available.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-item-question">Do you offer free shipping?</div>
                            <div class="faq-item-answer">Free standard shipping on orders over €100. €10 fee otherwise.</div>
                        </div>
                    </div>
                </div>

                <div class="faq-category">
                    <div class="faq-category-header">
                        <span class="faq-category-icon">↩️</span>
                        <h3>Returns & Exchanges</h3>
                    </div>
                    <div class="faq-items">
                        <div class="faq-item">
                            <div class="faq-item-question">What is your return policy?</div>
                            <div class="faq-item-answer">30-day returns on items in original condition. Refunds in 5-7 days.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-item-question">Can I exchange products?</div>
                            <div class="faq-item-answer">Yes, contact us within 30 days for a free size or color swap.</div>
                        </div>
                    </div>
                </div>

                <div class="faq-category">
                    <div class="faq-category-header">
                        <span class="faq-category-icon">📦</span>
                        <h3>Products & Sizing</h3>
                    </div>
                    <div class="faq-items">
                        <div class="faq-item">
                            <div class="faq-item-question">How do I find the right size?</div>
                            <div class="faq-item-answer">Check product page size guides or contact us for help.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-item-question">Are your products authentic?</div>
                            <div class="faq-item-answer">100% authentic, sourced from manufacturers or authorized distributors.</div>
                        </div>
                    </div>
                </div>

                <div class="faq-category">
                    <div class="faq-category-header">
                        <span class="faq-category-icon">💳</span>
                        <h3>Account & Payment</h3>
                    </div>
                    <div class="faq-items">
                        <div class="faq-item">
                            <div class="faq-item-question">Do I need an account to buy?</div>
                            <div class="faq-item-answer">No, guest checkout available. Accounts offer order tracking and deals.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-item-question">What payment methods do you accept?</div>
                            <div class="faq-item-answer">Credit cards, PayPal, Apple Pay with secure encryption.</div>
                        </div>
                    </div>
                </div>

                <div class="faq-category">
                    <div class="faq-category-header">
                        <span class="faq-category-icon">🎧</span>
                        <h3>Customer Service</h3>
                    </div>
                    <div class="faq-items">
                        <div class="faq-item">
                            <div class="faq-item-question">How do I contact support?</div>
                            <div class="faq-item-answer">Email: info@progear.com | Phone: +44 (0)131 221 3456</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-item-question">What are your business hours?</div>
                            <div class="faq-item-answer">Mon-Fri 9AM-6PM GMT | Sat 10AM-4PM GMT | Sun Closed</div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="faq-cta">
                <h2>Still have questions?</h2>
                <p>Can't find the answer you're looking for? Our expert team is here to help.</p>
                <a href="<?php echo SITE_URL; ?>contact.php" class="btn btn-primary btn-large">Contact Us</a>
            </div>

        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>