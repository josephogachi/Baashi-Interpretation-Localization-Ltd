<?php
/**
 * Cookie Consent Popup Template
 * 
 * @package Baashi Interpretation
 */
?>
<link rel="stylesheet" href="css/cookies.css" media="print" onload="this.media='all'">

<div id="cookie-consent-popup" class="cookie-consent" role="dialog" aria-modal="true" aria-labelledby="cookie-consent-heading">
    <div class="cookie-content">
        <h2 id="cookie-consent-heading"><?php esc_html_e('Cookie Preferences', 'baashi'); ?></h2>
        <p><?php esc_html_e('We use cookies to enhance your experience on our website. By continuing to browse, you agree to our use of cookies.', 'baashi'); ?></p>
        
        <div class="cookie-buttons">
            <button id="accept-cookies" class="cookie-btn accept" aria-label="<?php esc_attr_e('Accept all cookies', 'baashi'); ?>">
                <?php esc_html_e('Accept All', 'baashi'); ?>
            </button>
            <button id="settings-cookies" class="cookie-btn settings" aria-expanded="false" aria-controls="cookie-settings">
                <?php esc_html_e('Settings', 'baashi'); ?>
            </button>
            <button id="reject-cookies" class="cookie-btn reject" aria-label="<?php esc_attr_e('Reject non-essential cookies', 'baashi'); ?>">
                <?php esc_html_e('Reject', 'baashi'); ?>
            </button>
        </div>
    </div>
    
    <div id="cookie-settings" class="cookie-settings" role="dialog" aria-modal="true" aria-labelledby="cookie-settings-heading" hidden>
        <div class="settings-content">
            <h3 id="cookie-settings-heading"><?php esc_html_e('Cookie Preferences', 'baashi'); ?></h3>
            
            <div class="cookie-option">
                <label>
                    <input type="checkbox" name="necessary" checked disabled>
                    <span><?php esc_html_e('Necessary Cookies', 'baashi'); ?></span>
                    <small><?php esc_html_e('Essential for the website to function', 'baashi'); ?></small>
                </label>
            </div>
            
            <div class="cookie-option">
                <label>
                    <input type="checkbox" name="analytics" checked>
                    <span><?php esc_html_e('Analytics Cookies', 'baashi'); ?></span>
                    <small><?php esc_html_e('Help us improve our website', 'baashi'); ?></small>
                </label>
            </div>
            
            <div class="cookie-option">
                <label>
                    <input type="checkbox" name="marketing">
                    <span><?php esc_html_e('Marketing Cookies', 'baashi'); ?></span>
                    <small><?php esc_html_e('Used for personalized ads', 'baashi'); ?></small>
                </label>
            </div>
            
            <div class="settings-buttons">
                <button id="save-settings" class="cookie-btn accept"><?php esc_html_e('Save Preferences', 'baashi'); ?></button>
                <button id="cancel-settings" class="cookie-btn reject"><?php esc_html_e('Cancel', 'baashi'); ?></button>
            </div>
        </div>
    </div>
</div>
<script src="js/cookies.js" defer></script>