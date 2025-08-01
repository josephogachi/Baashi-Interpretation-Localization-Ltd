/**
 * Cookie Consent Management
 */
document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const cookiePopup = document.getElementById('cookie-consent-popup');
    const acceptBtn = document.getElementById('accept-cookies');
    const rejectBtn = document.getElementById('reject-cookies');
    const settingsBtn = document.getElementById('settings-cookies');
    const settingsModal = document.getElementById('cookie-settings');
    const saveSettingsBtn = document.getElementById('save-settings');
    const cancelSettingsBtn = document.getElementById('cancel-settings');
    
    // Check if consent already given
    if (!getCookie('cookie_consent')) {
        setTimeout(() => {
            cookiePopup.classList.add('show');
            settingsModal.setAttribute('aria-hidden', 'true');
        }, 1000);
    } else {
        loadCookies();
    }
    
    // Event Listeners
    acceptBtn.addEventListener('click', acceptAllCookies);
    rejectBtn.addEventListener('click', rejectAllCookies);
    settingsBtn.addEventListener('click', openSettings);
    saveSettingsBtn.addEventListener('click', saveSettings);
    cancelSettingsBtn.addEventListener('click', closeSettings);
    
    // Functions
    function acceptAllCookies() {
        setCookie('cookie_consent', 'all', 365);
        setCookie('analytics_cookies', 'true', 365);
        setCookie('marketing_cookies', 'true', 365);
        cookiePopup.classList.remove('show');
        loadCookies();
    }
    
    function rejectAllCookies() {
        setCookie('cookie_consent', 'necessary', 365);
        setCookie('analytics_cookies', 'false', 365);
        setCookie('marketing_cookies', 'false', 365);
        cookiePopup.classList.remove('show');
        loadCookies();
    }
    
    function openSettings() {
        settingsModal.removeAttribute('hidden');
        settingsModal.setAttribute('aria-hidden', 'false');
        settingsBtn.setAttribute('aria-expanded', 'true');
    }
    
    function closeSettings() {
        settingsModal.setAttribute('aria-hidden', 'true');
        settingsModal.setAttribute('hidden', '');
        settingsBtn.setAttribute('aria-expanded', 'false');
    }
    
    function saveSettings() {
        const analyticsChecked = document.querySelector('input[name="analytics"]').checked;
        const marketingChecked = document.querySelector('input[name="marketing"]').checked;
        
        setCookie('cookie_consent', 'custom', 365);
        setCookie('analytics_cookies', analyticsChecked.toString(), 365);
        setCookie('marketing_cookies', marketingChecked.toString(), 365);
        
        closeSettings();
        cookiePopup.classList.remove('show');
        loadCookies();
    }
    
    function loadCookies() {
        const analyticsAllowed = getCookie('analytics_cookies') === 'true';
        const marketingAllowed = getCookie('marketing_cookies') === 'true';
        
        if (analyticsAllowed) loadAnalytics();
        if (marketingAllowed) loadMarketing();
    }
    
    function loadAnalytics() {
        // Example: Load Google Analytics
        if (typeof gtag !== 'undefined') {
            console.log('Loading analytics scripts...');
            // Your analytics initialization code here
        }
    }
    
    function loadMarketing() {
        console.log('Loading marketing scripts...');
        // Your marketing scripts initialization here
    }
    
    // Helper functions
    function setCookie(name, value, days) {
        let expires = "";
        if (days) {
            const date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/; SameSite=Lax; Secure";
    }
    
    function getCookie(name) {
        const nameEQ = name + "=";
        const ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) === ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }
});