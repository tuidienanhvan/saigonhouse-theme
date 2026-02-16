<?php
/**
 * Template Part: Top Bar (Marquee)
 * 
 * @package SaigonHouse
 */

$contact = saigonhouse_get_contact_info();
?>
<div class="bg-primary text-white text-xs md:text-sm py-2 overflow-hidden relative border-t border-white/10 shadow-sm">
    <div class="container mx-auto px-4 flex items-center justify-between">
        <div class="w-full md:w-2/3 overflow-hidden whitespace-nowrap mask-linear-fade">
            <div class="animate-marquee font-medium flex items-center gap-8">
                <?php
                // Get dynamic values
                $lines = [];
                for ($i = 1; $i <= 4; $i++) {
                    $text = get_theme_mod('saigonhouse_top_bar_line_' . $i);
                    // Set defaults if not set yet (for fresh install)
                    if ($text === false) {
                        $defaults = [
                            1 => 'Chào mừng kỷ niệm 15 năm thành lập Kiến Trúc Saigon House!',
                            2 => 'Giảm ngay 50% phí thiết kế khi thi công trọn gói.',
                            3 => 'Top 10 Thương Hiệu Uy Tín 2024',
                            4 => ''
                        ];
                        $text = isset($defaults[$i]) ? $defaults[$i] : '';
                    }
                    if (!empty($text)) {
                        $lines[] = $text;
                    }
                }
                
                // Always show Hotline & Email at the end
                $hotline = get_theme_mod('saigonhouse_contact_hotline', '0901.234.567');
                $email = get_theme_mod('saigonhouse_contact_email', 'hello@saigon.house'); 
                
                // Icons mapping (optional randomization or fixed)
                $icons = ['party-popper', 'gift', 'trophy', 'star'];

                // Output Marquee Lines
                foreach ($lines as $index => $line) : 
                    $icon = isset($icons[$index]) ? $icons[$index] : 'star';
                ?>
                    <span><i data-lucide="<?php echo $icon; ?>" class="w-4 h-4 inline-block mb-1"></i> <?php echo esc_html($line); ?></span>
                <?php endforeach; ?>

                <!-- Fixed Contact Info -->
                <span><i data-lucide="phone" class="w-4 h-4 inline-block mb-1"></i> Hotline: <?php echo esc_html($contact['hotline']); ?></span>
                <span><i data-lucide="mail" class="w-4 h-4 inline-block mb-1"></i> <?php echo esc_html($contact['email_primary']); ?></span>
            </div>
        </div>
        <div class="hidden md:flex items-center gap-3">
             <!-- Search Form -->
             <form role="search" method="get" class="flex items-center bg-black/10 rounded-full px-3 py-1 focus-within:bg-white transition-all w-40 lg:w-56" action="<?php echo home_url( '/' ); ?>">
                 <input type="search" class="bg-transparent border-0 outline-none w-full text-xs text-white placeholder-white/80 focus:text-gray-900 focus:placeholder-gray-400 px-2 placeholder:font-medium" placeholder="Tìm kiếm..." value="<?php echo get_search_query(); ?>" name="s" />
                 <button type="submit" class="text-white hover:text-white/80 focus-within:text-primary transition-colors p-0.5">
                     <i data-lucide="search" class="w-3.5 h-3.5"></i>
                 </button>
             </form>

             <!-- Contact Button -->
             <a href="<?php echo home_url('/lien-he'); ?>" class="flex items-center gap-1.5 bg-white text-primary px-4 py-1 rounded-full font-bold text-xs hover:bg-yellow-400 hover:text-primary transition-all shadow-sm whitespace-nowrap">
                 <span>LIÊN HỆ NGAY</span>
                 <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
             </a>
        </div>
    </div>
</div>
