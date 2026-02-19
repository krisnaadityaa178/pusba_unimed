<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Registration extends Model
{
    protected $fillable = [
        'registration_number',
        'user_id',
        'service_id',
        'test_schedule_id',
        'full_name',
        'id_type',
        'id_number',
        'id_validity_period',
        'mobile_number',
        'email',
        'study_level',
        'test_reason',
        'is_alumni',
        'discount_percentage',
        'final_price',
        'alumni_verified',
        'schedule_selected',
        'status',
        'profile_completed',
        'documents_uploaded',
        'payment_confirmed',
        'card_printed',
        'test_completed',
        'certificate_downloaded',
        'approved_at',
        'approved_by',
        'rejection_reason',
        'admin_notes',
    ];

    protected $casts = [
        'id_validity_period' => 'date',
        'approved_at' => 'datetime',
        'is_alumni' => 'boolean',
        'discount_percentage' => 'decimal:2',
        'final_price' => 'decimal:2',
        'alumni_verified' => 'boolean',
        'schedule_selected' => 'boolean',
        'profile_completed' => 'boolean',
        'documents_uploaded' => 'boolean',
        'payment_confirmed' => 'boolean',
        'card_printed' => 'boolean',
        'test_completed' => 'boolean',
        'certificate_downloaded' => 'boolean',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_AWAITING_PAYMENT = 'awaiting_payment';
    const STATUS_PAYMENT_SUBMITTED = 'payment_submitted';
    const STATUS_PAYMENT_VERIFIED = 'payment_verified';
    const STATUS_APPROVED = 'approved';
    const STATUS_COMPLETED = 'completed';
    const STATUS_REJECTED = 'rejected';
    const STATUS_CANCELLED = 'cancelled';
    const ALUMNI_DISCOUNT_AMOUNT = 50000;

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function testSchedule(): BelongsTo
    {
        return $this->belongsTo(TestSchedule::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function documents(): HasOne
    {
        return $this->hasOne(ParticipantDocument::class);
    }

    public function testimonial(): HasOne
    {
        return $this->hasOne(Testimonial::class);
    }

    public function testCard(): HasOne
    {
        return $this->hasOne(TestCard::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeAwaitingPayment($query)
    {
        return $query->where('status', self::STATUS_AWAITING_PAYMENT);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Methods
    public function approve(int $adminId): void
    {
        $this->update([
            'status' => self::STATUS_APPROVED,
            'approved_at' => now(),
            'approved_by' => $adminId,
        ]);
    }

    public function reject(string $reason, int $adminId): void
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
            'rejection_reason' => $reason,
            'approved_by' => $adminId,
        ]);
    }

    public function canSelectSchedule(): bool
    {
        return $this->documents_uploaded 
            && !$this->schedule_selected
            && in_array($this->status, [
                self::STATUS_PENDING,
                self::STATUS_AWAITING_PAYMENT,
            ]);
    }

    public function canUploadPayment(): bool
    {
        return $this->schedule_selected
            && $this->documents_uploaded
            && in_array($this->status, [
                self::STATUS_AWAITING_PAYMENT,
                self::STATUS_PAYMENT_SUBMITTED,
        ]);
    }

    public function canPrintCard(): bool    
    {
        return $this->payment_confirmed
        && in_array($this->status, [
            self::STATUS_APPROVED,
            self::STATUS_COMPLETED,
        ]);
    }

    public function isTestCompleted():bool 
    {
        if ($this->test_completed) return true;
        if ($this->testSchedule) {
            return now()->greaterThanOrEqualTo(
                \Carbon\Carbon::parse($this->testSchedule->test_date)
                    ->addDay()
                    ->startOfDay()
            );
        }
        return false;
    }

    public function canGiveTestimonial():bool 
    {
        if ($this->testimonial) return false;
        if (!$this->payment_confirmed) return false;
        return $this->isTestCompleted();
    }

    public function canDownloadCertificate(): bool
    {
        return $this->test_completed
            && $this->testimonial
            && $this->testimonial->is_approved;
    }

    // Calculate final price with alumni discount
    public function calculateFinalPrice(): float
    {
        $basePrice = $this->service->price;
        
        if ($this->is_alumni && $this->alumni_verified) {
            return max (0, $basePrice - self::ALUMNI_DISCOUNT_AMOUNT);
        }
        
        return $basePrice;
    }

    public function getFormattedFinalPriceAttribute(): string
    {
        $price = $this->final_price ?? $this->service->price;
        return 'Rp ' . number_format($price, 0, ',', '.');
    }

    public function getDiscountAmountAttribute(): float
    {
        if ($this->is_alumni && $this->alumni_verified) {
            return self::ALUMNI_DISCOUNT_AMOUNT;
        }
        return 0;
    }

    // Accessor for progress
    public function getProgressPercentageAttribute(): float
    {
        $steps = [
            'profile_completed' => 20,
            'documents_uploaded' => 20,
            'schedule_selected' => 20,
            'payment_confirmed' => 20,
            'test_completed' => 20,
        ];

        $progress = 0;
        foreach ($steps as $field => $value) {
            if ($this->$field) {
                $progress += $value;
            }
        }

        return $progress;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PENDING => 'warning',
            self::STATUS_AWAITING_PAYMENT => 'info',
            self::STATUS_PAYMENT_SUBMITTED => 'primary',
            self::STATUS_PAYMENT_VERIFIED, self::STATUS_APPROVED => 'success',
            self::STATUS_COMPLETED => 'success',
            self::STATUS_REJECTED, self::STATUS_CANCELLED => 'danger',
            default => 'gray',
        };
    }

    public static function generateRegistrationNumber(): string
    {
        $prefix = 'PB-' . date('Ymd') . '-';
        $lastRegistration = self::where('registration_number', 'like', $prefix . '%')
            ->orderBy('registration_number', 'desc')
            ->first();
        
        if ($lastRegistration) {
            $lastNumber = intval(substr($lastRegistration->registration_number, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }
        
        return $prefix . $newNumber;
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($registration) {
            if (empty($registration->registration_number)) {
                $registration->registration_number = self::generateRegistrationNumber();
            }
        });
    }

        public static function statuses(): array
    {
        return [
            self::STATUS_PENDING          => 'Pending',
            self::STATUS_AWAITING_PAYMENT => 'Awaiting Payment',
            self::STATUS_PAYMENT_SUBMITTED => 'Payment Submitted',
            self::STATUS_PAYMENT_VERIFIED  => 'Payment Verified',
            self::STATUS_APPROVED          => 'Approved',
            self::STATUS_COMPLETED         => 'Completed',
            self::STATUS_REJECTED          => 'Rejected',
            self::STATUS_CANCELLED         => 'Cancelled',
        ];
    }

    public static function statusColors(): array
    {
        return [
            self::STATUS_PENDING           => 'warning',
            self::STATUS_AWAITING_PAYMENT  => 'info',
            self::STATUS_PAYMENT_SUBMITTED => 'primary',
            self::STATUS_PAYMENT_VERIFIED  => 'success',
            self::STATUS_APPROVED          => 'success',
            self::STATUS_COMPLETED         => 'success',
            self::STATUS_REJECTED          => 'danger',
            self::STATUS_CANCELLED         => 'danger',
        ];
    }

    public static function idTypes () 
    {
        return [
            'KTP' => 'KTP',
            'SIM' => 'SIM',
            'Passport' => 'Passport',
        ];
    }

    public static function studyLevels ()
    {
        return [
            'High School' => 'High School',
            'Diploma' => 'Diploma',
            'Bachelor' => 'Bachelor',
            'Master' => 'Master',
            'Doctoral' => 'Doctoral',
            'Other' => 'Other'
        ];
    }
}