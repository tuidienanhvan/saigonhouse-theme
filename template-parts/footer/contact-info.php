<?php
/**
 * Template Part: Footer Contact Info
 * 
 * @package SaigonHouse
 */

$contact = saigonhouse_get_contact_info();
?>
<div>
    <h3 class="text-lg font-bold mb-6 text-secondary uppercase tracking-wide">LIÊN HỆ</h3>
    <ul class="space-y-6 text-gray-400 text-sm">
        <?php foreach ($contact['addresses'] as $branch) : ?>
        <!-- Address: <?php echo esc_html($branch['name']); ?> -->
        <li class="flex gap-4 group">
            <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center shrink-0 border border-gray-700 group-hover:border-secondary/50 group-hover:bg-secondary/10 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 group-hover:text-secondary transition-colors"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <div>
                <strong class="block text-white text-base mb-1 group-hover:text-secondary transition-colors"><?php echo esc_html($branch['name']); ?></strong>
                <span class="leading-relaxed block opacity-80"><?php echo esc_html($branch['address']); ?></span>
            </div>
        </li>
        <?php endforeach; ?>

        <!-- Phone -->
        <li class="flex gap-4 group">
            <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center shrink-0 border border-gray-700 group-hover:border-secondary/50 group-hover:bg-secondary/10 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 group-hover:text-secondary transition-colors"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </div>
            <div>
                <span class="block">Hotline: <strong class="text-white text-lg group-hover:text-secondary transition-colors"><?php echo esc_html($contact['hotline']); ?></strong></span>
                <span class="block text-xs opacity-60">Tel: <?php echo esc_html($contact['tel']); ?></span>
            </div>
        </li>
        
        <!-- Email -->
        <li class="flex gap-4 group">
            <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center shrink-0 border border-gray-700 group-hover:border-secondary/50 group-hover:bg-secondary/10 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 group-hover:text-secondary transition-colors"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            </div>
            <div class="space-y-1">
                <a href="mailto:<?php echo esc_attr($contact['email_primary']); ?>" class="block hover:text-secondary transition-colors font-medium text-white"><?php echo esc_html($contact['email_primary']); ?></a>
                <a href="mailto:<?php echo esc_attr($contact['email_secondary']); ?>" class="block hover:text-white transition-colors text-xs"><?php echo esc_html($contact['email_secondary']); ?></a>
            </div>
        </li>
        
        <!-- Website/MST -->
        <li class="flex gap-4 group">
            <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center shrink-0 border border-gray-700 group-hover:border-secondary/50 group-hover:bg-secondary/10 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 group-hover:text-secondary transition-colors"><circle cx="12" cy="12" r="10"/><line x1="2" x2="22" y1="12" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </div>
            <div>
                <a href="<?php echo esc_url($contact['website']); ?>" class="block hover:text-secondary transition-colors mb-1 font-medium text-white"><?php echo esc_html($contact['website']); ?></a>
                <span class="block text-xs opacity-50 uppercase tracking-widest">MST: <?php echo esc_html($contact['mst']); ?></span>
            </div>
        </li>
    </ul>
</div>
