<x-app-layout>
    <x-slot name="title">{{ $service->name }} - Pusat Bahasa UNIMED</x-slot>
    <x-slot name="metaDescription">{{ $service->description }}</x-slot>

    {{-- Page Header --}}
    <section class="py-16 bg-news-bg bg-cover bg-center">
        <div class="container-custom">
            <nav class="text-sm text-gray-300 mb-4">
                <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('services.index') }}" class="hover:text-white">Services</a>
                <span class="mx-2">/</span>
                <span class="text-white">{{ $service->name }}</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">{{ $service->name }}</h1>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="py-16 bg-gray-50">
        <div class="container-custom">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Service Details --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden mb-8">
                        @if($service->image)
                            <div class="w-full h-96 overflow-hidden">
                                <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="w-full h-full object-cover">
                            </div>
                        @endif

                        <div class="p-8">
                            <h2 class="text-3xl font-bold text-gray-900 mb-6">About This Test</h2>
                            <div class="prose max-w-none text-gray-700 mb-8">
                                {{ $service->description }}
                            </div>

                            @if($service->requirements)
                                <div class="bg-gray-50 rounded-lg p-6 mb-8">
                                    <h3 class="text-xl font-bold text-gray-900 mb-4">Requirements</h3>
                                    <div class="prose max-w-none">
                                        {!! $service->requirements !!}
                                    </div>
                                </div>
                            @endif

                            {{-- Price --}}
                            <div class="bg-gradient-to-r from-primary-600 to-primary-700 rounded-lg p-6 text-white mb-8">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-primary-100 mb-2">Test Fee</p>
                                        <p class="text-4xl font-bold">{{ $service->formatted_price }}</p>
                                    </div>
                                    <svg class="w-16 h-16 text-white opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>

                            {{-- Register Button --}}
                            <a href="{{ route('register-test.form', $service->slug) }}" class="block w-full text-center py-4 bg-primary-600 text-white text-lg rounded-lg hover:bg-primary-700 transition font-bold shadow-lg">
                                Register for This Test
                            </a>
                        </div>
                    </div>

                    {{-- Available Schedules --}}
                    @if($availableSchedules->count() > 0)
                        <div class="bg-white rounded-xl shadow-md p-8">
                            <h3 class="text-2xl font-bold text-gray-900 mb-6">Available Test Schedules</h3>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Date</th>
                                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Time</th>
                                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Location</th>
                                            <th class="px-4 py-3 text-center text-sm font-semibold text-gray-900">Slots</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($availableSchedules as $schedule)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-3 text-gray-900">{{ $schedule->formatted_date }}</td>
                                                <td class="px-4 py-3 text-gray-600">{{ $schedule->formatted_time }}</td>
                                                <td class="px-4 py-3 text-gray-600">{{ $schedule->location }}</td>
                                                <td class="px-4 py-3 text-center">
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $schedule->availableSlots() > 10 ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                        {{ $schedule->availableSlots() }} / {{ $schedule->quota }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6">
                            <div class="flex items-start">
                                <svg class="w-6 h-6 text-yellow-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                <div>
                                    <h4 class="font-semibold text-yellow-900 mb-1">No Available Schedules</h4>
                                    <p class="text-sm text-yellow-700">There are currently no available test schedules for this service. Please check back later or contact us for more information.</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="lg:col-span-1">
                    {{-- Quick Info --}}
                    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-4 pb-3 border-b border-gray-200">
                            Quick Information
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-primary-600 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <p class="font-semibold text-gray-900">Nationally Recognized</p>
                                    <p class="text-sm text-gray-600">Accepted by universities and companies</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-primary-600 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <p class="font-semibold text-gray-900">Fast Results</p>
                                    <p class="text-sm text-gray-600">Results within 10 working days</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-primary-600 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <div>
                                    <p class="font-semibold text-gray-900">Official Certificate</p>
                                    <p class="text-sm text-gray-600">Official certificate provided</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Need Help --}}
                    <div class="bg-gradient-to-br from-primary-600 to-primary-700 rounded-xl shadow-md p-6 text-white mb-8">
                        <h3 class="text-xl font-bold mb-4">Need Help?</h3>
                        <p class="text-primary-100 mb-6">
                            Have questions? Contact us for more information
                        </p>
                        <div class="space-y-3">
                            @if($phone = \App\Models\Setting::get('contact_phone'))
                                <a href="tel:{{ str_replace([' ', '-'], '', $phone) }}" class="flex items-center text-white hover:text-primary-100 transition">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    {{ $phone }}
                                </a>
                            @endif
                            
                            @if($email = \App\Models\Setting::get('contact_email'))
                                <a href="mailto:{{ $email }}" class="flex items-center text-white hover:text-primary-100 transition">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $email }}
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Related Services --}}
                    @if($relatedServices->count() > 0)
                        <div class="bg-white rounded-xl shadow-md p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-4 pb-3 border-b border-gray-200">
                                Other Services
                            </h3>
                            <div class="space-y-4">
                                @foreach($relatedServices as $related)
                                    <a href="{{ route('services.show', $related->slug) }}" class="block group">
                                        <h4 class="font-semibold text-gray-900 mb-1 group-hover:text-primary-600 transition">
                                            {{ $related->name }}
                                        </h4>
                                        <p class="text-sm text-gray-600 mb-1 line-clamp-2">{{ Str::limit($related->description, 80) }}</p>
                                        <p class="text-primary-600 font-bold">{{ $related->formatted_price }}</p>
                                    </a>
                                    @if(!$loop->last)
                                        <hr class="border-gray-200">
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-app-layout>