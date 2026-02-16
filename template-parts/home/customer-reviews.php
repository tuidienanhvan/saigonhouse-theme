<?php
/**
 * Template Part: Customer Reviews (Premium Design)
 * 
 * Update 2: Added Project Images + Real Avatars.
 * Features: High-end visuals, Verified Badges, Trust Score.
 */
?>
<section class="py-24 bg-white border-t border-gray-100 relative overflow-hidden">
    <!-- Subtle Background Pattern -->
    <!-- Blueprint Grid Background -->
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" 
         style="background-image: 
            linear-gradient(#2563EB 1px, transparent 1px), 
            linear-gradient(90deg, #2563EB 1px, transparent 1px); 
            background-size: 20px 20px;">
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <!-- Header with Watermark & Decoration -->
        <div class="text-center max-w-4xl mx-auto mb-16 relative" data-aos="fade-up">
            <!-- Watermark -->
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-[100px] md:text-[140px] font-black text-gray-100 opacity-50 select-none z-0 tracking-widest leading-none pointer-events-none">
                REVIEWS
            </div>
            
            <div class="relative z-10 inline-block px-12 py-4">
                <!-- Tech Deco: Brackets -->
                <div class="absolute top-0 left-0 w-8 h-8 border-t-2 border-l-2 border-primary/40"></div>
                <div class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-primary/40"></div>
                <div class="absolute bottom-0 left-0 w-8 h-8 border-b-2 border-l-2 border-primary/40"></div>
                <div class="absolute bottom-0 right-0 w-8 h-8 border-b-2 border-r-2 border-primary/40"></div>
                
                <!-- Tech Deco: Crosshairs -->
                <div class="absolute top-1/2 -left-4 w-3 h-3 border border-primary/30 rotate-45 hidden md:block"></div>
                <div class="absolute top-1/2 -right-4 w-3 h-3 border border-primary/30 rotate-45 hidden md:block"></div>

                <span class="text-primary font-bold tracking-widest md:tracking-[0.3em] uppercase text-[10px] md:text-sm mb-4 block flex items-center justify-center gap-2 md:gap-3 whitespace-nowrap">
                    <span class="w-8 md:w-12 h-px bg-gradient-to-r from-transparent to-primary"></span>
                    UY TÍN & CHẤT LƯỢNG
                    <span class="w-8 md:w-12 h-px bg-gradient-to-l from-transparent to-primary"></span>
                </span>
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6 drop-shadow-sm relative">
                    CẢM NHẬN <span class="text-primary">KHÁCH HÀNG</span>
                    <!-- Small dot decoration -->
                    <span class="absolute -top-2 -right-4 w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                </h2>
                <div class="flex justify-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-primary/40"></span>
                    <span class="w-2 h-2 rounded-full bg-primary/60"></span>
                    <span class="w-12 h-2 rounded-full bg-primary"></span>
                    <span class="w-2 h-2 rounded-full bg-primary/60"></span>
                    <span class="w-2 h-2 rounded-full bg-primary/40"></span>
                </div>
            </div>
        </div>

        <div class="flex md:grid md:grid-cols-3 gap-6 md:gap-8 overflow-x-auto snap-x snap-mandatory pb-8 scrollbar-hide -mx-4 px-4 md:mx-0 md:px-0">
            <!-- Review 1 -->
            <div class="min-w-[85vw] md:min-w-0 snap-center bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="0">
                <!-- Project Image -->
                <div class="h-48 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Biệt thự Anh Tuấn"
                         class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-primary shadow-sm border border-white">
                        Biệt Thự Hiện Đại
                    </div>
                </div>
                
                <div class="p-8">
                    <div class="flex items-center gap-1 text-yellow-400 mb-4">
                        <?php for($i=0; $i<5; $i++): ?>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                        <?php endfor; ?>
                    </div>
                    
                    <h3 class="font-bold text-xl text-gray-900 mb-3 group-hover:text-primary transition-colors">"Chuyên nghiệp & Tận tâm"</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-6">
                        "Saigon House làm việc rất chuyên nghiệp. Từ khâu thiết kế đến thi công đều rất chi tiết. Tôi hoàn toàn yên tâm khi giao nhà cho các bạn."
                    </p>
                    
                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" 
                             class="w-10 h-10 rounded-full object-cover ring-2 ring-primary/20">
                        <div>
                            <div class="font-bold text-gray-900 text-sm flex items-center gap-2">
                                Anh Minh Tuấn
                                <svg class="w-4 h-4 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            </div>
                            <div class="text-xs text-gray-500">Khu Sala, Quận 2</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="min-w-[85vw] md:min-w-0 snap-center bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="100">
                <div class="h-48 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Nội thất chị Thảo"
                         class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-secondary shadow-sm border border-white">
                        Nội Thất Sang Trọng
                    </div>
                </div>
                
                <div class="p-8">
                     <div class="flex items-center gap-1 text-yellow-400 mb-4">
                        <?php for($i=0; $i<5; $i++): ?>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                        <?php endfor; ?>
                    </div>
                    
                    <h3 class="font-bold text-xl text-gray-900 mb-3 group-hover:text-primary transition-colors">"Không gian ưng ý"</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-6">
                        "Thiết kế của Saigon House toát lên vẻ sang trọng nhưng vẫn rất ấm cúng. Tôi đặc biệt thích cách bố trí ánh sáng và không gian xanh."
                    </p>
                    
                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" 
                             class="w-10 h-10 rounded-full object-cover ring-2 ring-primary/20">
                        <div>
                            <div class="font-bold text-gray-900 text-sm flex items-center gap-2">
                                Chị Thanh Thảo
                                <svg class="w-4 h-4 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            </div>
                            <div class="text-xs text-gray-500">Biệt thự Đồng Nai</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="min-w-[85vw] md:min-w-0 snap-center bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="200">
                <div class="h-48 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Nhà phố anh Hoàng"
                         class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-green-600 shadow-sm border border-white">
                        Xây Nhà Trọn Gói
                    </div>
                </div>
                
                <div class="p-8">
                     <div class="flex items-center gap-1 text-yellow-400 mb-4">
                        <?php for($i=0; $i<5; $i++): ?>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                        <?php endfor; ?>
                    </div>
                    
                    <h3 class="font-bold text-xl text-gray-900 mb-3 group-hover:text-primary transition-colors">"Đúng tiến độ cam kết"</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-6">
                        "Tôi rất hài lòng vì tiến độ thi công nhanh chóng, đúng như cam kết trong hợp đồng. Đội ngũ giám sát rất kỹ lưỡng và nhiệt tình."
                    </p>
                    
                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <img src="https://images.unsplash.com/photo-1599566150163-29194dcaad36?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" 
                             class="w-10 h-10 rounded-full object-cover ring-2 ring-primary/20">
                        <div>
                            <div class="font-bold text-gray-900 text-sm flex items-center gap-2">
                                Anh Hoàng
                                <svg class="w-4 h-4 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            </div>
                            <div class="text-xs text-gray-500">Nhà Phố Thủ Đức</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
