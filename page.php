<?php
/**
 * The template for displaying all single pages
 *
 * @package SaigonHouse
 */

get_header();
?>

<div class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        <!-- Main Content -->
        <div class="lg:col-span-8">
            <?php
            while (have_posts()) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header mb-8">
                        <h1 class="text-3xl md:text-4xl font-black text-primary mb-6"><?php the_title(); ?></h1>
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="mb-8 rounded-2xl overflow-hidden shadow-lg">
                                <?php the_post_thumbnail('large', array('class' => 'w-full h-auto object-cover')); ?>
                            </div>
                        <?php endif; ?>
                    </header>

                    <div class="entry-content text-gray-700 leading-relaxed space-y-4 prose prose-lg max-w-none">
                        <?php the_content(); ?>
                    </div>
                </article>
                <?php
            endwhile;
            ?>
        </div>

        <!-- Sidebar (Optional) -->
        <div class="lg:col-span-4 space-y-8">
            <div class="bg-gray-50 p-8 rounded-3xl shadow-sm border border-gray-100 sticky top-24">
                <h4 class="text-xl font-bold mb-6 text-gray-800 border-b border-gray-200 pb-2">Dịch vụ nổi bật</h4>
                <ul class="space-y-3">
                    <li><a href="#" class="block text-gray-600 hover:text-primary transition-colors font-medium hover:translate-x-1 transform duration-200">&rsaquo; Xây nhà trọn gói</a></li>
                    <li><a href="#" class="block text-gray-600 hover:text-primary transition-colors font-medium hover:translate-x-1 transform duration-200">&rsaquo; Thiết kế kiến trúc</a></li>
                    <li><a href="#" class="block text-gray-600 hover:text-primary transition-colors font-medium hover:translate-x-1 transform duration-200">&rsaquo; Xin phép xây dựng</a></li>
                </ul>
                
                <hr class="my-8 border-gray-200">
                
                <h4 class="text-xl font-bold mb-4 text-gray-800">Liên hệ tư vấn</h4>
                <p class="text-sm text-gray-500 mb-6">Gọi ngay để được tư vấn miễn phí giải pháp xây dựng tối ưu cho ngôi nhà của bạn.</p>
                <?php 
                 $hotline_action = get_theme_mod('saigonhouse_hotline_action', '0901234567');
                 $hotline = get_theme_mod('saigonhouse_hotline', '0901.234.567');
                ?>
                <a href="tel:<?php echo esc_attr($hotline_action); ?>" class="w-full bg-primary text-white font-bold py-4 rounded-xl flex items-center justify-center gap-2 hover:bg-secondary transition-colors shadow-lg shadow-primary/30">
                    <i data-lucide="phone" class="w-5 h-5"></i> <?php echo esc_html($hotline); ?>
                </a>
            </div>
        </div>
    </div>
</div>

<?php
get_footer();
