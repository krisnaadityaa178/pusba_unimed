<x-participant-layout>
    <x-slot name="title">Give Testimonial - Pusat Bahasa UNIMED</x-slot>

    {{-- Page Header --}}
    <section class="py-8 bg-gradient-to-r from-dark-800 to-dark-900">
        <div class="container-custom">
            <h1 class="text-3xl font-bold text-white mb-2">Give Testimonial</h1>
            <p class="text-gray-300">Share your experience with us</p>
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

                {{-- Error Message --}}
                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-red-800 font-medium">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                @if($registration)
                    {{-- Registration Info --}}
                    <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Test Information</h2>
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
                                <p class="text-sm text-gray-600">Test Date</p>
                                <p class="text-lg font-bold text-gray-900">
                                    {{ $registration->testSchedule ? $registration->testSchedule->formatted_date : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    @if($testimonial)
                        {{-- Existing Testimonial --}}
                        <div class="bg-white rounded-xl shadow-md p-8">
                            <div class="flex items-center justify-between mb-6 pb-6 border-b border-gray-200">
                                <h2 class="text-2xl font-bold text-gray-900">Your Testimonial</h2>
                                <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $testimonial->is_approved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $testimonial->is_approved ? 'Approved' : 'Pending Approval' }}
                                </span>
                            </div>

                            <div class="space-y-6">
                                {{-- Rating Display --}}
                                <div>
                                    <p class="text-sm font-medium text-gray-700 mb-2">Your Rating</p>
                                    <div class="flex items-center">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-8 h-8 {{ $i <= $testimonial->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                        @endfor
                                        <span class="ml-3 text-lg font-semibold text-gray-900">{{ $testimonial->rating }}/5</span>
                                    </div>
                                </div>

                                {{-- Testimonial Text --}}
                                <div>
                                    <p class="text-sm font-medium text-gray-700 mb-2">Your Testimonial</p>
                                    <div class="bg-gray-50 rounded-lg p-6">
                                        <p class="text-gray-800 italic">"{{ $testimonial->testimonial }}"</p>
                                    </div>
                                </div>

                                {{-- Photo Display --}}
                                @if($testimonial->photo)
                                    <div>
                                        <p class="text-sm font-medium text-gray-700 mb-2">Your Photo</p>
                                        <img src="{{ asset('storage/' . $testimonial->photo) }}" alt="{{ $testimonial->name }}" class="w-32 h-32 rounded-full object-cover border-4 border-gray-200">
                                    </div>
                                @endif

                                {{-- Status Info --}}
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-blue-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <div>
                                            <p class="text-sm text-blue-800">
                                                @if($testimonial->is_approved)
                                                    Your testimonial has been approved and is now visible to the public. Thank you for sharing your experience!
                                                @else
                                                    Your testimonial is pending admin approval. Once approved, it will be visible to the public.
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Download Certificate Info --}}
                                @if($testimonial->is_approved && $registration->canDownloadCertificate())
                                    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                                        <div class="flex items-start">
                                            <svg class="w-6 h-6 text-green-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                            </svg>
                                            <div>
                                                <h4 class="font-semibold text-green-900 mb-2">Certificate Available!</h4>
                                                <p class="text-sm text-green-800 mb-4">Your certificate is now ready for download.</p>
                                                <button class="btn-primary">
                                                    <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                    Download Certificate
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-8 pt-6 border-t border-gray-200">
                                <a href="{{ route('participant.dashboard') }}" class="text-gray-600 hover:text-gray-900 font-semibold">
                                    ← Back to Dashboard
                                </a>
                            </div>
                        </div>
                    @else
                        {{-- Testimonial Form --}}
                        <div class="bg-white rounded-xl shadow-md p-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6">Share Your Experience</h2>

                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-yellow-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-yellow-800">
                                            Your testimonial will be reviewed by our admin team before being published. Once approved, you will be able to download your certificate.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <form action="{{ route('participant.testimonial.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="space-y-6">
                                    {{-- Rating --}}
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-3">
                                            Rate Your Experience <span class="text-red-500">*</span>
                                        </label>
                                        <div class="flex items-center space-x-2" x-data="{ rating: {{ old('rating', 5) }} }">
                                            @for($i = 1; $i <= 5; $i++)
                                                <button type="button" @click="rating = {{ $i }}" class="focus:outline-none">
                                                    <svg class="w-10 h-10 transition-colors duration-150" :class="rating >= {{ $i }} ? 'text-yellow-400' : 'text-gray-300'" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                    </svg>
                                                </button>
                                            @endfor
                                            <input type="hidden" name="rating" :value="rating" required>
                                            <span class="ml-3 text-lg font-semibold text-gray-900" x-text="rating + '/5'"></span>
                                        </div>
                                        @error('rating')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Testimonial Text --}}
                                    <div>
                                        <label for="testimonial" class="block text-sm font-medium text-gray-700 mb-2">
                                            Your Testimonial <span class="text-red-500">*</span>
                                        </label>
                                        <textarea name="testimonial" id="testimonial" rows="6" required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                            placeholder="Share your experience with us... What did you like? How was the test? Would you recommend us to others?">{{ old('testimonial') }}</textarea>
                                        <p class="text-sm text-gray-500 mt-1">Minimum 50 characters</p>
                                        @error('testimonial')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Photo Upload (Optional) --}}
                                    <div>
                                        <label for="photo" class="block text-sm font-medium text-gray-700 mb-2">
                                            Your Photo (Optional)
                                        </label>
                                        <div class="flex items-center space-x-4">
                                            <div class="flex-shrink-0">
                                                <img id="photo-preview" src="{{ auth()->user()->avatar_url }}" alt="Preview" class="w-24 h-24 rounded-full object-cover border-4 border-gray-200">
                                            </div>
                                            <div class="flex-1">
                                                <input type="file" name="photo" id="photo" accept="image/*"
                                                    class="w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 cursor-pointer hover:border-primary-400 transition">
                                                <p class="text-sm text-gray-500 mt-1">Upload a professional photo (JPG, PNG. Max 2MB)</p>
                                            </div>
                                        </div>
                                        @error('photo')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Terms --}}
                                    <div class="bg-gray-50 rounded-lg p-4">
                                        <label class="flex items-start">
                                            <input type="checkbox" required class="mt-1 text-primary-600 focus:ring-primary-500">
                                            <span class="ml-3 text-sm text-gray-700">
                                                I agree that my testimonial and photo (if provided) may be published on the website and used for promotional purposes.
                                            </span>
                                        </label>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-200">
                                    <a href="{{ route('participant.dashboard') }}" class="text-gray-600 hover:text-gray-900 font-semibold">
                                        ← Back to Dashboard
                                    </a>
                                    <button type="submit" class="btn-primary">
                                        <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Submit Testimonial
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                @else
                    {{-- No Completed Test --}}
                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-8">
                        <div class="flex items-start">
                            <svg class="w-8 h-8 text-yellow-600 mr-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <h3 class="text-lg font-semibold text-yellow-900 mb-2">No Completed Test Found</h3>
                                <p class="text-yellow-700 mb-4">You need to complete a test before you can give a testimonial.</p>
                                <a href="{{ route('participant.dashboard') }}" class="btn-primary inline-flex items-center">
                                    Go to Dashboard
                                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
        // Preview photo before upload
        document.getElementById('photo')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('photo-preview').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
    @endpush
</x-participant-layout>