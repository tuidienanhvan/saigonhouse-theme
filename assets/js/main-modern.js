/**
 * SaigonHouse Modern Stack (Pure Vanilla JS + CSS Animations)
 * Stack: Tailwind v4 + Lucide Icons + SwiperJS
 * No React, No Framer Motion - 100% PHP-friendly
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Initialize Lucide Icons
    if (window.lucide) {
        window.lucide.createIcons();
    }

    // 2. Native Sticky Header Logic (Performance Optimized)
    const header = document.getElementById('main-header');
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('bg-white/95', 'backdrop-blur-md', 'shadow-sm');
                header.classList.remove('bg-transparent');
            } else {
                header.classList.remove('bg-white/95', 'backdrop-blur-md', 'shadow-sm');
                header.classList.add('bg-transparent');
            }
        });
    }

    // 3. Mobile Sidebar Logic
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileClose = document.getElementById('mobile-menu-close');
    const mobileOverlay = document.getElementById('mobile-sidebar-overlay');
    const mobileSidebar = document.getElementById('mobile-sidebar');

    function toggleSidebar(show) {
        if (!mobileSidebar || !mobileOverlay) return;
        if (show) {
            mobileSidebar.classList.remove('translate-x-full');
            mobileOverlay.classList.remove('opacity-0', 'pointer-events-none');
            document.body.classList.add('overflow-hidden');
        } else {
            mobileSidebar.classList.add('translate-x-full');
            mobileOverlay.classList.add('opacity-0', 'pointer-events-none');
            document.body.classList.remove('overflow-hidden');
        }
    }

    if (mobileToggle) mobileToggle.addEventListener('click', () => toggleSidebar(true));
    if (mobileClose) mobileClose.addEventListener('click', () => toggleSidebar(false));
    if (mobileOverlay) mobileOverlay.addEventListener('click', () => toggleSidebar(false));

    // 4. Hero Carousel Logic (Pure CSS Animations)
    const slides = document.querySelectorAll('.carousel-slide');
    const indicators = document.querySelectorAll('.carousel-indicator');
    let currentSlide = 0;
    let slideInterval;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.add('hidden');
            indicators[i]?.classList.remove('bg-white');
            indicators[i]?.classList.add('bg-white/50');
        });
        slides[index].classList.remove('hidden');
        indicators[index]?.classList.add('bg-white');
        indicators[index]?.classList.remove('bg-white/50');
        currentSlide = index;

        // Trigger CSS animations on slide elements
        const slide = slides[index];
        const elements = slide.querySelectorAll('.animate-in-slide');
        elements.forEach((el, idx) => {
            // Reset animation by removing and re-adding class
            el.style.opacity = '0';
            el.style.transform = 'translateY(2rem)';
            el.style.animation = 'none';

            // Force reflow
            void el.offsetWidth;

            // Re-apply animation with staggered delay
            const delay = parseFloat(el.style.animationDelay) || (idx * 0.2);
            el.style.animation = `slide-in 0.8s cubic-bezier(0.16, 1, 0.3, 1) ${delay}s forwards`;
        });
    }

    function nextSlide() {
        let next = (currentSlide + 1) % slides.length;
        showSlide(next);
    }

    if (slides.length > 0) {
        showSlide(0);
        slideInterval = setInterval(nextSlide, 5000);

        indicators.forEach((ind, i) => {
            ind.addEventListener('click', () => {
                clearInterval(slideInterval);
                showSlide(i);
                slideInterval = setInterval(nextSlide, 5000);
            });
        });
    }

    // 5. Gallery Tab Switching Logic (Pure Vanilla JS)
    const tabContainers = document.querySelectorAll('#townhouse-tabs, #villa-tabs');

    tabContainers.forEach(container => {
        const buttons = container.querySelectorAll('.sh-tab-btn');
        const galleryGrid = container.parentElement.querySelector('#townhouse-gallery, #villa-gallery');

        if (!galleryGrid) return;

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                const targetCat = btn.dataset.tab;

                // Update button states
                buttons.forEach(b => {
                    b.classList.remove('active', 'bg-primary', 'text-white');
                    b.classList.add('bg-gray-100', 'text-gray-600');
                });
                btn.classList.add('active', 'bg-primary', 'text-white');
                btn.classList.remove('bg-gray-100', 'text-gray-600');

                // Filter gallery items with CSS animation
                const items = galleryGrid.querySelectorAll('.sh-gallery-item');
                items.forEach((item, idx) => {
                    const itemCat = item.dataset.category;
                    if (itemCat === targetCat) {
                        item.classList.remove('hidden');
                        // Staggered fade-in animation
                        item.style.opacity = '0';
                        item.style.transform = 'translateY(20px) scale(0.95)';
                        setTimeout(() => {
                            item.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                            item.style.opacity = '1';
                            item.style.transform = 'translateY(0) scale(1)';
                        }, idx * 50);
                    } else {
                        item.classList.add('hidden');
                    }
                });
            });
        });
    });

    // 6. Scroll Reveal Animation (Intersection Observer)
    const scrollElements = document.querySelectorAll('.scroll-reveal');

    if (scrollElements.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target); // Only animate once
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        scrollElements.forEach(el => observer.observe(el));
    }

    // 7. Legacy Tab Switching Logic (for other sections using data-tab-target)
    const tabButtons = document.querySelectorAll('[data-tab-target]');

    if (tabButtons.length > 0) {
        tabButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const target = btn.dataset.tabTarget;
                const container = btn.closest('[data-tab-container]');

                if (!container) return;

                // Update Buttons State
                const buttons = container.querySelectorAll('[data-tab-target]');
                buttons.forEach(b => {
                    if (b === btn) {
                        b.classList.remove('text-gray-600', 'bg-transparent', 'hover:bg-gray-100');
                        b.classList.add('bg-secondary/10', 'text-secondary', 'hover:bg-secondary', 'hover:!text-white');
                    } else {
                        b.classList.add('text-gray-600', 'bg-transparent', 'hover:bg-gray-100');
                        b.classList.remove('bg-secondary/10', 'text-secondary', 'hover:bg-secondary', 'hover:!text-white');
                    }
                });

                // Filter Content
                const contentGroup = container.getAttribute('data-tab-group');
                const contents = document.querySelectorAll(`[data-tab-group="${contentGroup}"] .sh-tab-item`);

                contents.forEach(item => {
                    const itemCat = item.dataset.category;
                    if (target === 'all' || itemCat === target) {
                        item.classList.remove('hidden');
                        item.classList.remove('animate-in-fade');
                        void item.offsetWidth;
                        item.classList.add('animate-in-fade');

                        item.addEventListener('animationend', () => {
                            item.classList.remove('animate-in-fade');
                        }, { once: true });

                    } else {
                        item.classList.add('hidden');
                        item.classList.remove('animate-in-fade');
                    }
                });
            });
        });
    }

    // 8. Init Cleanup for Prerendered Animations
    document.querySelectorAll('.animate-in-fade').forEach(el => {
        el.addEventListener('animationend', () => {
            el.classList.remove('animate-in-fade');
        }, { once: true });
    });
});
