<x-participant-layout>
    <x-slot name="title">My Dashboard - Pusat Bahasa UNIMED</x-slot>

    {{-- Page Header --}}
    <section class="py-8 bg-news-bg from-dark-800 to-dark-900">
        <div class="container-custom">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">Welcome back, {{ $user->name }}!</h1>
                    <p class="text-white">Manage your test registrations and profile</p>
                </div>
                <div class="hidden md:block">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full border-4 border-primary-400">
                </div>
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="py-8 bg-gray-50">
        <div class="container-custom">
            {{-- Quick Stats --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total Registrations</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_registrations'] }}</p>
                        </div>
                        <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Completed Tests</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['completed_tests'] }}</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Pending Payments</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['pending_payments'] }}</p>
                        </div>
                        <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Active Registration Status --}}
            @if($registration)
                <div class="bg-white rounded-xl shadow-md p-8 mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">Current Registration Status</h2>
                        <span class="px-4 py-2 bg-{{ $registration->status_badge }} text-secondary-600 rounded-full text-sm font-semibold">
                            {{ ucwords(str_replace('_', ' ', $registration->status)) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Registration Number</p>
                            <p class="text-lg font-bold text-gray-900">{{ $registration->registration_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Service</p>
                            <p class="text-lg font-bold text-gray-900">{{ $registration->service->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Test Date</p>
                            <p class="text-lg font-bold text-gray-900">
                                {{ $registration->testSchedule ? $registration->testSchedule->formatted_date : 'Not scheduled' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Test Time</p>
                            <p class="text-lg font-bold text-gray-900">
                                {{ $registration->testSchedule ? $registration->testSchedule->formatted_time : '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- Progress Bar --}}
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-sm font-semibold text-gray-700">Registration Progress</p>
                            <p class="text-sm font-semibold text-primary-600">{{ round($registration->progress_percentage) }}%</p>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-primary-600 h-3 rounded-full transition-all duration-500" data-progress="{{ $registration->progress_percentage ?? 0 }}" data-progress-bar></div>
                        </div>
                    </div>

                    {{-- Checklist --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
                        <div class="flex items-center {{ $registration->profile_completed ? 'text-green-600' : 'text-gray-400' }}">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-sm font-medium">Profile</span>
                        </div>
                        <div class="flex items-center {{ $registration->documents_uploaded ? 'text-green-600' : 'text-gray-400' }}">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-sm font-medium">Documents</span>
                        </div>
                        <div class="flex items-center {{ $registration->payment_confirmed ? 'text-green-600' : 'text-gray-400' }}">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-sm font-medium">Payment</span>
                        </div>
                        <div class="flex items-center {{ $registration->card_printed ? 'text-green-600' : 'text-gray-400' }}">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-sm font-medium">Test Card</span>
                        </div>
                        <div class="flex items-center {{ $registration->test_completed ? 'text-green-600' : 'text-gray-400' }}">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-sm font-medium">Test Done</span>
                        </div>
                    </div>

                {{-- Action Buttons --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">

                    {{-- Step 1: Upload Dokumen --}}
                    @if(!$registration->documents_uploaded)
                        <a href="{{ route('participant.documents') }}"
                            class="w-full h-14 flex items-center justify-center gap-2 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200"
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            Upload Dokumen
                        </a>
                    @else
                        <div class="flex items-center justify-center px-4 py-3 bg-green-100 text-green-800 rounded-lg font-semibold">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Dokumen Uploaded
                        </div>
                    @endif

                    {{-- Step 2: Pilih Jadwal (hanya setelah dokumen diupload) --}}
                    @if($registration->documents_uploaded && !$registration->schedule_selected)
                        <a href="{{ route('participant.select-schedule') }}"
                            class="w-full h-14 flex items-center justify-center gap-2 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200"
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Pilih Jadwal Ujian
                        </a>
                    @elseif($registration->schedule_selected)
                        <div class="flex items-center justify-center px-4 py-3 bg-green-100 text-green-800 rounded-lg font-semibold">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Jadwal Dipilih
                        </div>
                    @else
                        <div class="flex items-center justify-center px-4 py-3 bg-gray-100 text-gray-400 rounded-lg font-semibold cursor-not-allowed">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Pilih Jadwal
                        </div>
                    @endif

                    {{-- Step 3: Upload Payment (hanya setelah pilih jadwal) --}}
                    @if($registration->canUploadPayment())
                        <a href="{{ route('participant.payment') }}"
                            class="w-full h-14 flex items-center justify-center gap-2 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200"
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Upload Pembayaran
                        </a>
                    @elseif($registration->payment_confirmed)
                        <div class="flex items-center justify-center px-4 py-3 bg-green-100 text-green-800 rounded-lg font-semibold">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Pembayaran Terverifikasi
                        </div>
                    @elseif($registration->status === 'payment_submitted')
                        <div class="flex items-center justify-center px-4 py-3 bg-yellow-100 text-yellow-800 rounded-lg font-semibold">
                            <svg class="w-5 h-5 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Menunggu Verifikasi
                        </div>
                    @else
                        <div class="flex items-center justify-center px-4 py-3 bg-gray-100 text-gray-400 rounded-lg font-semibold cursor-not-allowed" title="Pilih jadwal terlebih dahulu">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                            Upload Pembayaran
                        </div>
                    @endif

                    {{-- Step 4: Print Test Card --}}
                    <div class="col-span-1 sm:col-span-2 xl:col-span-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @if($registration->canPrintCard())
                        <a href="{{ route('participant.test-card') }}"
                            class="w-full h-14 flex items-center justify-center gap-2 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200"
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            Cetak Kartu Ujian
                        </a>
                    @endif

                    {{-- Testimonial --}}
                    @if($registration->testimonial)
                    {{-- Sudah mengisi --}}
                    <div class="flex-1 flex items-center justify-center px-4 py-3 bg-green-100 text-green-700 rounded-lg font-medium cursor-default">
                        <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Testimoni Terkirim ✓
                    </div>
                @elseif($registration->isTestCompleted())
                    {{-- Belum mengisi tapi sudah bisa isi --}}
                    <a href="{{ route('participant.testimonial') }}"
                        class="flex-1 flex items-center justify-center px-4 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition font-semibold">
                        <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        Isi Testimoni
                    </a>
                @else
                    {{-- Belum H+1 --}}
                    <div class="flex-1 flex items-center justify-center px-4 py-3 bg-gray-100 text-gray-500 rounded-lg font-medium text-sm cursor-not-allowed"
                        title="Tersedia mulai {{ $registration->testSchedule ? \Carbon\Carbon::parse($registration->testSchedule->test_date)->addDay()->format('d M Y') : '-' }}">
                        <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Testimoni ({{ $registration->testSchedule ? \Carbon\Carbon::parse($registration->testSchedule->test_date)->addDay()->format('d M') : 'pending' }})
                    </div>
                @endif
            </div>
                </div>
                </div>
            </div>
        </div>
            @else
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-8 mb-8">
                    <div class="flex items-start">
                        <svg class="w-8 h-8 text-yellow-600 mr-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h3 class="text-lg font-semibold text-yellow-900 mb-2">No Active Registration</h3>
                            <p class="text-yellow-700 mb-4">You don't have any active test registration at the moment.</p>
                            <a href="{{ route('services.index') }}" class="btn-primary inline-flex items-center rounded-lg py-2.5 px-3">
                                Register for a Test
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- All Registrations --}}
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900">Registration History</h2>
                </div>
                
                @if($registrations->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registration #</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Test Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registered</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($registrations as $reg)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm font-medium text-gray-900">{{ $reg->registration_number }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm text-gray-900">{{ $reg->service->name }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm text-gray-900">
                                                {{ $reg->testSchedule ? $reg->testSchedule->formatted_date : '-' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-{{ $reg->status_badge }} text-secondary-600">
                                                {{ ucwords(str_replace('_', ' ', $reg->status)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($reg->payment)
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-{{ $reg->payment->status_badge }} text-secondary-600">
                                                    {{ ucwords($reg->payment->status) }}
                                                </span>
                                            @else
                                                <span class="text-sm text-gray-400">No payment</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $reg->created_at->format('d M Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-12 text-center">
                        <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">No Registrations Yet</h3>
                        <p class="text-gray-600 mb-4">You haven't registered for any tests yet.</p>
                        <a href="{{ route('services.index') }}" class="btn-primary inline-flex items-center rounded-lg py-2.5 px-3">
                            Browse Services
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
        document.querySelectorAll('[data-progress-bar]').forEach(function(el) {
            el.style.width = (el.dataset.progress || 0) + '%';
        });
    </script>
    @endpush
</x-participant-layout>