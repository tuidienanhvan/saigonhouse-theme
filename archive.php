<?php
/**
 * The template for displaying archive pages
 *
 * @package SaigonHouse
 */

get_header();
?>

<div class="bg-gray-50 py-16 mb-16 relative overflow-hidden" role="banner">
    <div class="absolute inset-0 bg-primary/5"></div>
    <div class="container mx-auto px-4 relative z-10">
        <h1 class="text-4xl lg:text-5xl font-black text-primary mb-4"><?php the_archive_title(); ?></h1>
        <?php if(get_the_archive_description()): ?>
            <div class="text-gray-600 text-lg max-w-2xl"><?php the_archive_description(); ?></div>
        <?php endif; ?>
    </div>
</div>

<main class="container mx-auto px-4 pb-24" role="main" aria-label="Danh sách bài viết">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <div class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col h-full">
                    <div class="relative h-60 overflow-hidden">
                        <a href="<?php the_permalink(); ?>">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium_large', array('class' => 'w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700')); ?>
                            <?php else : ?>
                                <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                                    <i data-lucide="image" class="w-12 h-12 text-gray-300"></i>
                                </div>
                            <?php endif; ?>
                        </a>
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/90 backdrop-blur px-3 py-1 rounded-lg text-xs font-bold text-gray-800 shadow-sm">
                                <?php echo get_the_date(); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="p-8 flex-1 flex flex-col">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 leading-tight group-hover:text-primary transition-colors">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>
                        <p class="text-gray-500 text-sm line-clamp-3 mb-6 flex-1 text-justify">
                            <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                        </p>
                        <a href="<?php the_permalink(); ?>" class="inline-flex items-center text-primary font-bold text-sm group-hover:translate-x-2 transition-transform">
                            Xem chi tiết <i data-lucide="arrow-right" class="w-4 h-4 ml-2"></i>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>

            <!-- Pagination -->
            <div class="col-span-full mt-12 flex justify-center">
                <nav class="flex gap-2" aria-label="Phân trang bài viết">
                    <?php
                    echo paginate_links(array(
                        'mid_size'  => 2,
                        'prev_text' => '<i data-lucide="chevron-left" class="w-5 h-5"></i>',
                        'next_text' => '<i data-lucide="chevron-right" class="w-5 h-5"></i>',
                        'type'      => 'list',
                        'class'     => 'pagination-tailwind' // We will target generated standard WP classes via CSS or just accept simple list
                    ));
                    ?>
                </nav>
            </div>
            <style>
                .pagination-tailwind ul { display: flex; gap: 0.5rem; }
                .pagination-tailwind li { list-style: none; }
                .pagination-tailwind a, .pagination-tailwind span {
                    display: flex; align-items: center; justify-content: center;
                    width: 40px; height: 40px; border-radius: 999px;
                    background: white; border: 1px solid #e5e7eb;
                    color: #374151; font-weight: 600; text-decoration: none;
                    transition: all 0.2s;
                }
                .pagination-tailwind a:hover, .pagination-tailwind span.current {
                    background-color: var(--color-primary);
                    color: white; border-color: var(--color-primary);
                }
            </style>

        <?php else : ?>
            <div class="col-span-full text-center py-20">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-6">
                    <i data-lucide="folder-open" class="w-10 h-10 text-gray-400"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Chưa có bài viết</h3>
                <p class="text-gray-500 mb-6">Chuyên mục này hiện tại chưa có bài viết nào.</p>
                <a href="<?php echo home_url(); ?>" class="inline-block bg-primary text-white font-bold py-3 px-8 rounded-xl hover:bg-secondary transition-colors">Về trang chủ</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
