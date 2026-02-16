<?php
/**
 * Template Part: Mobile Menu (Sidebar)
 * 
 * @package SaigonHouse
 */

$contact = saigonhouse_get_contact_info();


?>

<!-- Mobile Sidebar Overlay -->
<div id="mobile-sidebar-overlay" class="fixed inset-0 bg-black/50 z-50 opacity-0 pointer-events-none transition-opacity duration-300"></div>

<!-- Mobile Sidebar -->
<div id="mobile-sidebar" class="fixed inset-y-0 right-0 w-[85vw] max-w-sm bg-white z-[60] transform translate-x-full transition-transform duration-300 shadow-2xl flex flex-col">
    <!-- Sidebar Header -->
    <div class="p-4 flex items-center justify-between border-b border-gray-100 bg-gray-50">
        <span class="font-black text-lg text-primary uppercase tracking-wider flex items-center gap-2">
            <!-- Icon Menu -->
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            Menu
        </span>
        <button id="mobile-menu-close" class="p-2 text-gray-500 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <!-- Sidebar Content -->
    <div class="flex-1 overflow-y-auto p-4 scrollbar-hide">
        <!-- Search Form -->
        <div class="mb-6 relative">
            <form role="search" method="get" class="relative group" action="<?php echo home_url('/'); ?>">
                <input type="search" name="s" class="w-full bg-white border border-gray-200 rounded-xl py-3 pl-11 pr-4 text-sm font-medium text-gray-700 placeholder-gray-400 focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all shadow-sm" placeholder="Tìm kiếm...">
                <button type="submit" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 group-hover:text-primary transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </form>
        </div>

        <nav class="flex flex-col gap-1">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'flex flex-col gap-1',
                    'walker'         => new SaigonHouse_Mobile_Walker(),
                ));
            } else {
                echo '<p class="text-sm text-gray-500 p-4">Vui lòng cài đặt menu trong Admin -> Appearance -> Menus</p>';
            }
            ?>
        </nav>

        <!-- Sidebar Footer -->
        <div class="mt-8 border-t border-gray-100 pt-6 pb-20">
            <h4 class="font-bold text-gray-800 mb-4 text-xs uppercase tracking-wider px-2 flex items-center gap-2">
                <span class="w-1 h-3 bg-secondary"></span> Thông tin liên hệ
            </h4>
            <div class="space-y-3">
                <a href="<?php echo saigonhouse_phone_link(); ?>" class="flex items-center gap-3 p-3 rounded-xl bg-green-50 border border-green-100/50 hover:border-primary text-gray-700 hover:text-primary group transition-all shadow-sm">
                    <div class="w-9 h-9 rounded-full bg-white flex items-center justify-center shadow-sm text-green-600 group-hover:text-white group-hover:bg-primary transition-all border border-green-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Hotline</span>
                        <span class="font-black text-lg tracking-tight"><?php echo esc_html($contact['hotline']); ?></span>
                    </div>
                </a>
                <a href="<?php echo saigonhouse_email_link(); ?>" class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 border border-gray-100 hover:border-primary text-gray-600 hover:text-primary group transition-all">
                    <div class="w-9 h-9 rounded-full bg-white flex items-center justify-center shadow-sm text-gray-400 group-hover:text-primary shrink-0 transition-colors border border-gray-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <span class="text-xs break-all font-medium"><?php echo esc_html($contact['email_primary']); ?></span>
                </a>
            </div>

            <!-- Social Media -->
            <div class="mt-8 px-2">
                <h4 class="font-bold text-gray-800 mb-4 text-xs uppercase tracking-wider flex items-center gap-2">
                     <span class="w-1 h-3 bg-secondary"></span> Kết nối
                </h4>
                <div class="flex gap-3">
                    <a href="#" class="w-10 h-10 rounded-full bg-[#1877F2] text-white flex items-center justify-center shadow-lg hover:scale-110 hover:-translate-y-1 transition-all"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"></path></svg></a>
                    <a href="#" class="w-10 h-10 rounded-full bg-[#FF0000] text-white flex items-center justify-center shadow-lg hover:scale-110 hover:-translate-y-1 transition-all"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 00-1.94 2A29.01 29.01 0 001 13.37a29.01 29.01 0 00.41 6.95 2.78 2.78 0 001.94 2c1.76.46 8.64.46 8.64.46s6.88 0 8.6-.46a2.78 2.78 0 001.94-2 29.01 29.01 0 00.46-6.95 29.01 29.01 0 00-.46-6.95zM9.75 15.02V8.83l6 3.1-6 3.09z"></path></svg></a>
                    <a href="#" class="w-10 h-10 rounded-full bg-[#0068FF] text-white flex items-center justify-center shadow-lg hover:scale-110 hover:-translate-y-1 transition-all font-bold text-[10px]">Zalo</a>
                </div>
            </div>
            
            <div class="mt-8 px-2 text-center text-[10px] text-gray-400 font-mono">
                &copy; <?php echo date('Y'); ?> SAIGONHOUSE CORP.
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile Walker Accordion Logic
    const toggles = document.querySelectorAll('.mobile-submenu-toggle');
    
    toggles.forEach(toggle => {
        toggle.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation(); // Prevent link click if nested (though button shouldn't trigger A)
            
            const parentLi = toggle.closest('li');
            const submenu = parentLi.querySelector('.sub-menu');
            const icon = toggle.querySelector('i') || toggle.querySelector('svg');

            // Close other open items (Accordion effect)
            document.querySelectorAll('.mobile-submenu-toggle').forEach(otherToggle => {
                if (otherToggle !== toggle) {
                    const otherLi = otherToggle.closest('li');
                    const otherSub = otherLi.querySelector('.sub-menu');
                    const otherIcon = otherToggle.querySelector('i') || otherToggle.querySelector('svg');
                    
                    if (otherSub && !otherSub.classList.contains('hidden')) {
                        otherSub.classList.add('hidden');
                        if(otherIcon) otherIcon.style.transform = 'rotate(0deg)';
                        otherToggle.classList.remove('text-primary');
                    }
                }
            });

            // Toggle Current
            if (submenu) {
                const isHidden = submenu.classList.contains('hidden');
                if (isHidden) {
                    submenu.classList.remove('hidden');
                    if(icon) icon.style.transform = 'rotate(180deg)';
                    toggle.classList.add('text-primary');
                } else {
                    submenu.classList.add('hidden');
                    if(icon) icon.style.transform = 'rotate(0deg)';
                    toggle.classList.remove('text-primary');
                }
            }
        });
    });

    // Close logic
    const closeBtn = document.getElementById('mobile-menu-close');
    const overlay = document.getElementById('mobile-sidebar-overlay');
    const sidebar = document.getElementById('mobile-sidebar');

    function closeMenu() {
        sidebar.classList.remove('translate-x-0');
        sidebar.classList.add('translate-x-full');
        overlay.classList.remove('opacity-100', 'pointer-events-auto');
        overlay.classList.add('opacity-0', 'pointer-events-none');
    }

    if (closeBtn) closeBtn.addEventListener('click', closeMenu);
    if (overlay) overlay.addEventListener('click', closeMenu);
});
</script>
