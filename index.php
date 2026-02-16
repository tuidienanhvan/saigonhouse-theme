<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 */

get_header(); ?>

<section class="py-5 bg-light" style="margin-top: 80px;">
    <div class="container py-5">
        <?php if ( have_posts() ) : ?>
            <div class="row g-4">
                <?php while ( have_posts() ) : the_post(); ?>
                    <div class="col-lg-8 mx-auto">
                        <article id="post-<?php the_ID(); ?>" <?php post_class('card shadow-sm border-0 mb-4'); ?>>
                            <div class="card-body p-4">
                                <h2 class="card-title fw-bold mb-3">
                                    <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark hover-primary"><?php the_title(); ?></a>
                                </h2>
                                <div class="text-muted small mb-3">
                                    <?php echo get_the_date(); ?>
                                </div>
                                <div class="card-text text-secondary opacity-75">
                                    <?php the_excerpt(); ?>
                                </div>
                                <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary mt-3">Đọc tiếp</a>
                            </div>
                        </article>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <div class="row mt-5">
                <div class="col-12 text-center">
                    <?php
                    the_posts_pagination( array(
                        'prev_text' => '<i data-lucide="chevron-left" style="width:16px;"></i>',
                        'next_text' => '<i data-lucide="chevron-right" style="width:16px;"></i>',
                    ) );
                    ?>
                </div>
            </div>

        <?php else : ?>
            <div class="text-center py-5">
                <h2 class="fw-bold mb-3">Không tìm thấy nội dung</h2>
                <p class="text-muted">Xin lỗi, nội dung bạn tìm kiếm không tồn tại.</p>
                <a href="<?php echo home_url(); ?>" class="btn btn-primary">Về trang chủ</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
