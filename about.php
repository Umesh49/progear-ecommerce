<?php

$page_title = 'About Us';

require_once __DIR__ . '/includes/header.php';
?>

    <section class="about-hero">
        <div class="container">
            <h1>About ProGear</h1>
            <p>Your trusted partner in athletic excellence</p>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            
            <div class="story-section">
                <div class="story-grid">
                    <div class="story-content">
                        <h2>Our Story</h2>
                        <p>Founded in 2025, ProGear has been committed to providing premium sports equipment to athletes of all levels. What started as a small local shop has grown into a trusted online retailer serving thousands of customers worldwide.</p>
                        <p>We believe that quality equipment shouldn't be expensive or hard to find. Our mission is to make professional-grade sports gear accessible to everyone who is passionate about fitness and athletics.</p>
                    </div>
                    <div class="story-image">
                        <img src="<?php echo IMAGES_PATH; ?>progear-about.jpg" alt="ProGear team working">
                    </div>
                </div>
            </div>

            <div class="values-section">
                <div class="container">
                    <h2 class="section-title">Our Core Values</h2>
                    <div class="values-grid">
                        <div class="value-card">
                            <div class="value-icon">💎</div>
                            <h3>Quality</h3>
                            <p>We only stock products that meet our rigorous quality standards, ensuring you get the best performance.</p>
                        </div>
                        <div class="value-card">
                            <div class="value-icon">🤝</div>
                            <h3>Integrity</h3>
                            <p>Honest pricing, transparent policies, and genuine customer service are at the heart of everything we do.</p>
                        </div>
                        <div class="value-card">
                            <div class="value-icon">🚀</div>
                            <h3>Innovation</h3>
                            <p>We continuously seek out the latest sports technology and equipment to keep our customers ahead of the game.</p>
                        </div>
                        <div class="value-card">
                            <div class="value-icon">🌍</div>
                            <h3>Community</h3>
                            <p>We support local athletes and sports organizations, believing in the power of community and teamwork.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="team-section">
                <h2 class="section-title">Meet Our Team</h2>
                <div class="team-grid">
                    
                    <div class="team-member">
                        <div class="member-image">
                            <img src="<?php echo IMAGES_PATH; ?>placeholder-user.webp" alt="John Anderson">
                        </div>
                        <div class="team-info">
                            <h3>John Anderson</h3>
                            <p class="member-role">Founder & CEO</p>
                            <p class="member-bio">Strategic visionary with 20+ years in sports retail and deep passion for athletic excellence.</p>
                        </div>
                    </div>

                    <div class="team-member">
                        <div class="member-image">
                            <img src="<?php echo IMAGES_PATH; ?>placeholder-user.webp" alt="Emily Chen">
                        </div>
                        <div class="team-info">
                            <h3>Emily Chen</h3>
                            <p class="member-role">Head of Operations</p>
                            <p class="member-bio">Logistics expert ensuring seamless delivery and customer satisfaction every single time.</p>
                        </div>
                    </div>

                    <div class="team-member">
                        <div class="member-image">
                            <img src="<?php echo IMAGES_PATH; ?>placeholder-user.webp" alt="David Martinez">
                        </div>
                        <div class="team-info">
                            <h3>David Martinez</h3>
                            <p class="member-role">Product Manager</p>
                            <p class="member-bio">Curator of our extensive product catalog with expert knowledge of sports equipment.</p>
                        </div>
                    </div>

                    <div class="team-member">
                        <div class="member-image">
                            <img src="<?php echo IMAGES_PATH; ?>placeholder-user.webp" alt="Lisa Thompson">
                        </div>
                        <div class="team-info">
                            <h3>Lisa Thompson</h3>
                            <p class="member-role">Customer Service Lead</p>
                            <p class="member-bio">Champions customer needs with exceptional support and problem-solving dedication.</p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="mission-section">
                <div class="mission-content">
                    <h2>Our Mission</h2>
                    <p>To empower athletes and fitness enthusiasts worldwide by providing access to premium sports equipment at fair prices, backed by expert knowledge and exceptional customer service.</p>
                    
                    <div class="mission-goals">
                        <div class="goal-item">
                            <span class="goal-number">01</span>
                            <h3>Accessibility</h3>
                            <p>Make quality equipment available to everyone</p>
                        </div>
                        <div class="goal-item">
                            <span class="goal-number">02</span>
                            <h3>Excellence</h3>
                            <p>Maintain highest standards in products and service</p>
                        </div>
                        <div class="goal-item">
                            <span class="goal-number">03</span>
                            <h3>Sustainability</h3>
                            <p>Support responsible practices for our planet</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>