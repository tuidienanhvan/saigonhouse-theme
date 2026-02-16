<?php
/**
 * Footer Template
 * 
 * Slim orchestrator using template parts.
 * 
 * @package SaigonHouse
 */
?>
<footer class="bg-gray-900 text-white pt-20 pb-10 border-t border-gray-800" role="contentinfo" itemscope itemtype="https://schema.org/WPFooter">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            
            <!-- Company Info (Logo + Socials) -->
            <?php get_template_part('template-parts/footer/company-info'); ?>

            <!-- Quick Links (Services + Support) -->
            <?php get_template_part('template-parts/footer/quick-links'); ?>

            <!-- Contact Info (Addresses + Phone + Email) -->
            <?php get_template_part('template-parts/footer/contact-info'); ?>

        </div>

        <!-- Copyright -->
        <?php get_template_part('template-parts/footer/copyright'); ?>
    </div>
</footer>

<!-- Floating Action Buttons -->
<?php get_template_part('template-parts/footer/floating-buttons'); ?>

<!-- Back to Top Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('back-to-top');
    if (!btn) return;
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            btn.classList.remove('opacity-0', 'pointer-events-none');
        } else {
            btn.classList.add('opacity-0', 'pointer-events-none');
        }
    });
    
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});
</script>

<!-- Mobile Menu Toggle Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('mobile-menu-toggle');
    const close = document.getElementById('mobile-menu-close');
    const sidebar = document.getElementById('mobile-sidebar');
    const overlay = document.getElementById('mobile-sidebar-overlay');
    
    function openMenu() {
        sidebar.classList.remove('translate-x-full');
        overlay.classList.remove('opacity-0', 'pointer-events-none');
        document.body.style.overflow = 'hidden';
    }
    
    function closeMenu() {
        sidebar.classList.add('translate-x-full');
        overlay.classList.add('opacity-0', 'pointer-events-none');
        document.body.style.overflow = '';
    }
    
    if (toggle) toggle.addEventListener('click', openMenu);
    if (close) close.addEventListener('click', closeMenu);
    if (overlay) overlay.addEventListener('click', closeMenu);
});
</script>

<!-- Lucide Icons Init -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>

<?php wp_footer(); ?>
</body>
</html>
