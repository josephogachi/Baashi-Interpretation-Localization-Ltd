/**
 * WhatsApp Button Functionality
 */
document.addEventListener('DOMContentLoaded', function() {
    // Make WhatsApp button more accessible
    const whatsappBtn = document.querySelector('.whatsapp-btn');
    
    if (whatsappBtn) {
        // Add keyboard event listener
        whatsappBtn.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
        
        // Track clicks if analytics is enabled
        whatsappBtn.addEventListener('click', function() {
            if (typeof gtag !== 'undefined') {
                gtag('event', 'whatsapp_click', {
                    'event_category': 'engagement',
                    'event_label': 'WhatsApp Button Click'
                });
            }
        });
    }
});