<?php
/**
 * Front Page Customizer (Kirki Integration)
 * 
 * Defines sections for Hero, Pricing, Testimonials, etc.
 *
 * @package SaigonHouse
 */

function saigonhouse_customize_front_page($wp_customize) {
    if (!class_exists('Kirki')) {
        return;
    }

    Kirki::add_config('saigonhouse_theme_config', [
        'capability'    => 'edit_theme_options',
        'option_type'   => 'theme_mod',
    ]);

    // PANEL: HOME PAGE
    Kirki::add_panel('saigonhouse_home_panel', [
        'priority'    => 31,
        'title'       => esc_html__('Trang Chủ (Home)', 'saigonhouse'),
        'description' => esc_html__('Tùy chỉnh các thành phần trang chủ.', 'saigonhouse'),
    ]);

    // ==========================================
    // SECTION: HERO SLIDER
    // ==========================================
    Kirki::add_section('saigonhouse_home_hero', [
        'title'          => esc_html__('Hero Slider', 'saigonhouse'),
        'panel'          => 'saigonhouse_home_panel',
        'priority'       => 10,
    ]);

    Kirki::add_field('saigonhouse_theme_config', [
        'type'        => 'repeater',
        'label'       => esc_html__('Danh sách Slides', 'saigonhouse'),
        'section'     => 'saigonhouse_home_hero',
        'priority'    => 10,
        'row_label'   => [
            'type'  => 'field',
            'value' => 'title',
            'field' => 'title',
        ],
        'button_label' => esc_html__('Thêm Slide mới', 'saigonhouse'),
        'settings'     => 'saigonhouse_hero_slides',
        'default'      => [
            [
                'title' => 'UY TÍN TẠO NIỀM TIN',
                'subtitle' => 'Hơn 15 năm kinh nghiệm kiến tạo không gian sống đẳng cấp, chúng tôi cam kết mang đến chất lượng vượt trội và đúng tiến độ.',
                'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1920&auto=format&fit=crop',
                'link'  => '/lien-he',
                'btn_text' => 'Xem Chi Tiết'
            ],
            [
                'title' => 'KIẾN TẠO KHÔNG GIAN SỐNG',
                'subtitle' => 'Mỗi ngôi nhà là một tác phẩm nghệ thuật, nơi lưu giữ những khoảnh khắc hạnh phúc của gia đình bạn.',
                'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?q=80&w=1920&auto=format&fit=crop',
                'link'  => '/thiet-ke',
                'btn_text' => 'Xem Chi Tiết'
            ],
            [
                'title' => 'XÂY DỰNG ƯỚC MƠ',
                'subtitle' => 'Giải pháp thi công trọn gói chuyên nghiệp, giúp bạn tiết kiệm thời gian và chi phí tối đa.',
                'image' => 'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?q=80&w=1920&auto=format&fit=crop',
                'link'  => '/xay-nha-tron-goi',
                'btn_text' => 'Xem Chi Tiết'
            ],
        ],
        'fields' => [
            'image' => [
                'type'        => 'image',
                'label'       => esc_html__('Hình ảnh', 'saigonhouse'),
                'description' => esc_html__('Kích thước chuẩn 1920x800', 'saigonhouse'),
            ],
            'title' => [
                'type'        => 'text',
                'label'       => esc_html__('Tiêu đề chính', 'saigonhouse'),
            ],
            'subtitle' => [
                'type'        => 'text',
                'label'       => esc_html__('Mô tả phụ', 'saigonhouse'),
            ],
            'btn_text' => [
                'type'        => 'text',
                'label'       => esc_html__('Nút bấm', 'saigonhouse'),
                'default'     => 'Xem Chi Tiết',
            ],
            'link' => [
                'type'        => 'text',
                'label'       => esc_html__('Link liên kết', 'saigonhouse'),
            ],
        ]
    ]);

    // ==========================================
    // SECTION: PRICING
    // ==========================================
    Kirki::add_section('saigonhouse_home_pricing', [
        'title'          => esc_html__('Bảng Giá (Pricing)', 'saigonhouse'),
        'panel'          => 'saigonhouse_home_panel',
        'priority'       => 20,
    ]);

    Kirki::add_field('saigonhouse_theme_config', [
        'type'        => 'repeater',
        'label'       => esc_html__('Danh sách gói giá', 'saigonhouse'),
        'section'     => 'saigonhouse_home_pricing',
        'settings'    => 'saigonhouse_pricing_cards',
        'row_label'   => ['type' => 'field', 'value' => 'title', 'field' => 'title'],
        'default'     => [
            [
                'title' => 'BÁO GIÁ THIẾT KẾ KIẾN TRÚC',
                'subtitle' => 'Miễn phí khi thi công',
                'link' => '/thiet-ke',
                'color' => 'primary'
            ],
            [
                'title' => 'BÁO GIÁ XÂY DỰNG PHẦN THÔ',
                'subtitle' => 'Miễn phí GPXD - Thiết kế kiến trúc',
                'link' => '/xay-nha-phan-tho',
                'color' => 'primary'
            ],
            [
                'title' => 'BÁO GIÁ XÂY NHÀ TRỌN GÓI',
                'subtitle' => 'Miễn phí GPXD - Thiết kế kiến trúc',
                'link' => '/xay-nha-tron-goi',
                'color' => 'secondary' // Allows highlighting
            ],
        ],
        'fields' => [
            'title' => [ 'type' => 'text', 'label' => 'Tên gói (dòng 1)' ],
            'subtitle' => [ 'type' => 'text', 'label' => 'Mô tả phụ (dòng 2)' ],
            'link' => [ 'type' => 'text', 'label' => 'Link liên kết' ],
            'color' => [ 
                'type' => 'select', 
                'label' => 'Màu sắc',
                'choices' => [
                    'primary' => 'Xanh (Primary)',
                    'secondary' => 'Cam (Secondary)',
                ]
            ],
        ]
    ]);

    // ==========================================
    // SECTION: PROJECTS
    // ==========================================
    Kirki::add_section('saigonhouse_home_projects', [
        'title'          => esc_html__('Dự Án (Featured)', 'saigonhouse'),
        'panel'          => 'saigonhouse_home_panel',
        'priority'       => 30,
    ]);
    
    Kirki::add_field('saigonhouse_theme_config', [
        'type'     => 'text',
        'settings' => 'saigonhouse_project_title',
        'label'    => 'Tiêu đề mục dự án',
        'section'  => 'saigonhouse_home_projects',
        'default'  => 'Dự Án Tiêu Biểu',
    ]);
    
    Kirki::add_field('saigonhouse_theme_config', [
        'type'     => 'number',
        'settings' => 'saigonhouse_project_limit',
        'label'    => 'Số lượng dự án (nếu dùng bài viết tự động)',
        'section'  => 'saigonhouse_home_projects',
        'default'  => 4,
    ]);

    Kirki::add_field('saigonhouse_theme_config', [
        'type'        => 'repeater',
        'label'       => esc_html__('Danh sách Dự Án Thủ Công', 'saigonhouse'),
        'section'     => 'saigonhouse_home_projects',
        'settings'    => 'saigonhouse_featured_projects',
        'row_label'   => ['type' => 'field', 'value' => 'title', 'field' => 'title'],
        'default'     => [
            [
                'title' => 'NHÀ PHỐ 5 TẦNG - Q.10',
                'subtitle' => 'Trọn gói - 2023',
                'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=800&q=80',
                'link' => '#'
            ],
            [
                'title' => 'BIỆT THỰ GÒ VẤP',
                'subtitle' => 'Thiết kế - 2023',
                'image' => 'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=800&q=80',
                'link' => '#'
            ]
        ],
        'fields' => [
            'title' => [ 'type' => 'text', 'label' => 'Tên Dự Án' ],
            'subtitle' => [ 'type' => 'text', 'label' => 'Mô tả ngắn (Năm/Loại)' ],
            'image' => [ 'type' => 'image', 'label' => 'Hình ảnh' ],
            'link' => [ 'type' => 'text', 'label' => 'Link chi tiết' ],
        ]
    ]);

    // ==========================================
    // SECTION: TESTIMONIALS
    // ==========================================
    Kirki::add_section('saigonhouse_home_testimonials', [
        'title'          => esc_html__('Video Cảm Nhận (Reviews)', 'saigonhouse'),
        'panel'          => 'saigonhouse_home_panel',
        'priority'       => 40,
    ]);

    Kirki::add_field('saigonhouse_theme_config', [
        'type'        => 'repeater',
        'label'       => esc_html__('Danh sách Video', 'saigonhouse'),
        'section'     => 'saigonhouse_home_testimonials',
        'settings'    => 'saigonhouse_video_reviews',
        'row_label'   => ['type' => 'field', 'value' => 'title', 'field' => 'title'],
        'default'     => [
            [
                'title' => 'Gia đình Chị Lan - Gò Vấp - TP.HCM',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=400&q=80',
            ],
            [
                'title' => 'Gia đình Anh Hùng - Quận 7',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'image' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=400&q=80',
            ]
        ],
        'fields' => [
            'title' => [ 'type' => 'text', 'label' => 'Tiêu đề Video' ],
            'video_url' => [ 'type' => 'text', 'label' => 'Link Embed Youtube', 'description' => 'Dạng https://www.youtube.com/embed/ID' ],
            'image' => [ 'type' => 'image', 'label' => 'Ảnh bìa (Thumbnail)' ],
        ]
    ]);
}
add_action('customize_register', 'saigonhouse_customize_front_page');
