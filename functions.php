<?php
/**
 * SaiGonHouse Theme Functions
 * Optimized & Organized
 */

// ============================================================================
// 1. THEME SETUP
// ============================================================================
function saigonhouse_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('editor-styles');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    
    add_theme_support('custom-logo', [
        'height' => 80, 'width' => 200, 'flex-height' => true, 'flex-width' => true,
    ]);

    add_editor_style('style.css'); // Syncs frontend styles to editor

    register_nav_menus(['primary' => __('Primary Menu', 'saigonhouse')]);
}
add_action('after_setup_theme', 'saigonhouse_setup');

// ============================================================================
// 2. SCRIPTS & STYLES
// ============================================================================
function saigonhouse_scripts() {
    $uri = get_template_directory_uri();
    
    // Core Styles
    wp_enqueue_style('tailwind', $uri . '/assets/css/tailwind.css', [], '4.0.0');
    wp_enqueue_style('google-font', 'https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,100..900;1,100..900&display=swap');
    wp_enqueue_style('theme-style', get_stylesheet_uri(), ['tailwind'], '2.4');
    
    // AOS (Animations)
    wp_enqueue_style('aos', $uri . '/assets/css/aos_custom.css', [], '1.0');
    wp_enqueue_script('aos', $uri . '/assets/js/aos.js', [], '1.0', true);

    // Main Logic
    wp_enqueue_script('main-modern', $uri . '/assets/js/main-modern.js', [], '1.2', true);
    wp_enqueue_script('hero-carousel', $uri . '/assets/js/hero-carousel.js', [], '1.0', true);

    // Data for JS
    wp_localize_script('main-modern', 'SH_DATA', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'home_url' => home_url(),
        'theme_uri' => $uri
    ]);

    // Force Font via CSS Variables
    wp_add_inline_style('google-font', ':root{--font-body:"Be Vietnam Pro",sans-serif;--font-heading:"Be Vietnam Pro",sans-serif}body{font-family:var(--font-body)}h1,h2,h3,h4,h5,h6,.font-sans{font-family:var(--font-heading)!important}');
}
add_action('wp_enqueue_scripts', 'saigonhouse_scripts');

// ============================================================================
// 3. INCLUDES (Clean & Grouped)
// ============================================================================
$inc = get_template_directory() . '/inc/';

// Config & Helpers
require $inc . 'config/contact-info.php';
require $inc . 'core/auto-setup.php';

// Navigation Walkers
require_once $inc . 'core/class-mobile-walker.php';
require_once $inc . 'core/class-desktop-walker.php';

// Admin / SEO
require $inc . 'customizer/init.php';
require $inc . 'admin/front-page-meta.php';
require $inc . 'seo/seo-functions.php';
require $inc . 'seo/schema-markup.php';

// ============================================================================
// 4. ADMIN & UTILITIES
// ============================================================================

/**
 * FIX: Ensure 'Publish' box is always visible (prevents user hiding it)
 */
add_action('admin_init', function() {
    if (!$uid = get_current_user_id()) return;
    if (!get_option('page_on_front')) return;
    
    $hidden_key = 'metaboxhidden_page';
    $hidden = get_user_meta($uid, $hidden_key, true);
    if (is_array($hidden) && in_array('submitdiv', $hidden)) {
        update_user_meta($uid, $hidden_key, array_diff($hidden, ['submitdiv']));
    }
});

/**
 * AUTO: Enforce Site Title
 */
add_action('init', function() {
    if (get_option('blogname') !== 'SaiGonHouse') {
        update_option('blogname', 'SaiGonHouse');
        update_option('blogdescription', 'Kiến tạo không gian bền vững');
    }
});

/**
 * Admin Dashboard (Direct Access via /saigon-admin)
 */
add_action('template_redirect', function() {
    $req = $_SERVER['REQUEST_URI'] ?? '';
    if (strpos($req, '/saigon-admin') !== false) {
        $file = get_stylesheet_directory() . '/admin-dashboard.php';
        if (file_exists($file)) { require_once $file; exit; }
    }
});
