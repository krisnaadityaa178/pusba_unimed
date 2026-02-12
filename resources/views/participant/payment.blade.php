<x-participant-layout>
    <x-slot name="title">Payment - Pusat Bahasa UNIMED</x-slot>

    <section class="py-8 bg-news-bg from-dark-800 to-dark-900">
        <div class="container-custom">
            <h1 class="text-3xl font-bold text-white mb-2">Payment</h1>
            <p class="text-gray-300">Complete your payment for test registration</p>
        </div>
    </section>

    <section class="py-8 bg-gray-50">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto">

                {{-- Success --}}
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-green-800 font-medium">{{ session('success') }}</p>
                    </div>
                @endif

                {{-- Error --}}
                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6 flex items-center">
                        <svg class="w-5 h-5 text-red-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-red-800 font-medium">{{ session('error') }}</p>
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    {{-- MAIN CONTENT --}}
                    <div class="lg:col-span-2 space-y-6">

                        {{-- Registration Info --}}
                        <div class="bg-white rounded-xl shadow-md p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">Registration Information</h2>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-500">Registration Number</p>
                                    <p class="font-bold text-gray-900">{{ $registration->registration_number }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Service</p>
                                    <p class="font-bold text-gray-900">{{ $registration->service->name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Test Date</p>
                                    <p class="font-bold text-gray-900">
                                        {{ $registration->testSchedule
                                            ? $registration->testSchedule->test_date->format('d F Y')
                                            : 'Not scheduled' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Amount Due</p>
                                    @if($discountAmount > 0)
                                        <p class="text-sm line-through text-gray-400">
                                            Rp {{ number_format($basePrice, 0, ',', '.') }}
                                        </p>
                                        <p class="text-2xl font-bold text-green-600">
                                            Rp {{ number_format($finalPrice, 0, ',', '.') }}
                                        </p>
                                    @else
                                        <p class="text-2xl font-bold text-primary-600">
                                            Rp {{ number_format($finalPrice, 0, ',', '.') }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            {{-- Alumni Discount Banner --}}
                            @if($registration->is_alumni)
                                @if($registration->alumni_verified)
                                    <div class="mt-4 bg-green-50 border border-green-200 rounded-lg p-4">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                            </svg>
                                            <div>
                                                <p class="font-semibold text-green-900">🎓 Diskon Alumni UNIMED Aktif!</p>
                                                <p class="text-sm text-green-700">
                                                    Diskon telah diterapkan.
                                                    Hemat Rp {{ number_format($discountAmount, 0, ',', '.') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="mt-4 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 text-yellow-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <div>
                                                <p class="font-semibold text-yellow-900">⏳ Diskon Alumni Menunggu Verifikasi</p>
                                                <p class="text-sm text-yellow-700">
                                                    Ijazah UNIMED Anda sedang diverifikasi admin.
                                                    Setelah diverifikasi, diskon Rp. 50.000 akan otomatis diterapkan.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>

                        {{-- Payment Instructions --}}
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                            <div class="flex items-start">
                                <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-blue-900 mb-2 text-lg">Payment Instructions:</h3>
                                    <p class="text-sm text-blue-800 mb-3">{{ $paymentInfo['instructions'] }}</p>
                                    <div class="bg-white rounded-lg p-4 border border-blue-200">
                                        <p class="font-semibold text-gray-900 mb-3">Bank Account Details:</p>
                                        <div class="space-y-2">
                                            <div class="flex items-center">
                                                <span class="w-32 text-sm font-medium text-gray-600">Bank</span>
                                                <span class="text-sm font-bold text-gray-900">{{ $paymentInfo['bank_name'] }}</span>
                                            </div>
                                            <div class="flex items-center">
                                                <span class="w-32 text-sm font-medium text-gray-600">Account Number</span>
                                                <span class="text-sm font-bold text-gray-900 font-mono">{{ $paymentInfo['account_number'] }}</span>
                                                <button onclick="navigator.clipboard.writeText('{{ $paymentInfo['account_number'] }}')"
                                                    class="ml-2 text-xs text-primary-600 hover:text-primary-800 underline">Copy</button>
                                            </div>
                                            <div class="flex items-center">
                                                <span class="w-32 text-sm font-medium text-gray-600">Account Name</span>
                                                <span class="text-sm font-bold text-gray-900">{{ $paymentInfo['account_name'] }}</span>
                                            </div>
                                            <div class="flex items-center pt-2 border-t border-gray-100">
                                                <span class="w-32 text-sm font-medium text-gray-600">Total Transfer</span>
                                                <span class="text-lg font-bold text-primary-600">
                                                    Rp {{ number_format($finalPrice, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Upload Form / Status --}}
                        @if($payment && in_array($payment->status, ['pending', 'submitted']))
                            <div class="bg-white rounded-xl shadow-md p-8">
                                <h2 class="text-2xl font-bold text-gray-900 mb-6">Upload Payment Proof</h2>

                                @if($payment->proof_image && $payment->status === 'submitted')
                                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <p class="text-yellow-800 font-medium">Bukti pembayaran sudah diupload. Menunggu verifikasi admin...</p>
                                        </div>
                                    </div>
                                    <div class="mb-6">
                                        <p class="text-sm font-medium text-gray-700 mb-2">Current Payment Proof:</p>
                                        <img src="{{ asset('storage/' . $payment->proof_image) }}" alt="Payment Proof"
                                            class="max-w-xs rounded-lg border-2 border-gray-300">
                                    </div>
                                @endif

                                <form action="{{ route('participant.payment.upload') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="space-y-5">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Payment Proof Image <span class="text-red-500">*</span>
                                            </label>
                                            <input type="file" name="proof_image" accept="image/*" required
                                                class="w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:border-primary-400 transition">
                                            <p class="text-xs text-gray-500 mt-1">JPG, PNG. Max 2MB</p>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    Payment Date <span class="text-red-500">*</span>
                                                </label>
                                                <input type="date" name="payment_date" required
                                                    value="{{ old('payment_date', date('Y-m-d')) }}"
                                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">Bank Name</label>
                                                <input type="text" name="bank_name" placeholder="e.g., BNI, BCA, Mandiri"
                                                    value="{{ old('bank_name') }}"
                                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Account Name</label>
                                            <input type="text" name="account_name" placeholder="Nama pemilik rekening"
                                                value="{{ old('account_name') }}"
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                                        </div>
                                    </div>

                                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-8 pt-6 border-t border-gray-200">
                                        <a href="{{ route('participant.dashboard') }}" class="text-gray-600 hover:text-gray-900 font-semibold">
                                            ← Back to Dashboard
                                        </a>
                                        <button type="submit" class="bg-primary-600 rounded-lg px-2 py-2 text-white w-full sm:w-auto">
                                            <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                            </svg>
                                            {{ $payment->proof_image ? 'Update Payment Proof' : 'Upload Payment Proof' }}
                                        </button>
                                    </div>
                                </form>

                                {{-- Tombol cetak kartu muncul jika payment sudah verified --}}
                                @if($registration->canPrintCard())
                                    <div class="mt-6 pt-6 border-t border-gray-200">
                                        <div class="bg-green-50 border border-green-200 rounded-xl p-6">
                                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                                <div class="flex items-center">
                                                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                                                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                    </div>
                                                    <div>
                                                        <p class="font-semibold text-green-900">Pembayaran Terverifikasi!</p>
                                                        <p class="text-sm text-green-700">Kartu peserta Anda sudah siap untuk dicetak.</p>
                                                    </div>
                                                </div>
                                                <a href="{{ route('participant.test-card') }}"
                                                    class="w-full sm:w-auto flex items-center justify-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold shadow-md">
                                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                                    </svg>
                                                    Cetak Kartu Peserta
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                        @elseif($payment && $payment->status === 'verified')
                        <div class="bg-green-50 border border-green-200 rounded-xl p-8">
                            <div class="flex items-start">
                                <svg class="w-8 h-8 text-green-600 mr-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-green-900 mb-2">Pembayaran Terverifikasi! ✓</h3>
                                    <p class="text-green-700 mb-2">
                                        Pembayaran sebesar <strong>Rp {{ number_format($finalPrice, 0, ',', '.') }}</strong> telah dikonfirmasi.
                                    </p>
                                    @if($payment->receipt_number)
                                        <p class="text-sm text-green-800 mb-4">
                                            No. Kwitansi: <span class="font-bold font-mono">{{ $payment->receipt_number }}</span>
                                        </p>
                                    @endif

                                    <div class="flex flex-col sm:flex-row gap-3 mt-4">
                                        @if($registration->canPrintCard())
                                            <a href="{{ route('participant.test-card') }}"
                                                class="flex items-center justify-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold shadow-md">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                                </svg>
                                                Cetak Kartu Peserta
                                            </a>
                                        @endif
                                        <a href="{{ route('participant.dashboard') }}"
                                            class="flex items-center justify-center px-6 py-3 bg-white border-2 border-green-600 text-green-700 rounded-lg hover:bg-green-50 transition font-semibold">
                                            Dashboard
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @elseif($payment && $payment->status === 'rejected')
                            <div class="bg-red-50 border border-red-200 rounded-xl p-8">
                                <div class="flex items-start">
                                    <svg class="w-8 h-8 text-red-600 mr-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div>
                                        <h3 class="text-lg font-semibold text-red-900 mb-2">Payment Rejected</h3>
                                        @if($payment->rejection_reason)
                                            <div class="bg-white rounded-lg p-4 mb-4 border border-red-200">
                                                <p class="text-sm font-semibold text-gray-900 mb-1">Reason:</p>
                                                <p class="text-sm text-gray-700">{{ $payment->rejection_reason }}</p>
                                            </div>
                                        @endif
                                        <p class="text-red-700 mb-4">Please upload a new payment proof.</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- SIDEBAR --}}
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-xl shadow-md p-6 sticky top-4">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Payment Summary</h3>

                            <div class="space-y-3 mb-4">
                                {{-- Harga Normal --}}
                                <div class="flex justify-between">
                                    <span class="text-gray-600 text-sm">Test Fee</span>
                                    <span class="font-medium text-gray-900">
                                        Rp {{ number_format($basePrice, 0, ',', '.') }}
                                    </span>
                                </div>

                                {{-- Diskon Alumni --}}
                                @if($discountAmount > 0)
                                    <div class="flex justify-between text-green-600">
                                        <span class="text-sm flex items-center gap-1">
                                            🎓 Diskon Alumni UNIMED
                                        </span>
                                        <span class="font-medium">
                                            - Rp {{ number_format($discountAmount, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="bg-green-50 rounded p-2 text-xs text-green-700">
                                        Hemat Rp {{ number_format($discountAmount, 0, ',', '.') }} khusus alumni UNIMED
                                    </div>
                                @elseif($registration->is_alumni && !$registration->alumni_verified)
                                    <div class="flex justify-between text-yellow-600">
                                        <span class="text-sm">⏳ Diskon Alumni (pending verifikasi)</span>
                                        <span class="text-sm font-medium">- Rp 50.000</span>
                                    </div>
                                    <div class="bg-yellow-50 rounded p-2 text-xs text-yellow-700">
                                        Diskon akan aktif setelah ijazah diverifikasi admin
                                    </div>
                                @endif

                            {{-- Payment Status Badge --}}
                            @if($payment)
                                <div class="bg-gray-50 rounded-lg p-4 mt-4">
                                    <p class="text-sm font-semibold text-gray-900 mb-2">Payment Status</p>
                                    @php
                                        $statusColors = [
                                            'pending'   => 'bg-gray-100 text-gray-700',
                                            'submitted' => 'bg-yellow-100 text-yellow-800',
                                            'verified'  => 'bg-green-100 text-green-800',
                                            'rejected'  => 'bg-red-100 text-red-800',
                                        ];
                                        $statusLabels = [
                                            'pending'   => 'Belum Upload',
                                            'submitted' => 'Menunggu Verifikasi',
                                            'verified'  => 'Terverifikasi ✓',
                                            'rejected'  => 'Ditolak',
                                        ];
                                    @endphp
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold {{ $statusColors[$payment->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $statusLabels[$payment->status] ?? ucwords($payment->status) }}
                                    </span>

                                    @if($payment->verified_at)
                                        <p class="text-xs text-gray-500 mt-2">
                                            Verified: {{ $payment->verified_at->format('d M Y H:i') }}
                                        </p>
                                    @endif
                                </div>
                            @endif

                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <p class="text-xs text-gray-500 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                    Your payment information is secure and encrypted
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-participant-layout>