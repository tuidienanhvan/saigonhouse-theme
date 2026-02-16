<?php
/**
 * Centralized Contact Information
 * 
 * All contact data in ONE place for easy maintenance.
 * Usage: $contact = saigonhouse_get_contact_info();
 * 
 * @package SaigonHouse
 */

if (!defined('ABSPATH')) exit;

/**
 * Get all contact information
 */
function saigonhouse_get_contact_info() {
    return [
        // Company Info
        'company_name'    => 'SAIGON HOUSE',
        'company_full'    => 'CÔNG TY THIẾT KẾ THI CÔNG XÂY DỰNG DÂN DỤNG & CÔNG NGHIỆP',
        'slogan'          => 'Kiến tạo không gian bền vững',
        'mst'             => '0312453728',
        
        // Primary Contact
        'hotline'         => '0961 868 968',
        'hotline_raw'     => '0961868968', // For tel: links
        'tel'             => '0961 868 968',
        
        // Emails
        'email_primary'   => 'thietkexaynhaviet@gmail.com',
        'email_secondary' => 'lienhe@saigon.house',
        
        // Website
        'website'         => 'http://saigon.house',
        
        // Social
        'zalo'            => 'https://zalo.me/0961868968',
        'facebook'        => '#',
        'youtube'         => '#',
        
        // Addresses (Multiple Branches)
        'addresses' => [
            'hcm' => [
                'name'    => 'Trụ sở TP.Hồ Chí Minh',
                'address' => '23D Nguyên Hồng, Phường 1, Quận Gò Vấp',
                'is_hq'   => true,
            ],
            'dong_nai' => [
                'name'    => 'Chi nhánh Đồng Nai',
                'address' => '799 Phạm Văn Thuận, P.Tam Hiệp, Biên Hòa Đồng Nai',
                'is_hq'   => false,
            ],
            'binh_duong' => [
                'name'    => 'Chi nhánh Bình Dương',
                'address' => '80 Đông Minh, P.Đông hòa, Tx.Dĩ An, TP.Bình Dương',
                'is_hq'   => false,
            ],
        ],
    ];
}

/**
 * Helper: Get single contact field
 */
function saigonhouse_contact($key, $default = '') {
    $info = saigonhouse_get_contact_info();
    return isset($info[$key]) ? $info[$key] : $default;
}

/**
 * Helper: Get formatted phone link
 */
function saigonhouse_phone_link() {
    return 'tel:' . saigonhouse_contact('hotline_raw');
}

/**
 * Helper: Get primary email link
 */
function saigonhouse_email_link() {
    return 'mailto:' . saigonhouse_contact('email_primary');
}
