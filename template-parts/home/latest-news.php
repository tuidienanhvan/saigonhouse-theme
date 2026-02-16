<?php
/**
 * Template Part: Latest News
 * 
 * Grid of 3 latest posts.
 */
?>
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-end mb-12" data-aos="fade-up">
            <div>
                <span class="text-primary font-bold tracking-wider uppercase text-sm mb-2 block">Cẩm Nang Xây Dựng</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Tin Tức & <span class="text-primary">Sự Kiện</span></h2>
            </div>
            <a href="<?php echo get_permalink(get_option('page_for_posts')); ?>" class="hidden md:inline-flex items-center gap-2 text-primary font-bold hover:text-secondary transition-colors">
                Xem tất cả
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $news_query = new WP_Query(array(
                'post_type' => 'post',
                'posts_per_page' => 3,
                'ignore_sticky_posts' => 1
            ));

            if ($news_query->have_posts()) :
                while ($news_query->have_posts()) : $news_query->the_post();
            ?>
                <article class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col h-full" data-aos="fade-up">
                    <div class="relative overflow-hidden aspect-[4/3]">
                        <a href="<?php the_permalink(); ?>">
                            <?php if (has_post_thumbnail()) : ?>
                                <img src="<?php the_post_thumbnail_url('large'); ?>" alt="<?php the_title(); ?>" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                            <?php else : ?>
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                    <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                            <?php endif; ?>
                        </a>
                        <!-- Date Badge -->
                        <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-4 py-2 rounded-lg shadow-md">
                            <span class="block text-xl font-bold text-primary leading-none text-center"><?php echo get_the_date('d'); ?></span>
                            <span class="block text-xs uppercase font-bold text-gray-500 leading-none text-center mt-1"><?php echo get_the_date('M'); ?></span>
                        </div>
                    </div>
                    
                    <div class="p-6 flex flex-col flex-grow">
                        <!-- Categories -->
                        <div class="mb-3">
                            <?php
                            $categories = get_the_category();
                            if ($categories) :
                                echo '<a href="' . get_category_link($categories[0]->term_id) . '" class="text-xs font-bold text-primary bg-primary/10 px-3 py-1 rounded-full hover:bg-primary hover:text-white transition-colors">' . $categories[0]->name . '</a>';
                            endif;
                            ?>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition-colors line-clamp-2">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        
                        <div class="text-gray-500 mb-6 text-sm line-clamp-3">
                            <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                        </div>
                        
                        <div class="mt-auto pt-6 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-sm text-gray-500 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                <?php echo get_the_author(); ?>
                            </span>
                            <a href="<?php the_permalink(); ?>" class="text-secondary font-bold text-sm hover:text-secondary-dark flex items-center gap-1">
                                Đọc tiếp
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                            </a>
                        </div>
                    </div>
                </article>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
        
        <div class="text-center mt-12 md:hidden">
            <a href="<?php echo get_permalink(get_option('page_for_posts')); ?>" class="inline-flex items-center gap-2 px-8 py-3 bg-white border-2 border-primary text-primary font-bold rounded-xl hover:bg-primary hover:text-white transition-all shadow-md hover:shadow-lg">
                Xem tất cả tin tức
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
            </a>
        </div>
    </div>
</section>
