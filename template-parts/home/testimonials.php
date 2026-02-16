<?php
/**
 * Template Part: Construction Diary (Strict Architectural)
 * 
 * Concept: Minimalist, Structural, Trustworthy.
 * Features: 
 * - Solid Typography (Black/Gray)
 * - Strict Grid Alignment (8:4)
 * - Structural Lines (No fancy decor)
 * @package SaigonHouse
 */
?>
<section class="py-12 md:py-24 bg-gray-50 font-sans" id="nhat-ky-thi-cong">
    <div class="container mx-auto px-4">
        
        <!-- Header: Soft & Modern -->
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between mb-8 md:mb-12 border-b border-gray-200 pb-6 gap-4 md:gap-0">
            <div>
                <div class="flex items-center gap-2 mb-2 md:mb-3">
                    <span class="w-8 md:w-12 h-1 bg-secondary rounded-full"></span>
                    <span class="text-[10px] md:text-xs font-bold text-gray-500 uppercase tracking-widest">Cập Nhật Tiến Độ 24/7</span>
                </div>
                <h2 class="text-3xl md:text-5xl font-black text-gray-900 leading-tight">
                    Nhật Ký <span class="text-secondary relative inline-block">
                        Thi Công
                        <svg class="absolute w-full h-2 md:h-3 -bottom-1 left-0 text-secondary opacity-20" viewBox="0 0 100 10" preserveAspectRatio="none"><path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="2" fill="none"/></svg>
                    </span>
                </h2>
            </div>
            <a href="/du-an" class="hidden md:flex items-center gap-2 group px-5 py-2.5 bg-white border border-gray-100 rounded-full hover:border-primary/30 transition-all shadow-sm hover:shadow-lg hover:-translate-y-0.5">
                <span class="text-sm font-bold text-gray-600 group-hover:text-primary">Xem Toàn Bộ</span>
                <div class="w-6 h-6 rounded-full bg-gray-50 flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all">
                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                </div>
            </a>
        </div>

        <?php
        $default_videos = [
            [
                'title' => 'Gia đình Chị Lan - Gò Vấp - TP.HCM',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80',
                'date' => '08/02/2024',
                'status' => 'Hoàn Thiện'
            ],
            [
                'title' => 'Gia đình Anh Hùng - Quận 7',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'image' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=800&q=80',
                'date' => '15/01/2024',
                'status' => 'Phần Thô'
            ],
            [
                'title' => 'Biệt thự Vườn - Anh Tâm',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=800&q=80',
                'date' => '20/12/2023',
                'status' => 'Nội Thất'
            ],
            [
                'title' => 'Nhà Phố Hiện Đại - Chị Vy',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'image' => 'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=800&q=80',
                'date' => '10/12/2023',
                'status' => 'Móng Cọc'
            ]
        ];
        $videos = get_theme_mod('saigonhouse_video_reviews', $default_videos);
        if (!is_array($videos)) $videos = $default_videos;
        $main_video = isset($videos[0]) ? $videos[0] : $default_videos[0];
        ?>

        <!-- THE MODERN GALLERY (Clean & Rounded) -->
        <div class="bg-white p-4 md:p-6 rounded-[1.5rem] md:rounded-[2.5rem] shadow-2xl shadow-gray-200/50 border border-white ring-1 ring-gray-100 overflow-hidden">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8">
                
                <!-- Main Player (8 Cols) -->
                <div class="lg:col-span-8 relative rounded-[1rem] md:rounded-[2rem] overflow-hidden shadow-lg group">
                    <div class="aspect-video relative bg-black">
                        <iframe class="w-full h-full object-cover opacity-100" src="<?php echo esc_url($main_video['video_url']); ?>?controls=1&modestbranding=1&rel=0" frameborder="0" allowfullscreen></iframe>
                        
                        <!-- Clean Info Overlay Removed -->
                        <div class="absolute inset-x-0 bottom-0 p-4 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                             <!-- Optional: Minimal Play Button (Centered if needed, but native controls are active) -->
                        </div>
                    </div>
                </div>

                <!-- Prominent Playlist (No Scroll, Pop Out) -->
                <div class="lg:col-span-4 flex flex-col bg-white rounded-[1.5rem] md:rounded-[2rem] p-4 md:p-6 shadow-xl border border-gray-100 h-full relative z-10">
                    <div class="pb-4 md:pb-6 mb-2 border-b border-gray-100 flex justify-between items-center">
                        <h4 class="text-base md:text-lg font-bold text-gray-900">Video Gần Đây</h4>
                    </div>
                    
                    <div class="flex-1 space-y-3 md:space-y-4">
                        <?php foreach($videos as $index => $vid): 
                            $isActive = ($index === 0);
                            $thumb = !empty($vid['image']) ? $vid['image'] : 'https://placehold.co/200x150';
                        ?>
                        <div class="group flex gap-3 md:gap-4 p-2 md:p-3 rounded-xl md:rounded-2xl cursor-pointer transition-all duration-300 <?php echo $isActive ? 'bg-gray-50 shadow-inner ring-1 ring-gray-200' : 'hover:bg-gray-50 hover:shadow-sm hover:scale-[1.02]'; ?>">
                            <!-- Thumb -->
                            <div class="w-24 md:w-28 aspect-video bg-gray-200 rounded-lg md:rounded-xl overflow-hidden shrink-0 relative group-hover:shadow-md transition-all">
                                <img src="<?php echo esc_url($thumb); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                <?php if($isActive): ?>
                                    <div class="absolute inset-0 bg-black/10"></div>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="w-6 h-6 md:w-8 md:h-8 bg-white rounded-full flex items-center justify-center shadow-sm">
                                            <div class="w-1.5 h-1.5 md:w-2 md:h-2 bg-green-500 rounded-full animate-pulse"></div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <!-- Meta -->
                            <div class="flex-1 min-w-0 flex flex-col justify-center">
                                <div class="flex items-center gap-2 mb-1 md:mb-1.5">
                                    <span class="text-[9px] md:text-[10px] font-bold text-gray-400 uppercase tracking-wide"><?php echo esc_html($vid['date']); ?></span>
                                    <?php if($isActive): ?>
                                        <span class="px-1.5 md:px-2 py-0.5 bg-green-100 text-green-700 text-[8px] md:text-[9px] font-bold rounded-full">Playing</span>
                                    <?php endif; ?>
                                </div>
                                <h5 class="text-xs md:text-sm font-bold text-gray-800 leading-snug line-clamp-2 group-hover:text-primary transition-colors">
                                    <?php echo esc_html($vid['title']); ?>
                                </h5>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
            
        </div>

    </div>
</section>
