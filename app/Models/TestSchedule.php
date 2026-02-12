<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class TestSchedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'service_id',
        'test_date',
        'start_time',
        'end_time',
        'location',
        'quota',
        'registered',
        'is_available',
        'registration_open',
        'registration_close',
        'notes',
    ];

    protected $casts = [
        'test_date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'registration_open' => 'datetime',
        'registration_close' => 'datetime',
        'is_available' => 'boolean',
    ];

    // Relationships
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)
                    ->where('test_date', '>=', now())
                    ->whereColumn('registered', '<', 'quota');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('test_date', '>=', now())
                    ->orderBy('test_date', 'asc');
    }

    public function scopeRegistrationOpen($query)
    {
        return $query->where(function($q) {
            $q->whereNull('registration_open')
                ->orWhere('registration_open', '<=', now());
        })->where(function($q) {
            $q->whereNull('registration_close')
                ->orWhere('registration_close', '>=', now());
        });
    }

    // Methods
    public function isFull()
    {
        return $this->registered >= $this->quota;
    }

    public function isRegistrationOpen()
    {
        $now = Carbon::now();
        
        if ($this->registration_open && $now->lt($this->registration_open)) {
            return false;
        }
        
        if ($this->registration_close && $now->gt($this->registration_close)) {
            return false;
        }
        
        return true;
    }

    public function availableSlots()
    {
        return $this->quota - $this->registered;
    }

    // Accessors
    public function getFormattedDateAttribute()
    {
        return $this->test_date ? Carbon::parse($this->test_date)->format('d F Y') : null;
    }

    public function getFormattedTimeAttribute()
    {
        return Carbon::parse($this->start_time)->format('H:i') . ' - ' . 
                Carbon::parse($this->end_time)->format('H:i');
    }
}