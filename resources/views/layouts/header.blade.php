<header class="flex items-center justify-between px-6 py-4 bg-white shadow-sm">
    <div class="flex items-center">
        <button id="menuBtn" class="mr-4 text-gray-600 focus:outline-none md:hidden" onclick="toggleSidebar()">
            <i class="text-2xl fas fa-bars"></i>
        </button>
        <h1 class="text-xl font-semibold text-gray-800">Welcome To Dashboard</h1>
    </div>


    <div class="flex items-center space-x-4">
        <div class="relative inline-block text-left">
            <button id="profileBtn" class="transition duration-200 focus:outline-none hover:scale-105">
                <i class="text-3xl text-gray-600 hover:text-indigo-600 fas fa-user-circle"></i>
            </button>

            <div id="profileDropdown"
                class="absolute right-0 z-50 hidden mt-3 overflow-hidden bg-white border border-gray-100 shadow-lg w-44 rounded-xl">

                <a href="{{ route('profile.edit') }}"
                    class="block px-4 py-3 text-gray-700 transition hover:bg-indigo-50 hover:text-indigo-600">
                    <i class="mr-2 fas fa-user"></i> Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full px-4 py-3 text-left text-red-500 transition hover:bg-red-50">
                        <i class="mr-2 fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>

            </div>
        </div>
    </div>
</header>
