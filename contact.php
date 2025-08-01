<?php
$pageTitle = "Contact Us | Baashi Interpretation";
$pageDescription = "Get in touch with our professional interpretation services team. We're here to help with all your language needs.";
require 'includes/header.php';
?>

<link rel="stylesheet" href="css/contact.css" media="print" onload="this.media='all'">

<link rel="stylesheet" href="css/style.css" media="print" onload="this.media='all'">

<main class="contact-page">
    <!-- Contact Hero Section -->
    <section class="contact-hero">
        <div class="container">
            <div class="hero-content">
                <h1>Connect With Our Language Experts</h1>
                <p>Have questions about our interpretation services? Reach out to our team for prompt, professional assistance.</p>
            </div>
        </div>
    </section>

    <!-- Contact Methods Section -->
    <section class="contact-methods">
        <div class="container">
            <div class="section-header">
                <h2>How Can We Help You?</h2>
                <p>Choose your preferred method of contact</p>
            </div>
            
            <div class="method-grid">
                <!-- Contact Form -->
                <div class="method-card form-card">
                    <div class="method-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3>Send Us a Message</h3>
                    
                    <form id="contactForm" class="contact-form" novalidate>
                        <div class="form-group">
                            <label for="name">Full Name*</label>
                            <input type="text" id="name" name="name" required>
                            <span class="error-message" id="name-error"></span>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address*</label>
                            <input type="email" id="email" name="email" required>
                            <span class="error-message" id="email-error"></span>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                        
                        <div class="form-group">
                            <label for="service">Service Needed*</label>
                            <select id="service" name="service" required>
                                <option value="">Select a service</option>
                                <option value="interpretation">Interpretation</option>
                                <option value="translation">Translation</option>
                                <option value="localization">Localization</option>
                                <option value="consultation">Consultation</option>
                                <option value="other">Other</option>
                            </select>
                            <span class="error-message" id="service-error"></span>
                        </div>
                        
                        <div class="form-group">
                            <label for="language">Language Pair</label>
                            <select id="language" name="language">
                                <option value="">Select language(s)</option>
                                <option value="english">English</option>
                                <option value="arabic">Arabic</option>
                                <option value="chinese">Chinese</option>
                                <option value="finnish">Finnish</option>
                                <option value="french">French</option>
                                <option value="swahili">Swahili</option>
                                <option value="somali">Somali</option>
                                <option value="spanish">Spanish</option>
                                <option value="other">Other Language</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Your Message*</label>
                            <textarea id="message" name="message" rows="5" required></textarea>
                            <span class="error-message" id="message-error"></span>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <span class="btn-text">Send Message</span>
                            <span class="btn-loader">
                                <i class="fas fa-spinner fa-spin"></i>
                            </span>
                        </button>
                    </form>
                    
                    <div id="formSuccess" class="success-message">
                        <i class="fas fa-check-circle"></i>
                        <p>Thank you! Your message has been sent successfully.</p>
                    </div>
                </div>
                
                <!-- Alternative Contact Methods -->
                <div class="method-card alt-methods">
                    <div class="contact-option">
                        <div class="option-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="option-content">
                            <h4>Call Us</h4>
                            <p>+1701800502203</p>
                            <p>+254 791 233928</p>
                            <p>Mon-Fri: 8:00 AM - 5:00 PM EAT</p>
                        </div>
                    </div>
                    
                    <div class="contact-option">
                        <div class="option-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="option-content">
                            <h4>Visit Us</h4>
                            <p>United States Office</p>
                            <p> 1469 35ST S APT 201</p>
                            <p>FARGO, ND 58103-3409</p>
                        </div>
                        
                    </div>
                    <div class="contact-option">
                        <div class="option-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="option-content">
                            <h4>Visit Us</h4>
                             <p>Nairobi Kenya</p>
                            <p>Eastleigh 12th Street</p>
                            <p>Atis Building</p>
                        </div>
                        <div class="option-content">
                           
                        </div>
                    </div>
                    
                    <div class="contact-option">
                        <div class="option-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="option-content">
                            <h4>Live Chat</h4>
                            <p>Available during business hours</p>
                            <button class="btn btn-outline chat-btn">Start Chat</button>
                        </div>
                    </div>
                    
                    <div class="social-media">
                        <h4>Follow Us</h4>
                        <div class="social-links">
                            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Map Section -->
<section class="map-section">
    <div class="container">
        <h2>Our Locations</h2>
        <div class="maps-container">
            <!-- US Location -->
            <div class="map-card">
                <h3>United States Office</h3>
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2724.998109096279!2d-96.8039729235394!3d46.862888971142!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x52c8c8c1a7f6c0a9%3A0x4a3b3b3b3b3b3b3b!2s1469%2035th%20St%20S%20%23201%2C%20Fargo%2C%20ND%2058103%2C%20USA!5e0!3m2!1sen!2ske!4v1620000000000!5m2!1sen!2ske" 
                        width="600" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
                <div class="map-address">
                    <p><i class="fas fa-map-marker-alt"></i> 1469 35ST S APT 201</p>
                    <p>FARGO, ND 58103-3409</p>
                </div>
            </div>
            
            <!-- Kenya Location -->
            <div class="map-card">
                <h3>Kenya Headquarters</h3>
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.808559538012!2d36.82115231575391!3d-1.2923855359763968!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f10d664f5b3a9%3A0x1e3b9b9b9b9b9b9b!2sEastleigh%2012th%20Street%2C%20Nairobi%2C%20Kenya!5e0!3m2!1sen!2ske!4v1620000000000!5m2!1sen!2ske" 
                        width="600" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
                <div class="map-address">
                    <p><i class="fas fa-map-marker-alt"></i> Eastleigh 12th Street</p>
                    <p>Nairobi, Kenya</p>
                </div>
            </div>
        </div>
    </div>
</section>
</main>

<script src="js/contact.js" defer></script>

<?php include 'includes/footer.php'; ?>