<?php
/**
 * SaigonHouse Theme Customizer
 *
 * @package SaigonHouse
 */

// Load separate customizer files
// Load separate customizer files
require get_template_directory() . '/inc/customizer/colors.php';
require get_template_directory() . '/inc/customizer/footer.php';
require get_template_directory() . '/inc/customizer/front-page.php'; // Re-enabled (Kirki)
require get_template_directory() . '/inc/customizer/top-bar.php'; 

function saigonhouse_customize_register($wp_customize) {
    // Call functions from sub-files
    saigonhouse_customize_colors($wp_customize);
    saigonhouse_customize_footer($wp_customize);
    // saigonhouse_customize_front_page is called via add_action in the file itself for Kirki compatibility
    saigonhouse_customize_top_bar($wp_customize);
}
add_action('customize_register', 'saigonhouse_customize_register');

/**
 * Output CSS Variables for Tailwind v4
 */
function saigonhouse_customizer_css() {
    $primary = get_theme_mod('saigonhouse_color_primary', '#159c57'); // Updated green
    $secondary = get_theme_mod('saigonhouse_color_secondary', '#f39c12');
    ?>
    <!-- Google Fonts: Be Vietnam Pro -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100&display=swap" rel="stylesheet">
    
    <style type="text/tailwindcss">
        @theme {
            --color-primary: <?php echo esc_attr($primary); ?>;
            --color-secondary: <?php echo esc_attr($secondary); ?>;
            --color-dark: #1a1a1a;
            
            --font-sans: "Be Vietnam Pro", sans-serif;
            --font-display: "Be Vietnam Pro", sans-serif;
            
            --animate-fade-in: fade-in 0.5s ease-in-out;
            --animate-slide-up: slide-up 0.5s ease-out;
        }
        
        /* Custom Keyframes */
        @keyframes fade-in {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slide-up {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Global Utilities */
        .container {
            @apply mx-auto px-4 max-w-[1280px]; 
        }
    </style>
    <?php
}
add_action('wp_head', 'saigonhouse_customizer_css');
