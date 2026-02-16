<?php
/* Template Name: Lien He */
get_header();
?>

<div class="bg-primary py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-black text-white mb-4">Liên Hệ</h1>
        <p class="text-white/80 text-lg">Chúng tôi luôn sẵn sàng lắng nghe và tư vấn cho ngôi nhà của bạn.</p>
    </div>
</div>

<div class="bg-white py-20 -mt-10 rounded-t-3xl relative z-10">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 max-w-6xl mx-auto">
            <!-- Contact Info -->
            <div class="space-y-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Thông tin liên hệ</h2>
                    <p class="text-gray-500 mb-8">
                        Hãy liên hệ với Saigon House để được tư vấn miễn phí về thiết kế, thi công và dự toán chi phí xây dựng.
                    </p>
                </div>

                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center shrink-0">
                            <i data-lucide="map-pin" class="w-6 h-6 text-primary"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 mb-1">Địa chỉ</h4>
                            <p class="text-gray-500 text-sm leading-relaxed">
                                <?php echo nl2br(get_theme_mod('saigonhouse_address', '123 Đường PB, Quận 1, TP.HCM')); ?>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center shrink-0">
                            <i data-lucide="phone" class="w-6 h-6 text-primary"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 mb-1">Hotline</h4>
                            <p class="text-primary font-bold text-lg">
                                <?php echo get_theme_mod('saigonhouse_hotline', '0901.234.567'); ?>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center shrink-0">
                            <i data-lucide="mail" class="w-6 h-6 text-primary"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 mb-1">Email</h4>
                            <p class="text-gray-500 text-sm">
                                <?php echo get_theme_mod('saigonhouse_email', 'contact@saigonhouse.vn'); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-gray-50 p-8 rounded-3xl border border-gray-100">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Gửi tin nhắn cho chúng tôi</h3>
                <form class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" placeholder="Họ và tên" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                        <input type="tel" placeholder="Số điện thoại" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                    </div>
                    <input type="email" placeholder="Email" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                    <textarea rows="4" placeholder="Nội dung cần tư vấn..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all"></textarea>
                    
                    <button type="submit" class="w-full bg-primary text-white font-bold py-4 rounded-xl shadow-lg hover:bg-secondary transition-all">
                        Gửi Yêu Cầu Tư Vấn
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Map -->
<div class="h-96 w-full bg-gray-200 grayscale">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.4241674197175!2d106.69834161526017!3d10.778786262100863!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f385570472f%3A0x1787491df0ed8d6a!2sIndependence%20Palace!5e0!3m2!1sen!2s!4v1646732456428!5m2!1sen!2s" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
</div>

<?php get_footer(); ?>
