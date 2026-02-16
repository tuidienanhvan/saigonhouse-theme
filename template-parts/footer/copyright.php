<?php
/**
 * Template Part: Footer Copyright
 * 
 * @package SaigonHouse
 */

$contact = saigonhouse_get_contact_info();
?>
<div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-gray-500 text-sm">
    <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html($contact['company_name']); ?>. All rights reserved.</p>
    <div class="flex gap-4">
        <a href="<?php echo home_url('/chinh-sach-bao-mat'); ?>" class="hover:text-secondary transition-colors">Chính sách bảo mật</a>
        <a href="<?php echo home_url('/dieu-khoan-su-dung'); ?>" class="hover:text-secondary transition-colors">Điều khoản sử dụng</a>
    </div>
</div>
