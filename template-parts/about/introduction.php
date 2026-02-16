<?php
/**
 * Template Part: Introduction (Why Choose Us)
 * 
 * Features "About Us" text and Stats Counters.
 */
?>
<section class="py-16 bg-white overflow-hidden">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <!-- Left: Image Grid -->
            <div class="relative" data-aos="fade-right">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-4 pt-12">
                        <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?q=80&w=600" alt="Biệt thự tráng lệ" class="rounded-2xl shadow-lg w-full h-64 object-cover transform hover:scale-105 transition-transform duration-500 border-2 border-transparent hover:border-secondary/50">
                        <img src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?q=80&w=600" alt="Nội thất sang trọng" class="rounded-2xl shadow-lg w-full h-48 object-cover transform hover:scale-105 transition-transform duration-500 border-2 border-transparent hover:border-secondary/50">
                    </div>
                    <div class="space-y-4">
                        <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?q=80&w=600" alt="Không gian sống xanh" class="rounded-2xl shadow-lg w-full h-48 object-cover transform hover:scale-105 transition-transform duration-500 border-2 border-transparent hover:border-secondary/50">
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=600" alt="Kiến trúc hiện đại" class="rounded-2xl shadow-lg w-full h-64 object-cover transform hover:scale-105 transition-transform duration-500 border-2 border-transparent hover:border-secondary/50">
                    </div>
                </div>
                <!-- Experience Badge -->
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-gradient-to-br from-primary to-green-900 text-white p-6 rounded-full shadow-2xl border-[6px] border-white text-center w-40 h-40 flex flex-col justify-center items-center z-10 hover:scale-110 transition-transform duration-300 group cursor-pointer overflow-hidden">
                    <!-- Secondary Accent Ring -->
                    <div class="absolute inset-0 border-4 border-secondary/30 rounded-full animate-pulse-slow"></div>
                    
                    <span class="text-4xl font-black block relative z-10 text-secondary drop-shadow-md" id="counter-years">15+</span>
                    <span class="text-[10px] font-bold uppercase tracking-widest relative z-10 opacity-90 mt-1">Năm Kinh Nghiệm</span>
                </div>
            </div>

            <!-- Right: Content -->
            <div class="space-y-8" data-aos="fade-left">
                <div class="space-y-4">
                    <span class="text-primary font-bold tracking-wider uppercase text-sm">Về Chúng Tôi</span>
                    <h2 class="text-4xl font-bold text-gray-900 leading-tight">
                        Kiến Tạo Không Gian sống <span class="text-primary">Đẳng Cấp</span> & Bền Vững
                    </h2>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        Saigon House tự hào là đơn vị hàng đầu trong lĩnh vực thiết kế và thi công nội thất, kiến trúc. Chúng tôi không chỉ xây dựng những ngôi nhà, mà còn kiến tạo nên những tổ ấm, nơi lưu giữ những giá trị sống đích thực cho mỗi gia đình Việt.
                    </p>
                </div>

                <!-- Features List -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 mb-1">Chất Lượng Vượt Trội</h4>
                            <p class="text-sm text-gray-500">Cam kết vật liệu chính hãng, thi công chuẩn kỹ thuật.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 mb-1">Tiến Độ Cam Kết</h4>
                            <p class="text-sm text-gray-500">Bàn giao đúng hạn, quy trình làm việc rõ ràng.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 mb-1">Chi Phí Tối Ưu</h4>
                            <p class="text-sm text-gray-500">Giải pháp tài chính phù hợp, không phát sinh.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 mb-1">Hỗ Trợ 24/7</h4>
                            <p class="text-sm text-gray-500">Đội ngũ tư vấn tận tâm, bảo hành dài hạn.</p>
                        </div>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-3 gap-4 border-t pt-8">
                    <div class="text-center">
                        <span class="block text-3xl font-bold text-primary mb-1">500+</span>
                        <span class="text-sm text-gray-500">Dự Án Hoàn Thành</span>
                    </div>
                    <div class="text-center border-l border-gray-100">
                        <span class="block text-3xl font-bold text-primary mb-1">98%</span>
                        <span class="text-sm text-gray-500">Khách Hàng Hài Lòng</span>
                    </div>
                    <div class="text-center border-l border-gray-100">
                        <span class="block text-3xl font-bold text-primary mb-1">50+</span>
                        <span class="text-sm text-gray-500">Kiến Trúc Sư</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
