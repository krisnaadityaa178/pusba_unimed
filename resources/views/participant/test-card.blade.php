<x-participant-layout>
    <x-slot name="title">Test Card - Pusat Bahasa UNIMED</x-slot>

    {{-- Page Header --}}
    <section class="py-8 bg-news-bg from-dark-800 to-dark-900">
        <div class="container-custom">
            <h1 class="text-3xl font-bold text-white mb-2">Test Card</h1>
            <p class="text-gray-300">Download and print your test card</p>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="py-8 bg-gray-50">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto">
                {{-- Instructions --}}
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 mb-6">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h3 class="font-semibold text-blue-900 mb-2">Important Instructions:</h3>
                            <ul class="text-sm text-blue-800 space-y-1">
                                <li>• Print this test card before the test day</li>
                                <li>• Bring the printed test card on the test day</li>
                                <li>• Bring your original ID ({{ $registration->id_type }})</li>
                                <li>• Arrive 30 minutes before the test time</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Test Card Preview --}}
                <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6">
                    <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-8 py-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-white mb-1">Test Card</h2>
                                <p class="text-primary-100">Pusat Bahasa UNIMED</p>
                            </div>
                            <img src="{{ asset('images/logo-unimed.png') }}" alt="Logo" class="h-16 w-auto">
                        </div>
                    </div>

                    <div class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                            {{-- Participant Photo --}}
                            <div class="text-center">
                                @if($registration->documents && $registration->documents->photo)
                                    <img src="{{ asset('storage/' . $registration->documents->photo) }}" alt="{{ $registration->full_name }}" class="w-40 h-40 mx-auto object-cover rounded-lg border-4 border-gray-200 mb-3">
                                @else
                                    <div class="w-40 h-40 mx-auto bg-gray-200 rounded-lg flex items-center justify-center mb-3">
                                        <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                @endif
                                <p class="text-sm text-gray-600">Participant Photo</p>
                            </div>

                            {{-- Participant Information --}}
                            <div class="md:col-span-2 space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">Card Number</p>
                                        <p class="text-lg font-bold text-gray-900">{{ $testCard->card_number }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">Registration Number</p>
                                        <p class="text-lg font-bold text-gray-900">{{ $registration->registration_number }}</p>
                                    </div>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Full Name</p>
                                    <p class="text-xl font-bold text-gray-900">{{ $registration->full_name }}</p>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">ID Type</p>
                                        <p class="font-semibold text-gray-900">{{ $registration->id_type }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">ID Number</p>
                                        <p class="font-semibold text-gray-900">{{ $registration->id_number }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Test Information --}}
                        <div class="bg-gray-50 rounded-lg p-6 mb-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Test Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Service</p>
                                    <p class="font-semibold text-gray-900">{{ $registration->service->name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Test Date</p>
                                    <p class="font-semibold text-gray-900">
                                        {{ $registration->testSchedule ? $registration->testSchedule->formatted_date : '-' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Test Time</p>
                                    <p class="font-semibold text-gray-900">
                                        {{ $registration->testSchedule ? $registration->testSchedule->formatted_time : '-' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Location</p>
                                    <p class="font-semibold text-gray-900">
                                        {{ $registration->testSchedule ? $registration->testSchedule->location : '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>


                        <div class="mt-6 pt-6 border-t border-gray-200 text-center text-sm text-gray-500">
                            <p>Generated on: {{ $testCard->generated_at ? $testCard->generated_at->format('d F Y H:i') : now()->format('d F Y H:i') }}</p>
                            @if($testCard->print_count > 0)
                                <p class="mt-1">Printed {{ $testCard->print_count }} time(s)</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('participant.dashboard') }}"
                        class="flex-1 text-center py-3 px-6 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-semibold">
                        ← Back to Dashboard
                    </a>

                    {{-- Preview di tab baru --}}
                    <a href="{{ route('participant.test-card.preview') }}"
                        target="_blank"
                        class="flex-1 text-center py-3 px-6 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition font-semibold">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        Preview
                    </a>

                    {{-- Download PDF --}}
                    <a href="{{ route('participant.test-card.download') }}"
                        class="flex-1 text-center py-3 px-6 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-semibold">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download PDF
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-participant-layout>