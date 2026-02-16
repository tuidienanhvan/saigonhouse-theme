<?php
/**
 * Template Part: Villa Designs (Light Mosaic / Bento Grid)
 * 
 * @package SaigonHouse
 */
?>
<section class="py-16 md:py-32 bg-gray-50 relative overflow-hidden font-sans" id="villa-designs">
    <!-- 1. Blueprint Grid Background (Major & Minor Lines) - Centered -->
    <!-- 1. Blueprint Grid Background (Major & Minor Lines) - Centered -->
    <div class="absolute inset-0 z-0 opacity-10 pointer-events-none"
         style="background-image: 
            linear-gradient(to right, #ccc 1px, transparent 1px),
            linear-gradient(to bottom, #ccc 1px, transparent 1px);
            background-size: 40px 40px;
            background-position: center top;">
    </div>
    <div class="absolute inset-0 z-0 opacity-5 pointer-events-none"
         style="background-image: 
            linear-gradient(to right, #000 1px, transparent 1px),
            linear-gradient(to bottom, #000 1px, transparent 1px);
            background-size: 200px 200px;
            background-position: center top;">
    </div>

    <!-- 2. Technical Decorations (Measurements & Guides) -->
    <!-- Top Ruler: Matched to 40px grid -->
    <div class="absolute top-0 left-0 w-full h-8 border-b border-gray-300 flex items-end px-0 opacity-40 font-mono text-[9px] overflow-hidden select-none">
        <?php for($i=0; $i<50; $i++): ?>
            <div class="flex-shrink-0 relative h-full flex items-end" style="width: 40px;">
                <span class="absolute bottom-1 left-1 text-gray-500"><?php echo $i * 10; ?></span>
                <div class="w-px h-2 bg-gray-400 absolute bottom-0 left-0"></div>
                <!-- Sub-ticks -->
                <div class="w-px h-1 bg-gray-300 absolute bottom-0 left-[20px]"></div>
            </div>
        <?php endfor; ?>
    </div>

    <!-- Left Ruler: Matched to 40px grid (Hide 0 to avoid double) -->
    <div class="absolute top-0 left-0 h-full w-8 border-r border-gray-300 flex flex-col items-end py-0 opacity-40 font-mono text-[9px] hidden md:flex overflow-hidden select-none">
        <?php for($i=0; $i<30; $i++): ?>
             <div class="flex-shrink-0 relative w-full flex items-start justify-end pr-1" style="height: 40px;">
                <?php if($i > 0): ?>
                    <span class="absolute top-1 right-2 w-4 text-right text-gray-500"><?php echo $i * 10; ?></span>
                <?php endif; ?>
                <div class="h-px w-2 bg-gray-400 absolute top-0 right-0"></div>
                <!-- Sub-ticks -->
                <div class="h-px w-1 bg-gray-300 absolute top-[20px] right-0"></div>
            </div>
        <?php endfor; ?>
    </div>

    <div class="container mx-auto px-4 md:px-6 relative z-10">
        <!-- Main Content Wrapper -->
        <div class="relative max-w-6xl mx-auto">
            
            <div class="flex flex-col md:flex-row items-start justify-between gap-8 md:gap-12 pt-2">
                
                <!-- Left: Big Title Block -->
                <div class="w-full md:w-1/2 relative">
                    
                    <div class="relative z-10">
                        <span class="inline-block py-1 px-2 bg-gray-900 text-white text-[10px] font-bold tracking-[0.2em] uppercase mb-4">
                            Kiến Trúc
                        </span>
                        <h2 class="text-4xl md:text-8xl font-black text-gray-900 leading-[0.9] tracking-tighter mb-4">
                            DI SẢN <br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-green-600 italic font-serif pr-2" style="-webkit-text-stroke: 1px #166534;">
                                XANH
                            </span>
                        </h2>
                    </div>
                </div>

                <!-- Right: Description & Specs -->
                <div class="w-full md:w-1/2 pt-0 md:pt-4 relative">
                    <p class="text-base md:text-xl text-gray-700 font-medium leading-relaxed mb-6 md:mb-8 pl-0 md:pl-8 border-l-0 md:border-l-2 border-primary/30">
                        "Nơi thiên nhiên giao hòa trong từng hơi thở, kiến tạo chuẩn mực sống 
                        <span class="font-bold text-primary underline decoration-2 underline-offset-4 decoration-primary/30">thượng&nbsp;lưu</span> 
                        giữa lòng phố thị."
                    </p>

                    <!-- Tech Specs Grid -->
                    <div class="grid grid-cols-2 gap-4 max-w-sm pl-0 md:pl-8">
                        <div>
                            <span class="block text-[10px] text-gray-400 uppercase tracking-wider mb-1">Diện Tích</span>
                            <span class="block text-xl font-bold text-gray-900 font-mono">300m²</span>
                        </div>
                        <div>
                            <span class="block text-[10px] text-gray-400 uppercase tracking-wider mb-1">Phong Cách</span>
                            <span class="block text-xl font-bold text-gray-900 font-mono">Modern</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Bento Grid / Mosaic -->
        <!-- Mobile: Flex Column (Featured) + Horizontal Scroll (Others). Desktop: Grid -->
        <div class="flex flex-col md:grid md:grid-cols-2 lg:grid-cols-4 md:grid-rows-2 gap-6 md:gap-4 h-auto lg:h-[600px] mt-12 md:mt-16">
            
            <!-- Item 1: Large Featured (Always Top/Full on Mobile, Spans 2 cols on Desktop) -->
            <div class="w-full md:w-auto lg:col-span-2 lg:row-span-2 group relative rounded-2xl md:rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 cursor-pointer h-[300px] lg:h-auto">
                <img src="https://images.unsplash.com/photo-1613977257363-707ba9348227?auto=format&fit=crop&w=1200&q=90" 
                     alt="Biệt Thự Hiện Đại" 
                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-500"></div>
                
                <div class="absolute bottom-6 left-6 right-6 translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                    <span class="bg-secondary text-white text-xs font-bold px-3 py-1 rounded mb-2 inline-block shadow-md">Nổi Bật</span>
                    <h3 class="text-xl md:text-3xl font-bold text-white mb-2 drop-shadow-md">Harmony Riverside Villa</h3>
                    <p class="text-gray-100 text-xs md:text-sm opacity-100 md:opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100 line-clamp-2 font-medium">
                        Thiết kế mở với hồ bơi vô cực và sân vườn nhiệt đới, kiến tạo chuẩn mực sống nghỉ dưỡng.
                    </p>
                </div>
            </div>

            <!-- Wrapper for Scrollable Items on Mobile -->
            <div class="flex md:contents overflow-x-auto md:overflow-visible gap-4 -mx-4 px-4 md:mx-0 md:px-0 scrollbar-hide snap-x snap-mandatory pb-4 md:pb-0">
                
                <!-- Item 2: Medium -->
                <div class="min-w-[70vw] md:min-w-0 snap-center shrink-0 group relative rounded-2xl md:rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 cursor-pointer block h-[200px] lg:h-auto">
                    <img src="https://images.unsplash.com/photo-1600607687644-c7171b42498f?auto=format&fit=crop&w=600&q=80" 
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-500"></div>
                    <div class="absolute bottom-4 left-4 translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                        <h4 class="text-white font-bold text-lg drop-shadow-md">Biệt Thự Tân Cổ Điển</h4>
                    </div>
                </div>

                <!-- Item 3: Medium -->
                <div class="min-w-[70vw] md:min-w-0 snap-center shrink-0 group relative rounded-2xl md:rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 cursor-pointer block h-[200px] lg:h-auto">
                    <img src="https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=600&q=80" 
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-500"></div>
                    <div class="absolute bottom-4 left-4 translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                        <h4 class="text-white font-bold text-lg drop-shadow-md">Biệt Thự Mái Thái</h4>
                    </div>
                </div>

                <!-- Item 4: Wide -->
                <div class="min-w-[70vw] md:min-w-0 snap-center shrink-0 md:col-span-2 lg:col-span-1 group relative rounded-2xl md:rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 cursor-pointer block h-[200px] lg:h-auto">
                     <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=600&q=80" 
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-500"></div>
                    <div class="absolute bottom-4 left-4 translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                        <h4 class="text-white font-bold text-lg drop-shadow-md">Biệt Thự Phố 2025</h4>
                    </div>
                </div>

                <!-- Item 5: View All (Collection) -->
                <div class="min-w-[70vw] md:min-w-0 snap-center shrink-0 group relative rounded-2xl md:rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 cursor-pointer bg-gray-900 block h-[200px] lg:h-auto">
                    <img src="https://images.unsplash.com/photo-1628624747186-a941c476b7ef?auto=format&fit=crop&w=600&q=80" 
                         alt="Thư viện thiết kế" 
                         class="w-full h-full object-cover opacity-60 group-hover:opacity-40 group-hover:scale-110 transition-all duration-700">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>

                    <div class="absolute inset-0 p-6 flex flex-col justify-between">
                        <div>
                            <span class="text-secondary text-xs font-bold uppercase tracking-widest mb-1 block">Khám Phá</span>
                            <h3 class="text-xl md:text-2xl font-black text-white leading-tight">
                                Hơn 50+<br>Mẫu Mới 2025
                            </h3>
                        </div>
                        
                        <div class="flex items-center justify-between mt-4">
                            <span class="text-white/80 text-sm font-medium group-hover:text-white transition-colors border-b border-transparent group-hover:border-white/50 pb-0.5">Xem bộ sưu tập</span>
                            <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all duration-300 transform group-hover:rotate-45">
                                <i data-lucide="arrow-right" class="w-5 h-5"></i>
                            </div>
                        </div>
                    </div>
                    
                    <a href="<?php echo home_url('/thiet-ke-biet-thu'); ?>" class="absolute inset-0 z-20" aria-label="Xem tất cả mẫu"></a>
                </div>
            </div>
        </div>

        <div class="md:hidden mt-8 text-center">
             <a href="<?php echo home_url('/thiet-ke-biet-thu'); ?>" class="btn-primary w-full py-4 rounded-xl font-bold shadow-lg">
                Xem Tất Cả Biệt Thự
            </a>
        </div>
    </div>
</section>
