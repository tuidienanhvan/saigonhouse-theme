<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package SaigonHouse
 */

get_header();
?>

<div class="min-h-[70vh] flex items-center justify-center bg-gray-50 py-20">
    <div class="container mx-auto px-4 text-center">
        <div class="max-w-2xl mx-auto">
            <h1 class="text-[10rem] font-black text-gray-200 leading-none select-none">404</h1>
            <div class="-mt-12 relative z-10">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Không tìm thấy trang</h2>
                <p class="text-gray-500 text-lg mb-10 max-w-md mx-auto">
                    Xin lỗi, trang bạn đang tìm kiếm có thể đã bị xóa, đổi tên hoặc tạm thời không truy cập được.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="<?php echo home_url(); ?>" class="inline-flex items-center justify-center gap-2 bg-primary text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:bg-secondary transition-all hover:-translate-y-1">
                        <i data-lucide="home" class="w-5 h-5"></i> Về trang chủ
                    </a>
                    <a href="<?php echo home_url('/lien-he'); ?>" class="inline-flex items-center justify-center gap-2 bg-white text-gray-700 font-bold py-3 px-8 rounded-xl border border-gray-200 hover:bg-gray-50 transition-all">
                        <i data-lucide="help-circle" class="w-5 h-5"></i> Liên hệ hỗ trợ
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
get_footer();
