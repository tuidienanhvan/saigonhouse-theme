<?php
/**
 * Template Part: Work Process
 * 
 * Design: Modern Horizontal Timeline (Desktop) / Vertical (Mobile).
 * Features: Gradient Icons, Connected Steps, Hover Scaling.
 */

$steps = [
    [
        'number' => '01',
        'title'  => 'TƯ VẤN & KHẢO SÁT',
        'desc'   => 'Tư vấn chuyên sâu, khảo sát hiện trạng miễn phí.',
        'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>' // Blueprint Doc
    ],
    [
        'number' => '02',
        'title'  => 'THIẾT KẾ PHƯƠNG ÁN',
        'desc'   => 'Lên ý tưởng 2D/3D, tối ưu công năng sử dụng.',
        'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16.2 7.8l-2 6.3-6.4 2.1 2-6.3z"/></svg>' // Compass
    ],
    [
        'number' => '03',
        'title'  => 'KÝ KẾT HỢP ĐỒNG',
        'desc'   => 'Minh bạch pháp lý, cam kết không phát sinh.',
        'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>' // Pen Signing
    ],
    [
        'number' => '04',
        'title'  => 'THI CÔNG & GIÁM SÁT',
        'desc'   => 'Đội ngũ lành nghề, kỹ sư giám sát 24/7.',
        'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 22h20"/><path d="M6 18h12"/><path d="M3 22v-3a9 9 0 0 1 9-9 9 9 0 0 1 9 9v3"/><path d="M12 10V2"/><path d="M9 2h6"/></svg>' // Helmet (Technical)
    ],
    [
        'number' => '05',
        'title'  => 'BÀN GIAO & BẢO HÀNH',
        'desc'   => 'Nghiệm thu chi tiết, bảo hành kết cấu 10 năm.',
        'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>' // House Outline
    ]
];

