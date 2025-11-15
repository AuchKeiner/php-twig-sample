// Example JavaScript file

document.addEventListener('DOMContentLoaded', function() {
    console.log('PHP Legacy Refactor Example loaded');

    // Example: Highlight current page in navigation
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('nav a');

    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.style.background = 'rgba(255, 255, 255, 0.3)';
        }
    });
});
