<?php
$pageTitle = "Industries We Serve | Baashi Interpretation";
$pageDescription = "Specialized language services for legal, medical, government, corporate, and NGO sectors";
require 'includes/header.php';
?>
<link rel="stylesheet" href="css/industries.css" media="print" onload="this.media='all'">
<link rel="stylesheet" href="css/style.css" media="print" onload="this.media='all'">


<main class="industries-page">
    <!-- Hero Section -->
    <section class="industries-hero">
        <div class="container">
            <div class="hero-content">
                
                <p>Tailored interpretation and localization services for your sector's unique requirements</p>
                
            </div>
        </div>
    </section>

    <!-- Industries Navigation - Modern Sticky Scroller -->
<nav class="industries-nav">
    <div class="container">
        <div class="industry-scroller">
            <div class="industry-pills">
                <a href="#legal" class="industry-pill active">
                    <div class="pill-icon">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <span>Legal</span>
                </a>
                <a href="#medical" class="industry-pill">
                    <div class="pill-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <span>Medical</span>
                </a>
                <a href="#government" class="industry-pill">
                    <div class="pill-icon">
                        <i class="fas fa-landmark"></i>
                    </div>
                    <span>Government</span>
                </a>
                <a href="#corporate" class="industry-pill">
                    <div class="pill-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <span>Corporate</span>
                </a>
                <a href="#ngo" class="industry-pill">
                    <div class="pill-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <span>NGOs</span>
                </a>
                <a href="#technology" class="industry-pill">
                    <div class="pill-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <span>Technology</span>
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Industries Grid - Modern Card Design -->
<section id="industries-grid" class="industries-grid-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Our <span class="highlight">Industry</span> Expertise</h2>
            <p class="section-subtitle">We speak the language of your business - literally and figuratively</p>
        </div>

        <div class="industries-grid">
            <!-- Legal -->
            <div id="legal" class="industry-card">
                <div class="card-bg" style="background-image: url('images/legal-bg.jpg')"></div>
                <div class="card-content">
                    <div class="industry-icon">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <h3>Legal Solutions</h3>
                    <div class="industry-content">
                        <p>Precision language services for the legal sector where every word matters.</p>
                        <ul class="industry-features">
                            <li><i class="fas fa-check-circle"></i> Courtroom interpretation</li>
                            <li><i class="fas fa-check-circle"></i> Legal document translation</li>
                            <li><i class="fas fa-check-circle"></i> Deposition services</li>
                            <li><i class="fas fa-check-circle"></i> Patent translations</li>
                        </ul>
                    </div>
                    <a href="contact.php" class="btn btn-ghost">
                        <span>Get Legal Solutions</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Medical -->
            <div id="medical" class="industry-card">
                <div class="card-bg" style="background-image: url('images/medical-bg.jpg')"></div>
                <div class="card-content">
                    <div class="industry-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <h3>Medical Solutions</h3>
                    <div class="industry-content">
                        <p>Accurate medical interpretation where clarity can impact patient outcomes.</p>
                        <ul class="industry-features">
                            <li><i class="fas fa-check-circle"></i> Patient-provider interpretation</li>
                            <li><i class="fas fa-check-circle"></i> Medical record translation</li>
                            <li><i class="fas fa-check-circle"></i> Pharmaceutical localization</li>
                            <li><i class="fas fa-check-circle"></i> Clinical trial documentation</li>
                        </ul>
                    </div>
                    <a href="contact.php" class="btn btn-ghost">
                        <span>Get Medical Solutions</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Government -->
            <div id="government" class="industry-card">
                <div class="card-bg" style="background-image: url('images/gov-bg.jpg')"></div>
                <div class="card-content">
                    <div class="industry-icon">
                        <i class="fas fa-landmark"></i>
                    </div>
                    <h3>Government Solutions</h3>
                    <div class="industry-content">
                        <p>Secure language services for diplomatic and public sector communication.</p>
                        <ul class="industry-features">
                            <li><i class="fas fa-check-circle"></i> Diplomatic interpretation</li>
                            <li><i class="fas fa-check-circle"></i> Policy document translation</li>
                            <li><i class="fas fa-check-circle"></i> Immigration services</li>
                            <li><i class="fas fa-check-circle"></i> Public information materials</li>
                        </ul>
                    </div>
                    <a href="contact.php" class="btn btn-ghost">
                        <span>Get Government Solutions</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Corporate -->
            <div id="corporate" class="industry-card">
                <div class="card-bg" style="background-image: url('images/corp-bg.jpg')"></div>
                <div class="card-content">
                    <div class="industry-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3>Corporate Solutions</h3>
                    <div class="industry-content">
                        <p>Global business communication that breaks language barriers.</p>
                        <ul class="industry-features">
                            <li><i class="fas fa-check-circle"></i> Business meeting interpretation</li>
                            <li><i class="fas fa-check-circle"></i> Marketing localization</li>
                            <li><i class="fas fa-check-circle"></i> Multilingual HR documents</li>
                            <li><i class="fas fa-check-circle"></i> International conference support</li>
                        </ul>
                    </div>
                    <a href="contact.php" class="btn btn-ghost">
                        <span>Get Corporate Solutions</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- NGOs -->
            <div id="ngo" class="industry-card">
                <div class="card-bg" style="background-image: url('images/ngo-bg.jpg')"></div>
                <div class="card-content">
                    <div class="industry-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3>NGO Solutions</h3>
                    <div class="industry-content">
                        <p>Language services that help humanitarian efforts reach further.</p>
                        <ul class="industry-features">
                            <li><i class="fas fa-check-circle"></i> Community outreach materials</li>
                            <li><i class="fas fa-check-circle"></i> Humanitarian aid interpretation</li>
                            <li><i class="fas fa-check-circle"></i> Grant application translation</li>
                            <li><i class="fas fa-check-circle"></i> Multicultural training</li>
                        </ul>
                    </div>
                    <a href="contact.php" class="btn btn-ghost">
                        <span>Get NGO Solutions</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Technology -->
            <div id="technology" class="industry-card">
                <div class="card-bg" style="background-image: url('images/tech-bg.jpg')"></div>
                <div class="card-content">
                    <div class="industry-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h3>Tech Solutions</h3>
                    <div class="industry-content">
                        <p>Specialized localization for the fast-moving tech industry.</p>
                        <ul class="industry-features">
                            <li><i class="fas fa-check-circle"></i> Software localization</li>
                            <li><i class="fas fa-check-circle"></i> Technical documentation</li>
                            <li><i class="fas fa-check-circle"></i> UI/UX localization</li>
                            <li><i class="fas fa-check-circle"></i> Game localization</li>
                        </ul>
                    </div>
                    <a href="contact.php" class="btn btn-ghost">
                        <span>Get Tech Solutions</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Industry CTA - Modern Gradient Design -->
