document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const menuToggle = document.querySelector('.menu-toggle');
    const navClose = document.querySelector('.nav-close');
    const mainNav = document.getElementById('main-navigation');
    const navOverlay = document.querySelector('.nav-overlay');
    const navLinks = document.querySelectorAll('.nav-link');
    const contactButton = document.querySelector('.contact-button');
    
    // Toggle Navigation
    function toggleNavigation() {
        const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
        menuToggle.setAttribute('aria-expanded', !isExpanded);
        mainNav.setAttribute('aria-hidden', isExpanded);
        
        // Toggle hamburger animation
        menuToggle.classList.toggle('active');
    }
    
    // Close Navigation
    function closeNavigation() {
        menuToggle.setAttribute('aria-expanded', 'false');
        mainNav.setAttribute('aria-hidden', 'true');
        menuToggle.classList.remove('active');
    }
    
    // Event Listeners
    menuToggle.addEventListener('click', toggleNavigation);
    navClose.addEventListener('click', closeNavigation);
    navOverlay.addEventListener('click', closeNavigation);
    
    // Close nav when clicking on links (for single page applications)
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth < 992) {
                closeNavigation();
            }
        });
    });
    
    // Contact button functionality
    contactButton.addEventListener('click', function() {
        window.location.href = 'contact.php';
    });
    
    // Add scroll effect to header
    let lastScroll = 0;
    const header = document.querySelector('.main-header');
    
    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll <= 0) {
            header.style.boxShadow = 'none';
            header.style.transform = 'translateY(0)';
            return;
        }
        
        if (currentScroll > lastScroll && currentScroll > 70) {
            // Scroll down
            header.style.transform = 'translateY(-100%)';
        } else if (currentScroll < lastScroll) {
            // Scroll up
            header.style.boxShadow = 'var(--shadow-sm)';
            header.style.transform = 'translateY(0)';
        }
        
        lastScroll = currentScroll;
    });
    
    // Add active class to current page link
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    
    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href').split('/').pop();
        
        if (linkPage === currentPage) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
});