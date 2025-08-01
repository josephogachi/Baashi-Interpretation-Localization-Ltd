document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    const formSuccess = document.getElementById('formSuccess');
    const submitBtn = contactForm.querySelector('button[type="submit"]');
    const btnText = submitBtn.querySelector('.btn-text');
    const btnLoader = submitBtn.querySelector('.btn-loader');
    
    // Form validation
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Reset previous errors
        resetErrors();
        
        // Validate form
        let isValid = true;
        
        // Validate name
        const name = document.getElementById('name');
        if (!name.value.trim()) {
            showError('name-error', 'Please enter your name');
            isValid = false;
        }
        
        // Validate email
        const email = document.getElementById('email');
        if (!email.value.trim()) {
            showError('email-error', 'Please enter your email');
            isValid = false;
        } else if (!isValidEmail(email.value)) {
            showError('email-error', 'Please enter a valid email');
            isValid = false;
        }
        
        // Validate service
        const service = document.getElementById('service');
        if (!service.value) {
            showError('service-error', 'Please select a service');
            isValid = false;
        }
        
        // Validate message
        const message = document.getElementById('message');
        if (!message.value.trim()) {
            showError('message-error', 'Please enter your message');
            isValid = false;
        } else if (message.value.trim().length < 10) {
            showError('message-error', 'Message should be at least 10 characters');
            isValid = false;
        }
        
        if (isValid) {
            // Show loading state
            btnText.style.display = 'none';
            btnLoader.style.display = 'block';
            submitBtn.disabled = true;
            
            // Simulate form submission (replace with actual AJAX call)
            setTimeout(() => {
                // Hide form, show success message
                contactForm.style.display = 'none';
                formSuccess.style.display = 'flex';
                
                // Reset form
                contactForm.reset();
                
                // Reset button state
                btnText.style.display = 'block';
                btnLoader.style.display = 'none';
                submitBtn.disabled = false;
            }, 1500);
        }
    });
    
    // Live chat button
    const chatBtn = document.querySelector('.chat-btn');
    if (chatBtn) {
        chatBtn.addEventListener('click', function(e) {
            e.preventDefault();
            alert('Our live chat service will be available during business hours (8:00 AM - 5:00 PM EAT).');
        });
    }
    
    // Helper functions
    function showError(elementId, message) {
        const errorElement = document.getElementById(elementId);
        errorElement.textContent = message;
        errorElement.style.display = 'block';
        
        // Add error class to input
        const inputElement = errorElement.previousElementSibling;
        if (inputElement) {
            inputElement.classList.add('error');
        }
    }
    
    function resetErrors() {
        const errorMessages = document.querySelectorAll('.error-message');
        errorMessages.forEach(error => {
            error.textContent = '';
            error.style.display = 'none';
            
            // Remove error class from input
            const inputElement = error.previousElementSibling;
            if (inputElement) {
                inputElement.classList.remove('error');
            }
        });
    }
    
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
});