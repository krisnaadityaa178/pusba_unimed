<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'payment_code',
        'registration_id',
        'amount',
        'payment_method',
        'bank_name',
        'account_name',
        'account_number',
        'proof_image',
        'payment_date',
        'status',
        'verified_at',
        'verified_by',
        'verification_notes',
        'rejection_reason',
        'receipt_number',
        'receipt_printed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
        'verified_at' => 'datetime',
        'receipt_printed_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($payment) {
            if (empty($payment->payment_code)) {
                $payment->payment_code = self::generatePaymentCode();
            }
        });
    }

    // Generate unique payment code
    public static function generatePaymentCode()
    {
        $date = now()->format('Ymd');
        $count = self::whereDate('created_at', now())->count() + 1;
        return 'PAY-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    // Generate receipt number
    public function generateReceiptNumber()
    {
        if (!$this->receipt_number) {
            $date = now()->format('Ymd');
            $count = self::whereNotNull('receipt_number')->count() + 1;
            $this->receipt_number = 'RCP-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
            $this->save();
        }
        return $this->receipt_number;
    }

    // Relationships
    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }

    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_VERIFIED = 'verified';
    const STATUS_REJECTED = 'rejected';

    public static function statuses()
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_SUBMITTED => 'Submitted',
            self::STATUS_VERIFIED => 'Verified',
            self::STATUS_REJECTED => 'Rejected',
        ];
    }

    // Payment method constants
    const METHOD_BANK_TRANSFER = 'bank_transfer';
    const METHOD_CASH = 'cash';
    const METHOD_OTHER = 'other';

    public static function paymentMethods()
    {
        return [
            self::METHOD_BANK_TRANSFER => 'Bank Transfer',
            self::METHOD_CASH => 'Cash',
            self::METHOD_OTHER => 'Other',
        ];
    }

    // Methods
    public function verify(int $adminId, ?string $notes = null): void
    {
        \DB::beginTransaction();
        
        try {
            // 1. Update payment status
            $this->update([
                'status'             => self::STATUS_VERIFIED,
                'verified_at'        => now(),
                'verified_by'        => $adminId,
                'verification_notes' => $notes,
                'receipt_number'     => 'RCP-' . date('Ymd') . '-' . str_pad($this->id, 4, '0', STR_PAD_LEFT),
            ]);

            // 2. PENTING: Update registration
            $this->registration->update([
                'status'            => \App\Models\Registration::STATUS_APPROVED,
                'payment_confirmed' => true,
                'approved_at'       => now(),
                'approved_by'       => $adminId,
            ]);

            // 3. Generate test card
            if (!$this->registration->testCard) {
                $this->registration->testCard()->create([
                    'card_number'  => 'TC-' . $this->registration->registration_number,
                    'generated_at' => now(),
                    'generated_by' => $adminId,
                    'is_active'    => true,
                ]);
            }

            \DB::commit();
            
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }
    }

    public function reject(string $reason, int $adminId)
    {
        $this->update([
            'status'            => self::STATUS_REJECTED,
            'rejection_reason'  => $reason,
            'verified_by'       => $adminId,
        ]);

        // Update registration status back to awaiting payment
        $this->registration->update([
            'status' => \App\Models\Registration::STATUS_AWAITING_PAYMENT,
            'payment_confirmed' => false,
        ]);
    }

    // Accessors
    public function getFormattedAmountAttribute()
    {
        if (!is_numeric($this->price)) {
            $price = 0;
        } else {
            $price = (float) $this->price;
        }
        return 'Rp '. number_format($price, 0, ',', '.');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PENDING    => 'secondary',
            self::STATUS_SUBMITTED  => 'info',
            self::STATUS_VERIFIED   => 'success',
            self::STATUS_REJECTED   => 'danger',
            default                 => 'gray',
    };
}
}