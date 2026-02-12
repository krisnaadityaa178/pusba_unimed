<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\ParticipantDocument;
use App\Models\Payment;
use App\Models\TestSchedule;
use App\Models\Testimonial;
use App\Models\TestCard;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

class ParticipantController extends Controller
{
    private function currentUser(): User
    {
        $user = Auth::user();

        abort_unless($user instanceof User, 403);

        return $user;
    }

    public function dashboard()
    {
        $user = $this->currentUser();
        $registration = $user->registrations()
            ->whereNotIn('status', [ 
                Registration::STATUS_COMPLETED, 
                Registration::STATUS_CANCELLED, 
                Registration::STATUS_REJECTED
            ])
            ->with([
                'service', 
                'testSchedule', 
                'payment', 
                'documents'
            ])
            ->latest()
            ->first();

        $registrations = $user->registrations()
            ->with(['service', 'testSchedule', 'payment'])
            ->latest()
            ->get();

        $stats = [
            'total_registrations' => $user->registrations()->count(),
            'completed_tests'     => $user->registrations()->where('status', Registration::STATUS_COMPLETED)->count(),
            'pending_payments'    => $user->registrations()->whereHas('payment', fn($q) => $q->where('status', Payment::STATUS_PENDING))->count(),
        ];

        return view('participant.dashboard', compact('user', 'registration', 'registrations', 'stats'));
    }

    public function documents()
    {
        $registration = $this->currentUser()->registrations()
            ->whereNotIn('status', [Registration::STATUS_COMPLETED, Registration::STATUS_CANCELLED])
            ->latest()->first();

        if (!$registration) {
            return redirect()->route('participant.dashboard')->with('error', 'Tidak ada registrasi aktif.');
        }

        $documents = $registration->documents;
        return view('participant.documents', compact('registration', 'documents'));
    }

    public function uploadDocuments(Request $request)
    {
        $registration = $this->currentUser()->registrations()
            ->whereNotIn('status', [Registration::STATUS_COMPLETED, Registration::STATUS_CANCELLED])
            ->latest()->first();

        if (!$registration) return back()->with('error', 'Tidak ada registrasi aktif.');

        $rules = [
            'photo'    => 'nullable|image|max:2048',
            'ijazah'   => 'nullable|image|mimes:jpg,jpeg,png,pdf|max:2048',
            'student_card'         => 'nullable|image|max:2048',
            'supporting_document'  => 'nullable|image|max:2048',
        ];

        // Ijazah wajib jika alumni
        if ($registration->is_alumni) {
            $rules['ijazah'] = 'required|image|mimes:jpg,jpeg,png,pdf|max:2048';
        }

        $request->validate($rules);

        $documents = $registration->documents ?? $registration->documents()->create([]);

        if ($request->hasFile('photo')) {
            if ($documents->photo) Storage::disk('public')->delete($documents->photo);
            $documents->photo = $request->file('photo')->store('documents/photos', 'public');
        }

        if ($request->hasFile('ijazah')) {
            if ($documents->ijazah) Storage::disk('public')->delete($documents->ijazah);
            $documents->ijazah = $request->file('ijazah')->store('documents/ijazah', 'public');
        }

        if ($request->hasFile('student_card')) {
            if ($documents->student_card) Storage::disk('public')->delete($documents->student_card);
            $documents->student_card = $request->file('student_card')->store('documents/student-cards', 'public');
        }

        if ($request->hasFile('supporting_document')) {
            if ($documents->supporting_document) Storage::disk('public')->delete($documents->supporting_document);
            $documents->supporting_document = $request->file('supporting_document')->store('documents/supporting', 'public');
        }

        $documents->save();

        if ($documents->isComplete()) {
            $registration->update(['documents_uploaded' => true]);
        }

        return back()->with('success', 'Dokumen berhasil diupload!');
    }

    public function selectSchedule()
    {
        $registration = $this->currentUser()->registrations()
            ->whereNotIn('status', [Registration::STATUS_COMPLETED, Registration::STATUS_CANCELLED])
            ->with(['service', 'documents'])
            ->latest()->first();

        if (!$registration) {
            return redirect()->route('participant.dashboard')->with('error', 'Tidak ada registrasi aktif.');
        }

        // Cek apakah dokumen sudah di-upload
        if (!$registration->documents_uploaded) {
            return redirect()->route('participant.documents')
                ->with('error', 'Harap upload dokumen terlebih dahulu sebelum memilih jadwal.');
        }

        $availableSchedules = TestSchedule::where('service_id', $registration->service_id)
            ->available()
            ->upcoming()
            ->registrationOpen()
            ->get();

        return view('participant.select-schedule', compact('registration', 'availableSchedules'));
    }

