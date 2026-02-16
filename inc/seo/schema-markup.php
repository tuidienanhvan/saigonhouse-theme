<?php
/**
 * Schema.org Structured Data (JSON-LD)
 * 
 * Outputs structured data for better SEO and rich snippets.
 * 
 * @package SaigonHouse
 */

// Prevent direct access
if (!defined('ABSPATH')) exit;

/**
 * Output Schema.org JSON-LD
 */
function sh_seo_output_schema() {
    $schemas = [];
    
    // 1. Organization Schema (Always present)
    $schemas[] = sh_schema_organization();
    
    // 2. WebSite Schema (Always present)
    $schemas[] = sh_schema_website();
    
    // 3. LocalBusiness Schema (Always present)
    $schemas[] = sh_schema_local_business();
    
    // 4. Breadcrumb Schema
    $breadcrumb = sh_schema_breadcrumb();
    if ($breadcrumb) {
        $schemas[] = $breadcrumb;
    }
    
    // 5. Article Schema (For single posts)
    if (is_singular('post')) {
        $schemas[] = sh_schema_article();
    }
    
    // 6. WebPage Schema
    if (is_page() || is_front_page()) {
        $schemas[] = sh_schema_webpage();
    }
    
    // Output all schemas
    foreach ($schemas as $schema) {
        if ($schema) {
            echo '<script type="application/ld+json">' . "\n";
            echo wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            echo "\n</script>\n";
        }
    }
}
add_action('wp_head', 'sh_seo_output_schema', 2);

/**
 * Organization Schema
 */
function sh_schema_organization() {
    $logo_id = get_theme_mod('custom_logo');
    $logo_url = $logo_id ? wp_get_attachment_image_url($logo_id, 'full') : '';
    
    return [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        '@id' => home_url('/#organization'),
        'name' => 'Saigon House',
        'url' => home_url('/'),
        'logo' => [
            '@type' => 'ImageObject',
            'url' => $logo_url ?: get_template_directory_uri() . '/assets/images/logo.png',
        ],
        'description' => 'Công ty thiết kế và xây dựng nhà uy tín hàng đầu tại TP.HCM với hơn 15 năm kinh nghiệm.',
        'foundingDate' => '2009',
        'sameAs' => [
            'https://www.facebook.com/saigonhouse',
            'https://www.youtube.com/@saigonhouse',
            'https://zalo.me/saigonhouse',
        ],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'telephone' => '+84-28-1234-5678',
            'contactType' => 'customer service',
            'availableLanguage' => ['Vietnamese', 'English'],
            'areaServed' => 'VN',
        ],
    ];
}

/**
 * WebSite Schema with SearchAction
 */
function sh_schema_website() {
    return [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        '@id' => home_url('/#website'),
        'url' => home_url('/'),
        'name' => get_bloginfo('name'),
        'description' => get_bloginfo('description'),
        'publisher' => [
            '@id' => home_url('/#organization'),
        ],
        'inLanguage' => 'vi-VN',
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => [
                '@type' => 'EntryPoint',
                'urlTemplate' => home_url('/?s={search_term_string}'),
            ],
            'query-input' => 'required name=search_term_string',
        ],
    ];
}

/**
 * LocalBusiness Schema
 */
function sh_schema_local_business() {
    $logo_id = get_theme_mod('custom_logo');
    $logo_url = $logo_id ? wp_get_attachment_image_url($logo_id, 'full') : '';
    
    return [
        '@context' => 'https://schema.org',
        '@type' => 'HomeAndConstructionBusiness',
        '@id' => home_url('/#localbusiness'),
        'name' => 'Saigon House - Thiết Kế & Xây Dựng Nhà',
        'image' => $logo_url,
        'url' => home_url('/'),
        'telephone' => '+84-28-1234-5678',
        'email' => 'info@saigonhouse.vn',
        'priceRange' => '₫₫₫',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => '123 Nguyễn Văn Linh',
            'addressLocality' => 'Quận 7',
            'addressRegion' => 'TP. Hồ Chí Minh',
            'postalCode' => '700000',
            'addressCountry' => 'VN',
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => '10.7285',
            'longitude' => '106.7215',
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '08:00',
                'closes' => '18:00',
            ],
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => 'Saturday',
                'opens' => '08:00',
                'closes' => '12:00',
            ],
        ],
        'areaServed' => [
            '@type' => 'GeoCircle',
            'geoMidpoint' => [
                '@type' => 'GeoCoordinates',
                'latitude' => '10.7769',
                'longitude' => '106.7009',
            ],
            'geoRadius' => '100000',
        ],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Dịch vụ Saigon House',
            'itemListElement' => [
                [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => 'Thiết kế kiến trúc',
                    ],
                ],
                [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => 'Xây nhà trọn gói',
                    ],
                ],
                [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => 'Thiết kế nội thất',
                    ],
                ],
            ],
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => '4.9',
            'reviewCount' => '256',
            'bestRating' => '5',
            'worstRating' => '1',
        ],
    ];
}

