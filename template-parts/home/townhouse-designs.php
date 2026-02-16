<?php
/**
 * Template Part: Townhouse Designs (Architectural & Branded)
 * 
 * @package SaigonHouse
 */
?>
<section class="py-12 md:py-24 bg-white relative overflow-hidden" style="font-family: 'Be Vietnam Pro', sans-serif !important;">
    <!-- Clean Background (Removed Grid) -->
    
    <!-- Decorative Watermark (Adjusted for better font rendering) -->
    <div class="absolute top-10 left-0 text-[12vw] md:text-[10vw] font-bold text-gray-50 opacity-50 select-none leading-none -translate-x-4 md:-translate-x-10 pointer-events-none" style="font-family: 'Be Vietnam Pro', sans-serif;">
        TOWNHOUSE
    </div>

    <!-- Floating Shapes -->
    <div class="absolute top-20 right-20 w-20 h-20 md:w-32 md:h-32 border-4 border-secondary/10 rounded-full animate-pulse pointer-events-none"></div>
    <div class="absolute bottom-20 left-10 w-16 h-16 md:w-24 md:h-24 bg-primary/5 rounded-lg rotate-12 pointer-events-none"></div>

    <div class="container mx-auto px-4 relative z-10">
        <!-- Header -->
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between mb-8 md:mb-16 gap-6">
            <div class="max-w-2xl">
                <div class="flex items-center gap-3 mb-2 md:mb-4">
                    <span class="w-8 md:w-12 h-1 bg-secondary rounded-full"></span>
                    <span class="text-secondary font-bold tracking-widest uppercase text-xs md:text-sm">Bộ Sưu Tập 2025</span>
                </div>
                <h2 class="text-3xl md:text-5xl font-extrabold text-gray-900 leading-tight font-sans">
                    Kiến Trúc <span class="text-primary inline-block relative">
                        Nhà Phố

                        <!-- Decorative Underline -->
                        <svg class="absolute w-full h-3 md:h-4 -bottom-1 md:-bottom-2 left-0 text-secondary" viewBox="0 0 100 15" preserveAspectRatio="none">
                            <path d="M0 10 Q 50 15 100 10" stroke="currentColor" stroke-width="4" fill="none" class="opacity-30"/>
                            <path d="M0 10 Q 50 15 100 10" stroke="currentColor" stroke-width="2" fill="none"/>
                        </svg>
                    </span>
                </h2>
                <p class="text-gray-500 text-base md:text-lg mt-4 md:mt-6 font-light">
                    Tuyển tập những mẫu thiết kế nhà phố tối ưu công năng, chuẩn phong thủy và  mang đậm dấu ấn cá nhân.
                </p>
            </div>

            <!-- Filter / Tab (Visual Only) - Scrollable on mobile -->
            <div class="w-full md:w-auto overflow-x-auto pb-2 md:pb-0">
                <div class="flex md:inline-flex bg-gray-100 p-1.5 rounded-full whitespace-nowrap">
                    <button class="px-5 md:px-6 py-2 rounded-full bg-white text-primary font-bold shadow-sm transition-all cursor-pointer hover:shadow-md text-sm md:text-base">Hiện Đại</button>
                    <button class="px-5 md:px-6 py-2 rounded-full text-gray-500 font-medium hover:bg-white/50 hover:text-gray-900 transition-all cursor-pointer text-sm md:text-base">Tân Cổ Điển</button>
                    <button class="px-5 md:px-6 py-2 rounded-full text-gray-500 font-medium hover:bg-white/50 hover:text-gray-900 transition-all cursor-pointer text-sm md:text-base">Mái Thái</button>
                </div>
            </div>
        </div>

        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
            <?php 
            $townhouses = [
                [
                    'img' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=600&q=80',
                    'title' => 'Nhà Phố Lệch Tầng',
                    'tag' => 'Mới Nhất'
                ],
                [
                    'img' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=600&q=80',
                    'title' => 'Nhà Phố Tân Cổ Điển',
                    'tag' => 'Sang Trọng'
                ],
                [
                    'img' => 'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=600&q=80',
                    'title' => 'Nhà Phố 2 Mặt Tiền',
                    'tag' => 'Thoáng Mát'
                ],
                [
                    'img' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=600&q=80',
                    'title' => 'Nhà Phố Mái Thái',
                    'tag' => 'Phổ Biến'
                ]
            ];
            
            foreach ($townhouses as $index => $item):
            ?>
            <div class="group relative bg-white pb-4 md:pb-6 rounded-[1.5rem] md:rounded-[2rem] shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden cursor-pointer">
                <!-- Image Wrapper -->
                <div class="relative h-[250px] md:h-[320px] overflow-hidden rounded-[1.5rem] md:rounded-[2rem] m-2 mb-3 md:mb-4">
                    <img src="<?php echo esc_url($item['img']); ?>" alt="<?php echo esc_attr($item['title']); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    
                    <div class="absolute top-4 left-4">
                         <span class="bg-secondary text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full shadow-lg">
                            <?php echo esc_html($item['tag']); ?>
                         </span>
                    </div>

                    <!-- Action Button Overlay Removed -->
                </div>

                <!-- Info -->
                <div class="px-4 md:px-6 py-4 md:py-6 relative bg-white rounded-b-[1.5rem] md:rounded-b-[2rem] transition-colors duration-300 z-10">
                    <h3 class="text-lg md:text-xl font-bold text-gray-900 group-hover:text-primary transition-colors mb-4 text-center font-sans tracking-tight leading-snug">
                        <?php echo esc_html($item['title']); ?>
                    </h3>
                    
                    <!-- Decor Stats Badges -->
                    <div class="flex items-center justify-center gap-2 md:gap-3 pb-4 md:pb-6 border-b border-dashed border-gray-200 group-hover:border-transparent transition-all duration-300">
                        <div class="inline-flex items-center justify-center gap-2 px-3 md:px-4 h-7 md:h-8 rounded-full border border-gray-200 group-hover:border-primary transition-colors bg-white shadow-sm">
                            <span class="text-[10px] md:text-xs font-bold text-gray-700 font-sans tracking-tight leading-none pt-[1px]"><?php echo esc_html($item['area'] ?? '5x20m'); ?></span>
                        </div>
                        <div class="inline-flex items-center justify-center gap-2 px-3 md:px-4 h-7 md:h-8 rounded-full border border-gray-200 group-hover:border-primary transition-colors bg-white shadow-sm">
                            <span class="text-[10px] md:text-xs font-bold text-gray-700 font-sans tracking-tight leading-none pt-[1px]"><?php echo esc_html($item['floors'] ?? '3 Tầng'); ?></span>
                        </div>
                    </div>

                    <!-- Centered View Button -->
                    <div class="absolute bottom-4 inset-x-0 flex justify-center opacity-0 transform translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 text-center">
                        <span class="inline-flex items-center gap-2 text-primary font-bold text-xs uppercase tracking-widest border-b-2 border-primary/20 hover:border-primary transition-all pb-1 cursor-pointer">
                            Xem Chi Tiết <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Mobile View All -->
        <div class="md:hidden mt-8 text-center">
             <a href="<?php echo home_url('/thiet-ke-nha-pho'); ?>" class="btn-primary w-full py-4 rounded-xl font-bold shadow-lg">
                Xem Tất Cả Nhà Phố
            </a>
        </div>

    </div>
</section>