    public function storeSchedule(Request $request)
    {
        $request->validate([
            'test_schedule_id' => 'required|exists:test_schedules,id',
        ]);

        $registration = $this->currentUser()->registrations()
            ->whereNotIn('status', [Registration::STATUS_COMPLETED, Registration::STATUS_CANCELLED])
            ->latest()->first();

        if (!$registration || !$registration->documents_uploaded) {
            return back()->with('error', 'Harap upload dokumen terlebih dahulu.');
        }

        $schedule = TestSchedule::find($request->test_schedule_id);
        if (!$schedule || $schedule->availableSlots() <= 0) {
            return back()->with('error', 'Jadwal tidak tersedia atau sudah penuh.');
        }

        $registration->update([
            'test_schedule_id' => $request->test_schedule_id,
            'schedule_selected' => true,
            'status' => Registration::STATUS_AWAITING_PAYMENT,
        ]);

        // Update slot
        $schedule->increment('registered');

        return redirect()->route('participant.payment')
            ->with('success', 'Jadwal berhasil dipilih! Silahkan lakukan pembayaran.');
    }

    public function payment()
    {
        $registration = auth()->user()->registrations()
            ->whereNotIn('status', [
                Registration::STATUS_COMPLETED,
                Registration::STATUS_CANCELLED,
            ])
            ->with(['service', 'testSchedule', 'payment', 'testCard'])
            ->latest()->first();

        if (!$registration) {
            return redirect()->route('participant.dashboard')
                ->with('error', 'Tidak ada registrasi aktif.');
        }

        if (!$registration->schedule_selected) {
            return redirect()->route('participant.select-schedule')
                ->with('error', 'Harap pilih jadwal ujian terlebih dahulu.');
        }

        $basePrice = $registration->service->price;

        // Gunakan nominal diskon Rp 50.000
        $discountAmount = $registration->alumni_verified
            ? Registration::ALUMNI_DISCOUNT_AMOUNT
            : 0;

        $finalPrice = $registration->alumni_verified
            ? ($registration->final_price ?? max(0, $basePrice - Registration::ALUMNI_DISCOUNT_AMOUNT))
            : $basePrice;

        // Sync payment amount jika berbeda
        $payment = $registration->payment;
        if ($payment && $payment->amount != $finalPrice) {
            $payment->update(['amount' => $finalPrice]);
            $payment->refresh();
        }

        $paymentInfo = [
            'bank_name'      => \App\Models\Setting::get('payment_bank_name', 'BNI'),
            'account_number' => \App\Models\Setting::get('payment_account_number', '0465078955'),
            'account_name'   => \App\Models\Setting::get('payment_account_name', 'Sisila Fitriany Damanik'),
            'instructions'   => \App\Models\Setting::get('payment_instructions', 'Setelah melakukan pembayaran, upload bukti transfer pada sistem pendaftaran.'),
        ];

        return view('participant.payment', compact(
            'registration',
            'payment',
            'paymentInfo',
            'finalPrice',
            'basePrice',
            'discountAmount'
        ));
    }

    public function uploadPayment(Request $request)
    {
        $registration = $this->currentUser()->registrations()
            ->whereNotIn('status', [Registration::STATUS_COMPLETED, Registration::STATUS_CANCELLED])
            ->latest()->first();

        if (!$registration || !$registration->canUploadPayment()) {
            return back()->with('error', 'Tidak dapat upload pembayaran saat ini.');
        }

        $request->validate([
            'proof_image'  => 'required|image|max:2048',
            'payment_date' => 'required|date',
            'bank_name'    => 'nullable|string|max:255',
            'account_name' => 'nullable|string|max:255',
        ]);

        $payment = $registration->payment;
        if ($request->hasFile('proof_image')) {
            if ($payment->proof_image) Storage::disk('public')->delete($payment->proof_image);
            $payment->proof_image = $request->file('proof_image')->store('payments/proofs', 'public');
        }

        $payment->payment_date = $request->payment_date;
        $payment->bank_name    = $request->bank_name;
        $payment->account_name = $request->account_name;
        $payment->status       = Payment::STATUS_SUBMITTED;
        $payment->save();

        $registration->update(['status' => Registration::STATUS_PAYMENT_SUBMITTED]);

        return back()->with('success', 'Bukti pembayaran berhasil diupload! Menunggu verifikasi admin.');
    }

