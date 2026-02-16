<?php
/**
 * Template Part: Logo
 * 
 * @package SaigonHouse
 */

$contact = saigonhouse_get_contact_info();
?>
<div class="logo-wrapper shrink-0">
    <?php if (has_custom_logo()) {
        the_custom_logo();
    } else { ?>
        <a href="<?php echo home_url(); ?>" class="flex items-center gap-2 group">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.svg" alt="SaigonHouse" class="h-12 md:h-14 lg:h-16 w-auto object-contain group-hover:scale-105 transition-transform">
            <div class="block">
                <span class="block text-primary font-black uppercase text-lg md:text-2xl lg:text-3xl leading-none tracking-tight"><?php echo esc_html($contact['company_name']); ?></span>
                <span class="block text-gray-600 font-medium font-sans text-xs md:text-sm lg:text-base leading-tight mt-0.5"><?php echo esc_html($contact['slogan']); ?></span>
            </div>
        </a>
    <?php } ?>
</div>
