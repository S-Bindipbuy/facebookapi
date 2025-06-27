    <nav class="bg-[#d2850e] flex flex-wrap items-center justify-between w-full px-4 sm:px-6 lg:px-8 h-14 relative">
        <div class="flex items-center space-x-4">
            <!-- Mobile menu button -->
            <button aria-label="Toggle sidebar" class="sm:hidden text-white p-2 focus:outline-none"
                onclick="toggleSidebar()">
                <i class="fas fa-bars text-xl"></i>
            </button>
            <ul class="hidden sm:flex space-x-6 text-white font-semibold text-sm">
                <li class="flex items-center space-x-2 hover:bg-blue-600 rounded px-3 py-2 cursor-pointer">
                     <x-breadcrumb :active="request()->is('/')" link="/" icon="fas fa-home">Home</x-breadcrumb>
                </li>
                <li class="flex items-center space-x-2 hover:bg-blue-600 rounded px-3 py-2 cursor-pointer">
                     <x-breadcrumb :active="request()->is('plan')" link="/plan" icon="fas fa-dollar-sign"> Plans &amp; Pricing</x-breadcrumb>      
                </li>
                <li class="flex items-center space-x-2 hover:bg-blue-600 rounded px-3 py-2 cursor-pointer">
                    <x-breadcrumb :active="request()->is('contact')" link="/contact" icon="fas fa-envelope">Contact Us</x-breadcrumb>
                </li>
            </ul>
        </div>
        <x-profile/>
    </nav>
    <!-- Sidebar for mobile (hidden by default) -->
    <aside id="sidebar"
        class="fixed top-0 left-0 h-full w-64 bg-[#d2850e] text-white transform -translate-x-full transition-transform duration-300 ease-in-out z-50 sm:hidden">
        <div class="flex items-center justify-between p-4 border-b border-[#ff9b00]">
            <span class="font-semibold text-lg">Menu</span>
            <button aria-label="Close sidebar" class="text-white text-xl focus:outline-none" onclick="toggleSidebar()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <ul class="mt-4 space-y-4 px-4">
            <li class="flex items-center space-x-2 hover:bg-blue-600 rounded px-3 py-2 cursor-pointer">
                <x-breadcrumb :active="request()->is('/')" link="/" icon="fas fa-home">Home</x-breadcrumb>
            </li>
            <li class="flex items-center space-x-2 hover:bg-blue-600 rounded px-3 py-2 cursor-pointer">
                <x-breadcrumb :active="request()->is('plan')" link="/plan" icon="fas fa-dollar-sign">Plans &amp; Pricing</x-breadcrumb>
            </li>
            <li class="flex items-center space-x-2 hover:bg-blue-600 rounded px-3 py-2 cursor-pointer">
                <x-breadcrumb :active="request()->is('contact')" link="/contact" icon="fas fa-envelope">Contact Us</x-breadcrumb>
            </li>
        </ul>
    </aside>
    <!-- Overlay behind sidebar when open -->
    <div id="overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black bg-opacity-50 hidden z-40 sm:hidden">
    </div>