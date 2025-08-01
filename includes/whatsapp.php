<?php
/**
 * WhatsApp Floating Button Template
 * 
 * @package Baashi Interpretation
 */
?>
<link rel="stylesheet" href="css/whatsapp.css" media="print" onload="this.media='all'">

<div class="whatsapp-float">
    <a href="https://wa.me/<?php echo esc_attr(get_theme_mod('whatsapp_number', '1701800502203')); ?>?text=<?php echo urlencode(esc_attr(get_theme_mod('whatsapp_message', 'Hello Baashi Interpretation, I have a question about your services'))); ?>" 
       target="_blank" 
       rel="noopener noreferrer"
       aria-label="<?php esc_attr_e('Chat with us on WhatsApp', 'baashi'); ?>"
       class="whatsapp-btn">
        <i class="fab fa-whatsapp"></i>
        <span class="whatsapp-text"><?php esc_html_e('Chat Now', 'baashi'); ?></span>
    </a>
</div>
<script src="js/whatsapp.js" defer></script>