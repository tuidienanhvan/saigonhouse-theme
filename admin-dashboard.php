<?php
/**
 * SaigonHouse Admin Dashboard
 * URL: /saigon-admin
 */

if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

if (!current_user_can('manage_options')) {
    wp_die('Bạn phải đăng nhập quyền Admin để sử dụng tính năng này.');
}

set_time_limit(300);

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
// HELPER FUNCTIONS
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
function sgh_add_menu_item($menu_id, $data, $parent_id = 0, $order = 0) {
    $args = [
        'menu-item-title'     => $data['title'],
        'menu-item-status'    => 'publish',
        'menu-item-parent-id' => $parent_id,
        'menu-item-position'  => $order
    ];

    if ($data['type'] === 'custom') {
        $args['menu-item-url']  = $data['url'];
        $args['menu-item-type'] = 'custom';
    } elseif ($data['type'] === 'page') {
        if (empty($data['id'])) return false;
        $args['menu-item-object-id'] = $data['id'];
        $args['menu-item-object']    = 'page';
        $args['menu-item-type']      = 'post_type';
    } elseif ($data['type'] === 'category' || $data['type'] === 'taxonomy') {
        if (isset($data['slug']) && !isset($data['id'])) {
            $term = get_term_by('slug', $data['slug'], 'category');
            if ($term) $data['id'] = $term->term_id;
            else return false;
        }
        $args['menu-item-object-id'] = $data['id'];
        $args['menu-item-object']    = 'category';
        $args['menu-item-type']      = 'taxonomy';
    }

    $id = wp_update_nav_menu_item($menu_id, 0, $args);
    return is_wp_error($id) ? false : $id;
}

