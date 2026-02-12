<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ParticipantDocument extends Model
{
    protected $fillable = [
        'registration_id',
        'photo',
        'ijazah',
        'student_card',
        'supporting_document',
        'photo_verified',
        'ijazah_verified',
        'all_verified',
        'verified_at',
        'verified_by',
        'verification_notes',
    ];

    protected $casts = [
        'photo_verified' => 'boolean',
        'ijazah_verified' => 'boolean',
        'all_verified' => 'boolean',
        'verified_at' => 'datetime',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function verifyAll(int $adminId, ?string $notes = null): void
    {
        $registration = $this->registration;
        $isAlumni     = $registration->is_alumni;

        $updateData = [
            'photo_verified'  => true,
            'all_verified'    => true,
            'verified_at'     => now(),
            'verified_by'     => $adminId,
            'verification_notes' => $notes,
        ];

        // Jika alumni, verifikasi ijazah juga
        if ($isAlumni && !empty($this->ijazah)) {
            $updateData['ijazah_verified'] = true;
        }

        $this->update($updateData);
        $registration->update(['documents_uploaded' => true]);

        // Aktifkan diskon jika alumni dan ada ijazah
        if ($isAlumni && !empty($this->ijazah)) {
            $basePrice  = $registration->service->price;
            $finalPrice = max(0, $basePrice - Registration::ALUMNI_DISCOUNT_AMOUNT);

            $registration->update([
                'alumni_verified'     => true,
                'discount_percentage' => 0,
                'final_price'         => $finalPrice,
            ]);

            // Update nominal pembayaran
            if ($registration->payment) {
                $registration->payment->update(['amount' => $finalPrice]);
            }
        }
    }

    public function isComplete(): bool
    {
        // Photo wajib, ijazah wajib jika alumni
        if (!$this->photo) return false;
        if ($this->registration->is_alumni && !$this->ijazah) return false;
        return true;
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo 
            ? Storage::url($this->photo) 
            : asset('images/placeholder-photo.png');
    }

    public function getIjazahUrlAttribute(): ?string
    {
        return $this->ijazah ? Storage::url($this->ijazah) : null;
    }
}