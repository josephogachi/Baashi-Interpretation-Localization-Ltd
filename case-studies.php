<?php
$pageTitle = "Case Studies | Baashi Interpretation";
$pageDescription = "Explore our success stories and see how we've helped clients overcome language barriers with professional interpretation services.";
require 'includes/header.php';
?>

<link rel="stylesheet" href="css/case.css" media="print" onload="this.media='all'">
<link rel="stylesheet" href="css/style.css" media="print" onload="this.media='all'">

<main class="case-studies-page">
    <!-- Hero Section -->
    <section class="case-hero">
        <div class="container">
            <div class="hero-content">
                <h1>Our Success Stories</h1>
                <p>Real-world examples of how we've helped clients overcome language barriers</p>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="container">
            <div class="filter-options">
                <button class="filter-btn active" data-filter="all">All Industries</button>
                <button class="filter-btn" data-filter="legal">Legal</button>
                <button class="filter-btn" data-filter="medical">Medical</button>
                <button class="filter-btn" data-filter="government">Government</button>
                <button class="filter-btn" data-filter="corporate">Corporate</button>
                <button class="filter-btn" data-filter="ngo">NGO</button>
            </div>
        </div>
    </section>

    <!-- Case Studies Grid -->
    <section class="case-studies-section">
        <div class="container">
            <div class="case-studies-grid">
                <!-- Case Study 1 -->
                <div class="case-study-card" data-industry="corporate">
                    <div class="case-study-image">
                        <img src="img/medium-shot-bored-people-working.jpg" alt="Global Tech Conference" >
                        <span class="industry-tag corporate">Corporate</span>
                    </div>
                    <div class="case-study-content">
                        <h3>Global Tech Conference Interpretation</h3>
                        <p>Provided simultaneous interpretation in 8 languages for a major technology conference with 5,000+ attendees.</p>
                        <div class="case-study-stats">
                            <div class="stat">
                                <i class="fas fa-language"></i>
                                <span>8 Languages</span>
                            </div>
                            <div class="stat">
                                <i class="fas fa-user-tie"></i>
                                <span>25 Interpreters</span>
                            </div>
                        </div>
                        <a href="https://language.network/blog/conference-interpreting" class="btn btn-outline">Read Full Story</a>
                    </div>
                </div>
                
                <!-- Case Study 2 -->
                <div class="case-study-card" data-industry="legal">
                    <div class="case-study-image">
                        <img src="img/cartography-connection-earth-world-map-concept.jpg" alt="International Arbitration" >
                        <span class="industry-tag legal">Legal</span>
                    </div>
                    <div class="case-study-content">
                        <h3>International Arbitration Case</h3>
                        <p>Supported a complex cross-border legal case with certified document translation and courtroom interpretation.</p>
                        <div class="case-study-stats">
                            <div class="stat">
                                <i class="fas fa-file-contract"></i>
                                <span>1,200+ Pages</span>
                            </div>
                            <div class="stat">
                                <i class="fas fa-clock"></i>
                                <span>6 Month Project</span>
                            </div>
                        </div>
                        <a href="https://practiceguides.chambers.com/practice-guides/international-arbitration-2024/kenya/trends-and-developments" class="btn btn-outline">Read Full Story</a>
                    </div>
                </div>
                
                <!-- Case Study 3 -->
                <div class="case-study-card" data-industry="medical">
                    <div class="case-study-image">
                        <img src="img/medical.jpg" alt="Medical Research" >
                        <span class="industry-tag medical">Medical</span>
                    </div>
                    <div class="case-study-content">
                        <h3>Multilingual Clinical Trial</h3>
                        <p>Localized patient materials and provided medical interpreters for a global pharmaceutical study.</p>
                        <div class="case-study-stats">
                            <div class="stat">
                                <i class="fas fa-flask"></i>
                                <span>15 Countries</span>
                            </div>
                            <div class="stat">
                                <i class="fas fa-book"></i>
                                <span>42 Documents</span>
                            </div>
                        </div>
                        <a href="https://www.eliteasia.co/multilingual-pharmaceutical-solutions/multilingual-clinical-trials/" class="btn btn-outline">Read Full Story</a>
                    </div>
                </div>
                
                <!-- Case Study 4 -->
                <div class="case-study-card" data-industry="government">
                    <div class="case-study-image">
                        <img src="img/global meeting.jpg" alt="Diplomatic Meeting" >
                        <span class="industry-tag government">Government</span>
                    </div>
                    <div class="case-study-content">
                        <h3>Diplomatic Summit Interpretation</h3>
                        <p>Facilitated high-level negotiations between government delegations with confidential interpretation services.</p>
                        <div class="case-study-stats">
                            <div class="stat">
                                <i class="fas fa-users"></i>
                                <span>9 Delegations</span>
                            </div>
                            <div class="stat">
                                <i class="fas fa-shield-alt"></i>
                                <span>Top Secret Clearance</span>
                            </div>
                        </div>
                        <a href="https://2009-2017.state.gov/m/a/ols/c57124.htm" class="btn btn-outline">Read Full Story</a>
                    </div>
                </div>
                
                <!-- Case Study 5 -->
                <div class="case-study-card" data-industry="ngo">
                    <div class="case-study-image">
                        <img src="img/volunteer-helping-with-donation-box.jpg" alt="Humanitarian Aid" >
                        <span class="industry-tag ngo">NGO</span>
                    </div>
                    <div class="case-study-content">
                        <h3>Humanitarian Crisis Response</h3>
                        <p>Provided emergency interpretation and translation for refugee support services in multiple languages.</p>
                        <div class="case-study-stats">
                            <div class="stat">
                                <i class="fas fa-hands-helping"></i>
                                <span>5 Refugee Camps</span>
                            </div>
                            <div class="stat">
                                <i class="fas fa-comments"></i>
                                <span>7 Rare Dialects</span>
                            </div>
                        </div>
                        <a href="https://www.unfpa.org/emergencies" class="btn btn-outline">Read Full Story</a>
                    </div>
                </div>
                
                <!-- Case Study 6 -->
                <div class="case-study-card" data-industry="corporate">
                    <div class="case-study-image">
                        <img src="img/ecommerce.jpg" alt="E-commerce Platform" >
                        <span class="industry-tag corporate">Corporate</span>
                    </div>
                    <div class="case-study-content">
                        <h3>E-commerce Platform Localization</h3>
                        <p>Adapted a major retail website for 12 new markets with culturally appropriate translations.</p>
                        <div class="case-study-stats">
                            <div class="stat">
                                <i class="fas fa-shopping-cart"></i>
                                <span>12 Markets</span>
                            </div>
                            <div class="stat">
                                <i class="fas fa-percentage"></i>
                                <span>45% Sales Increase</span>
                            </div>
                        </div>
                        <a href="https://greatcontent.com/e-commerce-localization/" class="btn btn-outline">Read Full Story</a>
                    </div>
                </div>
            </div>
            
            <div class="cta-section">
                <h2>Ready to Start Your Success Story?</h2>
                <p>Contact us today to discuss how we can help with your language needs.</p>
                <a href="contact.php" class="btn btn-primary">Get in Touch</a>
            </div>
        </div>
    </section>
</main>

<script src="js/case.js" defer></script>

<?php include 'includes/footer.php'; ?>