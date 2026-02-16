<section class="py-16 md:py-32 bg-white relative overflow-hidden font-sans">
    
    <!-- 1. Background Grid & Watermark -->
    <div class="absolute inset-0 pointer-events-none">
        <!-- Subtle Grid -->
        <div class="absolute inset-0 opacity-[0.3]" 
             style="background-image: linear-gradient(#e5e7eb 1px, transparent 1px), linear-gradient(to right, #e5e7eb 1px, transparent 1px); background-size: 6rem 6rem;">
        </div>
        
        <!-- Big Typography Watermark -->
        <div class="absolute -top-10 -right-20 text-[15vw] font-black text-gray-50 leading-none select-none z-0 tracking-tighter opacity-50 md:opacity-100 whitespace-nowrap font-sans">
            LEADERSHIP
        </div>
    </div>

    <!-- 2. Main Content -->
    <div class="container mx-auto px-4 relative z-10">
        
        <!-- Header - Rich Content -->
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 md:mb-20 gap-8 md:gap-12">
            
            <!-- Title Block -->
            <div class="relative w-full md:w-auto">
                <div class="flex items-center gap-3 mb-3 md:mb-4">
                    <span class="w-8 md:w-12 h-0.5 bg-gray-900"></span>
                    <span class="text-[10px] md:text-xs font-bold text-gray-500 uppercase tracking-[0.3em] font-sans">Structure & Organization</span>
                </div>
                <h2 class="text-4xl md:text-7xl font-light text-gray-900 leading-[0.9] font-sans">
                    BAN <br> 
                    <span class="font-serif italic font-bold relative inline-block text-gray-900">
                        Lãnh Đạo.
                        <!-- Decorative Underline -->
                        <svg class="absolute w-full h-2 md:h-3 -bottom-1 left-0 text-primary opacity-30" viewBox="0 0 100 10" preserveAspectRatio="none"><path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="2" fill="none"/></svg>
                        <!-- New Decoration: Floating Dot -->
                        <span class="absolute -top-1 -right-2 w-2 h-2 bg-secondary rounded-full animate-pulse"></span>
                    </span>
                </h2>
                <!-- New Decoration: Geometric Accent -->
                <div class="absolute -left-8 top-1/2 -translate-y-1/2 w-1 h-24 bg-gray-100 hidden md:block"></div>
            </div>

            <!-- Vision Statement & Signature -->
            <div class="max-w-xl pb-2 w-full md:w-auto">
                <p class="text-base md:text-lg text-gray-600 font-serif italic leading-relaxed mb-4 md:mb-6 border-l-4 border-gray-100 pl-4 md:pl-6">
                    "Tại SaigonHouse, chúng tôi không chỉ xây dựng những ngôi nhà, mà còn kiến tạo những tổ ấm bền vững. Mỗi thành viên trong ban lãnh đạo đều mang trong mình khát vọng nâng tầm không gian sống của người Việt."
                </p>
                
                <div class="flex items-center gap-4 pl-4 md:pl-6">
                     <!-- Signature SVG -->
                    <div class="h-10 w-24 md:h-12 md:w-32 text-gray-400">
                         <svg viewBox="0 0 120 40" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M10 20 Q 20 5 30 20 T 50 20 T 70 20 T 90 20" stroke-linecap="round" />
                            <path d="M20 25 Q 40 35 60 25 T 100 25" stroke-opacity="0.5" />
                         </svg>
                    </div>
                    <div class="text-[10px] md:text-xs font-bold text-gray-400 uppercase tracking-widest">
                        Board of Directors
                    </div>
                </div>
            </div>

        </div>

        <!-- The Team "Structure" -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-x-8 gap-y-16 border-t border-gray-100 pt-16">
            
            <!-- Member 1 (High) -->
            <div class="group relative mt-0 md:mt-12">
                <div class="relative z-10">
                    <div class="aspect-[3/4] overflow-hidden bg-gray-200 relative mb-6 rounded-sm shadow-sm">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=800" class="w-full h-full object-cover grayscale transition-all duration-700 ease-out group-hover:grayscale-0 group-hover:scale-105">
                        <!-- Technical Corners -->
                        <div class="absolute top-0 left-0 w-4 h-4 border-t-2 border-l-2 border-white/50 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="absolute bottom-0 right-0 w-4 h-4 border-b-2 border-r-2 border-white/50 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    
                    <div class="border-l-2 border-gray-900 pl-4 transition-all duration-300 group-hover:border-primary group-hover:pl-6">
                        <h3 class="text-2xl font-bold text-gray-900 leading-tight">Nguyễn Văn A</h3>
                        <p class="text-xs font-mono text-gray-500 uppercase tracking-widest mt-2">Tổng Giám Đốc</p>
                    </div>
                </div>
                <!-- Number Watermark -->
                <span class="absolute -top-10 -left-6 text-[100px] font-black text-gray-100 opacity-0 group-hover:opacity-50 transition-opacity duration-500 pointer-events-none z-0">01</span>
            </div>

            <!-- Member 2 (Low - Center Anchor) -->
            <div class="group relative mt-0 md:mt-32">
                <div class="relative z-10">
                    <div class="aspect-[3/4] overflow-hidden bg-gray-200 relative mb-6 rounded-sm shadow-sm">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=800" class="w-full h-full object-cover grayscale transition-all duration-700 ease-out group-hover:grayscale-0 group-hover:scale-105">
                        <div class="absolute top-0 left-0 w-4 h-4 border-t-2 border-l-2 border-white/50 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="absolute bottom-0 right-0 w-4 h-4 border-b-2 border-r-2 border-white/50 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    
                    <div class="border-l-2 border-gray-900 pl-4 transition-all duration-300 group-hover:border-secondary group-hover:pl-6">
                        <h3 class="text-2xl font-bold text-gray-900 leading-tight">Trần Thị B</h3>
                        <p class="text-xs font-mono text-gray-500 uppercase tracking-widest mt-2">GĐ Thiết Kế</p>
                    </div>
                </div>
                 <span class="absolute -top-10 -left-6 text-[100px] font-black text-gray-100 opacity-0 group-hover:opacity-50 transition-opacity duration-500 pointer-events-none z-0">02</span>
            </div>

            <!-- Member 3 (High) -->
            <div class="group relative mt-0 md:mt-0">
                <div class="relative z-10">
                    <div class="aspect-[3/4] overflow-hidden bg-gray-200 relative mb-6 rounded-sm shadow-sm">
                        <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=800" class="w-full h-full object-cover grayscale transition-all duration-700 ease-out group-hover:grayscale-0 group-hover:scale-105">
                        <div class="absolute top-0 left-0 w-4 h-4 border-t-2 border-l-2 border-white/50 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="absolute bottom-0 right-0 w-4 h-4 border-b-2 border-r-2 border-white/50 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    
                    <div class="border-l-2 border-gray-900 pl-4 transition-all duration-300 group-hover:border-primary group-hover:pl-6">
                        <h3 class="text-2xl font-bold text-gray-900 leading-tight">Lê Văn C</h3>
                        <p class="text-xs font-mono text-gray-500 uppercase tracking-widest mt-2">GĐ Thi Công</p>
                    </div>
                </div>
                 <span class="absolute -top-10 -left-6 text-[100px] font-black text-gray-100 opacity-0 group-hover:opacity-50 transition-opacity duration-500 pointer-events-none z-0">03</span>
            </div>

        </div>
    </div>
</section>
