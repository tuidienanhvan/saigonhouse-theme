<?php
/* Template Name: Du Toan Chi Phi (Brand-Aligned) */
get_header(); ?>

<section class="py-20 bg-white font-sans border-t border-gray-200 min-h-screen">
    <div class="container mx-auto px-4 max-w-6xl">
        
        <!-- HEADER: Brand-Aligned Architectural -->
        <div class="text-center mb-16 relative">
            <span class="block text-[10px] font-mono font-bold text-gray-400 uppercase tracking-[0.3em] mb-3">Cost Estimation System</span>
            <h1 class="text-3xl md:text-5xl font-black uppercase tracking-tighter">
                <span class="text-primary">Dự Toán</span> <span class="text-gray-400">Chi Phí</span>
            </h1>
            <div class="h-1 w-24 bg-primary mx-auto mt-6"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-24 items-start">
            
            <!-- LEFT: INPUT FORM (Brand Style) -->
            <div class="lg:col-span-7 space-y-12">
                
                <!-- 1. Type Selection -->
                <div class="group">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                        <span class="w-2 h-2 bg-primary"></span> 01. Loại Hình Xây Dựng
                    </label>
                    <div class="grid grid-cols-3 gap-4">
                        <button class="HouseInfoBtn w-full py-4 text-xs font-bold uppercase tracking-wider border border-gray-200 hover:border-primary hover:bg-gray-50 transition-all text-gray-500" data-type="nhaPho" onclick="selectType(this)">
                            Nhà Phố
                        </button>
                        <button class="HouseInfoBtn w-full py-4 text-xs font-bold uppercase tracking-wider border border-gray-200 hover:border-primary hover:bg-gray-50 transition-all text-gray-500" data-type="bietThu" onclick="selectType(this)">
                            Biệt Thự
                        </button>
                        <button class="HouseInfoBtn w-full py-4 text-xs font-bold uppercase tracking-wider border border-gray-200 hover:border-primary hover:bg-gray-50 transition-all text-gray-500" data-type="vanPhong" onclick="selectType(this)">
                            Văn Phòng
                        </button>
                    </div>
                </div>

                <!-- 2. Dimensions -->
                <div class="group">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                        <span class="w-2 h-2 bg-primary"></span> 02. Kích Thước (m)
                    </label>
                    <div class="grid grid-cols-2 gap-8">
                        <div>
                            <input type="number" id="input-width" value="5" class="w-full py-2 border-b border-gray-200 text-3xl font-black text-gray-900 focus:text-primary focus:border-primary outline-none transition-colors placeholder-gray-200" placeholder="0">
                            <span class="text-[10px] font-mono text-gray-400 block mt-2">Chiều Ngang / Width</span>
                        </div>
                        <div>
                            <input type="number" id="input-length" value="20" class="w-full py-2 border-b border-gray-200 text-3xl font-black text-gray-900 focus:text-primary focus:border-primary outline-none transition-colors placeholder-gray-200" placeholder="0">
                            <span class="text-[10px] font-mono text-gray-400 block mt-2">Chiều Dài / Length</span>
                        </div>
                    </div>
                </div>

                <!-- 3. Floors -->
                <div class="group">
                    <div class="flex justify-between items-end mb-4">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest flex items-center gap-2">
                             <span class="w-2 h-2 bg-primary"></span> 03. Số Tầng / Floors
                        </label>
                        <span id="floor-display" class="text-xl font-black text-primary">1</span>
                    </div>
                    <input type="range" id="input-floors" class="w-full h-1 bg-gray-200 rounded-none appearance-none cursor-pointer accent-primary" min="1" max="10" value="1">
                    <div class="flex justify-between mt-2 text-[10px] font-mono text-gray-300">
                        <span>1</span>
                        <span>10</span>
                    </div>
                </div>

            </div>

            <!-- RIGHT: RECEIPT / QUOTATION (Formal Doc) -->
            <div class="lg:col-span-5 relative">
                <div class="sticky top-24">
                     <!-- Paper Effect -->
                    <div class="bg-white border-t-4 border-primary p-8 shadow-2xl relative">
                        <!-- Header Check -->
                        <div class="flex justify-between items-start border-b border-gray-100 pb-6 mb-6">
                            <div>
                                <h3 class="text-lg font-black text-gray-900 uppercase tracking-tighter">Bảng Dự Toán</h3>
                                <span class="text-[10px] font-mono text-gray-500 uppercase">Ref: EST-<?php echo date('Ymd'); ?></span>
                            </div>
                            <!-- Logo Placeholder or Text Logo -->
                            <div class="text-right">
                                <span class="font-black text-primary tracking-tighter text-xl">SAIGON HOUSE</span>
                            </div>
                        </div>

                        <!-- Line Items -->
                        <div class="space-y-4 font-mono text-sm border-b border-dashed border-gray-200 pb-6 mb-6">
                            <div class="flex justify-between items-center group/line hover:bg-gray-50 p-2 -mx-2 rounded transition-colors">
                                <span class="text-gray-500 text-xs uppercase tracking-wider">Loại Hình</span>
                                <span class="font-bold text-gray-900" id="result-type-name">Nhà Phố</span>
                            </div>
                            <div class="flex justify-between items-center group/line hover:bg-gray-50 p-2 -mx-2 rounded transition-colors">
                                <span class="text-gray-500 text-xs uppercase tracking-wider">Diện Tích Sàn</span>
                                <span class="font-bold text-gray-900"><span id="result-area">100</span> m2</span>
                            </div>
                            <div class="flex justify-between items-center group/line hover:bg-gray-50 p-2 -mx-2 rounded transition-colors">
                                <span class="text-gray-500 text-xs uppercase tracking-wider">Đơn Giá / m2</span>
                                <span class="font-bold text-gray-900" id="result-unit-price">3.650.000</span>
                            </div>
                        </div>

                        <!-- Total -->
                        <div class="mb-8">
                            <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Tổng Cộng (VNĐ)</span>
                            <div class="text-4xl md:text-5xl font-black text-secondary tracking-tighter leading-none" id="result-cost">
                                360.000.000
                            </div>
                        </div>

                        <!-- Action -->
                        <a href="<?php echo home_url('/lien-he'); ?>" class="block w-full py-4 bg-primary text-white font-bold text-center uppercase tracking-widest hover:bg-green-700 transition-colors text-xs border border-primary relative overflow-hidden group">
                            <span class="relative z-10 group-hover:tracking-[0.2em] transition-all duration-300">Yêu Cầu Báo Giá Chi Tiết</span>
                        </a>
                        
                        <p class="text-[9px] text-gray-400 text-center mt-4 font-mono leading-relaxed">
                            * Giá chưa bao gồm VAT và có thể thay đổi tùy theo khu vực thi công. 
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
// Helper to toggle active class manually
function selectType(btn) {
    document.querySelectorAll('.HouseInfoBtn').forEach(b => {
        b.classList.remove('bg-primary', 'text-white', 'border-primary', 'shadow-lg', 'shadow-primary/30');
        b.classList.add('text-gray-500', 'border-gray-200');
    });
    btn.classList.remove('text-gray-500', 'border-gray-200');
    btn.classList.add('bg-primary', 'text-white', 'border-primary', 'shadow-lg', 'shadow-primary/30');
}

