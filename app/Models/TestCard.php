<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TestCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'card_number',
        'qr_code',
        'generated_at',
        'printed_at',
        'print_count',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
        'printed_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($testCard) {
            if (empty($testCard->card_number)) {
                $testCard->card_number = self::generateCardNumber();
            }
            if (empty($testCard->generated_at)) {
                $testCard->generated_at = now();
            }
        });
    }

    // Generate unique card number
    public static function generateCardNumber()
    {
        $year = now()->format('Y');
        $count = self::whereYear('created_at', now()->year)->count() + 1;
        return 'CARD-' . $year . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
    }

    // Relationships
    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    // Methods
    public function generateQRCode()
    {
        if (!$this->qr_code) {
            $qrData = json_encode([
                'card_number' => $this->card_number,
                'registration_number' => $this->registration->registration_number,
                'name' => $this->registration->full_name,
                'service' => $this->registration->service->name,
                'test_date' => $this->registration->testSchedule?->test_date?->format('Y-m-d'),
            ]);

            $qrCodePath = 'qrcodes/' . $this->card_number . '.png';
            $qrCodeFullPath = storage_path('app/public/' . $qrCodePath);
            
            // Create directory if not exists
            if (!file_exists(dirname($qrCodeFullPath))) {
                mkdir(dirname($qrCodeFullPath), 0755, true);
            }

            // Generate and save QR code
            QrCode::format('png')
                ->size(300)
                ->generate($qrData, $qrCodeFullPath);

            $this->qr_code = $qrCodePath;
            $this->save();
        }

        return $this->qr_code;
    }

    public function incrementPrintCount()
    {
        $this->increment('print_count');
        $this->update(['printed_at' => now()]);
        
        // Update registration
        $this->registration->update(['card_printed' => true]);
    }

    // Accessors
    public function getQrCodeUrlAttribute()
    {
        return $this->qr_code ? asset('storage/' . $this->qr_code) : null;
    }
}