<?php
/**
 * The Sidebar containing the main widget area.
 *
 * @package SaigonHouse
 */
?>

<aside class="w-full lg:w-4/12 flex-shrink-0 space-y-8">
    
    <!-- Widget: CTAs (Báo giá / Dự toán) -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden transform transition hover:-translate-y-1">
        <div class="bg-primary px-6 py-4">
            <h3 class="text-white font-bold uppercase text-lg flex items-center gap-2">
                <i data-lucide="calculator" class="w-5 h-5"></i> Tiện Ích
            </h3>
        </div>
        <div class="p-6 space-y-4">
            <a href="<?php echo home_url('/du-toan'); ?>" class="block bg-gradient-to-r from-secondary to-orange-500 text-white font-bold text-center py-4 rounded-xl shadow-lg hover:shadow-orange-500/30 transition-all uppercase tracking-wide">
                <i data-lucide="zap" class="w-4 h-4 inline-block mb-1 mr-1"></i> Dự Toán Nhanh
            </a>
            
            <a href="<?php echo home_url('/bang-gia'); ?>" class="block bg-white border-2 border-primary text-primary font-bold text-center py-3 rounded-xl hover:bg-primary hover:text-white transition-all uppercase">
                <i data-lucide="tag" class="w-4 h-4 inline-block mb-1 mr-1"></i> Bảng Giá Xây Dựng
            </a>

            <a href="<?php echo home_url('/mau-nha'); ?>" class="block bg-gray-100 text-gray-700 font-bold text-center py-3 rounded-xl hover:bg-gray-200 transition-all">
                <i data-lucide="layout" class="w-4 h-4 inline-block mb-1 mr-1"></i> Mẫu Nhà Đẹp
            </a>
        </div>
    </div>

    <!-- Widget: Support Hotline -->
    <div class="bg-gradient-to-br from-red-600 to-red-700 rounded-2xl shadow-xl text-white p-8 relative overflow-hidden group">
        <div class="absolute -right-6 -bottom-6 text-white/10 transform rotate-12 group-hover:scale-110 transition-transform duration-500">
            <i data-lucide="phone-call" class="w-32 h-32"></i>
        </div>
        <h3 class="text-xl font-bold uppercase mb-2 relative z-10">Tư Vấn Miễn Phí</h3>
        <p class="text-white/80 text-sm mb-6 relative z-10">Hỗ trợ 24/7, giải đáp mọi thắc mắc về xây dựng.</p>
        
        <a href="tel:0901234567" class="inline-flex items-center gap-3 bg-white text-red-600 font-black text-2xl px-6 py-3 rounded-full shadow-lg hover:scale-105 transition-transform relative z-10">
            <i data-lucide="phone" class="w-6 h-6 fill-current"></i> 0901.234.567
        </a>
        
        <div class="mt-6 flex gap-3 relative z-10">
            <a href="https://zalo.me/0901234567" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 rounded-lg text-center text-sm transition-colors">
                Chat Zalo
            </a>
            <a href="#" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg text-center text-sm transition-colors">
                Messenger
            </a>
        </div>
    </div>

    <!-- Widget: Recent Posts -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
            <h3 class="text-gray-800 font-bold uppercase text-lg border-l-4 border-primary pl-3">
                Bài Viết Mới
            </h3>
        </div>
        <div class="divide-y divide-gray-100">
            <?php
            // Custom Loop for Sidebar
            $sidebar_query = new WP_Query(array(
                'posts_per_page' => 5,
                'ignore_sticky_posts' => 1
            ));

            if ($sidebar_query->have_posts()) :
                while ($sidebar_query->have_posts()) : $sidebar_query->the_post();
            ?>
            <a href="<?php the_permalink(); ?>" class="flex gap-4 p-4 hover:bg-gray-50 transition-colors group">
                <div class="w-20 h-20 flex-shrink-0 rounded-lg overflow-hidden bg-gray-200 relative">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('thumbnail', array('class' => 'w-full h-full object-cover group-hover:scale-110 transition-transform duration-500')); ?>
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <i data-lucide="image" class="w-8 h-8"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="flex-1">
                    <h4 class="text-gray-800 font-bold text-sm leading-snug group-hover:text-primary transition-colors line-clamp-3">
                        <?php the_title(); ?>
                    </h4>
                    <span class="text-xs text-gray-500 mt-2 block">
                        <i data-lucide="calendar" class="w-3 h-3 inline-block mr-1"></i> <?php echo get_the_date(); ?>
                    </span>
                </div>
            </a>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
    
    <!-- Sticky Banner on Scroll (Optional) -->
    <div class="sticky top-24">
         <div class="bg-primary rounded-2xl p-6 text-center text-white shadow-xl">
             <h3 class="font-black uppercase text-xl mb-2">Đăng Ký Tư Vấn</h3>
             <p class="text-sm text-white/80 mb-4">Để lại thông tin, chúng tôi sẽ gọi lại ngay!</p>
             <form class="space-y-3">
                 <input type="text" placeholder="Họ tên của bạn" class="w-full px-4 py-2 rounded-lg text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-secondary">
                 <input type="text" placeholder="Số điện thoại" class="w-full px-4 py-2 rounded-lg text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-secondary">
                 <button class="w-full bg-secondary text-white font-bold py-2 rounded-lg hover:bg-orange-600 transition-colors">Gửi Yêu Cầu</button>
             </form>
         </div>
    </div>

</aside>
