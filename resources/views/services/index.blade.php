{{-- resources/views/services/index.blade.php --}}
<x-app-layout>
    <x-slot name="title">Our Services - Pusat Bahasa UNIMED</x-slot>

    {{-- Page Header --}}
    <section class="py-16 bg-news-bg bg-cover bg-center">
        <div class="container-custom">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Our Services</h1>
            <p class="text-xl text-gray-300">Professional language proficiency testing services</p>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="py-16 bg-gray-50">
        <div class="container-custom">
            {{-- Services Grid --}}
            @if($services->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($services as $service)
                        <div class="group bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100">
                            {{-- Service Image --}}
                            @if($service->image)
                                <div class="h-56 overflow-hidden">
                                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                </div>
                            @else
                                <div class="h-56 bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center">
                                    <svg class="w-24 h-24 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                            @endif

                            {{-- Service Info --}}
                            <div class="p-6">
                                <h3 class="text-2xl font-bold text-gray-900 mb-3 group-hover:text-primary-600 transition">
                                    {{ $service->name }}
                                </h3>
                                
                                <p class="text-gray-600 text-sm mb-4 line-clamp-4">
                                    {{ $service->description }}
                                </p>

                                {{-- Price --}}
                                <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
                                    <div>
                                        <p class="text-sm text-gray-500 mb-1">Price</p>
                                        <p class="text-3xl font-bold text-primary-600">
                                            {{ $service->formatted_price }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Action Buttons --}}
                                <div class="space-y-3">
                                    <a href="{{ route('services.show', $service->slug) }}" class="block w-full text-center py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-semibold">
                                        View Details
                                    </a>
                                    <a href="{{ route('register-test.form', $service->slug) }}" class="block w-full text-center py-3 border-2 border-primary-600 text-primary-600 rounded-lg hover:bg-primary-50 transition font-semibold">
                                        Register Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-xl shadow-md p-12 text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No services available</h3>
                    <p class="text-gray-600">Please check back later</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Why Choose Us --}}
    <section class="py-16 bg-white">
        <div class="container-custom">
            <div class="text-center mb-12">
                <h2 class="section-title">
                    <span class="text-neutral-600">Why Choose Pusat Bahasa UNIMED</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-secondary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-700 mb-2">Certified & Recognized</h3>
                    <p class="text-gray-600">Our certificates are recognized nationally and internationally</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-secondary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-700 mb-2">Experienced Staff</h3>
                    <p class="text-gray-600">Professional and qualified test administrators</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-secondary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-700 mb-2">Modern Facilities</h3>
                    <p class="text-gray-600">Comfortable and well-equipped test centers</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-secondary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-700 mb-2">Fast Results</h3>
                    <p class="text-gray-600">Quick processing and result delivery</p>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>