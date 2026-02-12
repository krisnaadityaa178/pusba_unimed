<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
    ];

    // Cache settings for better performance
    protected static function boot()
    {
        parent::boot();

        static::saved(function () {
            Cache::forget('settings');
        });

        static::deleted(function () {
            Cache::forget('settings');
        });
    }

    // Get setting value by key
    public static function get($key, $default = null)
    {
        $settings = Cache::rememberForever('settings', function () {
            return self::pluck('value', 'key')->toArray();
        });

        return $settings[$key] ?? $default;
    }

    // Set setting value
    public static function set($key, $value, $type = 'text', $group = 'general')
    {
        return self::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'type' => $type,
                'group' => $group,
            ]
        );
    }

    // Get settings by group
    public static function getGroup($group)
    {
        return self::where('group', $group)->pluck('value', 'key')->toArray();
    }

    // Setting groups
    const GROUP_GENERAL = 'general';
    const GROUP_CONTACT = 'contact';
    const GROUP_PAYMENT = 'payment';
    const GROUP_SOCIAL = 'social';
    const GROUP_SEO = 'seo';

    public static function groups()
    {
        return [
            self::GROUP_GENERAL => 'General',
            self::GROUP_CONTACT => 'Contact Information',
            self::GROUP_PAYMENT => 'Payment Information',
            self::GROUP_SOCIAL => 'Social Media',
            self::GROUP_SEO => 'SEO Settings',
        ];
    }

    // Setting types
    const TYPE_TEXT = 'text';
    const TYPE_TEXTAREA = 'textarea';
    const TYPE_IMAGE = 'image';
    const TYPE_BOOLEAN = 'boolean';
    const TYPE_NUMBER = 'number';

    public static function types()
    {
        return [
            self::TYPE_TEXT => 'Text',
            self::TYPE_TEXTAREA => 'Textarea',
            self::TYPE_IMAGE => 'Image',
            self::TYPE_BOOLEAN => 'Boolean',
            self::TYPE_NUMBER => 'Number',
        ];
    }

    // Accessors
    public function getValueAttribute($value)
    {
        /**
         * Always return the raw stored value.
         *
         * Previously this accessor cast BOOLEAN settings to a PHP bool and
         * NUMBER settings to int. That caused issues with Filament's
         * FileUpload component, which expects its state to be a string
         * or array, not a boolean. When editing different setting types
         * that share the same `value` column (e.g. switching between
         * image / boolean), this could trigger a type error like:
         *
         * "Argument #2 ($value) must be of type array, bool given"
         *
         * By returning the raw database value, Filament receives a string
         * such as '0', '1', or '123', which it can safely handle.
         * If you need strong typing elsewhere, cast explicitly at the
         * usage site instead of globally here.
         */

        return $value;
    }
}