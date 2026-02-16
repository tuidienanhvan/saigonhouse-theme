<?php
/**
 * Template part for Pricing Page CTA.
 * 
 * @package SaigonHouse
 */
?>
<section id="contact" class="py-20 bg-gray-900 relative overflow-hidden">
    <!-- Background Decor -->
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1503387762-592deb58ef4e?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-10 mix-blend-overlay"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/80 to-transparent"></div>

    <div class="container mx-auto px-4 relative z-10 text-center">
        <h2 class="text-3xl md:text-5xl font-black text-white mb-6">Bạn Cần Báo Giá Chi Tiết Hơn?</h2>
        <p class="text-xl text-gray-400 mb-10 max-w-2xl mx-auto">
            Mỗi ngôi nhà là một tác phẩm riêng biệt. Hãy dùng công cụ dự toán online của chúng tôi hoặc liên hệ trực tiếp để được tư vấn miễn phí.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="<?php echo home_url('/du-toan-chi-phi'); ?>" class="w-full sm:w-auto px-8 py-4 bg-primary text-white font-bold rounded-xl hover:bg-green-600 transition-colors shadow-lg shadow-primary/30 flex items-center justify-center gap-2">
                <i data-lucide="calculator" class="w-5 h-5"></i>
                Tính Dự Toán Online
            </a>
            
            <?php 
                $hotline_action = get_theme_mod('saigonhouse_hotline_action', '0901234567');
                $hotline = get_theme_mod('saigonhouse_hotline', '0901.234.567');
            ?>
            <a href="tel:<?php echo esc_attr($hotline_action); ?>" class="w-full sm:w-auto px-8 py-4 bg-white/10 text-white font-bold rounded-xl hover:bg-white/20 transition-colors border border-white/20 backdrop-blur-sm flex items-center justify-center gap-2">
                <i data-lucide="phone" class="w-5 h-5"></i>
                Gọi Ngay: <?php echo esc_html($hotline); ?>
            </a>
        </div>
    </div>
</section>
