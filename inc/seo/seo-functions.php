<?php
/**
 * SEO Functions Module
 * 
 * Centralized SEO helper functions for Saigon House theme.
 * 
 * @package SaigonHouse
 */

// Prevent direct access
if (!defined('ABSPATH')) exit;

/**
 * Get SEO meta description
 * Priority: Custom meta > Excerpt > Auto-generated from content
 */
function sh_seo_get_description($max_length = 160) {
    if (is_front_page() || is_home()) {
        $desc = get_bloginfo('description');
        if (empty($desc)) {
            $desc = 'Saigon House - Công ty thiết kế và xây dựng nhà uy tín hàng đầu. Chuyên thiết kế biệt thự, nhà phố, xây nhà trọn gói với hơn 15 năm kinh nghiệm.';
        }
        return $desc;
    }
    
    if (is_singular()) {
        global $post;
        // Check for custom meta first
        $custom_desc = get_post_meta($post->ID, '_sh_seo_description', true);
        if (!empty($custom_desc)) {
            return wp_trim_words($custom_desc, 30, '...');
        }
        
        // Use excerpt
        if (has_excerpt()) {
            return wp_trim_words(get_the_excerpt(), 30, '...');
        }
        
        // Auto-generate from content
        $content = strip_tags(get_the_content());
        return wp_trim_words($content, 30, '...');
    }
    
    if (is_category() || is_tag() || is_tax()) {
        $desc = term_description();
        if (!empty($desc)) {
            return wp_trim_words(strip_tags($desc), 30, '...');
        }
        return 'Khám phá các bài viết về ' . single_term_title('', false) . ' tại Saigon House.';
    }
    
    if (is_archive()) {
        return 'Tin tức và bài viết mới nhất từ Saigon House - Chuyên gia thiết kế và xây dựng nhà.';
    }
    
    return get_bloginfo('description');
}

/**
 * Get canonical URL
 */
function sh_seo_get_canonical() {
    if (is_front_page()) {
        return home_url('/');
    }
    
    if (is_singular()) {
        return get_permalink();
    }
    
    if (is_category() || is_tag() || is_tax()) {
        return get_term_link(get_queried_object());
    }
    
    if (is_post_type_archive()) {
        return get_post_type_archive_link(get_post_type());
    }
    
    if (is_author()) {
        return get_author_posts_url(get_queried_object_id());
    }
    
    if (is_date()) {
        if (is_day()) {
            return get_day_link(get_query_var('year'), get_query_var('monthnum'), get_query_var('day'));
        }
        if (is_month()) {
            return get_month_link(get_query_var('year'), get_query_var('monthnum'));
        }
        if (is_year()) {
            return get_year_link(get_query_var('year'));
        }
    }
    
    return home_url($_SERVER['REQUEST_URI']);
}

/**
 * Get SEO title
 */
function sh_seo_get_title() {
    $site_name = get_bloginfo('name');
    $separator = ' | ';
    
    if (is_front_page()) {
        return $site_name . ' - Thiết Kế & Xây Dựng Nhà Uy Tín';
    }
    
    if (is_singular()) {
        return get_the_title() . $separator . $site_name;
    }
    
    if (is_category() || is_tag() || is_tax()) {
        return single_term_title('', false) . $separator . $site_name;
    }
    
    if (is_archive()) {
        return get_the_archive_title() . $separator . $site_name;
    }
    
    if (is_search()) {
        return 'Tìm kiếm: ' . get_search_query() . $separator . $site_name;
    }
    
    if (is_404()) {
        return 'Trang không tồn tại' . $separator . $site_name;
    }
    
    return wp_title($separator, false, 'right') . $site_name;
}

/**
 * Get Open Graph image
 */
function sh_seo_get_og_image() {
    // Singular: Use featured image
    if (is_singular() && has_post_thumbnail()) {
        return get_the_post_thumbnail_url(null, 'large');
    }
    
    // Category/Tax: Check for term image (if ACF installed)
    if ((is_category() || is_tax()) && function_exists('get_field')) {
        $term_image = get_field('category_image', get_queried_object());
        if ($term_image) {
            return $term_image['url'];
        }
    }
    
    // Fallback: Custom logo or default OG image
    $custom_logo_id = get_theme_mod('custom_logo');
    if ($custom_logo_id) {
        return wp_get_attachment_image_url($custom_logo_id, 'full');
    }
    
    // Default fallback image
    return get_template_directory_uri() . '/assets/images/og-default.jpg';
}

/**
 * Output all SEO meta tags
 */
function sh_seo_output_meta_tags() {
    $description = sh_seo_get_description();
    $canonical = sh_seo_get_canonical();
    $title = sh_seo_get_title();
    $og_image = sh_seo_get_og_image();
    $site_name = get_bloginfo('name');
    
    // Determine OG type
    $og_type = is_singular('post') ? 'article' : 'website';
    ?>

<!-- SEO Meta Tags - Saigon House Theme -->
<meta name="description" content="<?php echo esc_attr($description); ?>">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<link rel="canonical" href="<?php echo esc_url($canonical); ?>">

<!-- Open Graph / Facebook -->
<meta property="og:locale" content="vi_VN">
<meta property="og:type" content="<?php echo esc_attr($og_type); ?>">
<meta property="og:title" content="<?php echo esc_attr($title); ?>">
<meta property="og:description" content="<?php echo esc_attr($description); ?>">
<meta property="og:url" content="<?php echo esc_url($canonical); ?>">
<meta property="og:site_name" content="<?php echo esc_attr($site_name); ?>">
<meta property="og:image" content="<?php echo esc_url($og_image); ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<?php if (is_singular('post')): ?>
<meta property="article:published_time" content="<?php echo get_the_date('c'); ?>">
<meta property="article:modified_time" content="<?php echo get_the_modified_date('c'); ?>">
<meta property="article:author" content="<?php echo get_the_author(); ?>">
<?php endif; ?>

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo esc_attr($title); ?>">
<meta name="twitter:description" content="<?php echo esc_attr($description); ?>">
<meta name="twitter:image" content="<?php echo esc_url($og_image); ?>">

<!-- Additional SEO -->
<meta name="author" content="Saigon House">
<meta name="geo.region" content="VN-SG">
<meta name="geo.placename" content="Ho Chi Minh City">
<?php
}
add_action('wp_head', 'sh_seo_output_meta_tags', 1);
