/**
 * Hero Carousel Logic (Event-Driven Transition)
 * Focus: Absolute stability. No black screen. No lag.
 */

class HeroCarousel {
    constructor(selector) {
        this.container = document.querySelector(selector);
        if (!this.container) return;

        // Elements
        this.slides = Array.from(this.container.querySelectorAll('.carousel-slide'));
        this.dots = Array.from(this.container.querySelectorAll('.carousel-dot'));
        this.prevBtn = document.getElementById('hero-prev');
        this.nextBtn = document.getElementById('hero-next');

        // State
        this.activeIndex = 0;
        this.isAnimating = false;
        this.interval = null;
        this.intervalTime = 6000;
        this.safetyTimer = null; // Class-level timer for canceling

        // Init
        this.init();
    }

    init() {
        // Initial Setup: Only the first slide is visible
        this.slides.forEach((slide, index) => {
            if (index === 0) {
                slide.classList.add('active');
                slide.style.display = 'block';
                slide.style.opacity = '1';
                slide.style.zIndex = '20';
            } else {
                slide.classList.remove('active', 'incoming');
                slide.style.display = 'none'; // Performance optimization
                slide.style.opacity = '0';
                slide.style.zIndex = '0';
            }
        });

        this.updateDots(0);

        // Event Listeners
        if (this.nextBtn) this.nextBtn.addEventListener('click', () => {
            this.stopAutoPlay();
            this.next();
            this.startAutoPlay();
        });

        if (this.prevBtn) this.prevBtn.addEventListener('click', () => {
            this.stopAutoPlay();
            this.prev();
            this.startAutoPlay();
        });

        this.dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                if (index !== this.activeIndex && !this.isAnimating) {
                    this.stopAutoPlay();
                    this.goTo(index);
                    this.startAutoPlay();
                }
            });
        });

        // Hover
        this.container.addEventListener('mouseenter', () => this.stopAutoPlay());
        this.container.addEventListener('mouseleave', () => this.startAutoPlay());

        // Visibility API (Memory/Battery fix)
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                this.stopAutoPlay();
            } else {
                // Resume and safety unlock
                this.isAnimating = false;
                this.startAutoPlay();
            }
        });

        // Start Loop
        this.startAutoPlay();
    }

    goTo(index) {
        // 1. Guard Clauses
        if (index === this.activeIndex) return;
        if (this.isAnimating) return; // STRICT LOCK

        this.isAnimating = true;

        // Wrap Index
        if (index >= this.slides.length) index = 0;
        if (index < 0) index = this.slides.length - 1;

        const currentSlide = this.slides[this.activeIndex];
        const nextSlide = this.slides[index];

        // 2. Incoming Phase
        nextSlide.style.display = 'block';
        nextSlide.style.zIndex = '30';
        nextSlide.style.opacity = '0';
        nextSlide.classList.add('incoming');

        // Force Reflow
        void nextSlide.offsetWidth;

        // 3. Animate
        nextSlide.style.transition = 'opacity 1.2s ease-in-out';
        nextSlide.style.opacity = '1';

        // 4. Events with Safety
        const onTransitionEnd = (e) => {
            // Filter: Ignore bubbling events from children (buttons, hovers)
            if (e && e.target !== nextSlide) return;
            if (e && e.propertyName !== 'opacity') return;

            cleanup();
        };

        // Attach Listener
        nextSlide.addEventListener('transitionend', onTransitionEnd);

        // Cleanup Function (Reusable)
        const cleanup = () => {
            // Clear Safety Timer first
            clearTimeout(safetyTimer);

            // Remove Listener (Crucial!)
            nextSlide.removeEventListener('transitionend', onTransitionEnd);

            // Swap States
            // Old Slide: Hide completely (Unmount)
            currentSlide.classList.remove('active');
            currentSlide.style.display = 'none';
            currentSlide.style.opacity = '0';
            currentSlide.style.zIndex = '0';

            // New Slide: Become Active
            nextSlide.classList.remove('incoming');
            nextSlide.classList.add('active');
            nextSlide.style.zIndex = '20';
            nextSlide.style.transition = ''; // Remove inline transition

            // Update State
            this.activeIndex = index;
            this.updateDots(index);

            // Unlock Animation
            this.isAnimating = false;
        };

        // Safety Timeout (Fallback if tab inactive or event missing)
        // 1.2s transition + 0.2s buffer
        const safetyTimer = setTimeout(() => {
            // Manually trigger cleanup if event didn't fire
            cleanup();
        }, 1400);
    }

    next() {
        this.goTo(this.activeIndex + 1);
    }

    prev() {
        this.goTo(this.activeIndex - 1);
    }

    updateDots(index) {
        this.dots.forEach((dot, i) => {
            if (i === index) dot.classList.add('active');
            else dot.classList.remove('active');
        });
    }

    startAutoPlay() {
        if (this.interval) clearInterval(this.interval);
        this.interval = setInterval(() => this.next(), this.intervalTime);
    }

    stopAutoPlay() {
        if (this.interval) clearInterval(this.interval);
    }
}

// Initialize on DOM Ready
document.addEventListener('DOMContentLoaded', () => {
    window.heroCarousel = new HeroCarousel('#sh-hero-slider');
});
