<?php
/**
 * Auto Setup Front Page
 * Run once to ensure "Trang Chủ" exists and is set as Front Page.
 */
function saigonhouse_auto_setup_front_page() {
    // 1. Check current Front Page setting
    $current_front_id = get_option('page_on_front');
    $is_valid_front = false;

    if ($current_front_id) {
        $front_status = get_post_status($current_front_id);
        if ($front_status === 'publish') {
            $is_valid_front = true;
        }
    }

    // 2. If valid, do nothing (to avoid overriding user changes later)
    if ($is_valid_front) {
        return;
    }

    // 3. Find or Create "Trang Chủ"
    $page_title = 'Trang Chủ';
    $page = get_page_by_title($page_title);
    $page_id = 0;

    if ($page && $page->post_status === 'publish') {
        $page_id = $page->ID;
    } else {
        // Create new if not found or not published
        $page_id = wp_insert_post(array(
            'post_title'    => $page_title,
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'post_content'  => '', // front-page.php template auto-activates
        ));
    }

    // 4. Force Settings
    if ($page_id && !is_wp_error($page_id)) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $page_id);
    }
}
// Hook to admin_init so it runs when user visits Admin
add_action('admin_init', 'saigonhouse_auto_setup_front_page');

/**
 * Auto Create Standard Pages
 * Ensures 'Giới Thiệu', 'Contact', etc. exist and have correct templates.
 */
function saigonhouse_auto_create_extra_pages() {
    $pages = [
        'gioi-thieu' => [
            'title' => 'Giới Thiệu',
            'template' => 'page-templates/page-gioi-thieu.php'
        ],
        'bang-gia' => [
            'title' => 'Bảng Giá',
            'template' => 'page-templates/page-du-toan.php' // Assuming du-toan covers pricing or similar
        ],
        'lien-he' => [
            'title' => 'Liên Hệ',
            'template' => 'page-templates/page-lien-he.php'
        ],
        'du-toan' => [
            'title' => 'Dự Toán',
            'template' => 'page-templates/page-du-toan.php'
        ],
        'mau-nha' => [
            'title' => 'Mẫu Nhà Đẹp',
            'template' => ''
        ],
        'tin-tuc' => [
            'title' => 'Tin Tức',
            'template' => '' // Will be Posts page
        ]
    ];

    foreach ($pages as $slug => $info) {
        $existing = get_page_by_path($slug);
        
        if (!$existing) {
            $inserted_id = wp_insert_post([
                'post_title'    => $info['title'],
                'post_name'     => $slug,
                'post_status'   => 'publish',
                'post_type'     => 'page',
                'post_content'  => ''
            ]);
            
            if ($inserted_id && !is_wp_error($inserted_id)) {
                if (!empty($info['template'])) {
                    update_post_meta($inserted_id, '_wp_page_template', $info['template']);
                }
            }
        } else {
            // Ensure template is set if missing
            if (!empty($info['template'])) {
                $current_tpl = get_post_meta($existing->ID, '_wp_page_template', true);
                if ($current_tpl !== $info['template']) {
                    update_post_meta($existing->ID, '_wp_page_template', $info['template']);
                }
            }
        }
    }
    
    // Set Posts Page
    $news_page = get_page_by_path('tin-tuc');
    if ($news_page) {
        update_option('page_for_posts', $news_page->ID);
    }
}
add_action('admin_init', 'saigonhouse_auto_create_extra_pages');
