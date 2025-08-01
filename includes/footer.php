 <!-- Footer -->
  <link rel="stylesheet" href="style.css" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="cookies.css" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="whatsapp.css" media="print" onload="this.media='all'">
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col footer-about">
                    <h3>Baashi Interpretation</h3>
                    <p>Professional language services for global communication since 2010.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="services.php">Services</a></li>
                        <li><a href="industries.php">Industries</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="services.php#interpretation">Interpretation</a></li>
                        <li><a href="services.php#localization">Localization</a></li>
                        <li><a href="services.php#transcription">Transcription</a></li>
                        <li><a href="services.php#subtitling">Subtitling</a></li>
                        <li><a href="services.php#voiceover">Voice-over</a></li>
                    </ul>
                </div>
                
                <div class="footer-col footer-contact">
                    <h3>Contact Us</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> United States- 1469 35ST S APT 201 FARGO, ND 58103-3409</li>
                         <li><i class="fas fa-map-marker-alt"></i> Kenya, 12TH STREET Eastleigh, Nairobi</li>

                        <li><i class="fas fa-phone"></i> +1701800502203</li>
                        <li><i class="fas fa-phone"></i> +254 791 233928</li>
                        <li><i class="fas fa-envelope"></i> info@baashiinterpretation.com</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <span id="current-year"><?php echo date("Y"); ?></span> Baashi Interpretation and Localization Ltd. All rights reserved.</p>
                <div class="footer-links">
                    <a href="privacy.php">Privacy Policy</a>
                    <a href="terms.php">Terms of Service</a>
                </div>
            </div>
        </div>

        <?php require 'includes/whatsapp.php'; ?>
<?php require 'includes/cookies.php'; ?>
    </footer>
    