/**
 * Breadcrumb Schema
 */
function sh_schema_breadcrumb() {
    if (is_front_page()) {
        return null;
    }
    
    $items = [];
    $position = 1;
    
    // Home
    $items[] = [
        '@type' => 'ListItem',
        'position' => $position++,
        'name' => 'Trang chủ',
        'item' => home_url('/'),
    ];
    
    if (is_singular('post')) {
        // Category
        $categories = get_the_category();
        if ($categories) {
            $cat = $categories[0];
            $items[] = [
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => $cat->name,
                'item' => get_category_link($cat->term_id),
            ];
        }
        
        // Post title
        $items[] = [
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => get_the_title(),
        ];
    } elseif (is_page()) {
        // Page ancestors
        $ancestors = get_post_ancestors(get_the_ID());
        if ($ancestors) {
            $ancestors = array_reverse($ancestors);
            foreach ($ancestors as $ancestor_id) {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => $position++,
                    'name' => get_the_title($ancestor_id),
                    'item' => get_permalink($ancestor_id),
                ];
            }
        }
        
        // Current page
        $items[] = [
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => get_the_title(),
        ];
    } elseif (is_category() || is_tag() || is_tax()) {
        $items[] = [
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => single_term_title('', false),
        ];
    } elseif (is_archive()) {
        $items[] = [
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => get_the_archive_title(),
        ];
    }
    
    if (count($items) <= 1) {
        return null;
    }
    
    return [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $items,
    ];
}

/**
 * Article Schema (for blog posts)
 */
function sh_schema_article() {
    global $post;
    
    $author = get_the_author();
    $author_url = get_author_posts_url(get_the_author_meta('ID'));
    $thumbnail = get_the_post_thumbnail_url($post->ID, 'large');
    
    return [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        '@id' => get_permalink() . '#article',
        'mainEntityOfPage' => get_permalink(),
        'headline' => get_the_title(),
        'description' => wp_trim_words(get_the_excerpt() ?: get_the_content(), 30, '...'),
        'image' => $thumbnail ?: get_template_directory_uri() . '/assets/images/og-default.jpg',
        'datePublished' => get_the_date('c'),
        'dateModified' => get_the_modified_date('c'),
        'author' => [
            '@type' => 'Person',
            'name' => $author,
            'url' => $author_url,
        ],
        'publisher' => [
            '@id' => home_url('/#organization'),
        ],
        'isPartOf' => [
            '@id' => home_url('/#website'),
        ],
        'wordCount' => str_word_count(strip_tags(get_the_content())),
        'articleSection' => get_the_category() ? get_the_category()[0]->name : 'Blog',
        'inLanguage' => 'vi-VN',
    ];
}

/**
 * WebPage Schema
 */
function sh_schema_webpage() {
    $page_type = is_front_page() ? 'WebPage' : 'WebPage';
    
    return [
        '@context' => 'https://schema.org',
        '@type' => $page_type,
        '@id' => get_permalink() . '#webpage',
        'url' => get_permalink(),
        'name' => get_the_title() ?: get_bloginfo('name'),
        'description' => sh_seo_get_description(),
        'isPartOf' => [
            '@id' => home_url('/#website'),
        ],
        'about' => [
            '@id' => home_url('/#organization'),
        ],
        'inLanguage' => 'vi-VN',
        'potentialAction' => [
            '@type' => 'ReadAction',
            'target' => [get_permalink()],
        ],
    ];
}
