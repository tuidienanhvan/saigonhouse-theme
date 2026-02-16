<?php
/**
 * Mobile Menu Walker
 * Styles the mobile menu as an Accordion:
 * - Parent: Green Header (Clickable + Toggle Button)
 * - Child: HIDDEN by default (Slides down)
 */
class SaigonHouse_Mobile_Walker extends Walker_Nav_Menu {
    
    // Sub-menu (<ul>) - Hidden by default for Accordion
    function start_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '<ul class="sub-menu hidden flex flex-col w-full bg-white border-b border-primary/10 transition-all duration-300">';
    }

    function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= "</ul>";
    }

    // Element (<li>)
    function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes); // Standard WP class
        
        // --- TOP LEVEL (Parents) ---
        if ( $depth === 0 ) {
            $output .= '<li class="w-full mb-0 group">';
            
            // Container - White bg, subtle border
            $output .= '<div class="flex items-center justify-between w-full bg-white border-b border-gray-100">';
            
            // Link - Dark text, bold, uppercase
            $output .= '<a href="' . $item->url . '" class="flex-1 font-bold text-gray-800 uppercase py-4 px-5 text-[13px] md:text-sm tracking-wide hover:text-primary transition-colors">';
            $output .= $item->title;
            $output .= '</a>';
            
            // Toggle Button (Only if has children)
            if ($has_children) {
                // Add class 'mobile-submenu-toggle' for JS handling
                $output .= '<button class="mobile-submenu-toggle p-4 text-gray-400 hover:text-primary hover:bg-gray-50 transition-colors focus:outline-none h-full bg-transparent border-0 cursor-pointer border-l border-gray-50">';
                $output .= '<i data-lucide="chevron-down" class="w-5 h-5 transition-transform duration-300"></i>';
                $output .= '</button>';
            }
            
            $output .= '</div>';
        } 
        // --- CHILDREN (Sub-items) ---
        else {
            $output .= '<li class="w-full border-l-2 border-transparent hover:border-primary/20">';
            $output .= '<a href="' . $item->url . '" class="flex items-center w-full py-3 pl-8 pr-4 text-gray-500 hover:text-primary hover:bg-gray-50 transition-colors gap-3">';
            // Dot Icon instead of chevron for cleaner look
            $output .= '<span class="w-1.5 h-1.5 rounded-full bg-gray-300 group-hover:bg-primary transition-colors"></span>';
            $output .= '<span class="text-[13px] font-medium">' . $item->title . '</span>';
            $output .= '</a>';
        }
    }
    
    function end_el( &$output, $item, $depth = 0, $args = null ) {
        $output .= "</li>\n";
    }
}
