<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Registration;
use App\Models\User;
use App\Models\Payment;
use App\Models\TestSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::active()->ordered()->get();
        return view('services.index', compact('services'));
    }

    public function show($slug)
    {
        $service = Service::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedServices = Service::active()
            ->where('id', '!=', $service->id)
            ->ordered()
            ->take(3)
            ->get();

        $availableSchedules = TestSchedule::where('service_id', $service->id)
            ->available()
            ->upcoming()
            ->registrationOpen()
            ->get();

        return view('services.show', compact('service', 'relatedServices', 'availableSchedules'));
    }

    public function registerForm($serviceSlug)
    {
        $service = Service::where('slug', $serviceSlug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('services.register', compact('service'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'service_id'         => 'required|exists:services,id',
            'full_name'          => 'required|string|max:255',
            'id_type'            => 'required|in:KTP,SIM,Passport',
            'id_number'          => 'required|string|max:255',
            'id_validity_period' => 'required|date|after:today',
            'mobile_number'      => 'required|string|max:255',
            'email'              => 'required|email|max:255|unique:users,email',
            'password'           => 'required|string|min:8|confirmed',
            'study_level'        => 'required|in:High School,Diploma,Bachelor,Master,Doctoral,Other',
            'test_reason'        => 'required|string|min:10',
            'is_alumni'          => 'required|in:0,1',
        ], [
            'email.unique'             => 'Email ini sudah terdaftar. Silahkan login atau gunakan email lain.',
            'password.confirmed'       => 'Konfirmasi password tidak cocok.',
            'id_validity_period.after' => 'Masa berlaku ID harus setelah hari ini.',
            'test_reason.min'          => 'Alasan mengikuti tes minimal 10 karakter.',
            'is_alumni.required'       => 'Pilih apakah Anda alumni UNIMED atau tidak.',
        ]);

        DB::beginTransaction();

        try {
            // 1. Buat user
            $user = User::create([
                'name'              => $validated['full_name'],
                'email'             => $validated['email'],
                'password'          => Hash::make($validated['password']),
                'phone'             => $validated['mobile_number'],
                'is_active'         => true,
                'email_verified_at' => now(), // ← PENTING: agar bisa auto login
            ]);

            $user->assignRole('participant');

            // 2. Hitung harga - diskon BELUM diterapkan sebelum ijazah diverifikasi
            $isAlumni   = (bool) $validated['is_alumni'];
            $service    = Service::findOrFail($validated['service_id']);
            $finalPrice = $service->price; // Harga normal dulu

            // 3. Buat registration
            $registration = Registration::create([
                'user_id'                => $user->id,
                'service_id'             => $validated['service_id'],
                'test_schedule_id'       => null,
                'full_name'              => $validated['full_name'],
                'id_type'                => $validated['id_type'],
                'id_number'              => $validated['id_number'],
                'id_validity_period'     => $validated['id_validity_period'],
                'mobile_number'          => $validated['mobile_number'],
                'email'                  => $validated['email'],
                'study_level'            => $validated['study_level'],
                'test_reason'            => $validated['test_reason'],
                'is_alumni'              => $isAlumni,
                'discount_percentage'    => 0,     // ← Selalu 0, bukan ALUMNI_DISCOUNT_AMOUNT
                'final_price'            => $finalPrice,
                'alumni_verified'        => false,
                'schedule_selected'      => false,
                'status'                 => Registration::STATUS_PENDING,
                'profile_completed'      => true,
                'documents_uploaded'     => false,
                'payment_confirmed'      => false,
                'card_printed'           => false,
                'test_completed'         => false,
                'certificate_downloaded' => false,
            ]);

            // 4. Buat payment record
            Payment::create([
                'registration_id' => $registration->id,
                'amount'          => $finalPrice,
                'payment_method'  => 'bank_transfer',
                'status'          => Payment::STATUS_PENDING,
            ]);

            // 5. Buat dokumen record kosong
            $registration->documents()->create([
                'photo'               => null,
                'ijazah'              => null,
                'student_card'        => null,
                'supporting_document' => null,
                'photo_verified'      => false,
                'ijazah_verified'     => false,
                'all_verified'        => false,
            ]);

            DB::commit();

            // 6. Auto login
            Auth::login($user);

            $message = $isAlumni
                ? 'Registrasi berhasil! Upload foto dan ijazah UNIMED Anda untuk mendapatkan diskon Rp 50.000.'
                : 'Registrasi berhasil! Silahkan upload dokumen untuk melanjutkan.';

            return redirect()->route('participant.dashboard')
                ->with('success', $message);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return back()->withInput()->withErrors($e->errors());

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            Log::error('Registration DB Error: ' . $e->getMessage());

            // Deteksi kolom yang tidak ada
            if (str_contains($e->getMessage(), 'Column not found') ||
                str_contains($e->getMessage(), "Unknown column")) {
                preg_match("/Unknown column '(.+?)'/", $e->getMessage(), $matches);
                $col = $matches[1] ?? 'unknown';
                return back()->withInput()
                    ->with('error', "Error database: kolom '{$col}' tidak ditemukan. Jalankan: php artisan migrate");
            }

            // Deteksi duplicate entry
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                return back()->withInput()
                    ->with('error', 'Email sudah terdaftar. Gunakan email lain atau login.');
            }

            return back()->withInput()
                ->with('error', 'Registrasi gagal (DB): ' . $e->getMessage());

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Registration Error: ' . $e->getMessage() . ' | File: ' . $e->getFile() . ':' . $e->getLine());

            return back()->withInput()
                ->with('error', 'Registrasi gagal: ' . $e->getMessage());
        }
    }
}