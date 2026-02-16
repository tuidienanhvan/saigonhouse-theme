<?php
/**
 * Template Part: Footer Company Info (Logo + Socials)
 * 
 * @package SaigonHouse
 */

$contact = saigonhouse_get_contact_info();
?>
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <div class="h-16 bg-white rounded-lg px-4 py-2 inline-block">
            <?php
            if (has_custom_logo()) {
                $custom_logo_id = get_theme_mod( 'custom_logo' );
                $logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
                echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . get_bloginfo( 'name' ) . '" class="h-full w-auto object-contain">';
            } else {
                ?>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.svg" alt="<?php echo esc_attr($contact['company_name']); ?>" class="h-full w-auto object-contain">
                <?php
            }
            ?>
        </div>
    </div>
    <p class="text-gray-400 text-sm leading-relaxed">
        <?php echo esc_html($contact['company_full']); ?>
    </p>
    <div class="flex gap-3">
        <?php if($fb = get_theme_mod('saigonhouse_facebook', $contact['facebook'])): ?>
        <a href="<?php echo esc_url($fb); ?>" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-[#1877F2] transition-all hover:-translate-y-1 group border border-white/10">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-gray-400 group-hover:text-white transition-colors"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
        </a>
        <?php endif; ?>
        <?php if($yt = get_theme_mod('saigonhouse_youtube', $contact['youtube'])): ?>
        <a href="<?php echo esc_url($yt); ?>" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-[#FF0000] transition-all hover:-translate-y-1 group border border-white/10">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-gray-400 group-hover:text-white transition-colors"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/></svg>
        </a>
        <?php endif; ?>
    </div>
</div>
