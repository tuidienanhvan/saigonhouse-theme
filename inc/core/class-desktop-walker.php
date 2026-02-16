<?php
/**
 * Desktop Menu Walker
 * Handles default WP Menu with Tailwind Dropdown Styles
 */
class SaigonHouse_Desktop_Walker extends Walker_Nav_Menu {

    private $is_megamenu = false;

    // Sub-menu (<ul>)
    function start_lvl( &$output, $depth = 0, $args = null ) {
        // WIDTH Logic:
        // Normal: w-[260px]
        // Mega (2 cols): w-[600px]
        $width_class = $this->is_megamenu ? 'w-[600px]' : 'w-[260px]';
        
        $output .= '<div class="desktop-dropdown absolute top-full left-0 ' . $width_class . ' bg-white shadow-xl rounded-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 z-50 overflow-hidden text-left origin-top-left">';
        
        // Arrow Tip
        $output .= '<div class="arrow-tip absolute top-0 left-6 w-4 h-4 bg-white border-t border-l border-gray-100 transform rotate-45 -translate-y-1/2"></div>';
        
        // Inner UL
        // GRID Logic:
        // Normal: block
        // Mega: grid grid-cols-2 gap-x-2
        $grid_class = $this->is_megamenu ? 'grid grid-cols-2 gap-x-2 p-2' : 'block py-2';
        
        $output .= '<ul class="relative bg-white ' . $grid_class . '">';
    }

    function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= "</ul></div>";
        $this->is_megamenu = false; // Reset
    }

    // Element (<li>)
    function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);

        // --- TOP LEVEL ---
        if ( $depth === 0 ) {
            
            // Check for Mega Menu Candidates based on Title
            // You can also add a CSS class 'mega-menu' in WP Admin to trigger this manually.
            $is_long_menu = (
                strpos($item->title, 'Thiết Kế') !== false || 
                strpos($item->title, 'Cẩm Nang') !== false ||
                in_array('mega-menu', $classes)
            );
            
            if ($is_long_menu) {
                $this->is_megamenu = true;
            }

            // Standard Group Relative
            $output .= '<li class="group relative h-full flex items-center px-1">';
            
            $output .= '<a href="' . $item->url . '" class="px-2 lg:px-2 xl:px-3 py-2 text-[12px] lg:text-[13px] font-bold text-gray-700 hover:text-primary transition-colors flex items-center gap-0.5 uppercase tracking-wider whitespace-nowrap">';
            $output .= $item->title;
            
            if ($has_children) {
                $output .= '<span class="transition-transform duration-300 group-hover:rotate-180 inline-block"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5 opacity-60 group-hover:opacity-100"><path d="m6 9 6 6 6-6"/></svg></span>';
            }
            
            $output .= '</a>';
        } 
        // --- SUB MENUS ---
        else {
            $output .= '<li class="block border-b border-gray-50 last:border-0">';
            $output .= '<a href="' . $item->url . '" class="block px-5 py-2.5 text-sm font-medium text-gray-600 hover:text-primary hover:bg-green-50/50 transition-colors relative truncate">';
            $output .= $item->title;
            $output .= '</a>';
        }
    }
    
    function end_el( &$output, $item, $depth = 0, $args = null ) {
        $output .= "</li>";
    }
}
