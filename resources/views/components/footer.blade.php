<footer class=" border-t border-dark-800 bg-dark-900 text-gray-300">
    <!-- Main Footer -->
    <div class="container-custom py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- About Section -->
            <div class="lg:col-span-1">
                <div class="flex items-center mb-4">
                    <img src="{{ asset('images/logo-unimed.png') }}" alt="Logo" class="h-12 w-auto">
                    <div class="ml-3">
                        <h3 class="text-lg font-semibold text-primary-400">Pusat Bahasa</h3>
                        <p class="text-xm font-semibold text-secondary-600">Universitas Negeri Medan</p>
                    </div>
                </div>
                <p class="text-sm text-neutral-600 mb-4">
                    Unit Layanan Tes Kemampuan Bahasa Inggris, TOEFL, TOIC dan ITP
                </p>
                
                <!-- Social Media -->
                <div class="flex space-x-4">
                    @if($instagram = \App\Models\Setting::get('social_instagram'))
                        <a href="{{ $instagram }}" target="_blank" class="w-10 h-10 flex items-center justify-center rounded-full bg-neutral-200 hover:bg-accent-red-600 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/></svg>
                        </a>
                    @endif
                    
                    @if($facebook = \App\Models\Setting::get('social_facebook'))
                        <a href="{{ $facebook }}" target="_blank" class="w-10 h-10 flex items-center justify-center rounded-full bg-neutral-200 hover:bg-primary-800 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                    @endif
                    
                    @if($whatsapp = \App\Models\Setting::get('social_whatsapp'))
                        <a href="{{ $whatsapp }}" target="_blank" class="w-10 h-10 flex items-center justify-center rounded-full bg-neutral-200 hover:bg-green-600 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        </a>
                    @endif
                    
                    @if($youtube = \App\Models\Setting::get('social_youtube'))
                        <a href="{{ $youtube }}" target="_blank" class="w-10 h-10 flex items-center justify-center rounded-full bg-neutral-200 hover:bg-red-600 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24 "><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-semibold text-primary-400 mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('home') }}" class="text-neutral-600 hover:text-secondary-600 transition text-sm">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('news.index') }}" class="text-neutral-600 hover:text-secondary-600 transition text-sm">
                            News & Updates
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('gallery.index') }}" class="text-neutral-600 hover:text-secondary-600 transition text-sm">
                            Gallery
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('services.index') }}" class="text-neutral-600 hover:text-secondary-600 transition text-sm">
                            Our Services
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="text-neutral-600 hover:text-secondary-600 transition text-sm">
                            About Us
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('register') }}" class="text-neutral-600 hover:text-secondary-600 transition text-sm">
                            Register for Test
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="text-lg font-semibold text-primary-400 mb-4">Contact Info</h4>
                <ul class="space-y-3">
                    @if($address = \App\Models\Setting::get('contact_address'))
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-primary-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="text-sm text-neutral-600">
                                {{ $address }}<br>
                                {{ \App\Models\Setting::get('contact_location') }}
                            </span>
                        </li>
                    @endif
                    
                    @if($phone = \App\Models\Setting::get('contact_phone'))
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-primary-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <a href="tel:{{ str_replace([' ', '-'], '', $phone) }}" class="text-sm text-neutral-600 hover:text-primary-400 transition">
                                {{ $phone }}
                            </a>
                        </li>
                    @endif
                    
                    @if($email = \App\Models\Setting::get('contact_email'))
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-primary-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <a href="mailto:{{ $email }}" class="text-sm text-neutral-600 hover:text-primary-400 transition">
                                {{ $email }}
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            <!-- Map -->
            <div>
                <h4 class="text-lg font-semibold text-primary-400 mb-4">Map</h4>
                <div class="bg-dark-800 rounded-lg overflow-hidden h-48">
                    @if($mapEmbed = \App\Models\Setting::get('contact_map_embed'))
                        <div class="w-full h-full">
                            {!! $mapEmbed !!}
                        </div>
                    @else
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.9634!2d98.6667!3d3.5883!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zM8KwMzUnMTcuOSJOIDk4wrA0MCcwMC4xIkU!5e0!3m2!1sen!2sid!4v1234567890"
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy"
                            class="grayscale opacity-80 hover:grayscale-0 hover:opacity-100 transition"
                        ></iframe>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Footer -->
    <div class="border-t border-dark-800">
        <div class="container-custom py-6">
            <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                <p class="text-sm text-neutral-600">
                    © {{ date('Y') }} Pusat Bahasa. 
                    <a href="https://unimed.ac.id" target="_blank" class="text-secondary-600 hover:text-secondary-700 transition">
                        Universitas Negeri Medan
                    </a>
                </p>
                
                <div class="flex items-center space-x-6 text-sm text-gray-400">
                    <a href="#" class="hover:text-primary-400 transition">Privacy Policy</a>
                    <span>|</span>
                    <a href="#" class="hover:text-primary-400 transition">Terms of Service</a>
                    <span>|</span>
                    <a href="#" class="hover:text-primary-400 transition">FAQ</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Top Button -->
    <button 
        id="backToTop"
        class="fixed bottom-8 right-8 bg-primary-600 hover:bg-primary-700 text-white p-3 rounded-full shadow-lg transition-all duration-300 opacity-0 invisible"
        onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
    </button>
</footer>

@push('scripts')
<script>
    // Back to Top Button
    window.addEventListener('scroll', function() {
        const backToTop = document.getElementById('backToTop');
        if (window.pageYOffset > 300) {
            backToTop.classList.remove('opacity-0', 'invisible');
            backToTop.classList.add('opacity-100', 'visible');
        } else {
            backToTop.classList.add('opacity-0', 'invisible');
            backToTop.classList.remove('opacity-100', 'visible');
        }
    });
</script>
@endpush