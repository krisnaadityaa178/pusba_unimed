<x-participant-layout>
    <x-slot name="title">Testimoni - Pusat Bahasa UNIMED</x-slot>

    <div class="max-w-2xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Berikan Testimoni</h1>
        <p class="text-gray-500 mb-6">Ceritakan pengalaman Anda mengikuti tes di Pusat Bahasa UNIMED</p>

        {{-- Cek apakah sudah bisa isi testimoni --}}
        @if($registration && $registration->canGiveTestimonial())

            @if($testimonial)
                {{-- Sudah mengisi --}}
                <div class="bg-green-50 border border-green-200 rounded-xl p-6 mb-6">
                    <div class="flex items-center mb-3">
                        <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="font-semibold text-green-900">Testimoni sudah dikirim!</p>
                    </div>
                    <p class="text-sm text-green-700">
                        @if($testimonial->is_approved && $testimonial->is_featured)
                            ✨ Testimoni Anda sudah ditampilkan di homepage!
                        @elseif($testimonial->is_approved)
                            ✅ Testimoni disetujui, menunggu ditampilkan di homepage.
                        @else
                            ⏳ Menunggu persetujuan admin.
                        @endif
                    </p>

                    {{-- Preview testimoni --}}
                    <div class="mt-4 bg-white rounded-lg p-4 border border-green-100">
                        <div class="flex items-center mb-2">
                            <span class="text-yellow-400 text-lg">
                                {{ str_repeat('★', $testimonial->rating) }}{{ str_repeat('☆', 5 - $testimonial->rating) }}
                            </span>
                            <span class="text-sm text-gray-500 ml-2">{{ $testimonial->rating }}/5</span>
                        </div>
                        <p class="text-gray-700 text-sm italic">"{{ $testimonial->testimonial }}"</p>
                    </div>
                </div>

            @else
                {{-- Form isi testimoni --}}
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                        <p class="text-green-800 font-medium">{{ session('success') }}</p>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                        @foreach($errors->all() as $error)
                            <p class="text-red-800 text-sm">• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="bg-white rounded-xl shadow-md p-8">
                    <form action="{{ route('participant.testimonial.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Info Registrasi --}}
                        <div class="bg-gray-50 rounded-lg p-4 mb-6">
                            <p class="text-sm text-gray-600">Testimoni untuk</p>
                            <p class="font-bold text-gray-900">{{ $registration->service->name }}</p>
                            <p class="text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($registration->testSchedule?->test_date)->format('d F Y') }}
                            </p>
                        </div>

                        {{-- Rating --}}
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                Rating <span class="text-red-500">*</span>
                            </label>
                            <div class="flex gap-3" x-data="{ rating: {{ old('rating', 0) }} }">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="rating" value="{{ $i }}"
                                            x-model="rating" class="sr-only"
                                            {{ old('rating') == $i ? 'checked' : '' }}>
                                        <span class="text-4xl transition-colors"
                                            :class="rating >= {{ $i }} ? 'text-yellow-400' : 'text-gray-300'">
                                            ★
                                        </span>
                                    </label>
                                @endfor
                                <span class="text-sm text-gray-500 self-center ml-2"
                                    x-text="rating > 0 ? rating + '/5' : 'Pilih rating'"></span>
                            </div>
                            @error('rating')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Testimoni --}}
                        <div class="mb-6">
                            <label for="testimonial" class="block text-sm font-semibold text-gray-700 mb-2">
                                Ceritakan Pengalaman Anda <span class="text-red-500">*</span>
                            </label>
                            <textarea name="testimonial" id="testimonial" rows="5" required
                                minlength="50" maxlength="1000"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 transition resize-none"
                                placeholder="Ceritakan pengalaman Anda mengikuti tes... (minimal 50 karakter)"
                                x-data="{ count: {{ strlen(old('testimonial', '')) }} }"
                                @input="count = $event.target.value.length">{{ old('testimonial') }}</textarea>
                            <div class="flex justify-between mt-1">
                                @error('testimonial')
                                    <p class="text-red-600 text-xs">{{ $message }}</p>
                                @else
                                    <p class="text-xs text-gray-400">Minimal 50 karakter</p>
                                @enderror
                                <p class="text-xs text-gray-400"
                                    x-data="{ count: {{ strlen(old('testimonial', '')) }} }"
                                    x-text="count + '/1000'">0/1000</p>
                            </div>
                        </div>

                        {{-- Foto Opsional --}}
                        <div class="mb-8">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Foto <span class="text-gray-400 text-xs font-normal">(opsional)</span>
                            </label>
                            <input type="file" name="photo" accept="image/*"
                                class="w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:border-primary-400 transition text-sm text-gray-600">
                            <p class="text-xs text-gray-400 mt-1">JPG, PNG. Max 2MB.</p>
                        </div>

                        <button type="submit"
                            class="w-full py-3 bg-primary-600 text-white font-semibold rounded-lg hover:bg-primary-700 transition">
                            Kirim Testimoni
                        </button>
                    </form>
                </div>
            @endif

        @elseif($registration && $registration->test_completed && !$registration->canGiveTestimonial())
            {{-- Test selesai tapi belum H+1 --}}
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-8 text-center">
                <svg class="w-16 h-16 text-blue-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="text-lg font-semibold text-blue-900 mb-2">Testimoni Belum Tersedia</h3>
                <p class="text-blue-700 text-sm">
                    Form testimoni akan tersedia mulai
                    <strong>
                        {{ \Carbon\Carbon::parse($registration->test_completed_at ?? $registration->testSchedule?->test_date)->addDay()->format('d F Y') }}
                    </strong>
                    (sehari setelah test).
                </p>
            </div>

        @else
            {{-- Belum test --}}
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-8 text-center">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum Ada Test yang Selesai</h3>
                <p class="text-gray-500 text-sm">Testimoni tersedia setelah Anda menyelesaikan tes.</p>
                <a href="{{ route('participant.dashboard') }}" class="mt-4 inline-block text-primary-600 font-semibold hover:underline">
                    ← Kembali ke Dashboard
                </a>
            </div>
        @endif
    </div>
</x-participant-layout>