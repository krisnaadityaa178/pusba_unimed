<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gallery extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'image',
        'category',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    // Constants for categories
    const CATEGORY_EVENT = 'event';
    const CATEGORY_FACILITY = 'facility';
    const CATEGORY_ACTIVITY = 'activity';

    public static function categories()
    {
        return [
            self::CATEGORY_EVENT => 'Event',
            self::CATEGORY_FACILITY => 'Facility',
            self::CATEGORY_ACTIVITY => 'Activity',
        ];
    }
}