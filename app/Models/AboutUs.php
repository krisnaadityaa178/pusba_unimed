<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    use HasFactory;

    protected $fillable = [
        'section',
        'title',
        'content',
        'image',
        'order',
    ];

    // Scopes
    public function scopeBySection($query, $section)
    {
        return $query->where('section', $section);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    // Constants for sections
    const SECTION_VISION = 'vision';
    const SECTION_MISSION = 'mission';
    const SECTION_HISTORY = 'history';
    const SECTION_TEAM = 'team';
    const SECTION_FACILITY = 'facility';

    public static function sections()
    {
        return [
            self::SECTION_VISION => 'Vision',
            self::SECTION_MISSION => 'Mission',
            self::SECTION_HISTORY => 'History',
            self::SECTION_TEAM => 'Team',
            self::SECTION_FACILITY => 'Facility',
        ];
    }
}