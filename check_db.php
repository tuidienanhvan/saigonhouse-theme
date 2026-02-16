<?php
/**
 * Database Inspector Script
 * Located in: wp-content/themes/saigonhouse-theme/check_db.php
 * Usage: Visit /wp-content/themes/saigonhouse-theme/check_db.php
 */
require_once('../../../wp-load.php');

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Inspector</title>
    <style>
        body { font-family: monospace; line-height: 1.5; padding: 20px; background: #f0f0f0; }
        .card { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h2 { border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        ul { list-style: none; padding: 0; }
        li { padding: 5px 0; border-bottom: 1px solid #f9f9f9; }
        .red { color: red; font-weight: bold; }
        .green { color: green; font-weight: bold; }
    </style>
</head>
<body>
    <h1>DATABASE INSPECTOR</h1>
    
    <div class="card">
        <h2>1. Checking 'Quy Trình Thi Công' Category</h2>
        <?php
        $parent_slug = 'quy-trinh-thi-cong'; // Try slug first
        $parent = get_term_by('slug', $parent_slug, 'category');

        if (!$parent) {
             // Try searching by exact name
             $parent = get_term_by('name', 'Quy Trình Thi Công', 'category');
        }

        if ($parent) {
            echo "<p class='green'>✅ FOUND Parent Category: " . esc_html($parent->name) . " (ID: " . $parent->term_id . ", Slug: " . $parent->slug . ")</p>";
            
            // Get Children
            $args = [
                'taxonomy' => 'category',
                'parent' => $parent->term_id,
                'hide_empty' => false, 
                'orderby' => 'name',
                'order' => 'ASC'
            ];
            $children = get_terms($args);
            
            if (!empty($children)) {
                echo "<h3>Found " . count($children) . " Child Categories:</h3>";
                echo "<ul>";
                foreach ($children as $child) {
                    echo "<li><strong>" . esc_html($child->name) . "</strong> <span style='color:#999'>(Slug: " . $child->slug . ", ID: " . $child->term_id . ")</span></li>";
                }
                echo "</ul>";
            } else {
                echo "<p class='red'>❌ Parent found, but NO children categories exist.</p>";
            }

        } else {
            echo "<p class='red'>❌ 'Quy Trình Thi Công' category NOT FOUND in database.</p>";
            echo "<p>Try checking the exact slug or name in WP Admin > Posts > Categories.</p>";
        }
        ?>
    </div>

    <div class="card">
        <h2>2. All Top Level Categories</h2>
        <ul>
        <?php
        $top_cats = get_terms(['taxonomy' => 'category', 'parent' => 0, 'hide_empty' => false]);
        foreach($top_cats as $cat) {
            echo "<li>Top Level: <strong>" . $cat->name . "</strong> (ID: " . $cat->term_id . ")</li>";
        }
        ?>
        </ul>
    </div>
</body>
</html>
