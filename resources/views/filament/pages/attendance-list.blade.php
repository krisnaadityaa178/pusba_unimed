<x-filament-panels::page>

    {{-- Form Pilih Jadwal --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">Pilih Jadwal Ujian</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">Pilih jadwal untuk mencetak daftar hadir peserta</p>
        </div>
        
        {{ $this->form }}

        @if($this->selectedScheduleId)
            <div class="flex gap-3 mt-5 pt-5 border-t pt-4 border-gray-200 dark:border-gray-700">
                <a href="{{ route('admin.attendance.pdf', ['schedule' => $this->selectedScheduleId]) }}"
                    target="_blank"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-semibold text-sm shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Download & Print PDF
                </a>
            </div>
        @endif
    </div>

    {{-- Preview Tabel --}}
    @if($this->selectedScheduleId)
        @php
            $schedule     = $this->getSchedule();
            $participants = $this->getParticipants();
        @endphp

        @if($schedule)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                
                {{-- Header Preview --}}
                <div class="bg-gray-50 dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-sm font-semibold text-gray-900 dark:text-white">
                                Preview Daftar Hadir
                            </span>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                {{ $participants->count() }} peserta terdaftar
                            </p>
                        </div>
                        <span class="px-3 py-1 bg-primary-100 dark:bg-primary-900 text-primary-700 dark:text-primary-300 rounded-full text-xs font-medium">
                            A4 Portrait
                        </span>
                    </div>
                </div>

                <div class="p-8 bg-gray-50 dark:bg-gray-900/50">
                    {{-- Paper Preview Container --}}
                    <div class="bg-white shadow-2xl mx-auto rounded-lg overflow-hidden" style="max-width: 210mm;">
                        <div style="padding: 20mm 15mm;">
                            
                            {{-- Header Dokumen --}}
                            <div class="text-center mb-5 pb-4 border-b-2 border-gray-900">
                                <p class="font-bold text-sm uppercase tracking-wide text-gray-900">
                                    DAFTAR HADIR PESERTA {{ strtoupper($schedule->service->name) }}
                                    {{ \Carbon\Carbon::parse($schedule->test_date)->format('Y') }}
                                </p>
                                <p class="font-bold text-xs uppercase mt-1 text-gray-800">
                                    PUSAT BAHASA UNIVERSITAS NEGERI MEDAN
                                </p>
                            </div>

                            {{-- Info Ujian --}}
                            <div class="mb-5 text-xs space-y-1 text-gray-900">
                                <div class="flex">
                                    <span class="inline-block w-32 font-bold">LOKASI UJIAN</span>
                                    <span class="mr-2">:</span>
                                    <span class="uppercase">{{ $schedule->location ?? 'GEDUNG PERPUSTAKAAN LAMA' }}</span>
                                </div>
                                <div class="flex">
                                    <span class="inline-block w-32 font-bold">TANGGAL</span>
                                    <span class="mr-2">:</span>
                                    <span>{{ \Carbon\Carbon::parse($schedule->test_date)->format('Y-m-d') }}</span>
                                </div>
                                <div class="flex">
                                    <span class="inline-block w-32 font-bold">WAKTU</span>
                                    <span class="mr-2">:</span>
                                    <span>
                                        {{ \Carbon\Carbon::parse($schedule->start_time)->format('H.i') }} -
                                        {{ \Carbon\Carbon::parse($schedule->end_time)->format('H.i') }}
                                    </span>
                                </div>
                            </div>

                            {{-- Tabel Daftar Hadir --}}
                            <div class="overflow-x-auto">
                                <table class="w-full border-collapse text-xs">
                                    <thead>
                                        <tr class="bg-gray-200">
                                            <th class="border border-gray-900 px-2 py-2.5 text-center font-bold text-gray-900" style="width: 40px;">NO</th>
                                            <th class="border border-gray-900 px-2 py-2.5 text-center font-bold text-gray-900" style="width: 130px;">NO. ID</th>
                                            <th class="border border-gray-900 px-2 py-2.5 text-left font-bold text-gray-900">NAMA LENGKAP</th>
                                            <th class="border border-gray-900 px-2 py-2.5 text-center font-bold text-gray-900" style="width: 130px;">NO. TELEPON</th>
                                            <th class="border border-gray-900 px-2 py-2.5 text-center font-bold text-gray-900" style="width: 150px;">TANDA TANGAN</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($participants as $index => $reg)
                                            <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-50' }}">
                                                <td class="border border-gray-900 px-2 py-3 text-center font-bold text-gray-900">
                                                    {{ $index + 1 }}
                                                </td>
                                                <td class="border border-gray-900 px-2 py-3 text-center font-mono text-[10px] text-gray-900">
                                                    {{ $reg->id_number }}
                                                </td>
                                                <td class="border border-gray-900 px-3 py-3 font-semibold uppercase text-gray-900">
                                                    {{ $reg->full_name }}
                                                </td>
                                                <td class="border border-gray-900 px-2 py-3 text-center text-gray-900">
                                                    {{ $reg->mobile_number }}
                                                </td>
                                                <td class="border border-gray-900 px-2 py-3 text-right pr-4 text-gray-500 text-[10px]">
                                                    {{ $index + 1 }}. .......................
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="border border-gray-900 px-2 py-12 text-center text-gray-400">
                                                    Belum ada peserta terdaftar untuk jadwal ini
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- Signature Section --}}
                            <table class="w-full mt-16">
                                <tr>
                                    <td class="w-1/2 text-center align-top">
                                        <p class="mb-20 text-xs font-semibold text-gray-900">Pengawas I</p>
                                        <div class="inline-block border-t-2 border-gray-900 px-12 pt-1">
                                            <p class="text-xs text-gray-900">( _________________________ )</p>
                                        </div>
                                    </td>
                                    <td class="w-1/2 text-center align-top">
                                        <p class="mb-20 text-xs font-semibold text-gray-900">Pengawas II</p>
                                        <div class="inline-block border-t-2 border-gray-900 px-12 pt-1">
                                            <p class="text-xs text-gray-900">( _________________________ )</p>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
</x-filament-panels::page>