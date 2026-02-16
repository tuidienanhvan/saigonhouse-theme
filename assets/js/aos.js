/**
 * Custom AOS (Animate On Scroll) - Lightweight & Performance Focused
 * Usage: <div data-animation="fade-up" data-delay="300" data-duration="1000">
 */

document.addEventListener('DOMContentLoaded', () => {
    // Configuration
    const options = {
        root: null, // viewport
        rootMargin: '0px 0px -50px 0px', // trigger slightly before element is fully in view
        threshold: 0.1 // 10% visibility to trigger
    };

    // Observer Callback
    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;

                // Add class to trigger CSS animation
                el.classList.add('animated');

                // Stop observing if animate-once (default behavior)
                // Use data-once="false" to re-animate on scroll (optional, usually not needed)
                if (el.dataset.once !== 'false') {
                    observer.unobserve(el);
                }
            } else {
                // Optional: Remove class if we want repeat animation
                if (entry.target.dataset.once === 'false') {
                    entry.target.classList.remove('animated');
                }
            }
        });
    }, options);

    // Initial Scan
    const animatables = document.querySelectorAll('[data-animation]');

    animatables.forEach(el => {
        // Apply inline styles for specific overrides
        if (el.dataset.delay) {
            el.style.transitionDelay = `${el.dataset.delay}ms`;
            el.style.animationDelay = `${el.dataset.delay}ms`;
        }
        if (el.dataset.duration) {
            el.style.transitionDuration = `${el.dataset.duration}ms`;
            el.style.animationDuration = `${el.dataset.duration}ms`;
        }

        // Start Observing
        observer.observe(el);
    });
});