function sgh_get_menu_structure() {
    return [
        [
            'title' => 'Giới Thiệu', 'type' => 'page',
            'id' => get_page_by_path('gioi-thieu') ? get_page_by_path('gioi-thieu')->ID : null,
            'submenu' => [
                ['title' => 'Về Chúng Tôi', 'type' => 'page', 'id' => ($p = get_page_by_path('gioi-thieu')) ? $p->ID : null],
                ['title' => 'Dự Án Tiêu Biểu', 'type' => 'page', 'id' => ($p = get_page_by_path('du-an')) ? $p->ID : null],
                ['title' => 'Video Cảm Nhận', 'type' => 'custom', 'url' => '#'],
                ['title' => 'Video Dự Án', 'type' => 'custom', 'url' => '#'],
            ]
        ],
        [
            'title' => 'Bảng Giá', 'type' => 'page',
            'id' => ($p = get_page_by_path('bang-gia')) ? $p->ID : null,
            'submenu' => [
                ['title' => 'Tiện ích tính giá online', 'type' => 'page', 'id' => ($p = get_page_by_path('tinh-gia-xay-dung')) ? $p->ID : null],
                ['title' => 'Đơn giá thiết kế', 'type' => 'custom', 'url' => '#'],
                ['title' => 'Đơn giá phần thô', 'type' => 'custom', 'url' => '#'],
                ['title' => 'Đơn giá trọn gói', 'type' => 'custom', 'url' => '#'],
                ['title' => 'Báo giá theo loại nhà', 'type' => 'custom', 'url' => '#'],
            ]
        ],
        [
            'title' => 'Xây Dựng', 'type' => 'category', 'slug' => 'xay-dung',
            'submenu_slugs' => ['xay-biet-thu', 'xay-dung-tang-ham', 'xay-nha-phan-tho', 'xay-nha-pho', 'xay-nha-tron-goi']
        ],
        [
            'title' => 'Luật XD', 'type' => 'category', 'slug' => 'luat-xay-dung',
            'submenu_slugs' => ['mat-do-xay-dung', 'quy-dinh-ban-cong', 'quy-dinh-chieu-cao', 'thu-tuc-hoan-cong', 'tra-cuu-gpxd']
        ],
        [
            'title' => 'Phong Thủy', 'type' => 'category', 'slug' => 'phong-thuy',
            'submenu_slugs' => ['huong-bep', 'huong-giuong-ngu', 'ngay-dong-tho', 'thuoc-lo-ban', 'xem-tuoi-lam-nha']
        ],
        [
            'title' => 'Cẩm Nang', 'type' => 'category', 'slug' => 'cam-nang',
            'submenu_slugs' => ['quy-trinh-thi-cong', 'kien-thuc-thiet-ke', 'kinh-nghiem-xay-nha', 'meo-vat-gia-dinh', 'vat-lieu-xay-dung']
        ],
        [
            'title' => 'Thiết Kế', 'type' => 'category', 'slug' => 'thu-vien',
            'submenu_slugs' => ['canh-quan-san-vuon', 'cong-trinh-cong-cong', 'thiet-ke-bar-cafe-shop', 'thiet-ke-biet-thu', 'thiet-ke-khach-san', 'thiet-ke-nha-pho', 'thiet-ke-nha-xuong', 'thiet-ke-noi-that']
        ],
        [
            'title' => 'Liên Hệ', 'type' => 'page',
            'id' => get_page_by_path('lien-he') ? get_page_by_path('lien-he')->ID : null
        ]
    ];
}

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
// ACTION: SYNC MENU (PRG Pattern)
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
if (isset($_GET['action']) && $_GET['action'] === 'sync') {
    $log = [];
    $errors = 0;
    $created = 0;

    $menu_name = 'Primary Menu';
    $menu_obj  = wp_get_nav_menu_object($menu_name);

    if (!$menu_obj) {
        $menu_id = wp_create_nav_menu($menu_name);
        $log[] = "✅ Tạo menu mới: $menu_name (ID: $menu_id)";
    } else {
        $menu_id = $menu_obj->term_id;
        $log[] = "✅ Tìm thấy menu: $menu_name (ID: $menu_id)";
    }

    // Wipe old items
    $old_items = wp_get_nav_menu_items($menu_id);
    $old_count = $old_items ? count($old_items) : 0;
    if ($old_items) {
        foreach ($old_items as $oi) wp_delete_post($oi->ID, true);
    }
    $log[] = "🗑️ Đã xoá $old_count items cũ";

    // Build new
    $structure  = sgh_get_menu_structure();
    $menu_order = 1;

    foreach ($structure as $item) {
        $parent_id = sgh_add_menu_item($menu_id, $item, 0, $menu_order++);

        if ($parent_id) {
            $created++;

            // Direct submenu items
            if (!empty($item['submenu'])) {
                foreach ($item['submenu'] as $sub) {
                    $sid = sgh_add_menu_item($menu_id, $sub, $parent_id, $menu_order++);
                    if ($sid) $created++; else $errors++;
                }
            }

            // Category-slug submenu items
            if (!empty($item['submenu_slugs']) && $item['type'] === 'category') {
                foreach ($item['submenu_slugs'] as $slug) {
                    $term = get_term_by('slug', $slug, 'category');
                    if (!$term) {
                        $new_term = wp_insert_term(ucfirst(str_replace('-', ' ', $slug)), 'category', ['slug' => $slug]);
                        if (!is_wp_error($new_term)) {
                            $term = get_term($new_term['term_id'], 'category');
                            $log[] = "🆕 Tạo category: $slug";
                        } else {
                            $log[] = "❌ Lỗi tạo category: $slug";
                            $errors++;
                        }
                    }
                    if ($term) {
                        $sid = sgh_add_menu_item($menu_id, ['title' => $term->name, 'type' => 'taxonomy', 'id' => $term->term_id], $parent_id, $menu_order++);
                        if ($sid) $created++; else $errors++;
                    }
                }
            }
        } else {
            $errors++;
            $log[] = "❌ Lỗi tạo: " . $item['title'];
        }
    }

    // Set menu location
    $locations = get_theme_mod('nav_menu_locations');
    $locations['primary'] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);

    $log[] = "🏁 Hoàn tất! Tạo $created items" . ($errors > 0 ? ", $errors lỗi" : ", không có lỗi");

    // Store result in transient for POST-Redirect-GET
    set_transient('sgh_sync_result', [
        'status'  => $errors > 0 ? 'warning' : 'success',
        'created' => $created,
        'deleted' => $old_count,
        'errors'  => $errors,
        'log'     => $log,
        'time'    => current_time('H:i:s')
    ], 60);

    // Redirect back
    wp_redirect(home_url('/saigon-admin'));
    exit;
}

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
// DATA for Dashboard View
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
$sync_result = get_transient('sgh_sync_result');
if ($sync_result) delete_transient('sgh_sync_result');

