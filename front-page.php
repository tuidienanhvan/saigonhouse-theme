<?php
/**
 * Front Page Template
 * 
 * Slim orchestrator using template parts.
 * Features SwiperJS Hero Carousel.
 * 
 * @package SaigonHouse
 */

get_header(); ?>

<!-- 1. Hero Carousel (SwiperJS) -->
<?php get_template_part('template-parts/home/hero-carousel'); ?>

<!-- 2. Service Links (Formerly Pricing) -->
<?php get_template_part('template-parts/home/service-links'); ?>

<!-- 3. Villa Designs -->
<?php get_template_part('template-parts/home/villa-designs'); ?>

<!-- 4. Townhouse Designs -->
<?php get_template_part('template-parts/home/townhouse-designs'); ?>

<!-- 5. Work Process -->
<?php get_template_part('template-parts/home/work-process'); ?>

<!-- 6. Featured Projects -->
<?php get_template_part('template-parts/home/featured-projects'); ?>

<!-- 7. Testimonials (Video) -->
<?php get_template_part('template-parts/home/testimonials'); ?>

<!-- 8. Customer Reviews (Text) -->
<?php get_template_part('template-parts/home/customer-reviews'); ?>

<!-- 9. Latest News -->
<?php get_template_part('template-parts/home/latest-news'); ?>

<?php get_footer(); ?>
