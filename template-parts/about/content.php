<?php
/**
 * Template Part: About Page Content
 * 
 * Displays the main editor content for the About page.
 */
?>
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <?php
        while (have_posts()) :
            the_post();
            if (get_the_content()) {
                ?>
                <div class="entry-content text-gray-700 leading-relaxed space-y-4 prose prose-lg max-w-4xl mx-auto bg-white p-8 md:p-12 rounded-2xl shadow-sm">
                    <?php the_content(); ?>
                </div>
                <?php
            }
        endwhile;
        ?>
    </div>
</section>