?>
<section class="py-24 bg-white relative overflow-hidden">
    <!-- Restored Bolder Grid Background (Black Plaid) -->
    <div class="absolute inset-0 z-0 opacity-5 pointer-events-none" 
         style="background-image: 
            linear-gradient(#000 1.5px, transparent 1.5px), 
            linear-gradient(90deg, #000 1.5px, transparent 1.5px); 
            background-size: 40px 40px;">
    </div>
    
    <!-- Floating Tech Elements Background -->
    <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
        <div class="absolute top-10 left-10 text-gray-200 text-6xl opacity-20 font-mono">+</div>
        <div class="absolute bottom-20 right-20 text-gray-200 text-8xl opacity-20 font-mono">+</div>
        <div class="absolute top-1/2 left-20 w-32 h-32 border border-dashed border-gray-200 rounded-full opacity-20"></div>
        <div class="absolute bottom-10 left-1/2 w-64 h-px bg-gray-200 -translate-x-1/2"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <!-- Section Header -->
        <div class="text-center max-w-4xl mx-auto mb-20" data-aos="fade-up">
            <span class="inline-block px-5 py-2 bg-primary/10 text-primary font-bold text-sm rounded-full uppercase tracking-wider mb-6 border border-primary/20">
                QUY TRÌNH CHUYÊN NGHIỆP
            </span>
            <h2 class="text-3xl md:text-6xl font-black text-gray-900 mb-6 uppercase leading-tight drop-shadow-sm tracking-tighter">
                QUY TRÌNH LÀM VIỆC <br/>
                <span class="text-primary bg-clip-text text-transparent bg-gradient-to-r from-primary to-green-600 block md:inline">5 BƯỚC CƠ BẢN</span>
            </h2>
            <div class="w-24 h-1.5 bg-gradient-to-r from-primary to-green-400 mx-auto rounded-full mb-8"></div>
            <p class="text-gray-600 text-lg md:text-xl font-medium max-w-2xl mx-auto leading-relaxed">
                Chúng tôi cam kết quy trình làm việc <span class="font-bold text-gray-900">minh bạch</span>, <span class="font-bold text-gray-900">chuyên nghiệp</span> và <span class="font-bold text-gray-900">hiệu quả</span> từ giai đoạn ý tưởng đến khi bàn giao chìa khóa.
            </p>
        </div>

        <!-- Timeline Container -->
        <div class="relative">
            <!-- Connecting Line (Removed for Note Style) -->
            <!-- <div class="hidden lg:block absolute top-1/2 left-0 w-full h-1 bg-gray-100 -translate-y-1/2 z-0">
                <div class="h-full bg-gradient-to-r from-primary/10 via-primary/30 to-primary/10 w-full"></div>
            </div> -->

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-4 lg:gap-4 relative z-10">
                <?php foreach ($steps as $index => $step) : ?>
                    <!-- Step Item (Side-by-side Mobile / Stacked Desktop) -->
                    <div class="group relative flex flex-row lg:flex-col items-start lg:items-center text-left lg:text-center gap-4 lg:gap-0" 
                         data-aos="fade-up" 
                         data-aos-delay="<?php echo $index * 150; ?>">
                        
                        <!-- Mobile Connector Line -->
                        <?php if ($index < count($steps) - 1): ?>
                            <div class="lg:hidden absolute top-16 bottom-[-2rem] left-8 w-px border-l-2 border-dashed border-gray-200 z-0"></div>
                        <?php endif; ?>

                        <!-- Icon Circle -->
                        <div class="w-16 h-16 lg:w-24 lg:h-24 rounded-full bg-white border-4 border-gray-50 shadow-[0_10px_30px_rgba(0,0,0,0.08)] flex items-center justify-center shrink-0 relative z-20 transition-all duration-500 group-hover:scale-110 group-hover:border-primary/20 group-hover:shadow-[0_20px_40px_rgba(0,128,96,0.15)] mb-0 lg:mb-8">
                            <!-- Number Badge -->
                            <div class="absolute -top-2 -right-2 w-6 h-6 lg:w-8 lg:h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-[10px] lg:text-xs shadow-md border-2 border-white transition-transform group-hover:scale-110">
                                <?php echo $step['number']; ?>
                            </div>
                            
                            <!-- SVG Icon -->
                            <div class="w-8 h-8 lg:w-10 lg:h-10 text-gray-400 transition-colors duration-500 group-hover:text-primary">
                                <?php echo $step['icon']; ?>
                            </div>

                            <!-- Vertical Connector Line from Icon to Card (Desktop Only) -->
                            <div class="hidden lg:block absolute w-px h-8 bg-dashed border-l border-dashed border-primary/50 -bottom-8 left-1/2 transform -translate-x-1/2 z-0"></div>
                            <div class="hidden lg:block absolute w-2 h-2 bg-primary/50 rounded-full -bottom-9 left-1/2 transform -translate-x-1/2 z-0"></div>
                        </div>

                        <!-- Content -->
                        <div class="bg-white pt-6 pb-4 px-5 lg:pt-8 lg:pb-6 lg:px-6 rounded-xl border border-gray-200 shadow-sm transition-all duration-300 group-hover:-translate-y-1 lg:group-hover:-translate-y-2 group-hover:shadow-lg flex-1 w-auto lg:w-full lg:max-w-xs h-full flex flex-col justify-center relative overflow-hidden group-hover:border-primary/50 mt-0 lg:mt-4">


                            <!-- BluePrint Decoration: Corners -->
                            <div class="absolute top-0 left-0 w-3 h-3 border-t-2 border-l-2 border-primary/30"></div>
                            <div class="absolute top-0 right-0 w-3 h-3 border-t-2 border-r-2 border-primary/30"></div>
                            <div class="absolute bottom-0 left-0 w-3 h-3 border-b-2 border-l-2 border-primary/30"></div>
                            <div class="absolute bottom-0 right-0 w-3 h-3 border-b-2 border-r-2 border-primary/30"></div>
                            
                            <!-- Tech Dots -->
                            <div class="absolute top-1/2 left-1 w-1 h-1 bg-gray-300 rounded-full"></div>
                            <div class="absolute top-1/2 right-1 w-1 h-1 bg-gray-300 rounded-full"></div>
                            <div class="absolute bottom-1 left-1/2 w-1 h-1 bg-gray-300 rounded-full"></div>

                            <!-- Measurement Line -->
                            <div class="absolute top-3 right-3 w-12 border-t border-dashed border-primary/30 rotate-45 opacity-50"></div>
                            
                            <h3 class="font-bold text-base lg:text-lg text-gray-900 mb-1 lg:mb-2 group-hover:text-primary transition-colors z-10 relative uppercase text-[12px] lg:text-[14px] tracking-wide">
                                <?php echo $step['title']; ?>
                            </h3>
                            <p class="text-gray-500 text-xs leading-relaxed z-10 relative">
                                <?php echo $step['desc']; ?>
                            </p>
                        </div>

                        <!-- Connection Point on Line (Desktop) -->
                        <div class="hidden lg:block absolute top-[50%] left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-3 h-3 bg-white border-2 border-primary rounded-full z-20 mt-[-4rem]"></div>

                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
