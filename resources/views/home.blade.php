<x-app-layout>
    <x-slot name="title">Home - Pusat Bahasa UNIMED</x-slot>

    {{-- Hero Section --}}
    <section class="relative h-[600px] bg-gradient-to-r from-dark-900 via-dark-800 to-dark-900 overflow-hidden">
        {{-- Background Image with Overlay --}}
        <div class="absolute inset-0 opacity-75">
            <img src="{{ asset('images/background-hero2.jpg') }}" alt="Hero Background" class="w-full h-full object-cover">
        </div>
        
        <div class="absolute inset-0 bg-gradient-to-r from-dark-900/60 via-dark-800/40 to-transparent"></div>

        {{-- Content --}}
        <div class="relative container-custom h-full flex items-center">
            <div class="max-w-2xl"> 
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight drop-shadow-lg">
                    UPT Bahasa
                    <span class="text-secondary-600">UNIMED</span>
                </h1>
                <p class="text-xl text-white mb-8 drop-shadow-md">
                    Unit Layanan Tes Kemampuan Bahasa Inggris, TOEFL, TOIC dan ITP
                </p>
                
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('services.index') }}" class="bg-secondary-600 text-neutral-100 hover:bg-secondary-700 active:bg-secondary-800 shadow-md hover:shadow-lg rounded-lg px-8 py-4 transition-all duration-200 inline-flex items-center justify-center gap-2">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Our Services
                    </a>
                    
                    <a href="{{ route('about') }}" class="bg-neutral-100 text-neutral-800 hover:bg-neutral-200 active:bg-neutral-300 shadow-md hover:shadow-lg rounded-lg px-8 py-4 transition-all duration-200 inline-flex items-center justify-center gap-2">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Learn More
                    </a>
                </div>

                {{-- Quick Stats --}}
                <div class="grid grid-cols-3 gap-6 mt-12">
                    <div class="text-center backdrop-blur-sm bg-white/10 rounded-lg p-4">
                        <div class="text-3xl font-bold text-white">{{ number_format($stats['total_tests']) }}+</div>
                        <div class="text-sm text-gray-200 mt-1">Tests Completed</div>
                    </div>
                    <div class="text-center backdrop-blur-sm bg-white/10 rounded-lg p-4">
                        <div class="text-3xl font-bold text-white">{{ $stats['active_services'] }}</div>
                        <div class="text-sm text-gray-200 mt-1">Services Available</div>
                    </div>
                    <div class="text-center backdrop-blur-sm bg-white/10 rounded-lg p-4">
                        <div class="text-3xl font-bold text-white">{{ number_format($stats['satisfied_clients']) }}+</div>
                        <div class="text-sm text-gray-200 mt-1">Satisfied Clients</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Scroll Down Indicator --}}
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce z-10">
            <svg class="w-6 h-6 text-white drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>

    {{-- Services Section --}}
    <section class="py-20 bg-white">
        <div class="container-custom">
            <div class="text-center mb-12">
                <h2 class="section-title">
                    <span class="text-neutral-600">Layanan UPT Bahasa</span>
                </h2>
                <p class="section-subtitle max-w-2xl mx-auto">
                    Kami menyediakan berbagai layanan tes kemampuan bahasa profesional untuk memenuhi kebutuhan Anda
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($services as $service)
                    <div class="group bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100">
                        @if($service->image)
                            <div class="h-48 overflow-hidden">
                                <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            </div>
                        @else
                            <div class="h-48 bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center">
                                <svg class="w-20 h-20 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        @endif

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-primary-600 transition">
                                {{ $service->name }}
                            </h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                {{ $service->description }}
                            </p>
                            
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-2xl font-bold text-primary-600">
                                    {{ $service->formatted_price }}
                                </span>
                            </div>

                            <a href="{{ route('services.show', $service->slug) }}" class="block w-full text-center py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-semibold">
                                View Details
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('services.index') }}" class="bg-secondary-600 rounded-lg text-white hover:bg-secondary-700 transition font-semibold py-3 px-4 w-full">
                    View All Services
                </a>
            </div>
        </div>
    </section>

    {{-- Upcoming Test Schedules --}}
    @if($upcomingSchedules->count() > 0)
        <section class="py-20 bg-gray-50">
            <div class="container-custom">
                <div class="text-center mb-12">
                    <h2 class="section-title">
                        <span class="text-neutral-600">Jadwal Tes Mendatang</span>
                    </h2>
                    <p class="section-subtitle">
                        Daftar sekarang untuk jadwal tes yang tersedia
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gradient-to-r from-primary-600 to-primary-700 text-white">
                                <tr>
                                    <th class="px-6 py-4 text-left">Service</th>
                                    <th class="px-6 py-4 text-left">Test Date</th>
                                    <th class="px-6 py-4 text-left">Time</th>
                                    <th class="px-6 py-4 text-left">Location</th>
                                    <th class="px-6 py-4 text-center">Available Slots</th>
                                    <th class="px-6 py-4 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($upcomingSchedules as $schedule)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-gray-900">{{ $schedule->service->name }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-gray-900">{{ $schedule->formatted_date }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-gray-600">{{ $schedule->formatted_time }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-gray-600">{{ $schedule->location }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                            {{ $schedule->isFull() ? 'bg-red-100 text-red-800' : ($schedule->registered > ($schedule->quota * 0.7) ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                            {{ $schedule->registered }} / {{ $schedule->quota }}
                                        </span>
                                            <div class="text-xs text-gray-500 mt-1">
                                                @if($schedule->isFull())
                                                    Penuh
                                                @else
                                                    {{ $schedule->availableSlots() }} slot tersisa
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($schedule->availableSlots() > 0)
                                                <a href="{{ route('register-test.form', $schedule->service->slug) }}" 
                                                class="inline-flex items-center px-4 py-2 bg-secondary-600 text-white text-sm font-semibold rounded-lg hover:bg-secondary-700 transition">
                                                    Register
                                                </a>
                                            @else
                                                <span class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-600 text-sm font-semibold rounded-lg cursor-not-allowed">
                                                    Full
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Latest News --}}
    @if($latestNews->count() > 0)
        <section class="py-20 bg-white">
            <div class="container-custom">
                <div class="text-center mb-12">
                    <h2 class="section-title">
                        <span class="text-neutral-600">News Update</span>
                    </h2>
                    <p class="section-subtitle">
                        Stay updated with our latest news and announcements
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($latestNews as $news)
                        <article class="bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100 group">
                            @if($news->featured_image)
                                <div class="h-48 overflow-hidden">
                                    <img src="{{ asset('storage/' . $news->featured_image) }}" alt="{{ $news->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                </div>
                            @endif

                            <div class="p-6">
                                <div class="flex items-center text-sm text-gray-500 mb-3">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $news->published_at->format('M d, Y') }}
                                    
                                    <span class="mx-2">•</span>
                                    
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    {{ $news->views }} views
                                </div>

                                <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-primary-600 transition">
                                    {{ $news->title }}
                                </h3>

                                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                    {{ $news->excerpt }}
                                </p>

                                <a href="{{ route('news.show', $news->slug) }}" class="inline-flex items-center text-primary-600 hover:text-primary-700 font-semibold">
                                    Read More
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('news.index') }}" class="bg-secondary-600 rounded-lg text-white hover:bg-secondary-700 transition font-semibold py-3 px-4 w-full">
                        View All News
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Gallery Preview --}}
    @if($galleries->count() > 0)
        <section class="py-20 bg-gray-50">
            <div class="container-custom">
                <div class="text-center mb-12">
                    <h2 class="section-title">
                        <span class="text-neutral-700">Our Gallery</span>
                    </h2>
                    <p class="section-subtitle">
                        Explore our facilities and activities
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($galleries as $gallery)
                        <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300 aspect-square">
                            <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div class="absolute bottom-0 left-0 right-0 p-4">
                                    <h4 class="text-white font-semibold mb-1">{{ $gallery->title }}</h4>
                                    @if($gallery->category)
                                        <span class="inline-block px-2 py-1 bg-primary-600 text-white text-xs rounded">
                                            {{ ucfirst($gallery->category) }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('gallery.index') }}" class="bg-secondary-600 rounded-lg text-white hover:bg-secondary-700 transition font-semibold py-3 px-4 w-full">
                        View Full Gallery
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Testimonials --}}
    @if($testimonials->count() > 0)
    <section class="py-16 bg-gradient-to-br from-slate-900 to-slate-800">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-white mb-3">
                    Kata Mereka
                    <span class="text-cyan-400">Tentang Kami</span>
                </h2>
                <p class="text-gray-400">Pengalaman peserta yang telah mengikuti tes di Pusat Bahasa UNIMED</p>
            </div>

            {{-- Slider --}}
            <div class="relative max-w-4xl mx-auto"
                x-data="{
                    active: 0,
                    total: {{ $testimonials->count() }},
                    autoPlay: true,
                    interval: null,
                    init() {
                        this.startAutoPlay();
                    },
                    startAutoPlay() {
                        this.interval = setInterval(() => {
                            if (this.autoPlay) this.next();
                        }, 5000);
                    },
                    next() { this.active = (this.active + 1) % this.total; },
                    prev() { this.active = (this.active - 1 + this.total) % this.total; }
                }">

                {{-- Slides --}}
                <div class="overflow-hidden rounded-2xl">
                    @foreach($testimonials as $index => $testimonial)
                        <div x-show="active === {{ $index }}"
                            x-transition:enter="transition ease-out duration-500"
                            x-transition:enter-start="opacity-0 translate-x-8"
                            x-transition:enter-end="opacity-100 translate-x-0"
                            x-transition:leave="transition ease-in duration-300"
                            x-transition:leave-start="opacity-100 translate-x-0"
                            x-transition:leave-end="opacity-0 -translate-x-8"
                            class="bg-white rounded-2xl p-8 md:p-10"
                            style="display:none;">

                            <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
                                {{-- Foto --}}
                                <div class="flex-shrink-0">
                                    @if($testimonial->photo)
                                        <img src="{{ asset('storage/' . $testimonial->photo) }}"
                                            alt="{{ $testimonial->name }}"
                                            class="w-20 h-20 rounded-full object-cover border-4 border-cyan-400">
                                    @else
                                        <div class="w-20 h-20 rounded-full bg-cyan-100 flex items-center justify-center border-4 border-cyan-400">
                                            <span class="text-2xl font-bold text-cyan-600">
                                                {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                {{-- Konten --}}
                                <div class="flex-1 text-center md:text-left">
                                    {{-- Quote icon --}}
                                    <svg class="w-8 h-8 text-cyan-400 mb-3 mx-auto md:mx-0" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                                    </svg>

                                    {{-- Rating --}}
                                    <div class="flex justify-center md:justify-start mb-3">
                                        @for($i = 1; $i <= 5; $i++)
                                            <span class="text-xl {{ $i <= $testimonial->rating ? 'text-yellow-400' : 'text-gray-300' }}">★</span>
                                        @endfor
                                    </div>

                                    {{-- Teks --}}
                                    <p class="text-gray-700 text-base md:text-lg italic leading-relaxed mb-4">
                                        "{{ $testimonial->testimonial }}"
                                    </p>

                                    {{-- Nama & Layanan --}}
                                    <div>
                                        <p class="font-bold text-gray-900">{{ $testimonial->name }}</p>
                                        <p class="text-sm text-cyan-600 font-medium">{{ $testimonial->service_taken }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Prev / Next Buttons --}}
                @if($testimonials->count() > 1)
                    <button @click="prev(); autoPlay = false"
                        class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-5 w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center hover:bg-gray-50 transition">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <button @click="next(); autoPlay = false"
                        class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-5 w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center hover:bg-gray-50 transition">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>

                    {{-- Dots --}}
                    <div class="flex justify-center gap-2 mt-6">
                        @foreach($testimonials as $index => $t)
                            <button @click="active = {{ $index }}; autoPlay = false"
                                class="w-2.5 h-2.5 rounded-full transition-all duration-300"
                                :class="active === {{ $index }} ? 'bg-cyan-400 w-6' : 'bg-gray-500 hover:bg-gray-400'">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    {{-- CTA Section --}}
    <section class="py-20 bg-gradient-to-r from-secondary-600 to-secondary-700">
        <div class="container-custom text-center">
            <h2 class="text-4xl font-bold text-white mb-6">
                Ready to Take Your Language Test?
            </h2>
            <p class="text-xl text-primary-100 mb-8 max-w-2xl mx-auto">
                Register now and join thousands of satisfied participants who have achieved their language proficiency goals with us.
            </p>
            <a href="{{ route('services.index') }}" class="bg-primary-600 rounded-lg text-white hover:bg-primary-700 transition font-semibold py-3 px-6 inline-flex items-center justify-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                <span>Register Now</span>
            </a>

        </div>
    </section>
</x-app-layout>
