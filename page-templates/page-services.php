<?php
/**
 * Template Name: Service Page
 * 
 * Standard layout for Services with Sidebar.
 * 
 * @package SaigonHouse
 */

get_header(); ?>

<!-- Page Header / Breadcrumb Area -->
<div class="bg-gray-50 py-10 border-b border-gray-100">
    <div class="container mx-auto px-4">
        <h1 class="text-2xl md:text-3xl font-black uppercase text-primary tracking-tight"><?php the_title(); ?></h1>
        <div class="text-sm text-gray-400 mt-2 flex items-center gap-2">
            <a href="<?php echo home_url(); ?>" class="hover:text-primary">Trang chủ</a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <span class="text-gray-600"><?php the_title(); ?></span>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="flex flex-col lg:flex-row gap-12">
        
        <!-- Main Content -->
        <main class="w-full lg:w-3/4 order-2 lg:order-1">
            <div class="bg-white rounded-2xl shadow-sm p-6 md:p-10 border border-gray-100 min-h-[400px]">
                <div class="prose prose-lg max-w-none prose-headings:font-bold prose-headings:text-primary prose-a:text-secondary hover:prose-a:text-primary prose-img:rounded-xl">
                    <?php
                    while ( have_posts() ) :
                        the_post();
                        the_content();
                    endwhile;
                    ?>
                </div>

                <!-- Default CTA Block (if content is short) -->
                <div class="mt-12 p-8 bg-gradient-to-br from-primary/5 to-transparent rounded-2xl border border-primary/10 flex flex-col md:flex-row items-center gap-6 text-center md:text-left">
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-primary mb-2">Bạn cần tư vấn chi tiết hơn?</h3>
                        <p class="text-gray-600 text-sm">Đội ngũ kiến trúc sư Saigon House luôn sẵn sàng hỗ trợ giải đáp mọi thắc mắc của bạn 24/7.</p>
                    </div>
                    <a href="<?php echo home_url('/lien-he'); ?>" class="bg-primary text-white font-bold py-3 px-8 rounded-full shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all whitespace-nowrap">
                        Liên Hệ Ngay
                    </a>
                </div>
            </div>
        </main>

        <!-- Sidebar -->
        <aside class="w-full lg:w-1/4 order-1 lg:order-2 space-y-8">
            <!-- Service Menu -->
            <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-100 sticky top-24">
                <h4 class="font-bold text-lg uppercase mb-4 pb-3 border-b border-gray-100 text-gray-800">Dịch Vụ Chính</h4>
                <ul class="space-y-1">
                    <li>
                        <a href="<?php echo home_url('/thiet-ke'); ?>" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 text-gray-600 hover:text-primary transition-all group <?php echo is_page('thiet-ke') ? 'bg-primary/5 text-primary font-bold' : ''; ?>">
                            <i data-lucide="pen-tool" class="w-4 h-4 text-gray-400 group-hover:text-primary"></i>
                            Thiết kế kiến trúc
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo home_url('/xay-nha-phan-tho'); ?>" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 text-gray-600 hover:text-primary transition-all group <?php echo is_page('xay-nha-phan-tho') ? 'bg-primary/5 text-primary font-bold' : ''; ?>">
                            <i data-lucide="hammer" class="w-4 h-4 text-gray-400 group-hover:text-primary"></i>
                            Xây nhà phần thô
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo home_url('/xay-nha-tron-goi'); ?>" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 text-gray-600 hover:text-primary transition-all group <?php echo is_page('xay-nha-tron-goi') ? 'bg-primary/5 text-primary font-bold' : ''; ?>">
                            <i data-lucide="home" class="w-4 h-4 text-gray-400 group-hover:text-primary"></i>
                            Xây nhà trọn gói
                        </a>
                    </li>
                     <li>
                        <a href="<?php echo home_url('/du-toan'); ?>" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 text-gray-600 hover:text-primary transition-all group <?php echo is_page('du-toan') ? 'bg-primary/5 text-primary font-bold' : ''; ?>">
                            <i data-lucide="calculator" class="w-4 h-4 text-gray-400 group-hover:text-primary"></i>
                            Dự toán online
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Hotline Widget -->
            <div class="bg-gradient-to-br from-secondary to-orange-400 p-6 rounded-2xl shadow-lg text-white text-center">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 backdrop-blur-sm">
                    <i data-lucide="phone-call" class="w-6 h-6 text-white"></i>
                </div>
                <h4 class="font-bold text-lg mb-1">Hỗ Trợ Tư Vấn</h4>
                <p class="text-white/80 text-sm mb-4">Hotline 24/7 (Zalo/Call)</p>
                <a href="tel:0961868968" class="block bg-white text-secondary font-black py-3 rounded-xl hover:bg-gray-50 transition-colors text-xl">
                    0961.868.968
                </a>
            </div>
        </aside>
    </div>
</div>

<?php get_footer(); ?>
