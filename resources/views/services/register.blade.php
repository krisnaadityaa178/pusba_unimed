<x-app-layout>
    <x-slot name="title">Register for {{ $service->name }} - Pusat Bahasa UNIMED</x-slot>

    {{-- Page Header --}}
    <section class="py-16 bg-news-bg from-dark-800 to-dark-900">
        <div class="container-custom">
            <nav class="text-sm text-gray-300 mb-4">
                <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('services.index') }}" class="hover:text-white">Services</a>
                <span class="mx-2">/</span>
                <a href="{{ route('services.show', $service->slug) }}" class="hover:text-white">{{ $service->name }}</a>
                <span class="mx-2">/</span>
                <span class="text-white">Register</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Fill the register {{ $service->name }} form</h1>
            <p class="text-xl text-gray-300">Complete the form below to register for the test</p>
        </div>
    </section>

    {{-- Registration Form --}}
    <section class="py-16 bg-gray-50">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto">
                {{-- Service Info Card --}}
                <div class="bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl shadow-lg p-6 text-white mb-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold mb-2">{{ $service->name }}</h2>
                            <p class="text-primary-100">{{ $service->description }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-primary-100 text-sm mb-1">Test Fee</p>
                            <p class="text-3xl font-bold">{{ $service->formatted_price }}</p>
                        </div>
                    </div>
                </div>

                {{-- Registration Steps --}}
                <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Langkah-langkah pendaftaran TOEFL ITP moda daring</h3>
                    <div class="border-l-4 border-primary-600 pl-6">
                        <ol class="space-y-2 text-sm text-gray-700">
                            <li>1. Mengisi formulir pendaftaran secara online. (<a href="{{ route('register-test.form', $service->slug) }}" class="text-primary-600 hover:underline">klik disini</a>)</li>
                            <li>2. Login menggunakan email dan kata sandi pada saat pendaftaran (<a href="{{ route('login') }}" class="text-primary-600 hover:underline">klik disini</a>)</li>
                            <li>3. Pilih jenis ujian</li>
                            <li>4. Pilih tanggal ujian</li>
                            <li>5. Melakukan pembayaran di:
                                <ul class="ml-6 mt-1">
                                    <li>- Bank {{ \App\Models\Setting::get('payment_bank_name', 'BNI') }} {{ \App\Models\Setting::get('payment_account_number', '0465078955') }}</li>
                                    <li>- a.n {{ \App\Models\Setting::get('payment_account_name', 'Sisila Fitriany Damanik') }}</li>
                                </ul>
                            </li>
                            <li>6. Mengunggah bukti transfer pembayaran tes pada sistem pendaftaran</li>
                            <li>7. Menerima konfirmasi pendaftaran dilihat pada sistem pendaftaran dan atau periksa kotak masuk/spam email Anda</li>
                            <li>8. Cetak kartu tes pada sistem pendaftaran</li>
                            <li>9. Ikuti tes dan hasil tes dapat dilihat 10 hari setelah tes</li>
                            <li>10. Mengisi testimoni pada sistem pendaftaran</li>
                        </ol>
                    </div>
                </div>

                {{-- Registration Form --}}
                <div class="bg-white rounded-xl shadow-md p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Registration Form</h3>

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-red-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <h4 class="font-semibold text-red-900 mb-1">Please fix the following errors:</h4>
                                    <ul class="list-disc list-inside text-sm text-red-700">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('register-test.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $service->id }}">

                        {{-- Personal Information --}}
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">Personal Information</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">
                                        Full Name <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                        placeholder="Enter your full name">
                                </div>

                                <div>
                                    <label for="id_type" class="block text-sm font-medium text-gray-700 mb-2">
                                        Type of ID <span class="text-red-500">*</span>
                                    </label>
                                    <select name="id_type" id="id_type" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                        <option value="">Select ID Type</option>
                                        <option value="KTP" {{ old('id_type') == 'KTP' ? 'selected' : '' }}>KTP</option>
                                        <option value="SIM" {{ old('id_type') == 'SIM' ? 'selected' : '' }}>SIM</option>
                                        <option value="Passport" {{ old('id_type') == 'Passport' ? 'selected' : '' }}>Passport</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="id_number" class="block text-sm font-medium text-gray-700 mb-2">
                                        ID Number <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="id_number" id="id_number" value="{{ old('id_number') }}" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                        placeholder="Enter your ID number">
                                </div>

                                <div>
                                    <label for="id_validity_period" class="block text-sm font-medium text-gray-700 mb-2">
                                        ID Validity Period <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" name="id_validity_period" id="id_validity_period" value="{{ old('id_validity_period') }}" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                </div>

                                <div>
                                    <label for="mobile_number" class="block text-sm font-medium text-gray-700 mb-2">
                                        Mobile Number <span class="text-red-500">*</span>
                                    </label>
                                    <input type="tel" name="mobile_number" id="mobile_number" value="{{ old('mobile_number') }}" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                        placeholder="e.g., +62812345678">
                                </div>
                            </div>
                        </div>

                        {{-- Account Information --}}
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">Account Information</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                        Email Address <span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                        placeholder="your.email@example.com">
                                    <p class="text-sm text-gray-500 mt-1">This will be used for your login</p>
                                </div>

                                <div>
                                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                        Password <span class="text-red-500">*</span>
                                    </label>
                                    <input type="password" name="password" id="password" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                        placeholder="Minimum 8 characters">
                                </div>

                                <div>
                                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                        Confirm Password <span class="text-red-500">*</span>
                                    </label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                        placeholder="Re-type your password">
                                </div>
                            </div>
                        </div>

                        {{-- Academic & Alumni Information --}}
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">
                                Academic Information
                            </h4>
                            
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label for="study_level" class="block text-sm font-medium text-gray-700 mb-2">
                                        Current Level of Study <span class="text-red-500">*</span>
                                    </label>
                                    <select name="study_level" id="study_level" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                                        <option value="">Select Level of Study</option>
                                        <option value="High School" {{ old('study_level') == 'High School' ? 'selected' : '' }}>High School</option>
                                        <option value="Diploma" {{ old('study_level') == 'Diploma' ? 'selected' : '' }}>Diploma</option>
                                        <option value="Bachelor" {{ old('study_level') == 'Bachelor' ? 'selected' : '' }}>Bachelor</option>
                                        <option value="Master" {{ old('study_level') == 'Master' ? 'selected' : '' }}>Master</option>
                                        <option value="Doctoral" {{ old('study_level') == 'Doctoral' ? 'selected' : '' }}>Doctoral</option>
                                        <option value="Other" {{ old('study_level') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="test_reason" class="block text-sm font-medium text-gray-700 mb-2">
                                        Reason for Taking Test <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="test_reason" id="test_reason" rows="3" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                        placeholder="Jelaskan alasan Anda mengikuti tes ini...">{{ old('test_reason') }}</textarea>
                                </div>

                                {{-- Alumni Question --}}
                                <div x-data="{ isAlumni: '{{ old('is_alumni', '0') }}' }">
                                    <label class="block text-sm font-medium text-gray-700 mb-3">
                                        Apakah Anda Alumni UNIMED? <span class="text-red-500">*</span>
                                    </label>
                                    
                                    <div class="flex gap-4 mb-4">
                                        <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer flex-1 transition"
                                            :class="isAlumni === '1' ? 'border-primary-500 bg-primary-50' : 'border-gray-200 hover:border-gray-300'">
                                            <input type="radio" name="is_alumni" value="1" x-model="isAlumni" required class="mr-3 text-primary-600">
                                            <div>
                                                <p class="font-semibold text-gray-900">Ya, Saya Alumni UNIMED</p>
                                            </div>
                                        </label>

                                        <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer flex-1 transition"
                                            :class="isAlumni === '0' ? 'border-primary-500 bg-primary-50' : 'border-gray-200 hover:border-gray-300'">
                                            <input type="radio" name="is_alumni" value="0" x-model="isAlumni" required class="mr-3 text-primary-600">
                                            <div>
                                                <p class="font-semibold text-gray-900">Tidak, Bukan Alumni</p>                                            </div>
                                        </label>
                                    </div>

                                    {{-- Alumni Notice --}}
                                    <!-- <div x-show="isAlumni === '1'" x-transition
                                        class="bg-green-50 border border-green-200 rounded-lg p-4">
                                        <div class="flex items-start">
                                            <svg class="w-5 h-5 text-green-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <div>
                                                <p class="text-sm font-semibold text-green-900 mb-1">Informasi Diskon Alumni</p>
                                                <ul class="text-sm text-green-800 space-y-1">
                                                    <li>• Diskon <strong>9%</strong> akan diterapkan setelah verifikasi ijazah oleh admin</li>
                                                    <li>• Harga awal: <strong>{{ $service->formatted_price }}</strong></li>
                                                    <li>• Harga setelah diskon: <strong>Rp {{ number_format($service->price * 0.91, 0, ',', '.') }}</strong></li>
                                                    <li>• Upload ijazah UNIMED Anda di halaman dokumen setelah registrasi</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                        </div>


                        {{-- Terms & Conditions --}}
                        <div class="bg-gray-50 rounded-lg p-6">
                            <label class="flex items-start">
                                <input type="checkbox" required class="mt-1 text-primary-600 focus:ring-primary-500">
                                <span class="ml-3 text-sm text-gray-700">
                                    I agree to the <a href="#" class="text-primary-600 hover:underline">terms and conditions</a> and confirm that all information provided is accurate.
                                </span>
                            </label>
                        </div>

                        {{-- Submit Button --}}
                        <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                            <a href="{{ route('services.show', $service->slug) }}" class="text-gray-600 hover:text-gray-900 font-semibold">
                                ← Back to Service
                            </a>
                            <button type="submit" class="btn-primary rounded-lg py-2.5 px-4">
                                Submit Registration
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>