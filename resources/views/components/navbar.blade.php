<nav class=" bg-white shadow-md sticky top-0 z-50" x-data="{ open: false }">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
            <!-- Logo Section -->
            <div class="flex items-center space-x-3">
                <!-- Logo UNIMED -->
                <a href="{{ route('home') }}" class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo-unimed.png') }}" alt="Logo UNIMED" class="h-14 w-auto">
                    <div class="border-l border-gray-500 pl-3">
                        <h1 class="text-lg font-semibold text-primary-600 leading-tight ml-3">Pusat Bahasa</h1>
                        <p class="text-xm font-semibold text-secondary-600 ml-3">UNIVERSITAS NEGERI MEDAN</p>
                    </div>
                </a>
            </div>

            <!-- Desktop Navigation - Center -->
            <div class="hidden lg:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-neutral-600 hover:text-secondary-600 transition font-medium {{ request()->routeIs('home') ? 'text-secondary-600 border-b-2 border-secondary-600 pb-1' : '' }}">
                    Home
                </a>
                <a href="{{ route('news.index') }}" class="text-neutral-600 hover:text-secondary-600 transition font-medium {{ request()->routeIs('news.*') ? 'text-secondary-600 border-b-2 border-secondary600 pb-1' : '' }}">
                    News
                </a>
                <a href="{{ route('gallery.index') }}" class="text-neutral-600 hover:text-secondary-600 transition font-medium {{ request()->routeIs('gallery.*') ? 'text-secondary-600 border-b-2 border-secondary-600 pb-1' : '' }}">
                    Gallery
                </a>
                
                <!-- Services Dropdown -->
                <div class="relative" x-data="{ servicesOpen: false }">
                    <button 
                        @click="servicesOpen = !servicesOpen"
                        class="text-neutral-600 hover:text-secondary-600 transition font-medium flex items-center {{ request()->routeIs('services.*') ? 'text-secondary-600 border-b-2 border-secondary-600 pb-1' : '' }}"
                    >
                        Services
                        <svg class="w-4 h-4 ml-1 transition-transform" :class="{ 'rotate-180': servicesOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    
                    <div 
                        x-show="servicesOpen" 
                        @click.away="servicesOpen = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-95"
                        class="absolute top-full left-0 mt-2 w-64 bg-white rounded-lg shadow-xl py-2 border border-gray-100"
                        style="display: none;"
                    >
                        <a href="{{ route('services.index') }}" class="block px-4 py-2 text-neutral-600 hover:bg-primary-50 hover:text-secondary-600 transition">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                All Services
                            </div>
                        </a>
                        <div class="border-t border-gray-100 my-1"></div>
                        @php
                            $services = \App\Models\Service::active()->ordered()->take(5)->get();
                        @endphp
                        @foreach($services as $service)
                            <a href="{{ route('services.show', $service->slug) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary-50 hover:text-secondary-600 transition">
                                {{ $service->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('about') }}" class="text-neutral-600 hover:text-secondary-600 transition font-medium {{ request()->routeIs('about') ? 'text-secondary-600 border-b-2 border-secondary-600 pb-1' : '' }}">
                    About Us
                </a>
            </div>

            <!-- Right Side: Auth & Actions -->
            <div class="hidden lg:flex items-center space-x-4">
                @auth
                    <div class="relative" x-data="{ userOpen: false }">
                        <button 
                            @click="userOpen = !userOpen"
                            class="flex items-center space-x-2 px-4 py-2 rounded-lg bg-dark-700 hover:bg-dark-600 text-white transition"
                        >
                            <div class="w-8 h-8 bg-primary-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span class="text-sm font-medium">{{ Str::limit(auth()->user()->name, 15) }}</span>
                            <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': userOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        
                        <div 
                            x-show="userOpen" 
                            @click.away="userOpen = false"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 transform scale-95"
                            x-transition:enter-end="opacity-100 transform scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 transform scale-100"
                            x-transition:leave-end="opacity-0 transform scale-95"
                            class="absolute top-full right-0 mt-2 w-56 bg-white rounded-lg shadow-xl py-2 border border-gray-100"
                            style="display: none;"
                        >
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            
                            @if(auth()->user()->hasRole(['admin', 'super_admin', 'staff']))
                                <a href="/admin" class="flex items-center px-4 py-2 text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    Admin Dashboard
                                </a>
                                <div class="border-t border-gray-100 my-1"></div>
                            @endif
                            
                            <a href="{{ route('participant.dashboard') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                                My Dashboard
                            </a>
                            
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Profile
                            </a>
                            
                            <div class="border-t border-gray-100 my-1"></div>
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center w-full px-4 py-2 text-left text-red-600 hover:bg-red-50 transition">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class=" bg-secondary-600 text-neutral-100 hover:bg-secondary-700 transition rounded-lg shadow-md font-semibold px-6 py-2">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="bg-primary-500 hover:bg-primary-700 text-white font-semibold px-6 py-2 rounded-lg transition shadow-md">
                        Register
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <button @click="open = !open" class="lg:hidden text-neutral-600 p-2 rounded-lg hover:bg-dark-700 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" style="display: none;"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-2"
             class="lg:hidden pb-4 border-t border-neutral-700 mt-2 pt-4" 
             style="display: none;">
            
            <a href="{{ route('home') }}" class="block py-2 px-4 text-neutral-600 hover:bg-dark-700 hover:text-secondary-600 rounded transition">Home</a>
            <a href="{{ route('news.index') }}" class="block py-2 px-4 text-neutral-600 hover:bg-dark-700 hover:text-secondary-600 rounded transition">News</a>
            <a href="{{ route('gallery.index') }}" class="block py-2 px-4 text-neutral-600 hover:bg-dark-700 hover:text-secondary-600 rounded transition">Gallery</a>
            <a href="{{ route('services.index') }}" class="block py-2 px-4 text-neutral-600 hover:bg-dark-700 hover:text-secondary-600 rounded transition">Services</a>
            <a href="{{ route('about') }}" class="block py-2 px-4 text-neutral-600 hover:bg-dark-700 hover:text-secondary-600 rounded transition">About Us</a>
            
            <div class="border-t border-gray-600 my-4"></div>
            
            @auth
                <div class="px-4 py-2 mb-2">
                    <p class="text-sm text-gray-400">Signed in as</p>
                    <p class="font-semibold text-white">{{ auth()->user()->name }}</p>
                </div>
                @if(auth()->user()->hasRole(['admin', 'super_admin', 'staff']))
                    <a href="/admin" class="block py-2 px-4 text-neutral-600 hover:bg-dark-700 hover:text-secondary-600 rounded transition">Admin Dashboard</a>
                @endif
                <a href="{{ route('participant.dashboard') }}" class="block py-2 px-4 text-neutral-600 hover:bg-dark-700 hover:text-secondary-600 rounded transition">My Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left py-2 px-4 text-red-400 hover:bg-dark-700 rounded transition">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block py-2 px-4 text-neutral-600 hover:bg-dark-700 hover:text-secondary-600 rounded transition">Login</a>
                <a href="{{ route('register') }}" class="block py-2 px-4 text-neutral-600 hover:bg-dark-700 hover:text-secondary-600 rounded transition">Register</a>
            @endauth
        </div>
    </div>
</nav>