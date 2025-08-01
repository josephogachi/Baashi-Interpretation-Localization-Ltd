document.addEventListener('DOMContentLoaded', function() {
    // Smooth scrolling for service navigation links
    document.querySelectorAll('.services-nav a').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                // Calculate the scroll position, accounting for fixed header
                const headerHeight = document.querySelector('.header').offsetHeight;
                const targetPosition = targetElement.offsetTop - headerHeight - 20;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
                
                // Update URL without page reload
                history.pushState(null, null, targetId);
            }
        });
    });
    
    // Highlight current service in navigation as user scrolls
    const serviceSections = document.querySelectorAll('.service-section');
    const navLinks = document.querySelectorAll('.services-nav a');
    
    function highlightNavLink() {
        let currentSection = '';
        
        serviceSections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            const headerHeight = document.querySelector('.header').offsetHeight;
            
            if (window.scrollY >= (sectionTop - headerHeight - 100) && 
                window.scrollY < (sectionTop + sectionHeight - headerHeight - 100)) {
                currentSection = '#' + section.getAttribute('id');
            }
        });
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === currentSection) {
                link.classList.add('active');
            }
        });
    }
    
    // Run on page load and scroll
    highlightNavLink();
    window.addEventListener('scroll', highlightNavLink);
    
    // Service card animations
    const serviceCards = document.querySelectorAll('.service-card');
    
    function animateCards() {
        serviceCards.forEach(card => {
            const cardPosition = card.getBoundingClientRect().top;
            const screenPosition = window.innerHeight / 1.3;
            
            if (cardPosition < screenPosition) {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }
        });
    }
    
    // Initialize card styles
    serviceCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    });
    
    // Run on page load and scroll
    animateCards();
    window.addEventListener('scroll', animateCards);
});