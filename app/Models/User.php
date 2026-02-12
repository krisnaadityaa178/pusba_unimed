<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Filament Access
    public function canAccessPanel(Panel $panel): bool
    {
        /**
         * Control who can access the Filament admin panel.
         *
         * Previously this only allowed users with the exact roles:
         * 'super_admin', 'admin', or 'staff'.
         *
         * In practice, role names in the database can differ slightly
         * (e.g. 'Admin', 'administrator', 'Super Admin', etc), which
         * would cause Filament to deny access and return a 403 error
         * when logging in at /admin or being redirected there.
         *
         * The logic below is intentionally a bit more flexible:
         * - Explicitly blocks users who are only "participant".
         * - Allows any user that has at least one non‑participant role.
         */

        // Block pure participants from accessing the admin panel
        if ($this->hasRole('participant')) {
            // If they ALSO have some other role, allow them below
            if ($this->roles()->count() === 1) {
                return false;
            }
        }

        // Allow any user that has at least one role other than "participant"
        return $this->roles()->where('name', '!=', 'participant')->exists();
    }

    // Relationships
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function news()
    {
        return $this->hasMany(News::class, 'created_by');
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

    public function approvedRegistrations()
    {
        return $this->hasMany(Registration::class, 'approved_by');
    }

    public function verifiedPayments()
    {
        return $this->hasMany(Payment::class, 'verified_by');
    }

    public function verifiedDocuments()
    {
        return $this->hasMany(ParticipantDocument::class, 'verified_by');
    }

    // Helper Methods
    public function isAdmin(): bool
    {
        return $this->hasRole(['super_admin', 'admin', 'staff']);
    }

    public function isParticipant(): bool
    {
        return $this->hasRole('participant');
    }

    public function hasActiveRegistration(): bool
    {
        return $this->registrations()
            ->whereIn('status', [
                Registration::STATUS_PENDING,
                Registration::STATUS_AWAITING_PAYMENT,
                Registration::STATUS_PAYMENT_SUBMITTED,
                Registration::STATUS_PAYMENT_VERIFIED,
                Registration::STATUS_APPROVED,
            ])
            ->exists();
    }

    public function getActiveRegistration()
    {
        return $this->registrations()
            ->whereIn('status', [
                Registration::STATUS_PENDING,
                Registration::STATUS_AWAITING_PAYMENT,
                Registration::STATUS_PAYMENT_SUBMITTED,
                Registration::STATUS_PAYMENT_VERIFIED,
                Registration::STATUS_APPROVED,
            ])
            ->with(['service', 'testSchedule', 'payment', 'documents', 'testCard'])
            ->latest()
            ->first();
    }

    // Accessors
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        // Default avatar using UI Avatars
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=0891b2&background=e0f2fe';
    }
}