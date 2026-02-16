<?php
/**
 * Template Part: About Core Values
 */
?>
<section class="py-24 bg-white relative overflow-hidden font-sans">
    
    <!-- 1. Background Grid (Engineering Paper) -->
    <div class="absolute inset-0 z-0 opacity-[0.03] pointer-events-none"
         style="background-image: linear-gradient(#000 1px, transparent 1px), linear-gradient(90deg, #000 1px, transparent 1px); background-size: 20px 20px;">
    </div>
    <div class="absolute inset-0 z-0 opacity-[0.02] pointer-events-none"
         style="background-image: linear-gradient(#000 1px, transparent 1px), linear-gradient(90deg, #000 1px, transparent 1px); background-size: 100px 100px;">
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <!-- Header -->
        <div class="text-center mb-16 relative">
            <h2 class="text-4xl md:text-5xl font-black text-gray-900 uppercase tracking-tighter mb-4">
                Lý Do Chọn <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-green-600">SaiGonHouse</span>
            </h2>
            <div class="w-24 h-1 bg-primary mx-auto"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1: Tận Tâm -->
            <div class="group relative bg-white border border-gray-200 p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <!-- Tech Corners -->
                <div class="absolute top-0 left-0 w-2 h-2 border-t border-l border-primary opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute bottom-0 right-0 w-2 h-2 border-b border-r border-primary opacity-0 group-hover:opacity-100 transition-opacity"></div>
                
                <div class="w-12 h-12 border border-gray-900 flex items-center justify-center mb-6 group-hover:bg-primary group-hover:border-primary group-hover:text-white transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                    </svg>
                </div>
                
                <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition-colors">Tận Tâm</h3>
                <p class="text-sm text-gray-600 leading-relaxed font-medium">
                    "Chúng tôi coi ngôi nhà của bạn như chính ngôi nhà của mình. Tỉ mỉ trong từng chi tiết."
                </p>
            </div>
            
            <!-- Card 2: Chất Lượng -->
            <div class="group relative bg-white border border-gray-200 p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                 <!-- Tech Corners -->
                <div class="absolute top-0 left-0 w-2 h-2 border-t border-l border-secondary opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute bottom-0 right-0 w-2 h-2 border-b border-r border-secondary opacity-0 group-hover:opacity-100 transition-opacity"></div>

                <div class="w-12 h-12 border border-gray-900 flex items-center justify-center mb-6 group-hover:bg-secondary group-hover:border-secondary group-hover:text-white transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M6 3h12l4 6-10 13L2 9Z"/>
                        <path d="M11 3 8 9l4 13 4-13-3-6"/>
                        <path d="M2 9h20"/>
                    </svg>
                </div>
                
                <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-secondary transition-colors">Chất Lượng</h3>
                <p class="text-sm text-gray-600 leading-relaxed font-medium">
                    "Cam kết không dùng vật tư giả. Quy trình ISO giám sát chặt chẽ bởi kỹ sư 10 năm kinh nghiệm."
                </p>
            </div>
            
            <!-- Card 3: Đúng Tiến Độ -->
            <div class="group relative bg-white border border-gray-200 p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                 <!-- Tech Corners -->
                <div class="absolute top-0 left-0 w-2 h-2 border-t border-l border-blue-600 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute bottom-0 right-0 w-2 h-2 border-b border-r border-blue-600 opacity-0 group-hover:opacity-100 transition-opacity"></div>

                <div class="w-12 h-12 border border-gray-900 flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:border-blue-600 group-hover:text-white transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                         <circle cx="12" cy="12" r="10"/>
                         <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                
                <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors">Đúng Tiến Độ</h3>
                <p class="text-sm text-gray-600 leading-relaxed font-medium">
                    "Cam kết chuẩn tiến độ 100%. Phạt hợp đồng nếu chậm trễ. Minh bạch trong từng giai đoạn."
                </p>
            </div>
        </div>
    </div>
</section>
