<?php
/**
 * Template Part: Service Links (Pricing) - Premium Glass Style
 * 
 * @package SaigonHouse
 */
?>
<!-- Service Links: Matte Modern Style -->
<section class="relative z-30 -mt-24 pb-16 px-4 pointer-events-none">
    <div class="container mx-auto">
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 max-w-7xl mx-auto pointer-events-auto">
            
            <?php
            $services = [
                [
                    'number' => '01',
                    'title' => 'Thiết Kế Kiến Trúc',
                    'subtitle' => 'Sáng tạo không gian sống đẳng cấp',
                    'link' => '/thiet-ke',
                ],
                [
                    'number' => '02',
                    'title' => 'Xây Dựng Phần Thô',
                    'subtitle' => 'Vững chắc nền móng tương lai',
                    'link' => '/xay-nha-phan-tho',
                ],
                [
                    'number' => '03',
                    'title' => 'Xây Nhà Trọn Gói',
                    'subtitle' => 'Chìa khóa trao tay',
                    'link' => '/xay-nha-tron-goi',
                ],
            ];

            foreach ($services as $index => $item):
            ?>
            <a href="<?php echo esc_url($item['link']); ?>" 
               class="group relative block overflow-hidden rounded-2xl bg-gradient-to-br from-primary to-[#0e5f48] shadow-lg transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl">
                
                <!-- Subtle Texture/Noise Overlay -->
                <div class="absolute inset-0 opacity-10 pointer-events-none" 
                     style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 24px 24px;">
                </div>
                
                <!-- Glossy Shine Effect -->
                <div class="absolute -top-[50%] -left-[50%] w-[200%] h-[200%] bg-gradient-to-br from-white/10 via-transparent to-transparent rotate-45 pointer-events-none"></div>

                <div class="relative flex items-center p-6 lg:p-8 gap-6 z-10 h-full">
                    <!-- Number -->
                    <div class="text-4xl lg:text-5xl font-bold text-white/20 shrink-0 font-sans tracking-tighter group-hover:text-white/40 transition-colors duration-500">
                        <?php echo esc_html($item['number']); ?>
                    </div>

                    <!-- Content -->
                    <div class="flex flex-col flex-1 border-l border-white/20 pl-6 transition-all duration-300">
                        <h3 class="text-xl font-bold text-white uppercase leading-snug mb-2 tracking-wide">
                            <?php echo esc_html($item['title']); ?>
                        </h3>
                        <!-- Full Text (No Truncate) -->
                        <p class="text-white/90 text-sm font-medium leading-relaxed group-hover:text-white transition-colors">
                            <?php echo esc_html($item['subtitle']); ?>
                        </p>
                    </div>

                    <!-- Arrow Icon -->
                    <div class="self-center w-8 h-8 md:w-10 md:h-10 rounded-full border border-white/20 flex items-center justify-center text-white/60 group-hover:bg-white group-hover:text-primary transition-all duration-500 transform group-hover:-rotate-45 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>

        </div>
    </div>
</section>
