<div class="flex items-center space-x-4 mt-2 sm:mt-0">
    @auth
        <!-- Authenticated User Info -->
        <button class="flex items-center space-x-2 bg-[#ff9b00] rounded-full px-3 py-1 text-white text-sm" type="button">
            <i class="fas fa-user-circle"></i>
            <span>{{ Auth::user()->name }}</span>
        </button>

        <div class="relative inline-block text-left" id="dropdownContainer">
            <button id="dropdownToggle" class="bg-[#ff9b00] rounded-full p-2 text-white">
                <i class="fas fa-caret-down"></i>
            </button>

            <div id="dropdownMenu"
                 class="hidden absolute right-0 mt-2 w-56 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
                <ul class="py-2 text-sm text-gray-700">
                    <li>
                        <a href="/profile" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100">
                            <i class="fas fa-user w-4 text-gray-500"></i> Profile
                        </a>
                    </li>
                    <li>
                        <a href="/account" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100">
                            <i class="fab fa-facebook-square w-4 text-blue-600"></i> Facebook Account
                        </a>
                    </li>
                    <li>
                        <a href="/addimage" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100">
                            <i class="fas fa-image w-4 text-gray-500"></i> PE Image
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100">
                            <i class="fas fa-cog w-4 text-gray-500"></i> Settings
                        </a>
                    </li>
                </ul>

                <div class="border-t border-gray-100">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full text-left flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                            <i class="fas fa-sign-out-alt w-4 text-red-500"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <script>
            const toggle = document.getElementById('dropdownToggle');
            const menu = document.getElementById('dropdownMenu');
            const container = document.getElementById('dropdownContainer');

            toggle.addEventListener('click', function(e) {
                e.stopPropagation();
                menu.classList.toggle('hidden');
            });

            document.addEventListener('click', function(e) {
                if (!container.contains(e.target)) {
                    menu.classList.add('hidden');
                }
            });
        </script>
    @endauth

    @guest
        @if (request()->is('login'))
            <a href="{{ route('register') }}"
               class="flex items-center space-x-2 bg-[#ff9b00] rounded-full px-3 py-1 text-white text-sm">
                <i class="fas fa-user-circle"></i>
                <span>Regester</span>
            </a>
        @else
            <a href="{{ route('login') }}"
               class="flex items-center space-x-2 bg-[#ff9b00] rounded-full px-3 py-1 text-white text-sm">
                <i class="fas fa-user-circle"></i>
                <span>Login</span>
            </a>
        @endif
    @endguest
</div>
