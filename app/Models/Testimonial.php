<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    protected $fillable = [
        'registration_id',
        'user_id',
        'name',
        'service_taken',
        'rating',
        'testimonial',
        'photo',
        'is_approved',
        'is_featured',
        'approved_at',
        'approved_by',
        'display_order',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'is_featured' => 'boolean',
        'approved_at' => 'datetime',
        'rating'      => 'integer',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeForHomepage($query)
    {
        return $query->where('is_approved', true)
            ->where('is_featured', true)
            ->orderBy('display_order')
            ->orderByDesc('approved_at');
    }

    public function approve(int $adminId): void
    {
        $this->update([
            'is_approved' => true,
            'approved_at' => now(),
            'approved_by' => $adminId,
        ]);
    }

    public function reject(): void
    {
        $this->update([
            'is_approved' => false,
            'is_featured' => false,
        ]);
    }

    public function toggleFeatured(): void
    {
        if ($this->is_featured) {
            $this->update(['is_featured' => false]);
        } else {
            if (!$this->is_approved) {
                throw new \Exception('Testimoni harus di-approve terlebih dahulu sebelum di-feature.');
            }
            $maxOrder = self::where('is_featured', true)->max('display_order') ?? 0;
            $this->update([
                'is_featured'   => true,
                'display_order' => $maxOrder + 1,
            ]);
        }
    }

    public function unfeature(): void
    {
        $this->update(['is_featured' => false]);
    }

    public function getStarsAttribute(): string
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }
}