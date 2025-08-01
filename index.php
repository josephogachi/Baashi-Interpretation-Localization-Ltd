<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baashi Interpretation and Localization Ltd. | Professional Language Services</title>
    <meta name="description" content="Professional interpretation, localization, and translation services for global businesses and organizations.">
    
    <!-- Preload critical resources -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" as="style">
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" as="style">
    
    <!-- Fonts and icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Inline critical CSS -->
    <style>
        /* Critical CSS will be placed here */
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --accent: #f59e0b;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #64748b;
            --light-gray: #e2e8f0;
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--dark);
            overflow-x: hidden;
        }
        
        img {
            max-width: 100%;
            height: auto;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 0.375rem;
            font-weight: 500;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: var(--transition);
            border: none;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
        }
        
        .section-title {
            font-size: 1.75rem;
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
            color: var(--dark);
        }
        
        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background-color: var(--accent);
            margin: 0.75rem auto 0;
        }
        
        /* Header styles */
        .header {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }
        
        .logo img {
            height: 40px;
            width: auto;
        }
        
        /* Mobile menu toggle */
        .hamburger {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            width: 30px;
            height: 21px;
            cursor: pointer;
            z-index: 1001;
        }
        
        .hamburger .bar {
            height: 3px;
            width: 100%;
            background-color: var(--dark);
            transition: var(--transition);
        }
        
        /* Hero section */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: white;
            padding: 5rem 0;
            overflow: hidden;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            width: 100%;
        }
        
        .hero-text h1 {
            font-size: 2.25rem;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }
        
        .hero-text .subtitle {
            font-size: 1.125rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        /* More styles will be loaded in the external CSS */
    </style>
    
    <!-- Deferred non-critical CSS -->
    <link rel="stylesheet" href="css/style.min.css" media="print" onload="this.media='all'">
    
    <!-- Preconnect to external domains -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    
    <!-- Favicon -->
    <link rel="icon" href="img/favicon.ico" type="image/x-icon">
    <?php include 'includes/header.php'; ?>

</head>
<body>
    

    <!-- Hero Section (simplified for mobile) -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Global Communication Without Borders</h1>
                    <p class="subtitle">Professional interpretation and localization services trusted by Fortune 500 companies</p>
                    
                    <div class="hero-actions">
                        <a href="contact.php" class="btn btn-primary">Get a Free Quote</a>
                        <a href="tel:+15551234567" class="btn btn-secondary">
                            <i class="fas fa-phone"></i> Call Now
                        </a>
                    </div>
                    
                    <div class="trust-badges">
                        <div class="badge">
                            <div class="badge-icon">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <span>ISO Certified</span>
                        </div>
                        <div class="badge">
                            <div class="badge-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <span>500+ Linguists</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Background pattern instead of video for performance -->
        <div class="hero-pattern" aria-hidden="true"></div>
    </section>

    <!-- Company Intro -->
    <section class="intro-section">
        <div class="container">
            <div class="intro-content">
                <h2 class="section-title">About Baashi Interpretation</h2>
                <p>Baashi Interpretation and Localization Ltd. is a leading provider of language services, helping clients communicate effectively across cultures and languages. With a network of professional linguists worldwide, we deliver accurate, culturally appropriate solutions for any industry.</p>
                <div class="intro-stats">
                    <div class="stat-item">
                        <span class="stat-number">100+</span>
                        <span class="stat-label">Languages</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">Availability</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">99%</span>
                        <span class="stat-label">Accuracy</span>
                    </div>
                </div>
                <a href="about.php" class="btn btn-outline">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Service Highlights -->
    <section class="services-section">
        <div class="container">
            <h2 class="section-title">Our Core Services</h2>
            <p class="section-subtitle">Professional language solutions tailored to your needs</p>
            
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3>Interpretation</h3>
                    <p>Simultaneous and consecutive interpretation for conferences, meetings, and events.</p>
                    <a href="services.php#interpretation" class="service-link">Learn more <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3>Localization</h3>
                    <p>Adapting your content to resonate with local cultures and markets.</p>
                    <a href="services.php#localization" class="service-link">Learn more <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3>Transcription</h3>
                    <p>Accurate transcription services in multiple languages.</p>
                    <a href="services.php#transcription" class="service-link">Learn more <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-closed-captioning"></i>
                    </div>
                    <h3>Subtitling</h3>
                    <p>Professional subtitling and captioning for videos and multimedia.</p>
                    <a href="services.php#subtitling" class="service-link">Learn more <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <div class="text-center">
                <a href="services.php" class="btn btn-primary">View All Services</a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials-section">
        <div class="container">
            <h2 class="section-title">What Our Clients Say</h2>
            
            <div class="testimonials-slider">
                <div class="testimonial">
                    <div class="testimonial-content">
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p>"Baashi's interpreters were exceptional during our international conference. Their professionalism and accuracy were unmatched."</p>
                        <div class="client-info">
                            <div class="client-name">Sarah Johnson</div>
                            <div class="client-company">Global Events Inc.</div>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial">
                    <div class="testimonial-content">
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p>"The localization of our app into 12 languages was handled perfectly. Cultural nuances were preserved beautifully."</p>
                        <div class="client-info">
                            <div class="client-name">Michael Chen</div>
                            <div class="client-company">Tech Solutions Ltd.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-card">
                <h2>Ready to Break Language Barriers?</h2>
                <p>Get a free consultation and quote for your project today.</p>
                
                <form class="cta-form">
                    <div class="form-group">
                        <input type="text" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" placeholder="Email Address" required>
                    </div>
                    <div class="form-group">
                        <select required>
                            <option value="">Service Needed</option>
                            <option>Interpretation</option>
                            <option>Localization</option>
                            <option>Translation</option>
                            <option>Subtitling</option>
                            <option>Voice-over</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-accent">Request Quote</button>
                </form>
                
                <div class="cta-assurance">
                    <i class="fas fa-lock"></i>
                    <span>Your information is 100% secure</span>
                </div>
            </div>
        </div>
    </section>
    <?php include 'includes/footer.php'; ?>
   
    <!-- Loading scripts at the bottom for performance -->
    <script>
        // Load CSS asynchronously
        function loadCSS(href) {
            var link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = href;
            document.head.appendChild(link);
        }
        
        // Load non-critical CSS
        loadCSS('css/styles.min.css');
        
        // Simple mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const hamburger = document.querySelector('.hamburger');
            const navMenu = document.querySelector('.nav-menu');
            
            hamburger.addEventListener('click', function() {
                this.classList.toggle('active');
                navMenu.classList.toggle('active');
                this.setAttribute('aria-expanded', this.classList.contains('active'));
            });
            
            // Update year in footer
            document.getElementById('current-year').textContent = new Date().getFullYear();
        });
    </script>
</body>
</html>