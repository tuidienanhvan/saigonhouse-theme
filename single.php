<?php
/**
 * The template for displaying all single posts
 *
 * @package SaigonHouse
 */

get_header();
?>

<!-- Breadcrumbs Section -->
<nav class="bg-gray-50 border-b border-gray-200 py-4" aria-label="Breadcrumb">
    <div class="container mx-auto px-4">
        <ol class="flex items-center gap-2 text-sm text-gray-500 overflow-x-auto whitespace-nowrap" itemscope itemtype="https://schema.org/BreadcrumbList">
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a href="<?php echo home_url(); ?>" class="hover:text-primary flex items-center gap-1" itemprop="item">
                    <i data-lucide="home" class="w-4 h-4" aria-hidden="true"></i> <span itemprop="name">Trang chủ</span>
                </a>
                <meta itemprop="position" content="1">
            </li>
            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400" aria-hidden="true"></i>
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a href="<?php echo home_url('/tin-tuc'); ?>" class="hover:text-primary" itemprop="item">
                    <span itemprop="name">Tin Tức</span>
                </a>
                <meta itemprop="position" content="2">
            </li>
            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400" aria-hidden="true"></i>
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <span class="text-gray-800 font-medium truncate max-w-[200px] md:max-w-md" itemprop="name"><?php the_title(); ?></span>
                <meta itemprop="position" content="3">
            </li>
        </ol>
    </div>
</nav>

