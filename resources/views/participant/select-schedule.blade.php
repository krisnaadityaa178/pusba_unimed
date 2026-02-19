<x-participant-layout>
    <x-slot name="title">Pilih Jadwal Ujian - Pusat Bahasa UNIMED</x-slot>

    <section class="py-8 bg-news-bg from-dark-800 to-dark-900">
        <div class="container-custom">
            <h1 class="text-3xl font-bold text-white mb-2">Pilih Jadwal Ujian</h1>
            <p class="text-gray-300">Pilih jadwal ujian yang tersedia untuk {{ $registration->service->name }}</p>
        </div>
    </section>

    <section class="py-8 bg-gray-50">
        <div class="container-custom">
            <div class="max-w-3xl mx-auto">
                {{-- Success/Error Messages --}}
                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                        <p class="text-red-800">{{ session('error') }}</p>
                    </div>
                @endif

                {{-- Registration Info --}}
                <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Informasi Registrasi</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Nomor Registrasi</p>
                            <p class="font-bold text-gray-900">{{ $registration->registration_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Layanan</p>
                            <p class="font-bold text-gray-900">{{ $registration->service->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Harga</p>
                            @if($registration->is_alumni && $registration->alumni_verified)
                                <div>
                                    <p class="text-sm line-through text-gray-400">{{ $registration->service->formatted_price }}</p>
                                    <p class="font-bold text-green-600">{{ $registration->formatted_final_price }}</p>
                                    <p class="text-xs text-green-600">Diskon 9% Alumni</p>
                                </div>
                            @else
                                <p class="font-bold text-primary-600">{{ $registration->service->formatted_price }}</p>
                                @if($registration->is_alumni && !$registration->alumni_verified)
                                    <p class="text-xs text-yellow-600">*Diskon alumni menunggu verifikasi ijazah</p>
                                @endif
                            @endif
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status Alumni</p>
                            @if($registration->is_alumni)
                                <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">Alumni UNIMED</span>
                                @if($registration->alumni_verified)
                                    <span class="inline-block px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-semibold ml-1">Terverifikasi</span>
                                @else
                                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-semibold ml-1">Menunggu Verifikasi</span>
                                @endif
                            @else
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs">Non-Alumni</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Schedule Selection Form --}}
                <div class="bg-white rounded-xl shadow-md p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Jadwal Tersedia</h2>

                    @if($availableSchedules->count() > 0)
                        <form action="{{ route('participant.select-schedule.store') }}" method="POST">
                            @csrf

                            <div class="space-y-4">
                                @foreach($availableSchedules as $schedule)
                                    <label class="flex items-start p-5 border-2 rounded-xl cursor-pointer transition hover:border-primary-400 {{ $schedule->availableSlots() == 0 ? 'opacity-50 cursor-not-allowed' : '' }}">
                                        <input type="radio" name="test_schedule_id" value="{{ $schedule->id }}" required
                                            class="mt-1 text-primary-600 focus:ring-primary-500 w-5 h-5"
                                            {{ $schedule->availableSlots() == 0 ? 'disabled' : '' }}>
                                        
                                        <div class="ml-4 flex-1">
                                            <div class="flex items-center justify-between flex-wrap gap-2">
                                                <div>
                                                    <p class="text-lg font-bold text-gray-900">{{ $schedule->formatted_date }}</p>
                                                    <p class="text-gray-600 mt-1">
                                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                        {{ $schedule->formatted_time }}
                                                    </p>
                                                    <p class="text-gray-600 mt-1">
                                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                        </svg>
                                                        {{ $schedule->location }}
                                                    </p>
                                                </div>

                                                <div class="text-right">
                                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold
                                                        {{ $schedule->availableSlots() > 10 ? 'bg-green-100 text-green-800' : 
                                                           ($schedule->availableSlots() > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                        {{ $schedule->availableSlots() }} slot tersisa
                                                    </span>
                                                    <p class="text-xs text-gray-500 mt-1">Kapasitas: {{ $schedule->quota }}</p>
                                                </div>
                                            </div>

                                            @if($schedule->notes)
                                                <p class="text-sm text-gray-500 mt-2 bg-gray-50 rounded p-2">
                                                    📝 {{ $schedule->notes }}
                                                </p>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                            <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-200">
                                <a href="{{ route('participant.documents') }}" class="text-gray-600 hover:text-gray-900 font-semibold">
                                    ← Kembali ke Dokumen
                                </a>
                                <button type="submit" class="bg-primary-600 rounded-lg text-white py-2 px-2">
                                    Pilih Jadwal Ini
                                    <svg class="w-5 h-5 ml-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak Ada Jadwal Tersedia</h3>
                            <p class="text-gray-600 mb-4">Saat ini belum ada jadwal tes yang tersedia. Silahkan hubungi admin.</p>
                            <a href="{{ route('participant.dashboard') }}" class="bg-primary-600 rounded-lg px-2 py-2 text-white inline-flex">
                                Kembali ke Dashboard
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-participant-layout>