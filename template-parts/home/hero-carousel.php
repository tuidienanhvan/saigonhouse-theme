<?php
/**
 * Template Part: Hero Carousel (SwiperJS)
 * 
 * @package SaigonHouse
 */

// Default Slides (Fallback)
$default_slides = [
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
];

// Get Front Page ID
$front_page_id = get_option('page_on_front');

// Build slides: Always 3 slides, merge with defaults
$slides = [];
for ($i = 1; $i <= 3; $i++) {
    $default = $default_slides[$i - 1];
    
    // Get meta values (only if front page exists)
    $bg = $front_page_id ? get_post_meta($front_page_id, "_sh_hero_{$i}_bg", true) : '';
    $title = $front_page_id ? get_post_meta($front_page_id, "_sh_hero_{$i}_title", true) : '';
    $subtitle = $front_page_id ? get_post_meta($front_page_id, "_sh_hero_{$i}_subtitle", true) : '';
    $btn_text = $front_page_id ? get_post_meta($front_page_id, "_sh_hero_{$i}_btn_text", true) : '';
    $btn_link = $front_page_id ? get_post_meta($front_page_id, "_sh_hero_{$i}_btn_link", true) : '';
    
    // Always add slide - use meta if available, otherwise use default
    $slides[] = [
        'image'    => !empty($bg) ? $bg : $default['image'],
        'title'    => !empty($title) ? $title : $default['title'],
        'subtitle' => !empty($subtitle) ? $subtitle : $default['subtitle'],
        'btn_text' => !empty($btn_text) ? $btn_text : $default['btn_text'],
        'link'     => !empty($btn_link) ? $btn_link : $default['link'],
    ];
}
?>
<section id="hero-carousel" class="relative h-[100dvh] md:h-[800px] min-h-[500px] font-sans overflow-hidden bg-black" aria-label="Slider giới thiệu Saigon House">
    
    <!-- Carousel Container -->
    <div id="sh-hero-slider" class="relative w-full h-full group bg-black">
        
        <!-- Slides Wrapper -->
        <div class="relative w-full h-full">
            <?php foreach($slides as $index => $slide): 
                $image = isset($slide['image']) ? $slide['image'] : '';
                $title = isset($slide['title']) ? $slide['title'] : '';
                $subtitle = isset($slide['subtitle']) ? $slide['subtitle'] : '';
                $btn_text = isset($slide['btn_text']) ? $slide['btn_text'] : 'Xem Chi Tiết';
                $link = isset($slide['link']) ? $slide['link'] : '#';
                $active_class = ($index === 0) ? 'active' : '';
            ?>
            <!-- Slide Item -->
            <div class="carousel-slide absolute inset-0 w-full h-full transition-opacity duration-1000 ease-in-out opacity-0 z-0 <?php echo $active_class; ?>" 
                 data-index="<?php echo $index; ?>">
                
                <!-- Background Image (Ken Burns Target) -->
                <img src="<?php echo esc_url($image); ?>" class="slide-bg absolute inset-0 w-full h-full object-cover z-0" alt="Background" />

                <!-- Overlay -->
                <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent z-0"></div>
                
                <!-- Content -->
                <div class="absolute inset-0 z-10 flex items-center">
                    <div class="container mx-auto px-4 md:px-8">
                        <div class="max-w-3xl">
                            <!-- Badge -->
                            <div class="hero-content inline-flex items-center gap-1.5 md:gap-2 bg-white/10 backdrop-blur-md border border-white/20 rounded-full px-2.5 py-0.5 md:px-4 md:py-1.5 mb-3 md:mb-6">
                                <span class="w-1 h-1 md:w-2 md:h-2 rounded-full bg-secondary animate-pulse"></span>
                                <span class="text-white text-[9px] md:text-sm font-bold uppercase tracking-wider">Kiến Trúc & Xây Dựng Saigon House</span>
                            </div>

                            <!-- Main Title -->
                            <h1 class="hero-content text-3xl sm:text-4xl md:text-6xl lg:text-7xl font-extrabold text-white leading-tight mb-3 md:mb-6 drop-shadow-xl py-1 md:py-2">
                                <?php 
                                $words = preg_split('/\s+/', trim($title), -1, PREG_SPLIT_NO_EMPTY);
                                if (count($words) === 5) {
                                    echo esc_html($words[0] . ' ' . $words[1] . ' ' . $words[2]);
                                    echo ' <br class="block" /> '; 
                                    echo esc_html($words[3] . ' ' . $words[4]);
                                } else {
                                    echo esc_html($title);
                                }
                                ?>
                            </h1>

                            <!-- Description -->
                            <p class="hero-content text-xs sm:text-sm md:text-xl text-gray-200 mb-4 md:mb-8 max-w-xl font-light leading-relaxed line-clamp-2 md:line-clamp-none">
                                <?php echo esc_html($subtitle); ?>
                            </p>

                            <!-- Buttons -->
                            <div class="hero-content flex flex-row gap-2 md:gap-4">
                                <a href="<?php echo esc_url($link); ?>" class="bg-primary hover:brightness-110 text-white font-bold py-2.5 px-4 md:py-4 md:px-8 rounded-full shadow-[0_10px_20px_rgba(0,0,0,0.15)] hover:shadow-xl transition-all hover:-translate-y-1 uppercase tracking-wider text-[10px] md:text-sm flex items-center justify-center gap-1.5 md:gap-2 group">
                                    <span><?php echo esc_html($btn_text); ?></span>
                                    <!-- Inline SVG Arrow -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3 md:w-4 md:h-4 transition-transform group-hover:translate-x-1"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </a>
                                <a href="<?php echo home_url('/du-toan'); ?>" class="bg-white/10 backdrop-blur-sm border border-white/30 text-white hover:bg-white hover:text-primary font-bold py-2.5 px-4 md:py-4 md:px-8 rounded-full shadow-lg transition-all hover:-translate-y-1 uppercase tracking-wider text-[10px] md:text-sm text-center">
                                    Dự Toán Online
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Navigation Buttons -->
        <button id="hero-prev" class="absolute top-1/2 left-4 md:left-8 -translate-y-1/2 w-10 h-10 md:w-12 md:h-12 rounded-full bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 flex items-center justify-center text-white transition-all z-20 opacity-0 group-hover:opacity-100 hover:scale-110">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 md:w-6 md:h-6"><path d="m15 18-6-6 6-6"/></svg>
        </button>
        <button id="hero-next" class="absolute top-1/2 right-4 md:right-8 -translate-y-1/2 w-10 h-10 md:w-12 md:h-12 rounded-full bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 flex items-center justify-center text-white transition-all z-20 opacity-0 group-hover:opacity-100 hover:scale-110">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 md:w-6 md:h-6"><path d="m9 18 6-6-6-6"/></svg>
        </button>

        <!-- Pagination Dots -->
        <div class="absolute bottom-8 right-8 z-20 flex gap-2">
            <?php foreach($slides as $index => $slide): 
                $active_dot = ($index === 0) ? 'active' : '';
            ?>
                <button class="carousel-dot w-2 h-2 rounded-full bg-white/40 transition-all duration-300 hover:bg-white/80 <?php echo $active_dot; ?>" 
                        data-index="<?php echo $index; ?>">
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
/* Robust CSS for Carousel (Event-Driven) */
.carousel-slide {
    display: none; /* Hide inactive slides completely to save memory */
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    will-change: opacity, transform; /* Hint for browser composition */
}
/* Active is handled by JS inline styles mainly, but helper classes are good */
.carousel-slide.active {
    display: block;
    z-index: 20;
    opacity: 1;
}
.carousel-slide.incoming {
    display: block;
    z-index: 30;
    opacity: 0;
}

