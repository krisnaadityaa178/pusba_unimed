<x-filament-panels::page>

    {{-- Form Pilih Jadwal --}}
    <div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 p-6 mb-6">
        {{ $this->form }}
    </div>

    @if($this->selectedScheduleId)
        @php
            $schedule     = $this->schedule;
            $participants = $this->participants;
        @endphp

        @if($schedule)
            {{-- Action Buttons --}}
            <div class="flex flex-wrap gap-3 mb-4">
                {{-- Download PDF --}}
                <a href="{{ url('/admin/attendance/pdf/' . $this->selectedScheduleId) }}"
                    target="_blank"
                    class="inline-flex items-center gap-2 rounded-lg px-5 py-2.5 text-sm font-semibold text-white shadow-sm"
                    style="background-color: #dc2626;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Download / Print PDF
                </a>
            </div>

            {{-- Preview Table --}}
            <div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 overflow-hidden">
                {{-- Header --}}
                <div class="bg-gray-50 border-b border-gray-200 px-6 py-3 flex items-center justify-between">
                    <div>
                        <span class="font-semibold text-gray-900">
                            {{ $schedule->service->name }} — {{ \Carbon\Carbon::parse($schedule->test_date)->format('d F Y') }}
                        </span>
                        <span class="ml-3 text-sm text-gray-500">
                            {{ $participants->count() }} peserta terdaftar
                        </span>
                    </div>
                    <span class="text-xs text-gray-400">
                        {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} -
                        {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }} WIB
                    </span>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto p-6">
                    <table class="w-full border-collapse text-sm">
                        <thead>
                            <tr style="background-color: #f1f5f9;">
                                <th class="border border-gray-300 px-3 py-2 text-center font-bold text-gray-700" style="width:50px;">NO</th>
                                <th class="border border-gray-300 px-3 py-2 text-center font-bold text-gray-700" style="width:150px;">NO. ID</th>
                                <th class="border border-gray-300 px-3 py-2 text-left font-bold text-gray-700">NAMA LENGKAP</th>
                                <th class="border border-gray-300 px-3 py-2 text-center font-bold text-gray-700" style="width:140px;">NO. TELEPON</th>
                                <th class="border border-gray-300 px-3 py-2 text-center font-bold text-gray-700" style="width:160px;">TANDA TANGAN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($participants as $index => $reg)
                                <tr style="{{ $index % 2 === 0 ? 'background:#fff;' : 'background:#f8fafc;' }}">
                                    <td class="border border-gray-300 px-3 py-2 text-center text-gray-700">{{ $index + 1 }}</td>
                                    <td class="border border-gray-300 px-3 py-2 text-center font-mono text-xs text-gray-700">{{ $reg->id_number }}</td>
                                    <td class="border border-gray-300 px-3 py-2 font-semibold text-gray-900 uppercase">{{ $reg->full_name }}</td>
                                    <td class="border border-gray-300 px-3 py-2 text-center text-gray-700">{{ $reg->mobile_number }}</td>
                                    <td class="border border-gray-300 px-3 py-3 text-right pr-6 text-gray-400 text-xs">
                                        {{ $index + 1 }}. .......................
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="border border-gray-300 px-3 py-10 text-center text-gray-400">
                                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                        </svg>
                                        Belum ada peserta terdaftar untuk jadwal ini
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($participants->count() > 0)
                            <tfoot>
                                <tr style="background:#eff6ff;">
                                    <td colspan="4" class="border border-gray-300 px-3 py-2 text-right font-bold text-gray-900">
                                        Total Peserta:
                                    </td>
                                    <td class="border border-gray-300 px-3 py-2 text-center font-bold text-blue-600">
                                        {{ $participants->count() }} orang
                                    </td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        @endif
    @else
        {{-- Empty State --}}
        <div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
            </svg>
            <p class="text-gray-500 font-medium">Pilih jadwal ujian di atas untuk melihat daftar hadir peserta</p>
        </div>
    @endif

</x-filament-panels::page>
