<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'site_name' => 'Sport Quiz',
        'site_description' => 'Choose a category and put your sports knowledge to the test.',
        'quiz_questions_per_quiz' => '10',
        'quiz_time_limit_seconds' => '0',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::query()->whereKey($key)->value('value')
            ?? static::DEFAULTS[$key]
            ?? $default;
    }

    public static function setMany(array $settings): void
    {
        foreach ($settings as $key => $value) {
            static::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }
    }

    public static function allValues(): array
    {
        return array_replace(
            static::DEFAULTS,
            static::query()->pluck('value', 'key')->all(),
        );
    }
}
