<nav class="bg-white shadow-md sticky top-0 z-50" x-data="{ open: false }">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center space-x-3">
                <img src="{{ asset('images/logo-unimed.png') }}" alt="Logo UNIMED" class="h-14 w-auto">
                <div class="border-l border-gray-500 pl-3">
                    <h1 class="text-lg font-semibold text-primary-600 leading-tight ml-3">Pusat Bahasa</h1>
                    <p class="text-sm font-semibold text-secondary-600 ml-3">UNIVERSITAS NEGERI MEDAN</p>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden lg:flex items-center space-x-8">
                <a href="{{ route('home') }}"
                    class="text-neutral-600 hover:text-secondary-600 transition font-medium
                        {{ request()->routeIs('home') ? 'text-secondary-600 border-b-2 border-secondary-600 pb-1' : '' }}">
                    Home
                </a>
                <a href="{{ route('news.index') }}"
                    class="text-neutral-600 hover:text-secondary-600 transition font-medium
                        {{ request()->routeIs('news.*') ? 'text-secondary-600 border-b-2 border-secondary-600 pb-1' : '' }}">
                    News
                </a>
                <a href="{{ route('gallery.index') }}"
                    class="text-neutral-600 hover:text-secondary-600 transition font-medium
                        {{ request()->routeIs('gallery.*') ? 'text-secondary-600 border-b-2 border-secondary-600 pb-1' : '' }}">
                    Gallery
                </a>

                {{-- Services Dropdown --}}
                <div class="relative" x-data="{ servicesOpen: false }">
                    <button
                        @click="servicesOpen = !servicesOpen"
                        @click.away="servicesOpen = false"
                        class="text-neutral-600 hover:text-secondary-600 transition font-medium flex items-center
                            {{ request()->routeIs('services.*') ? 'text-secondary-600 border-b-2 border-secondary-600 pb-1' : '' }}">
                        Services
                        <svg class="w-4 h-4 ml-1 transition-transform" :class="{ 'rotate-180': servicesOpen }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div
                        x-show="servicesOpen"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute top-full left-0 mt-2 w-64 bg-white rounded-lg shadow-xl py-2 border border-gray-100"
                        style="display:none;">
                        <a href="{{ route('services.index') }}"
                            class="block px-4 py-2 text-neutral-600 hover:bg-primary-50 hover:text-secondary-600 transition">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                All Services
                            </div>
                        </a>
                        <div class="border-t border-gray-100 my-1"></div>
                        @foreach(\App\Models\Service::where('is_active', true)->orderBy('order')->take(5)->get() as $service)
                            <a href="{{ route('services.show', $service->slug) }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary-50 hover:text-secondary-600 transition">
                                {{ $service->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('about') }}"
                    class="text-neutral-600 hover:text-secondary-600 transition font-medium
                        {{ request()->routeIs('about') ? 'text-secondary-600 border-b-2 border-secondary-600 pb-1' : '' }}">
                    About Us
                </a>
            </div>

            {{-- Right Side --}}
            <div class="hidden lg:flex items-center space-x-4">
                @auth
                    {{-- Sudah login: tampilkan tombol menuju area masing-masing --}}
                    @if(auth()->user()->hasRole(['admin', 'super_admin', 'staff']))
                        <a href="/admin"
                            class="text-sm font-medium text-gray-600 hover:text-secondary-600 transition">
                            Admin Panel
                        </a>
                    @else
                        <a href="{{ route('participant.dashboard') }}"
                            class="text-sm font-medium text-gray-600 hover:text-secondary-600 transition">
                            My Dashboard
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="bg-red-500 text-white hover:bg-red-600 transition rounded-lg font-semibold px-5 py-2 text-sm">
                            Logout
                        </button>
                    </form>
                @else
                    {{-- Belum login: tampilkan Login --}}
                    <a href="{{ route('login') }}"
                        class="bg-secondary-600 text-white hover:bg-secondary-700 transition rounded-lg shadow-md font-semibold px-6 py-2">
                        Login
                    </a>
                @endauth
            </div>

            {{-- Mobile Hamburger --}}
            <button @click="open = !open"
                class="lg:hidden text-neutral-600 p-2 rounded-lg hover:bg-gray-100 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" style="display:none;"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="lg:hidden pb-4 border-t border-gray-100 mt-2 pt-4"
            style="display:none;">

            <a href="{{ route('home') }}"
                class="block py-2 px-4 text-neutral-600 hover:bg-gray-50 hover:text-secondary-600 rounded transition">
                Home
            </a>
            <a href="{{ route('news.index') }}"
                class="block py-2 px-4 text-neutral-600 hover:bg-gray-50 hover:text-secondary-600 rounded transition">
                News
            </a>
            <a href="{{ route('gallery.index') }}"
                class="block py-2 px-4 text-neutral-600 hover:bg-gray-50 hover:text-secondary-600 rounded transition">
                Gallery
            </a>
            <a href="{{ route('services.index') }}"
                class="block py-2 px-4 text-neutral-600 hover:bg-gray-50 hover:text-secondary-600 rounded transition">
                Services
            </a>
            <a href="{{ route('about') }}"
                class="block py-2 px-4 text-neutral-600 hover:bg-gray-50 hover:text-secondary-600 rounded transition">
                About Us
            </a>

            <div class="border-t border-gray-100 mt-3 pt-3">
                @auth
                    @if(auth()->user()->hasRole(['admin', 'super_admin', 'staff']))
                        <a href="/admin"
                            class="block py-2 px-4 text-neutral-600 hover:bg-gray-50 hover:text-secondary-600 rounded transition mb-1">
                            Admin Panel
                        </a>
                    @else
                        <a href="{{ route('participant.dashboard') }}"
                            class="block py-2 px-4 text-neutral-600 hover:bg-gray-50 hover:text-secondary-600 rounded transition mb-1">
                            Dashboard Saya
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="block w-full py-2 px-4 text-white bg-red-500 hover:bg-red-600 rounded-lg text-center font-semibold transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="block py-2 px-4 text-white bg-secondary-600 hover:bg-secondary-700 rounded-lg text-center font-semibold transition">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>