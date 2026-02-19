<x-participant-layout>
    <x-slot name="title">Edit Profil - Pusat Bahasa UNIMED</x-slot>

    {{-- Header --}}
    <section class="py-8 bg-news-bg from-dark-800 to-dark-900">
        <div class="container-custom">
            <h1 class="text-3xl font-bold text-white mb-1">Edit Profil</h1>
            <p class="text-gray-300 text-sm">Kelola informasi akun dan keamanan Anda</p>
        </div>
    </section>

    <section class="py-8 bg-gray-50 min-h-screen">
        <div class="container-custom max-w-4xl mx-auto">

            {{-- Alert Success --}}
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6 flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-green-800 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- SIDEBAR KIRI - Info Akun --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-sm p-6 text-center sticky top-4">

                        {{-- Avatar --}}
                        <div class="relative inline-block mb-4">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}"
                                    alt="{{ $user->name }}"
                                    class="w-24 h-24 rounded-full object-cover border-4 border-primary-100"
                                    id="avatar-preview">
                            @else
                                <div class="w-24 h-24 rounded-full bg-primary-100 flex items-center justify-center border-4 border-primary-200"
                                    id="avatar-placeholder">
                                    <span class="text-3xl font-bold text-primary-600">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </span>
                                </div>
                                <img id="avatar-preview" class="w-24 h-24 rounded-full object-cover border-4 border-primary-100 hidden">
                            @endif

                            {{-- Badge edit --}}
                            <label for="avatar-input"
                                class="absolute bottom-0 right-0 w-8 h-8 bg-primary-600 rounded-full flex items-center justify-center cursor-pointer hover:bg-primary-700 transition shadow-md">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </label>
                        </div>

                        <h3 class="font-bold text-gray-900 text-lg">{{ $user->name }}</h3>
                        <p class="text-gray-500 text-sm mb-1">{{ $user->email }}</p>
                        <span class="inline-block px-3 py-1 bg-primary-100 text-primary-700 text-xs font-semibold rounded-full">
                            Peserta
                        </span>

                        @if($registration)
                            <div class="mt-4 pt-4 border-t border-gray-100 text-left space-y-2">
                                <p class="text-xs text-gray-500 font-semibold uppercase tracking-wide">Registrasi Aktif</p>
                                <p class="text-sm font-bold text-gray-800">{{ $registration->registration_number }}</p>
                                <p class="text-sm text-gray-600">{{ $registration->service->name }}</p>
                                <span class="inline-block px-2 py-1 text-xs rounded-full
                                    {{ $registration->status === 'approved' ? 'bg-green-100 text-green-700' :
                                       ($registration->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600') }}">
                                    {{ ucwords(str_replace('_', ' ', $registration->status)) }}
                                </span>
                            </div>
                        @endif

                        {{-- Links --}}
                        <div class="mt-6 pt-4 border-t border-gray-100 space-y-2">
                            <a href="{{ route('participant.dashboard') }}"
                                class="flex items-center justify-center gap-2 w-full px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 rounded-lg transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                Kembali ke Dashboard
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="flex items-center justify-center gap-2 w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- KONTEN KANAN - Tabs --}}
                <div class="lg:col-span-2" x-data="{ tab: '{{ session('tab', 'profile') }}' }">

                    {{-- Tab Header --}}
                    <div class="flex bg-white rounded-xl shadow-sm p-1 mb-6">
                        <button @click="tab = 'profile'"
                            :class="tab === 'profile'
                                ? 'bg-primary-600 text-white shadow-sm'
                                : 'text-gray-600 hover:text-gray-900'"
                            class="flex-1 flex items-center justify-center gap-2 py-2.5 px-4 rounded-lg text-sm font-semibold transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Informasi Profil
                        </button>
                        <button @click="tab = 'password'"
                            :class="tab === 'password'
                                ? 'bg-primary-600 text-white shadow-sm'
                                : 'text-gray-600 hover:text-gray-900'"
                            class="flex-1 flex items-center justify-center gap-2 py-2.5 px-4 rounded-lg text-sm font-semibold transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            Ubah Password
                        </button>
                    </div>

                    {{-- TAB: Informasi Profil --}}
                    <div x-show="tab === 'profile'" x-transition>
                        <div class="bg-white rounded-2xl shadow-sm p-8">
                            <h2 class="text-lg font-bold text-gray-900 mb-6 pb-3 border-b border-gray-100">
                                Informasi Profil
                            </h2>

                            <form action="{{ route('participant.profile.update') }}"
                                method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                {{-- Hidden avatar input --}}
                                <input type="file" id="avatar-input" name="avatar"
                                    accept="image/*" class="hidden"
                                    onchange="previewAvatar(this)">

                                <div class="space-y-5">
                                    {{-- Nama Lengkap --}}
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                            Nama Lengkap <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="name"
                                            value="{{ old('name', $user->name) }}"
                                            required
                                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-gray-900
                                                @error('name') border-red-300 @enderror">
                                        @error('name')
                                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Email --}}
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                            Email <span class="text-red-500">*</span>
                                        </label>
                                        <input type="email" name="email"
                                            value="{{ old('email', $user->email) }}"
                                            required
                                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-gray-900
                                                @error('email') border-red-300 @enderror">
                                        @error('email')
                                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- No HP --}}
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                            Nomor HP
                                        </label>
                                        <input type="text" name="phone"
                                            value="{{ old('phone', $user->phone) }}"
                                            placeholder="+62..."
                                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-gray-900
                                                @error('phone') border-red-300 @enderror">
                                        @error('phone')
                                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Info: Data registrasi tidak bisa diubah --}}
                                    @if($registration)
                                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                                            <div class="flex items-start gap-3">
                                                <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                <div>
                                                    <p class="text-sm font-semibold text-amber-900">Informasi Registrasi</p>
                                                    <p class="text-xs text-amber-700 mt-1">
                                                        Data seperti nama lengkap, nomor ID, dan informasi registrasi lainnya
                                                        tidak dapat diubah setelah pendaftaran. Hubungi admin jika perlu perubahan.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-8 flex items-center justify-between pt-6 border-t border-gray-100">
                                    <p class="text-xs text-gray-400">
                                        Terakhir diupdate: {{ $user->updated_at->diffForHumans() }}
                                    </p>
                                    <button type="submit"
                                        class="px-8 py-3 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 transition focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- TAB: Ubah Password --}}
                    <div x-show="tab === 'password'" x-transition style="display:none;">
                        <div class="bg-white rounded-2xl shadow-sm p-8">
                            <h2 class="text-lg font-bold text-gray-900 mb-6 pb-3 border-b border-gray-100">
                                Ubah Password
                            </h2>

                            <form action="{{ route('participant.profile.password') }}"
                                method="POST">
                                @csrf
                                @method('PUT')

                                <div class="space-y-5">
                                    {{-- Password Saat Ini --}}
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                            Password Saat Ini <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative" x-data="{ show: false }">
                                            <input name="current_password"
                                                :type="show ? 'text' : 'password'"
                                                required
                                                class="w-full px-4 py-3 pr-12 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 transition
                                                    @error('current_password') border-red-300 @enderror"
                                                placeholder="••••••••">
                                            <button type="button" @click="show = !show"
                                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 4.411m0 0L21 21"/>
                                                </svg>
                                            </button>
                                        </div>
                                        @error('current_password')
                                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Password Baru --}}
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                            Password Baru <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative" x-data="{ show: false }">
                                            <input name="password"
                                                :type="show ? 'text' : 'password'"
                                                required minlength="8"
                                                class="w-full px-4 py-3 pr-12 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 transition
                                                    @error('password') border-red-300 @enderror"
                                                placeholder="Minimal 8 karakter">
                                            <button type="button" @click="show = !show"
                                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 4.411m0 0L21 21"/>
                                                </svg>
                                            </button>
                                        </div>
                                        @error('password')
                                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Konfirmasi Password --}}
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                            Konfirmasi Password Baru <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative" x-data="{ show: false }">
                                            <input name="password_confirmation"
                                                :type="show ? 'text' : 'password'"
                                                required
                                                class="w-full px-4 py-3 pr-12 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 transition"
                                                placeholder="Ulangi password baru">
                                            <button type="button" @click="show = !show"
                                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 4.411m0 0L21 21"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Tips keamanan --}}
                                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
                                        <p class="text-xs font-semibold text-blue-900 mb-2">Tips Password Aman:</p>
                                        <ul class="text-xs text-blue-700 space-y-1">
                                            <li>• Minimal 8 karakter</li>
                                            <li>• Kombinasi huruf besar, kecil, angka</li>
                                            <li>• Jangan gunakan tanggal lahir atau nama</li>
                                            <li>• Jangan gunakan password yang sama di tempat lain</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="mt-8 flex justify-end pt-6 border-t border-gray-100">
                                    <button type="submit"
                                        class="px-8 py-3 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 transition focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                                        Ubah Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Script preview avatar --}}
    @push('scripts')
    <script>
        function previewAvatar(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('avatar-preview');
                    const placeholder = document.getElementById('avatar-placeholder');

                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    if (placeholder) placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    @endpush
</x-participant-layout>