/* Ken Burns Zoom Effect */
/* Ken Burns Zoom Effect */
.carousel-slide .slide-bg {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: scale(1);
    transform-origin: center center;
    will-change: transform;
}

/* Force Zoom using Keyframes for reliability */
.carousel-slide.active .slide-bg,
.carousel-slide.incoming .slide-bg {
    animation: zoomEffect 12s linear forwards;
}

@keyframes zoomEffect {
    0% { transform: scale(1); }
    100% { transform: scale(1.15); }
}

.carousel-dot.active {
    width: 32px; /* w-8 */
    background-color: var(--sh-green, #16a34a);
    opacity: 1;
}

/* CSS Animation for Content Entrance */
/* 1. HIDE content by default to prevent flash */
.hero-content {
    opacity: 0;
    transform: translateY(30px);
    transition: none; /* No transition, controlled by animation */
}

/* 2. Animate ONLY when ACTIVE (not incoming, wait for bg to settle a bit) */
.carousel-slide.active .hero-content {
    animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
}

/* 3. Stagger Delays */
.carousel-slide.active .hero-content:nth-child(1) { animation-delay: 0.4s; } /* Badge */
.carousel-slide.active .hero-content:nth-child(2) { animation-delay: 0.6s; } /* Title */
.carousel-slide.active .hero-content:nth-child(3) { animation-delay: 0.8s; } /* Desc */
.carousel-slide.active .hero-content:nth-child(4) { animation-delay: 1.0s; } /* Buttons */

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