$menu_name   = 'Primary Menu';
$menu_exists = wp_get_nav_menu_object($menu_name);
$menu_id     = $menu_exists ? $menu_exists->term_id : 0;
$current_items = $menu_id ? wp_get_nav_menu_items($menu_id) : [];

// Build tree
$tree_parents  = [];
$tree_children = [];
foreach ($current_items as $mi) {
    if ($mi->menu_item_parent == 0) $tree_parents[$mi->ID] = $mi;
    else $tree_children[$mi->menu_item_parent][] = $mi;
}

$total_items      = count($current_items);
$parent_count     = count($tree_parents);
$child_count      = $total_items - $parent_count;
$placeholder_count = 0;
foreach ($current_items as $mi) { if ($mi->url === '#') $placeholder_count++; }

// Categories overview
$all_cats = get_categories(['hide_empty' => false, 'orderby' => 'name']);

// Pages overview
$menu_pages = [];
foreach ($current_items as $mi) {
    if ($mi->object === 'page') {
        $page = get_post($mi->object_id);
        if ($page) $menu_pages[$page->ID] = $page;
    }
}

// Helper: get color-coded badge for menu item type
function sgh_type_badge($item) {
    $obj = $item->object ?? '';
    $type = $item->type ?? '';
    
    if ($type === 'post_type' && $obj === 'page') {
        return '<span class="badge badge-page">Page</span>';
    } elseif ($type === 'taxonomy' && $obj === 'category') {
        return '<span class="badge badge-cat">Category</span>';
    } elseif ($type === 'taxonomy') {
        return '<span class="badge badge-tax">Taxonomy</span>';
    } elseif ($type === 'custom') {
        return '<span class="badge badge-custom">Custom</span>';
    }
    return '<span class="badge badge-gray">' . esc_html($obj ?: $type) . '</span>';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard — SaigonHouse</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #007d3d;
            --primary-light: #00a854;
            --primary-bg: #f0fdf4;
            --bg: #f1f5f9;
            --card: #ffffff;
            --text: #0f172a;
            --text-light: #64748b;
            --text-muted: #94a3b8;
            --border: #e2e8f0;
            --success: #10b981;
            --error: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            --radius: 16px;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow: 0 4px 12px rgba(0,0,0,0.06);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 0 32px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        .topbar-left { display: flex; align-items: center; gap: 14px; }
        .topbar-logo {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 900; font-size: 16px;
            box-shadow: 0 2px 8px rgba(0,125,61,0.4);
        }
        .topbar h1 { color: white; font-size: 16px; font-weight: 700; letter-spacing: -0.02em; }
        .topbar-sub { color: #64748b; font-size: 11px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.08em; }
        .topbar-links { display: flex; gap: 6px; }
        .topbar-links a {
            color: #94a3b8; text-decoration: none; font-size: 12px; font-weight: 500;
            padding: 7px 14px; border-radius: 8px; transition: all 0.2s;
            display: flex; align-items: center; gap: 5px;
        }
        .topbar-links a:hover { color: white; background: rgba(255,255,255,0.08); }

        /* ── TOAST ── */
        .toast {
            position: fixed; top: 80px; right: 32px; z-index: 200;
            min-width: 380px; max-width: 480px;
            border-radius: 14px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15), 0 0 0 1px rgba(0,0,0,0.05);
            overflow: hidden;
            animation: slideIn 0.4s cubic-bezier(0.16,1,0.3,1);
            transform-origin: top right;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(40px) scale(0.95); }
            to { opacity: 1; transform: translateX(0) scale(1); }
        }
        @keyframes slideOut {
            to { opacity: 0; transform: translateX(40px) scale(0.95); }
        }
        .toast-header {
            padding: 16px 20px;
            display: flex; align-items: center; gap: 12px;
            font-weight: 700; font-size: 14px;
        }
        .toast-success .toast-header { background: #059669; color: white; }
        .toast-warning .toast-header { background: #d97706; color: white; }
        .toast-body { background: white; padding: 16px 20px; }
        .toast-stat {
            display: flex; justify-content: space-between; padding: 6px 0;
            font-size: 13px; color: var(--text-light);
        }
        .toast-stat strong { color: var(--text); }
        .toast-log {
            margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border);
            max-height: 180px; overflow-y: auto;
        }
        .toast-log-item { font-size: 12px; padding: 4px 0; color: var(--text-light); }
        .toast-close {
            position: absolute; top: 16px; right: 16px;
            background: none; border: none; color: rgba(255,255,255,0.7);
            cursor: pointer; padding: 4px; border-radius: 6px;
            transition: all 0.15s;
        }
        .toast-close:hover { color: white; background: rgba(255,255,255,0.15); }
        .toast-progress {
            height: 3px; background: rgba(255,255,255,0.3);
        }
        .toast-progress-bar {
            height: 100%; background: rgba(255,255,255,0.8);
            animation: shrink 8s linear forwards;
        }
        @keyframes shrink { from { width: 100%; } to { width: 0%; } }

        /* ── LAYOUT ── */
        .dashboard { max-width: 1280px; margin: 0 auto; padding: 28px 32px; }

        /* ── STATS ── */
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px; }
        .stat {
            background: var(--card);
            border-radius: var(--radius);
            padding: 22px 24px;
            border: 1px solid var(--border);
            transition: all 0.2s;
            position: relative; overflow: hidden;
        }
        .stat:hover { box-shadow: var(--shadow); transform: translateY(-2px); }
        .stat-icon {
            width: 40px; height: 40px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 14px;
        }
        .stat-icon svg { width: 20px; height: 20px; }
        .stat-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); margin-bottom: 4px; }
        .stat-value { font-size: 30px; font-weight: 800; letter-spacing: -0.03em; }
        .stat-desc { font-size: 11px; color: var(--text-light); margin-top: 2px; }

        /* ── GRID ── */
        .grid { display: grid; grid-template-columns: 1fr 360px; gap: 24px; }

        /* ── CARD ── */
        .card {
            background: var(--card); border-radius: var(--radius);
            border: 1px solid var(--border); overflow: hidden;
        }
        .card + .card { margin-top: 20px; }
        .card-h {
            padding: 18px 24px; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-t { font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 8px; }
        .card-t svg { width: 16px; height: 16px; color: var(--primary); }
        .card-b { padding: 0; }
        .card-bp { padding: 20px 24px; }

        /* ── BADGE ── */
        .badge {
            display: inline-flex; align-items: center; padding: 3px 10px;
            border-radius: 999px; font-size: 10px; font-weight: 600; letter-spacing: 0.03em;
        }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-yellow { background: #fef3c7; color: #92400e; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .badge-gray { background: #f1f5f9; color: var(--text-light); }
        .badge-page { background: #dbeafe; color: #1e40af; }
        .badge-cat { background: #dcfce7; color: #166534; }
        .badge-tax { background: #f3e8ff; color: #7c3aed; }
        .badge-custom { background: #ffedd5; color: #c2410c; }

        /* ── MENU TREE ── */
        .tree { list-style: none; }
        .tree-item { border-bottom: 1px solid var(--border); }
        .tree-item:last-child { border-bottom: none; }
        .tree-head {
            padding: 12px 24px; display: flex; align-items: center; gap: 10px;
            cursor: pointer; transition: background 0.12s; user-select: none;
        }
        .tree-head:hover { background: #f8fafc; }
        .tree-num {
            width: 26px; height: 26px; border-radius: 8px;
            background: var(--primary-bg); color: var(--primary);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 11px; flex-shrink: 0;
        }
        .tree-title { font-weight: 600; font-size: 13px; flex: 1; }
        .tree-meta { font-size: 10px; color: var(--text-muted); }
        .tree-chevron {
            width: 14px; height: 14px; color: var(--text-muted);
            transition: transform 0.2s; flex-shrink: 0;
        }
        .tree-item.open .tree-chevron { transform: rotate(90deg); }
        .tree-kids { display: none; padding: 0 24px 10px 60px; }
        .tree-item.open .tree-kids { display: block; }
        .tree-kid {
            padding: 7px 12px; font-size: 12px; color: var(--text-light);
            border-left: 2px solid var(--border); margin-bottom: 1px;
            transition: all 0.12s; display: flex; align-items: center; justify-content: space-between;
        }
        .tree-kid:hover { color: var(--primary); border-left-color: var(--primary); background: var(--primary-bg); border-radius: 0 6px 6px 0; }

        /* ── SYNC BTN ── */
        .btn {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; padding: 14px 20px;
            font-weight: 700; font-size: 14px; border: none; border-radius: 12px;
            cursor: pointer; transition: all 0.2s; text-decoration: none;
        }
        .btn svg { width: 16px; height: 16px; }
        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white; box-shadow: 0 4px 14px rgba(239,68,68,0.3);
        }
        .btn-danger:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(239,68,68,0.4); }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white; box-shadow: 0 4px 14px rgba(0,125,61,0.3);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,125,61,0.4); }

        /* ── INFO ROWS ── */
        .info-r { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border); font-size: 12px; }
        .info-r:last-child { border-bottom: none; }
        .info-l { color: var(--text-light); font-weight: 500; }
        .info-v { font-weight: 600; }

        /* ── CAT/PAGE LIST ── */
        .list-item {
            padding: 10px 24px; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            font-size: 12px; transition: background 0.1s;
        }
        .list-item:last-child { border-bottom: none; }
        .list-item:hover { background: #f8fafc; }
        .list-name { font-weight: 500; color: var(--text); }
        .list-count { color: var(--text-muted); font-size: 11px; }
        .list-scroll { max-height: 280px; overflow-y: auto; }

        /* ── LINK ROW ── */
        .link-row {
            display: flex; align-items: center; gap: 8px;
            padding: 10px 0; color: var(--text-light); text-decoration: none;
            font-size: 12px; font-weight: 500; border-bottom: 1px solid var(--border);
            transition: color 0.15s;
        }
        .link-row:last-child { border-bottom: none; }
        .link-row:hover { color: var(--primary); }
        .link-row svg { width: 14px; height: 14px; flex-shrink: 0; }

        /* ── EMPTY ── */
        .empty { text-align: center; padding: 40px 24px; color: var(--text-muted); }
        .empty svg { width: 40px; height: 40px; margin-bottom: 12px; color: var(--border); }

        /* ── FOOTER ── */
        .foot { text-align: center; color: var(--text-muted); font-size: 10px; margin-top: 40px; padding-bottom: 20px; letter-spacing: 0.02em; }

        /* ── RESPONSIVE ── */
        @media (max-width: 1024px) { .grid { grid-template-columns: 1fr; } .stats { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 640px) { .stats { grid-template-columns: 1fr; } .dashboard { padding: 16px; } .topbar { padding: 0 16px; } .toast { right: 16px; left: 16px; min-width: auto; } }
    </style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <div class="topbar-left">
        <div class="topbar-logo">S</div>
        <div>
            <h1>SaigonHouse Admin</h1>
            <div class="topbar-sub">Internal Dashboard</div>
        </div>
    </div>
    <div class="topbar-links">
        <a href="<?php echo admin_url('nav-menus.php'); ?>" target="_blank">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            WP Admin
        </a>
        <a href="<?php echo admin_url(); ?>" target="_blank">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Settings
        </a>
        <a href="<?php echo home_url('/'); ?>">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Trang chủ
        </a>
    </div>
</div>

<?php if ($sync_result): ?>
<!-- TOAST NOTIFICATION -->
<div class="toast toast-<?php echo $sync_result['status']; ?>" id="toast">
    <button class="toast-close" onclick="closeToast()">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <div class="toast-header">
        <?php if ($sync_result['status'] === 'success'): ?>
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Đồng bộ thành công!
        <?php else: ?>
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            Đồng bộ hoàn tất (có cảnh báo)
        <?php endif; ?>
        <span style="margin-left:auto;font-size:11px;opacity:0.8;">⏱ <?php echo $sync_result['time']; ?></span>
    </div>
    <div class="toast-progress"><div class="toast-progress-bar"></div></div>
    <div class="toast-body">
        <div class="toast-stat"><span>Items đã tạo</span> <strong style="color:var(--success);">+<?php echo $sync_result['created']; ?></strong></div>
        <div class="toast-stat"><span>Items đã xoá</span> <strong style="color:var(--text-muted);">-<?php echo $sync_result['deleted']; ?></strong></div>
        <?php if ($sync_result['errors'] > 0): ?>
        <div class="toast-stat"><span>Lỗi</span> <strong style="color:var(--error);"><?php echo $sync_result['errors']; ?></strong></div>
        <?php endif; ?>
        <div class="toast-log">
            <?php foreach ($sync_result['log'] as $entry): ?>
            <div class="toast-log-item"><?php echo $entry; ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="dashboard">

    <!-- STATS -->
    <div class="stats">
        <div class="stat">
            <div class="stat-icon" style="background:#dbeafe;color:#2563eb;">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </div>
            <div class="stat-label">Tổng mục</div>
            <div class="stat-value"><?php echo $total_items; ?></div>
            <div class="stat-desc">Toàn bộ items trong menu</div>
        </div>
        <div class="stat">
            <div class="stat-icon" style="background:var(--primary-bg);color:var(--primary);">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
            </div>
            <div class="stat-label">Danh mục chính</div>
            <div class="stat-value"><?php echo $parent_count; ?></div>
            <div class="stat-desc">Top-level menu items</div>
        </div>
        <div class="stat">
            <div class="stat-icon" style="background:#fef3c7;color:#d97706;">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <div class="stat-label">Submenu</div>
            <div class="stat-value"><?php echo $child_count; ?></div>
            <div class="stat-desc">Menu items con (dropdown)</div>
        </div>
        <div class="stat">
            <div class="stat-icon" style="background:<?php echo $placeholder_count > 0 ? '#fee2e2' : '#dcfce7'; ?>;color:<?php echo $placeholder_count > 0 ? '#dc2626' : '#16a34a'; ?>;">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
            </div>
            <div class="stat-label">Link tạm (#)</div>
            <div class="stat-value" style="color:<?php echo $placeholder_count > 0 ? 'var(--error)' : 'var(--success)'; ?>;"><?php echo $placeholder_count; ?></div>
            <div class="stat-desc"><?php echo $placeholder_count > 0 ? 'Cần cập nhật URL thực' : 'Tất cả đã có URL'; ?></div>
        </div>
    </div>

    <!-- MAIN GRID -->
    <div class="grid">

        <!-- LEFT: Menu Tree -->
        <div>
            <div class="card">
                <div class="card-h">
                    <div class="card-t">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                        Cấu trúc Menu
                    </div>
                    <div style="display:flex;gap:8px;align-items:center;">
                        <span class="badge <?php echo $total_items > 0 ? 'badge-green' : 'badge-yellow'; ?>">
                            <?php echo $total_items > 0 ? 'Active' : 'Trống'; ?>
                        </span>
                        <?php if ($total_items > 0): ?>
                        <button onclick="document.querySelectorAll('.tree-item').forEach(i=>i.classList.toggle('open'))" style="background:none;border:1px solid var(--border);border-radius:8px;padding:5px 10px;font-size:11px;cursor:pointer;color:var(--text-light);font-weight:500;">
                            Mở/Đóng tất cả
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-b">
                    <?php if (empty($tree_parents)): ?>
                    <div class="empty">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <p>Chưa có menu. Nhấn <strong>Rebuild Menu</strong> để tạo.</p>
                    </div>
                    <?php else: ?>
                    <ul class="tree">
                        <?php $n = 1; foreach ($tree_parents as $pid => $parent):
                            $kids = $tree_children[$pid] ?? [];
                            $has_kids = !empty($kids);
                        ?>
                        <li class="tree-item">
                            <div class="tree-head" <?php echo $has_kids ? 'onclick="this.parentElement.classList.toggle(\'open\')"' : ''; ?>>
                                <span class="tree-num"><?php echo $n++; ?></span>
                                <span class="tree-title"><?php echo esc_html($parent->title); ?></span>
                                <?php echo sgh_type_badge($parent); ?>
                                <?php if ($has_kids): ?>
                                <span class="tree-meta"><?php echo count($kids); ?> con</span>
                                <svg class="tree-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                <?php endif; ?>
                            </div>
                            <?php if ($has_kids): ?>
                            <div class="tree-kids">
                                <?php foreach ($kids as $kid): ?>
                                <div class="tree-kid">
                                    <span><?php echo esc_html($kid->title); ?></span>
                                    <span style="display:flex;gap:4px;align-items:center;">
                                        <?php echo sgh_type_badge($kid); ?>
                                        <?php if ($kid->url === '#'): ?>
                                        <span class="badge badge-yellow">⚠ #</span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDEBAR -->
        <div>
            <!-- SYNC ACTION -->
            <div class="card">
                <div class="card-bp">
                    <div style="font-size:14px;font-weight:700;margin-bottom:6px;">🔄 Đồng bộ Menu</div>
                    <p style="font-size:12px;color:var(--text-light);margin-bottom:16px;line-height:1.5;">
                        Xoá toàn bộ menu hiện tại và tạo lại từ code definition. Thao tác không thể hoàn tác.
                    </p>
                    <a href="<?php echo home_url('/saigon-admin?action=sync'); ?>"
                       class="btn btn-danger"
                       onclick="return confirm('⚠️ Xác nhận: Toàn bộ menu sẽ bị XÓA và tạo lại từ đầu.\n\nTiếp tục?')">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Rebuild Menu
                    </a>
                </div>
            </div>

            <!-- MENU INFO -->
            <div class="card">
                <div class="card-h"><div class="card-t" style="font-size:13px;">ℹ️ Thông tin Menu</div></div>
                <div class="card-bp">
                    <div class="info-r">
                        <span class="info-l">Menu Name</span>
                        <span class="info-v"><?php echo esc_html($menu_name); ?></span>
                    </div>
                    <div class="info-r">
                        <span class="info-l">Menu ID</span>
                        <span class="info-v"><?php echo $menu_id ?: 'N/A'; ?></span>
                    </div>
                    <div class="info-r">
                        <span class="info-l">Location</span>
                        <span class="info-v">
                            <?php
                            $locs = get_nav_menu_locations();
                            echo isset($locs['primary']) && $locs['primary'] == $menu_id
                                ? '<span class="badge badge-green">primary ✓</span>'
                                : '<span class="badge badge-red">Chưa gán</span>';
                            ?>
                        </span>
                    </div>
                    <div class="info-r">
                        <span class="info-l">Walker</span>
                        <span class="info-v" style="font-size:11px;">Desktop + Mobile</span>
                    </div>
                </div>
            </div>

            <!-- CATEGORIES OVERVIEW -->
            <div class="card">
                <div class="card-h">
                    <div class="card-t" style="font-size:13px;">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        Categories
                    </div>
                    <span class="badge badge-blue"><?php echo count($all_cats); ?></span>
                </div>
                <div class="list-scroll">
                    <?php foreach ($all_cats as $cat): ?>
                    <div class="list-item">
                        <span class="list-name"><?php echo esc_html($cat->name); ?></span>
                        <span class="list-count"><?php echo $cat->count; ?> bài</span>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($all_cats)): ?>
                    <div class="empty" style="padding:20px;"><p>Không có category nào</p></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- PAGES IN MENU -->
            <div class="card">
                <div class="card-h">
                    <div class="card-t" style="font-size:13px;">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Pages trong Menu
                    </div>
                    <span class="badge badge-blue"><?php echo count($menu_pages); ?></span>
                </div>
                <div class="list-scroll">
                    <?php foreach ($menu_pages as $pg): ?>
                    <div class="list-item">
                        <span class="list-name"><?php echo esc_html($pg->post_title); ?></span>
                        <span class="badge <?php echo $pg->post_status === 'publish' ? 'badge-green' : 'badge-yellow'; ?>">
                            <?php echo $pg->post_status; ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($menu_pages)): ?>
                    <div class="empty" style="padding:20px;"><p>Không có page nào</p></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- QUICK LINKS -->
            <div class="card">
                <div class="card-h"><div class="card-t" style="font-size:13px;">🔗 Liên kết nhanh</div></div>
                <div class="card-bp">
                    <a href="<?php echo admin_url('nav-menus.php?action=edit&menu=' . $menu_id); ?>" target="_blank" class="link-row" style="color:var(--primary);font-weight:600;">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Chỉnh sửa Menu (WP Admin)
                    </a>
                    <a href="<?php echo admin_url('edit.php?post_type=page'); ?>" target="_blank" class="link-row">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        Quản lý Pages
                    </a>
                    <a href="<?php echo admin_url('edit-tags.php?taxonomy=category'); ?>" target="_blank" class="link-row">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        Quản lý Categories
                    </a>
                    <a href="<?php echo home_url('/'); ?>" class="link-row">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        Xem trang chủ
                    </a>
                </div>
            </div>
        </div>

    </div>

    <div class="foot">&copy; <?php echo date('Y'); ?> SAIGONHOUSE &mdash; Admin Dashboard v4.0</div>
</div>

<script>
<?php if ($sync_result): ?>
function closeToast() {
    const t = document.getElementById('toast');
    t.style.animation = 'slideOut 0.3s ease forwards';
    setTimeout(() => t.remove(), 300);
}
// Auto-hide after 8s
setTimeout(closeToast, 8000);
<?php endif; ?>
</script>

</body>
</html>