<div class="container mx-auto px-4 py-8 md:py-16">
    <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">
        
        <!-- Main Content Area (66%) -->
        <main class="w-full lg:w-8/12">
            <?php
            while (have_posts()) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> itemscope itemtype="https://schema.org/Article">
                    
                    <!-- Title -->
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-black text-gray-900 mb-6 leading-tight" itemprop="headline">
                        <?php the_title(); ?>
                    </h1>

                    <!-- Meta Info -->
                    <div class="flex items-center flex-wrap gap-4 text-gray-500 text-sm font-medium mb-8 pb-8 border-b border-gray-100">
                        <span class="flex items-center gap-2 bg-gray-100 px-3 py-1 rounded-full">
                            <i data-lucide="calendar" class="w-4 h-4" aria-hidden="true"></i> 
                            <time itemprop="datePublished" datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
                        </span>
                        <meta itemprop="dateModified" content="<?php echo get_the_modified_date('c'); ?>">
                        <span class="flex items-center gap-2 text-primary" itemprop="author" itemscope itemtype="https://schema.org/Person">
                            <i data-lucide="user" class="w-4 h-4" aria-hidden="true"></i> 
                            <span itemprop="name"><?php the_author(); ?></span>
                        </span>
                        <span class="flex items-center gap-2 text-primary">
                            <i data-lucide="eye" class="w-4 h-4" aria-hidden="true"></i> <?php echo 100 + rand(10, 500); ?> lượt xem
                        </span>
                    </div>

                    <!-- Intro / Excerpt (Optional) -->
                    <?php if (has_excerpt()): ?>
                        <div class="text-lg md:text-xl font-medium text-gray-700 italic border-l-4 border-primary pl-6 mb-10 py-2">
                            <?php the_excerpt(); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Table of Content (Auto Generated) -->
                    <div id="toc-container" class="bg-gray-50 rounded-2xl p-6 mb-10 border border-gray-200 hidden">
                        <h3 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                            <i data-lucide="list" class="w-5 h-5 text-primary"></i> Nội dung bài viết
                        </h3>
                        <ul id="toc-list" class="space-y-2 text-gray-600 text-sm font-medium marker:text-primary list-disc pl-5">
                            <!-- JS will inject headings here -->
                        </ul>
                    </div>
    
                    <!-- Main Content -->
                    <div id="post-content" class="entry-content text-gray-800 text-base md:text-lg leading-loose space-y-6 
                        prose prose-lg max-w-none 
                        prose-headings:font-bold prose-headings:text-dark prose-headings:scroll-mt-24
                        prose-h2:text-2xl md:prose-h2:text-3xl prose-h2:mt-12 prose-h2:border-l-4 prose-h2:border-primary prose-h2:pl-4
                        prose-h3:text-xl md:prose-h3:text-2xl 
                        prose-p:text-justify
                        prose-a:text-primary prose-a:font-bold prose-a:no-underline hover:prose-a:underline
                        prose-img:rounded-2xl prose-img:shadow-lg prose-img:mx-auto prose-img:w-full
                        prose-blockquote:bg-gray-50 prose-blockquote:border-l-primary prose-blockquote:p-6 prose-blockquote:rounded-r-xl prose-blockquote:not-italic prose-blockquote:font-medium text-gray-700">
                        <?php the_content(); ?>
                    </div>
    
                    <!-- Tags -->
                    <?php
                    $tags = get_the_tags();
                    if ($tags) : ?>
                        <div class="mt-12 pt-8 border-t border-gray-100">
                            <div class="flex items-center gap-2 flex-wrap">
                                <i data-lucide="tag" class="w-5 h-5 text-gray-400"></i>
                                <?php foreach($tags as $tag): ?>
                                    <a href="<?php echo get_tag_link($tag->term_id); ?>" class="bg-gray-100 hover:bg-primary hover:text-white px-3 py-1 rounded text-sm text-gray-600 transition-colors">#<?php echo $tag->name; ?></a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Author Box -->
                    <div class="mt-12 bg-gray-50 p-6 md:p-8 rounded-2xl flex flex-col md:flex-row items-center md:items-start gap-6 text-center md:text-left">
                        <div class="w-20 h-20 rounded-full bg-gray-200 overflow-hidden shrink-0 border-4 border-white shadow-md">
                            <?php echo get_avatar(get_the_author_meta('ID'), 200, '', '', ['class' => 'w-full h-full object-cover']); ?>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-lg mb-2">Tác giả: <?php the_author(); ?></h4>
                            <p class="text-sm text-gray-600 mb-4"><?php echo get_the_author_meta('description') ?: 'Chuyên gia tư vấn thiết kế và xây dựng tại Saigon House. Luôn cập nhật những xu hướng kiến trúc mới nhất.'; ?></p>
                            <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>" class="text-secondary font-bold text-sm hover:underline">Xem tất cả bài viết</a>
                        </div>
                    </div>

                    <!-- Related Posts -->
                    <div class="mt-16">
                        <h3 class="text-2xl font-black text-gray-900 mb-8 border-l-4 border-secondary pl-4">Bài Viết Liên Quan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <?php
                            $related = new WP_Query(array(
                                'category__in' => wp_get_post_categories(get_the_ID()),
                                'post__not_in' => array(get_the_ID()),
                                'posts_per_page' => 2,
                                'ignore_sticky_posts' => 1
                            ));
                            if( $related->have_posts() ) { 
                                while( $related->have_posts() ) { 
                                    $related->the_post(); ?>
                                    <a href="<?php the_permalink(); ?>" class="group block bg-white border border-gray-100 rounded-2xl overflow-hidden hover:shadow-xl transition-all hover:-translate-y-1">
                                        <div class="aspect-video bg-gray-100 overflow-hidden">
                                            <?php if (has_post_thumbnail()) { the_post_thumbnail('medium', ['class' => 'w-full h-full object-cover group-hover:scale-110 transition-transform duration-700']); } ?>
                                        </div>
                                        <div class="p-5">
                                            <h4 class="font-bold text-gray-900 group-hover:text-primary transition-colors line-clamp-2 mb-2"><?php the_title(); ?></h4>
                                            <span class="text-xs text-gray-500"><?php echo get_the_date(); ?></span>
                                        </div>
                                    </a>
                            <?php }
                                wp_reset_postdata();
                            } ?>
                        </div>
                    </div>
                </article>
                <?php
            endwhile;
            ?>
        </main>

        <!-- Sidebar (33%) -->
        <?php get_sidebar(); ?>
        
    </div>
</div>

<!-- Inline JS for T.O.C -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const content = document.getElementById('post-content');
    const tocList = document.getElementById('toc-list');
    const tocContainer = document.getElementById('toc-container');
    
    if (!content || !tocList) return;

    // Find all H2 and H3
    const headings = content.querySelectorAll('h2, h3');
    
    if (headings.length > 0) {
        tocContainer.classList.remove('hidden');
        
        headings.forEach((heading, index) => {
            // Create ID if missing
            if (!heading.id) {
                heading.id = 'heading-' + index;
            }
            
            const li = document.createElement('li');
            const a = document.createElement('a');
            a.href = '#' + heading.id;
            a.innerText = heading.innerText;
            a.className = 'hover:text-secondary transition-colors block py-0.5';
            
            // Indent H3
            if (heading.tagName === 'H3') {
                li.className = 'ml-4 list-square';
            }
            
            li.appendChild(a);
            tocList.appendChild(li);
        });
    }
});
</script>

<?php
get_footer();
