document.addEventListener("DOMContentLoaded", function() {
    const links = document.querySelectorAll('a[href^="#"]');

    for (let link of links) {
        link.addEventListener("click", function(e) {
            e.preventDefault(); // Prevent the default jump

            const targetID = this.getAttribute("href").substring(1);
            const targetSection = document.getElementById(targetID);

            if (targetSection) {
                smoothScrollTo(targetSection.offsetTop, 1000); // Call smooth scroll with 1000ms duration
            }
        });
    }

    function smoothScrollTo(targetPosition, duration) {
        const startPosition = window.pageYOffset; // Current scroll position
        const distance = targetPosition - startPosition; // Calculate distance to scroll
        let startTime = null;

        function animation(currentTime) {
            if (startTime === null) startTime = currentTime;
            const timeElapsed = currentTime - startTime;
            const run = easeInOutQuad(timeElapsed, startPosition, distance, duration);
            window.scrollTo(0, run);

            if (timeElapsed < duration) requestAnimationFrame(animation); // Continue until the duration is met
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
});