    public function testCard()
    {
        $registration = $this->currentUser()->registrations()
            ->where('status', Registration::STATUS_APPROVED)
            ->with(['service', 'testSchedule', 'documents', 'testCard'])
            ->latest()->first();

        if (!$registration) {
            return redirect()->route('participant.dashboard')->with('error', 'Kartu peserta belum tersedia.');
        }

        $testCard = $registration->testCard;
        if (!$testCard) {
            $testCard = $registration->testCard()->create([]);
            $testCard->generateQRCode();
        }

        return view('participant.test-card', compact('registration', 'testCard'));
    }

    public function downloadTestCard()
    {
        $registration = auth()->user()->registrations()
            ->where('status', Registration::STATUS_APPROVED)
            ->with(['service', 'testSchedule', 'documents', 'testCard'])
            ->latest()
            ->first();

        if (!$registration) {
            return back()->with('error', 'Kartu peserta tidak tersedia.');
        }

        $testCard = $registration->testCard;

        if (!$testCard) {
            return back()->with('error', 'Kartu peserta belum digenerate.');
        }

        // Increment print count
        $testCard->increment('print_count');
        $registration->update(['card_printed' => true]);

        // Generate PDF
        $pdf = Pdf::loadView('participant.test-card-pdf', compact('registration', 'testCard'))
            ->setPaper('A4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => true,
                'defaultFont'          => 'Arial',
                'dpi'                  => 150,
            ]);

        $filename = 'kartu-peserta-' . $registration->registration_number . '.pdf';

        return $pdf->download($filename);
    }

    public function testimonial()
    {
        $registration = $this->currentUser()->registrations()
            ->where('status', Registration::STATUS_COMPLETED)
            ->where('test_completed', true)
            ->latest()->first();

        if (!$registration) {
            return redirect()->route('participant.dashboard')->with('error', 'Tidak ada tes yang telah selesai.');
        }

        $testimonial = $registration->testimonial;
        return view('participant.testimonial', compact('registration', 'testimonial'));
    }

    public function storeTestimonial(Request $request)
    {
        $registration = $this->currentUser()->registrations()
            ->where('status', Registration::STATUS_COMPLETED)
            ->where('test_completed', true)
            ->latest()->first();

        if (!$registration) return back()->with('error', 'Tidak ada tes yang telah selesai.');

        $request->validate([
            'rating'      => 'required|integer|min:1|max:5',
            'testimonial' => 'required|string|min:50',
            'photo'       => 'nullable|image|max:2048',
        ]);

        $data = [
            'registration_id' => $registration->id,
            'user_id'         => Auth::id(),
            'name'            => $registration->full_name,
            'service_taken'   => $registration->service->name,
            'rating'          => $request->rating,
            'testimonial'     => $request->testimonial,
        ];

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('testimonials', 'public');
        }

        Testimonial::create($data);

        return back()->with('success', 'Testimoni berhasil dikirim! Menunggu persetujuan admin.');
    }

    public function profile()
    {
        $user = $this->currentUser();
        return view('participant.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = $this->currentUser();
        $request->validate([
            'name'                 => 'required|string|max:255',
            'phone'                => 'nullable|string|max:255',
            'avatar'               => 'nullable|image|max:2048',
            'current_password'     => 'nullable|required_with:password',
            'password'             => 'nullable|min:8|confirmed',
        ]);

        $user->name  = $request->name;
        $user->phone = $request->phone ?? $user->phone;

        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini salah.']);
            }
            $user->password = Hash::make($request->password);
        }

        $user->save();
        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function previewTestCard()
    {
        $registration = auth()->user()->registrations()
            ->where('status', Registration::STATUS_APPROVED)
            ->with(['service', 'testSchedule', 'documents', 'testCard'])
            ->latest()
            ->first();

        if (!$registration) {
            return back()->with('error', 'Kartu peserta tidak tersedia.');
        }

        $testCard = $registration->testCard;

        if (!$testCard) {
            return back()->with('error', 'Kartu peserta belum digenerate.');
        }

        // Return HTML view untuk preview (bisa langsung print dari browser)
        return view('participant.test-card-pdf', compact('registration', 'testCard'));
    }
}