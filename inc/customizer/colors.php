<?php
function saigonhouse_customize_colors($wp_customize) {
    // =========================================================================
    // 1. Colors
    // =========================================================================
    $wp_customize->add_section('saigonhouse_colors', array(
        'title'    => __('Màu sắc chủ đạo', 'saigonhouse'),
        'priority' => 20,
    ));

    // Primary Color (Green)
    $wp_customize->add_setting('saigonhouse_color_primary', array(
        'default'           => '#159c57',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'saigonhouse_color_primary', array(
        'label'   => __('Màu chính (Primary)', 'saigonhouse'),
        'section' => 'saigonhouse_colors',
    )));

    // Secondary Color (Orange)
    $wp_customize->add_setting('saigonhouse_color_secondary', array(
        'default'           => '#f39c12',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'saigonhouse_color_secondary', array(
        'label'   => __('Màu phụ (Secondary)', 'saigonhouse'),
        'section' => 'saigonhouse_colors',
    )));
}
