<x-participant-layout>
    <x-slot name="title">Upload Documents - Pusat Bahasa UNIMED</x-slot>

    {{-- Page Header --}}
    <section class="py-8 bg-news-bg from-dark-800 to-dark-900">
        <div class="container-custom">
            <h1 class="text-3xl font-bold text-white mb-2">Upload Documents</h1>
            <p class="text-gray-300">Upload required documents for your test registration</p>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="py-8 bg-gray-50">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto">
                {{-- Success Message --}}
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-green-800 font-medium">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                {{-- Registration Info --}}
                <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Registration Number</p>
                            <p class="text-lg font-bold text-gray-900">{{ $registration->registration_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Service</p>
                            <p class="text-lg font-bold text-gray-900">{{ $registration->service->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <span class="inline-block px-3 py-1 bg-{{ $registration->status_badge }} text-primary-600 rounded-full text-sm font-semibold">
                                {{ ucwords(str_replace('_', ' ', $registration->status)) }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Document Requirements --}}
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 mb-6">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h3 class="font-semibold text-blue-900 mb-2">Document Requirements:</h3>
                            <ul class="text-sm text-blue-800 space-y-1">
                                <li>• Passport-sized photo (3x4 or 4x6 cm)</li>
                                <li>• Clear copy of ID Card (KTP/SIM/Passport)</li>
                                <li>• File format: JPG, PNG, or PDF</li>
                                <li>• Maximum file size: 2MB per document</li>
                                <li>• Documents must be clear and readable</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Upload Form --}}
                <div class="bg-white rounded-xl shadow-md p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Upload Your Documents</h2>

                    <form action="{{ route('participant.documents.upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="space-y-6">
                        {{-- Foto --}}
                        <div class="border border-gray-200 rounded-lg p-5">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Foto Terbaru (Pas Foto) <span class="text-red-500">*</span>
                            </label>
                            @if($documents && $documents->photo)
                                <div class="mb-3 flex items-center gap-4">
                                    <img src="{{ asset('storage/' . $documents->photo) }}" alt="Foto" class="h-24 w-20 object-cover rounded border">
                                    <span class="text-green-600 text-sm flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Sudah diupload
                                    </span>
                                </div>
                            @endif
                            <input type="file" name="photo" accept="image/*"
                                class="w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:border-primary-400 transition">
                            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Ukuran pas foto 3x4 atau 4x6. Max 2MB.</p>
                        </div>

                        {{-- Ijazah (hanya untuk alumni) --}}
                        @if($registration->is_alumni)
                            <div class="border-2 border-blue-200 bg-blue-50 rounded-lg p-5">
                                <div class="flex items-center mb-3">
                                    <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                    </svg>
                                    <label class="text-sm font-semibold text-blue-900">
                                        Ijazah UNIMED <span class="text-red-500">*</span>
                                        <span class="ml-2 px-2 py-0.5 bg-green-100 text-green-800 text-xs rounded-full">Diskon 9%</span>
                                    </label>
                                </div>
                                
                                @if($documents && $documents->ijazah)
                                    <div class="mb-3 flex items-center gap-4">
                                        <img src="{{ asset('storage/' . $documents->ijazah) }}" alt="Ijazah" class="h-20 w-auto object-cover rounded border">
                                        @if($documents->ijazah_verified)
                                            <span class="text-green-600 text-sm flex items-center font-semibold">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                Terverifikasi - Diskon Aktif!
                                            </span>
                                        @else
                                            <span class="text-yellow-600 text-sm flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Menunggu verifikasi admin
                                            </span>
                                        @endif
                                    </div>
                                @endif
                                
                                <input type="file" name="ijazah" accept="image/*,application/pdf"
                                    class="w-full px-4 py-3 border-2 border-dashed border-blue-300 rounded-lg cursor-pointer hover:border-blue-400 transition bg-white">
                                <p class="text-xs text-blue-700 mt-1">Upload foto/scan ijazah UNIMED Anda. Format: JPG, PNG, PDF. Max 2MB.</p>
                            </div>
                        @endif

                            {{-- Student Card (Optional) --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Student Card (Optional)
                                </label>
                                @if($documents && $documents->student_card)
                                    <div class="mb-3">
                                        <img src="{{ asset('storage/' . $documents->student_card) }}" alt="Current Student Card" class="h-32 w-auto object-cover rounded-lg border-2 border-gray-300">
                                        <p class="text-sm text-green-600 mt-1 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Uploaded
                                        </p>
                                    </div>
                                @endif
                                <input type="file" name="student_card" accept="image/*"
                                    class="w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 cursor-pointer hover:border-primary-400 transition">
                                <p class="text-sm text-gray-500 mt-1">For students only</p>
                            </div>

                            {{-- Supporting Document (Optional) --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Supporting Document (Optional)
                                </label>
                                @if($documents && $documents->supporting_document)
                                    <div class="mb-3">
                                        <img src="{{ asset('storage/' . $documents->supporting_document) }}" alt="Current Supporting Document" class="h-32 w-auto object-cover rounded-lg border-2 border-gray-300">
                                        <p class="text-sm text-green-600 mt-1 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Uploaded
                                        </p>
                                    </div>
                                @endif
                                <input type="file" name="supporting_document" accept="image/*"
                                    class="w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 cursor-pointer hover:border-primary-400 transition">
                                <p class="text-sm text-gray-500 mt-1">Any additional supporting documents</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-200">
                            <a href="{{ route('participant.dashboard') }}" class="text-gray-600 hover:text-gray-900 font-semibold">
                                ← Back to Dashboard
                            </a>
                            <button type="submit" class="bg-primary-600 text-white text-center rounded-lg py-2 px-2">
                                <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                                Upload Documents
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-participant-layout>