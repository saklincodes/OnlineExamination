document.addEventListener('DOMContentLoaded', function () {
    // Smooth scrolling for anchor links
    const links = document.querySelectorAll('a[href^="#"]');

    links.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault(); // Prevent the default anchor jump

            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
                smoothScrollTo(targetElement.offsetTop - 60, 1000); // Adjust for fixed navbar height
            }
        });
    });

    function smoothScrollTo(targetPosition, duration) {
        const startPosition = window.pageYOffset;
        const distance = targetPosition - startPosition;
        let startTime = null;

        function animation(currentTime) {
            if (startTime === null) startTime = currentTime;
            const timeElapsed = currentTime - startTime;
            const run = easeInOutQuad(timeElapsed, startPosition, distance, duration);
            window.scrollTo(0, run);

            if (timeElapsed < duration) requestAnimationFrame(animation);
        }

        // Easing function for smooth effect
        function easeInOutQuad(t, b, c, d) {
            t /= d / 2;
            if (t < 1) return c / 2 * t * t + b;
            t--;
            return -c / 2 * (t * (t - 2) - 1) + b;
        }

        requestAnimationFrame(animation);
    }

    // Mobile Menu Toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');

    menuToggle.addEventListener('click', toggleMenu);

    function toggleMenu() {
        navLinks.classList.toggle('open');
        menuToggle.classList.toggle('active');
    }

    // Close the menu when clicking outside
    document.addEventListener('click', function (e) {
        if (!navLinks.contains(e.target) && !menuToggle.contains(e.target)) {
            if (navLinks.classList.contains('open')) {
                toggleMenu();
            }
        }
    });

    // ScrollReveal animations
    if (typeof ScrollReveal !== 'undefined') {
        const sr = ScrollReveal({
            origin: 'top',
            distance: '50px',
            duration: 1500,
            reset: true
        });

        sr.reveal('.hero-section', { delay: 200 });
        sr.reveal('.features', { delay: 400 });
        sr.reveal('.about', { delay: 600 });
        sr.reveal('.contact', { delay: 800 });
    } else {
        console.error('ScrollReveal is not loaded.');
    }
});

// ScrollReveal fade-in for Hero Section
ScrollReveal().reveal('.hero-section', { opacity: 0, duration: 1000, delay: 300 });



// ScrollReveal slide-in for Feature Section
ScrollReveal().reveal('.feature-item', {
    origin: 'bottom',
    distance: '50px',
    duration: 1000,
    interval: 200 // Adds delay between each item
});



// ScrollReveal fade-in for Contact Form
ScrollReveal().reveal('.contact form', {
    opacity: 0,
    duration: 1000,
    delay: 300
});