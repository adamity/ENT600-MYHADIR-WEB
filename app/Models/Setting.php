<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['key', 'value'];

    public static function valueOf(string $key, ?string $default = null): ?string
    {
        return static::find($key)?->value ?? $default;
    }

    public static function currentYear(): int
    {
        return once(fn() => (int) static::valueOf('current_year', now()->format('Y')));
    }

    public static function lateCutoff(): string
    {
        return once(fn() => static::valueOf('late_cutoff', '07:30'));
    }
}
