<?php
/**
 * Template Name: Gioi Thieu
 * 
 * Company: Công Ty Cổ Phần Xây Dựng SaiGonHouse
 * Layout: Modular Template Parts
 */

get_header();
?>

<!-- 1. Hero Section -->
<?php get_template_part('template-parts/about/hero'); ?>

<!-- 2. About Us (Story) -->
<?php get_template_part('template-parts/about/story'); ?>

<!-- 3. Core Values -->
<?php get_template_part('template-parts/about/values'); ?>

<!-- 4. Introduction (Why Choose Us - Restored Part) -->
<?php get_template_part('template-parts/about/introduction'); ?>

<!-- 5. Team -->
<?php get_template_part('template-parts/about/team'); ?>

<!-- 6. CTA Footer -->
<?php get_template_part('template-parts/about/cta'); ?>

<?php get_footer(); ?>