document.addEventListener('DOMContentLoaded', function() {
    const prices = { nhaPho: 3600000, bietThu: 4200000, vanPhong: 3800000 };
    const factors = { nhaPho: 1, bietThu: 1.2, vanPhong: 1.1 };
    const names = { nhaPho: 'Nhà Phố', bietThu: 'Biệt Thự', vanPhong: 'Văn Phòng' };
    
    let currentType = 'nhaPho';
    let width = 5, length = 20, floors = 1;

    const els = {
        width: document.getElementById('input-width'),
        length: document.getElementById('input-length'),
        floors: document.getElementById('input-floors'),
        floorDisplay: document.getElementById('floor-display'),
        area: document.getElementById('result-area'),
        cost: document.getElementById('result-cost'),
        typeName: document.getElementById('result-type-name'),
        unitPrice: document.getElementById('result-unit-price'),
        typeBtns: document.querySelectorAll('.HouseInfoBtn')
    };

    // Set initial active state
    if(els.typeBtns.length > 0) selectType(els.typeBtns[0]);

    function calculate() {
        const area = width * length * floors;
        const unitPrice = prices[currentType] * factors[currentType];
        const cost = area * unitPrice;
        
        els.area.innerText = area.toLocaleString('vi-VN');
        els.cost.innerText = cost.toLocaleString('vi-VN');
        els.typeName.innerText = names[currentType];
        els.unitPrice.innerText = unitPrice.toLocaleString('vi-VN');
    }

    if(els.width) els.width.addEventListener('input', (e) => { width = e.target.value || 0; calculate(); });
    if(els.length) els.length.addEventListener('input', (e) => { length = e.target.value || 0; calculate(); });
    if(els.floors) els.floors.addEventListener('input', (e) => { 
        floors = e.target.value; 
        els.floorDisplay.innerText = floors;
        calculate(); 
    });

    els.typeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
             currentType = btn.getAttribute('data-type');
             calculate();
        });
    });

    calculate(); // Init
});
</script>

<?php get_footer(); ?>
