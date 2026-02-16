<?php
function saigonhouse_customize_footer($wp_customize) {
    // =========================================================================
    // 2. Contact Information
    // =========================================================================
    $wp_customize->add_section('saigonhouse_contact', array(
        'title'    => __('Thông tin liên hệ', 'saigonhouse'),
        'priority' => 30,
    ));

    // Hotline Display
    $wp_customize->add_setting('saigonhouse_hotline', array(
        'default'           => '0901.234.567',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('saigonhouse_hotline', array(
        'label'   => __('Hotline hiển thị', 'saigonhouse'),
        'section' => 'saigonhouse_contact',
        'type'    => 'text',
    ));

    // Hotline Action (tel:)
    $wp_customize->add_setting('saigonhouse_hotline_action', array(
        'default'           => '0901234567',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('saigonhouse_hotline_action', array(
        'label'       => __('Số điện thoại gọi (tel:)', 'saigonhouse'),
        'description' => 'Nhập số liền mạch không dấu cách',
        'section'     => 'saigonhouse_contact',
        'type'        => 'text',
    ));

    // Email
    $wp_customize->add_setting('saigonhouse_email', array(
        'default'           => 'contact@saigonhouse.vn',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('saigonhouse_email', array(
        'label'   => __('Email', 'saigonhouse'),
        'section' => 'saigonhouse_contact',
        'type'    => 'email',
    ));

    // Address
    $wp_customize->add_setting('saigonhouse_address', array(
        'default'           => '123 Đường ABC, Quận 1, TP. Hồ Chí Minh',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('saigonhouse_address', array(
        'label'   => __('Địa chỉ', 'saigonhouse'),
        'section' => 'saigonhouse_contact',
        'type'    => 'textarea',
    ));

    // =========================================================================
    // 3. Social Media
    // =========================================================================
    $wp_customize->add_section('saigonhouse_social', array(
        'title'    => __('Mạng xã hội', 'saigonhouse'),
        'priority' => 31,
    ));

    $socials = [
        'facebook' => 'Facebook URL',
        'zalo'     => 'Zalo URL',
        'youtube'  => 'YouTube URL',
        'tiktok'   => 'TikTok URL'
    ];

    foreach ($socials as $key => $label) {
        $setting_id = "saigonhouse_{$key}";
        $wp_customize->add_setting($setting_id, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control($setting_id, array(
            'label'   => $label,
            'section' => 'saigonhouse_social',
            'type'    => 'url',
        ));
    }
}