<section class="industries-cta">
    <div class="cta-gradient"></div>
    <div class="container">
        <div class="cta-content">
            <h2>Custom Language Solutions <span class="highlight">For Your Industry</span></h2>
            <p>We adapt our services to your sector's specific terminology and requirements.</p>
            <div class="cta-buttons">
                <a href="contact.php" class="btn btn-primary btn-icon">
                    <span>Get a Consultation</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="tel:+15551234567" class="btn btn-white">
                    <i class="fas fa-phone"></i>
                    <span>Call Our Specialists</span>
                </a>
            </div>
        </div>
    </div>
</section>

    <!-- Case Studies Preview -->
    <section class="case-studies-preview">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Industry Success Stories</h2>
                <p class="section-subtitle">See how we've helped organizations in your sector</p>
            </div>
            
            <div class="case-studies-grid">
                <div class="case-study-card">
                    <div class="case-study-image">
                        <img src="img/govt.jpg" alt="Legal Case Study" >
                    </div>
                    <div class="case-study-content">
                        <h3>International Arbitration Support</h3>
                        <p>How we provided simultaneous interpretation for a complex multinational legal dispute.</p>
                        <a href="case-studies.php#legal" class="btn btn-text">Read Case Study <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                
                <div class="case-study-card">
                    <div class="case-study-image">
                        <img src="img/black-nurse-therapy-addressing-anxiety-post-traumatic-stress-from-career.jpg" alt="Medical Case Study" loading="lazy">
                    </div>
                    <div class="case-study-content">
                        <h3>Global Health Initiative</h3>
                        <p>Our medical interpretation services for a multinational vaccination campaign.</p>
                        <a href="case-studies.php#medical" class="btn btn-text">Read Case Study <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require 'includes/footer.php'; ?>