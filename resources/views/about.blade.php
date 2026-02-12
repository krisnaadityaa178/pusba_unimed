<x-app-layout>
    <x-slot name="title">About Us - Pusat Bahasa UNIMED</x-slot>

    {{-- Page Header --}}
    <section class="py-16 bg-news-bg bg-cover bg-center">
        <div class="container-custom">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">About Us</h1>
            <p class="text-xl text-gray-300">Learn more about Pusat Bahasa UNIMED</p>
        </div>
    </section>

    {{-- Vision & Mission --}}
    <section class="py-16 bg-white">
        <div class="container-custom">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                {{-- Vision --}}
                @if($visions->count() > 0)
                    <div>
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </div>
                            <h2 class="text-3xl font-bold text-gray-900">Our Vision</h2>
                        </div>
                        @foreach($visions as $vision)
                            <div class="mb-6">
                                @if($vision->image)
                                    <img src="{{ asset('storage/' . $vision->image) }}" alt="{{ $vision->title }}" class="w-full h-64 object-cover rounded-lg mb-4">
                                @endif
                                <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $vision->title }}</h3>
                                <div class="prose text-gray-700">
                                    {!! $vision->content !!}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Mission --}}
                @if($missions->count() > 0)
                    <div>
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                </svg>
                            </div>
                            <h2 class="text-3xl font-bold text-gray-900">Our Mission</h2>
                        </div>
                        @foreach($missions as $mission)
                            <div class="bg-gray-50 rounded-lg p-6 mb-4 hover:shadow-md transition">
                                <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $mission->title }}</h3>
                                <div class="prose text-gray-700">
                                    {!! $mission->content !!}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- History --}}
    @if($history)
        <section class="py-16 bg-gray-50">
            <div class="container-custom">
                <div class="max-w-4xl mx-auto">
                    <div class="text-center mb-12">
                        <h2 class="section-title">Our <span class="text-primary-600">History</span></h2>
                    </div>
                    
                    @if($history->image)
                        <img src="{{ asset('storage/' . $history->image) }}" alt="{{ $history->title }}" class="w-full h-96 object-cover rounded-xl shadow-lg mb-8">
                    @endif
                    
                    <div class="bg-white rounded-xl shadow-md p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ $history->title }}</h3>
                        <div class="prose max-w-none text-gray-700">
                            {!! $history->content !!}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Team --}}
    @if($team->count() > 0)
        <section class="py-16 bg-white">
            <div class="container-custom">
                <div class="text-center mb-12">
                    <h2 class="section-title">Our <span class="text-primary-600">Team</span></h2>
                    <p class="section-subtitle">Meet the people behind Pusat Bahasa UNIMED</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($team as $member)
                        <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group">
                            @if($member->image)
                                <div class="h-64 overflow-hidden">
                                    <img src="{{ asset('storage/' . $member->image) }}" alt="{{ $member->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                </div>
                            @else
                                <div class="h-64 bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center">
                                    <svg class="w-20 h-20 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                            @endif
                            <div class="p-6 text-center">
                                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $member->title }}</h3>
                                <div class="text-gray-600 text-sm">
                                    {!! Str::limit(strip_tags($member->content), 100) !!}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Facilities --}}
    @if($facilities->count() > 0)
        <section class="py-16 bg-gray-50">
            <div class="container-custom">
                <div class="text-center mb-12">
                    <h2 class="section-title">Our <span class="text-primary-600">Facilities</span></h2>
                    <p class="section-subtitle">Modern and comfortable facilities for your test experience</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($facilities as $facility)
                        <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden">
                            @if($facility->image)
                                <div class="h-48 overflow-hidden">
                                    <img src="{{ asset('storage/' . $facility->image) }}" alt="{{ $facility->title }}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
                                </div>
                            @endif
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $facility->title }}</h3>
                                <div class="prose text-gray-700">
                                    {!! $facility->content !!}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Contact Section --}}
    <section class="py-16 bg-white">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="section-title">Contact <span class="text-primary-600">Us</span></h2>
                    <p class="section-subtitle">Get in touch with us for more information</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @if($address = \App\Models\Setting::get('contact_address'))
                        <div class="text-center">
                            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Address</h3>
                            <p class="text-gray-600">
                                {{ $address }}<br>
                                {{ \App\Models\Setting::get('contact_location') }}
                            </p>
                        </div>
                    @endif

                    @if($phone = \App\Models\Setting::get('contact_phone'))
                        <div class="text-center">
                            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Phone</h3>
                            <p class="text-gray-600">
                                <a href="tel:{{ str_replace([' ', '-'], '', $phone) }}" class="hover:text-primary-600 transition">
                                    {{ $phone }}
                                </a>
                            </p>
                        </div>
                    @endif

                    @if($email = \App\Models\Setting::get('contact_email'))
                        <div class="text-center">
                            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Email</h3>
                            <p class="text-gray-600">
                                <a href="mailto:{{ $email }}" class="hover:text-primary-600 transition">
                                    {{ $email }}
                                </a>
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Map --}}
                @if($mapEmbed = \App\Models\Setting::get('contact_map_embed'))
                    <div class="mt-12 rounded-xl overflow-hidden shadow-lg">
                        <div class="w-full h-96">
                            {!! $mapEmbed !!}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-app-layout>