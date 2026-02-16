<?php
/**
 * Template Part: Featured Projects (Dark Technical Slider)
 * 
 * @package SaigonHouse
 */
?>
<section class="py-24 relative overflow-hidden font-sans" style="font-family: 'Be Vietnam Pro', sans-serif !important; background: radial-gradient(circle at center, #0f172a 0%, #000000 100%);">
    
    <!-- Cinematic Noise Texture -->
    <div class="absolute inset-0 opacity-[0.05] pointer-events-none mix-blend-overlay" style="background-image: url('data:image/svg+xml,%3Csvg viewBox=%220 0 200 200%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cfilter id=%22noiseFilter%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.65%22 numOctaves=%223%22 stitchTiles=%22stitch%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23noiseFilter)%22/%3E%3C/svg%3E');"></div>
    
    <!-- ARCHITECTURAL SVG DECORATIONS -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <!-- Large Rotating Compass (Right) -->
        <svg class="absolute -top-20 -right-20 w-[600px] h-[600px] text-white/5 animate-[spin_60s_linear_infinite]" viewBox="0 0 100 100" fill="none">
            <circle cx="50" cy="50" r="48" stroke="currentColor" stroke-width="0.2" stroke-dasharray="4 4"/>
            <circle cx="50" cy="50" r="35" stroke="currentColor" stroke-width="0.5" stroke-opacity="0.5"/>
            <circle cx="50" cy="50" r="20" stroke="currentColor" stroke-width="0.2"/>
            <line x1="50" y1="0" x2="50" y2="100" stroke="currentColor" stroke-width="0.2"/>
            <line x1="0" y1="50" x2="100" y2="50" stroke="currentColor" stroke-width="0.2"/>
        </svg>

        <!-- Technical Grid (Left) -->
        <svg class="absolute top-20 -left-10 w-[400px] h-[400px] text-white/5" viewBox="0 0 100 100" fill="none">
            <path d="M10 10 H90 V90 H10 Z" stroke="currentColor" stroke-width="0.2"/>
            <path d="M10 10 L90 90" stroke="currentColor" stroke-width="0.2"/>
            <path d="M90 10 L10 90" stroke="currentColor" stroke-width="0.2"/>
            <circle cx="50" cy="50" r="10" stroke="currentColor" stroke-width="0.5"/>
        </svg>

        <!-- Floating Abstract Lines -->
        <div class="absolute bottom-20 left-1/4 w-32 h-px bg-gradient-to-r from-transparent via-secondary/30 to-transparent"></div>
        <div class="absolute top-1/4 right-1/3 w-20 h-20 border border-primary/10 rounded-full"></div>
    </div>
    
    <!-- Premium Border Accents -->
    <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>
    <div class="absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>

    <!-- Spotlight Effect -->
    <div class="absolute -top-1/2 left-1/2 -translate-x-1/2 w-[1000px] h-[500px] bg-secondary/5 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="container mx-auto px-4 relative z-10">
        <!-- Section Header (Refined Layout) -->
        <div class="relative flex flex-col items-center justify-center mb-20 text-center">
             <!-- Decorative Title Flankers -->
             <div class="absolute top-1/2 left-10 md:left-40 w-24 md:w-48 h-px bg-gradient-to-r from-transparent to-white/20 hidden md:block"></div>
             <div class="absolute top-1/2 right-10 md:right-40 w-24 md:w-48 h-px bg-gradient-to-l from-transparent to-white/20 hidden md:block"></div>

            <span class="inline-block py-1 px-4 rounded-full border border-white/10 bg-white/5 text-secondary font-bold tracking-[0.2em] uppercase text-[10px] md:text-xs mb-5 backdrop-blur-md shadow-lg">
                Năng Lực Thi Công
            </span>
            <h2 class="text-4xl md:text-6xl font-black text-white leading-tight mb-2 drop-shadow-2xl relative inline-block">
                Dự Án <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary via-white to-secondary">Tiêu Biểu</span>
                <!-- Tech Decor -->
                <svg class="absolute -top-6 -right-8 w-8 h-8 text-primary/30 animate-pulse" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L15 8L21 9L17 14L18 20L12 17L6 20L7 14L3 9L9 8L12 2Z"/></svg>
            </h2>
            <p class="text-gray-400 font-light text-sm tracking-wide max-w-lg mx-auto mt-4 border-t border-white/5 pt-4">
                Tinh hoa kiến trúc & dấu ấn cá nhân trong từng công trình
            </p>
        </div>

        <!-- FEATURED PROJECTS MARQUEE (Top Row - Left) -->
        <div class="relative w-full overflow-hidden group/marquee mb-12" 
             style="-webkit-mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent); mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);">
            
            <div class="animate-marquee hover:[animation-play-state:paused]" 
                 style="display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; width: max-content !important; gap: 32px;">
                <?php
                $projects = [
                    ['title' => 'SH HOUSE - QUẬN 7', 'year' => '2024', 'type' => 'Thi Công Trọn Gói', 'img' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1000&q=80', 'area' => '500m2'],
                    ['title' => 'VILLA RIVERSIDE', 'year' => '2023', 'type' => 'Thiết Kế Kiến Trúc', 'img' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=80', 'area' => '800m2'],
                    ['title' => 'OFFICE BUILDING', 'year' => '2023', 'type' => 'Cải Tạo Văn Phòng', 'img' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1000&q=80', 'area' => '1200m2'],
                    ['title' => 'GARDEN HOUSE', 'year' => '2022', 'type' => 'Xây Dựng Phần Thô', 'img' => 'https://images.unsplash.com/photo-1590333946351-1c3a64966d5b?auto=format&fit=crop&w=1000&q=80', 'area' => '300m2']
                ];

                $display_projects = array_merge($projects, $projects, $projects, $projects); 

                foreach ($display_projects as $key => $p):
                ?>
                <div class="w-[85vw] md:w-[500px] lg:w-[600px] flex-shrink-0 relative group rounded-[2.5rem] overflow-hidden aspect-[16/9] cursor-pointer border border-white/10 shadow-2xl">
                    <img src="<?php echo esc_url($p['img']); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 opacity-80 group-hover:opacity-100" alt="<?php echo esc_attr($p['title']); ?>">
                    
                    <!-- Dark Gradient Overlay (Enhanced for Readability) -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-90"></div>

                    <!-- Info Overlay -->
                    <div class="absolute bottom-0 left-0 right-0 p-8 md:p-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-3 mb-3">
                                <span class="bg-primary/20 text-primary border border-primary/30 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider backdrop-blur-sm shadow-sm">
                                    <?php echo esc_html($p['type']); ?>
                                </span>
                                 <span class="text-gray-300 text-sm font-bold border-l border-white/20 pl-3 drop-shadow-md">
                                    <?php echo esc_html($p['year']); ?>
                                </span>
                            </div>
                            <h3 class="text-2xl md:text-3xl font-extrabold text-white mb-2 leading-tight drop-shadow-lg">
                                <?php echo esc_html($p['title']); ?>
                            </h3>
                            <p class="text-gray-300 text-sm flex items-center gap-2 font-medium drop-shadow-md">
                                <i data-lucide="map-pin" class="w-4 h-4 text-secondary drop-shadow-sm"></i> Tp. Hồ Chí Minh
                                <span class="mx-2 text-gray-500">|</span>
                                <i data-lucide="maximize" class="w-4 h-4 text-secondary drop-shadow-sm"></i> <?php echo esc_html($p['area']); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- DECORATIVE TEXT MARQUEE (Bottom Row - Right) -->
        <div class="relative w-full overflow-hidden pointer-events-none mt-8" 
             style="-webkit-mask-image: linear-gradient(to right, transparent, black 20%, black 80%, transparent); mask-image: linear-gradient(to right, transparent, black 20%, black 80%, transparent);">
            
            <div class="animate-marquee-reverse" 
                 style="display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; width: max-content !important; gap: 64px;">
                <?php
                $keywords = ['ARCHITECTURE', 'INTERIOR DESIGN', 'CONSTRUCTION', 'LANDSCAPE', 'PLANNING', 'RENOVATION'];
                $display_keywords = array_merge($keywords, $keywords, $keywords, $keywords, $keywords);
                
                foreach ($display_keywords as $k):
                ?>
                <span class="text-6xl md:text-8xl font-black whitespace-nowrap drop-shadow-xl gold-sweep-text" style="-webkit-text-stroke: 1px rgba(255,255,255,0.3);">
                    <?php echo esc_html($k); ?>
                </span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Architectural Grid Core -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[80vw] h-[80vw] border border-white/5 rounded-full pointer-events-none animate-[pulse_10s_infinite]"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[60vw] h-[60vw] border border-dashed border-white/5 rounded-full pointer-events-none animate-[spin_120s_linear_infinite]"></div>

    <style>
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); } 
        }
        @keyframes marquee-reverse {
            0% { transform: translateX(-50%); }
            100% { transform: translateX(0); } 
        }
        .animate-marquee {
            animation: marquee 60s linear infinite;
        }
        .animate-marquee-reverse {
            animation: marquee-reverse 50s linear infinite;
        }
        
        /* GOLDEN SWEEP ANIMATION */
        .gold-sweep-text {
            background: linear-gradient(110deg, rgba(255,255,255,0) 40%, rgba(255, 215, 0, 0.8) 50%, rgba(255,255,255,0) 60%);
            background-size: 200% 100%;
            -webkit-background-clip: text;
            background-clip: text;
            color: rgba(255,255,255,0.05); /* Keep base low opacity */
            -webkit-text-fill-color: transparent; /* Ensure gradient shows */
            animation: goldShine 3s linear infinite;
        }
        @keyframes goldShine {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* FIX PAUSE ON HOVER */
        .group\/marquee:hover .animate-marquee {
            animation-play-state: paused !important;
        }
    </style>
</section>
