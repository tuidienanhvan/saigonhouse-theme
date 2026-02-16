<?php
/**
 * Template Part: Desktop Navigation
 * 
 * @package SaigonHouse
 */

?>
<nav class="hidden lg:flex flex-1 items-center justify-center" style="margin-left: 60px;">
    <?php
    if (has_nav_menu('primary')) {
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'flex items-center justify-between w-full flex-nowrap',
            'item_spacing'   => 'discard',
            'walker'         => new SaigonHouse_Desktop_Walker(),
        ));
    }
    ?>
</nav>
