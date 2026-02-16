<?php
/**
 * Template Part: Footer Floating Buttons
 * 
 * @package SaigonHouse
 */

$contact = saigonhouse_get_contact_info();
?>
<div class="fixed bottom-4 right-4 md:bottom-8 md:right-8 z-50 flex flex-col gap-3 items-center">
    
    <!-- 1. Back to Top (Scroll Progress) -->
    <a href="#" id="back-to-top" class="relative w-12 h-12 rounded-full bg-white shadow-lg items-center justify-center hidden opacity-0 transition-opacity duration-300 group z-50">
        <!-- Progress Circle -->
        <svg class="absolute inset-0 w-full h-full -rotate-90 pointer-events-none" viewBox="0 0 36 36">
            <path class="text-gray-100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="2" />
            <path id="scroll-progress-circle" class="text-primary transition-all duration-100 ease-out" stroke-dasharray="100, 100" stroke-dashoffset="100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
        </svg>
        
        <!-- Arrow Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-primary relative z-10 group-hover:-translate-y-1 transition-transform">
            <path d="m18 15-6-6-6 6"/>
        </svg>
    </a>

    <!-- 2. Phone Button (Red) -->
    <a href="tel:<?php echo esc_attr($contact['hotline_raw']); ?>" class="w-12 h-12 rounded-full bg-[#ff0000] flex items-center justify-center shadow-lg hover:scale-110 transition-transform animate-bounce group relative z-50 overflow-hidden">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-white fill-current"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        <div class="absolute inset-0 rounded-full border-2 border-white opacity-20 animate-ping"></div>
    </a>

    <!-- 3. Zalo Button (Custom Image) -->
    <a href="<?php echo esc_url($contact['zalo']); ?>" target="_blank" class="w-12 h-12 rounded-full bg-white flex items-center justify-center shadow-lg hover:scale-110 transition-transform group overflow-hidden">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/zalo-icon.png" alt="Chat Zalo" class="w-full h-full object-cover">
    </a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const backToTop = document.getElementById('back-to-top');
    const progressCircle = document.getElementById('scroll-progress-circle');
    
    if (backToTop && progressCircle) {
        window.addEventListener('scroll', () => {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrollPercent = scrollTop / docHeight;
            const drawLength = 100 * scrollPercent;
            
            // Update Circle Stroke
            progressCircle.style.strokeDashoffset = 100 - drawLength;
            
            // Toggle Visibility
            if (scrollTop > 100) {
                backToTop.classList.remove('hidden', 'opacity-0');
                backToTop.classList.add('flex', 'opacity-100');
            } else {
                backToTop.classList.add('hidden', 'opacity-0');
                backToTop.classList.remove('flex', 'opacity-100');
            }
        });

        // Smooth Scroll
        backToTop.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});
</script>
