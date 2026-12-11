<?php

namespace App\Models;

use App\Enums\State;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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

    public static function state(): State
    {
        return once(fn() => State::tryFrom(static::valueOf('state', '')) ?? State::Selangor);
    }

    // The file name is in the URL, so browsers cache the logo for good and still pick up a new upload.
    public static function logoUrl(): ?string
    {
        return once(function () {
            $path = static::valueOf('school_logo');

            return $path && Storage::exists($path) ? route('school-logo', ['v' => pathinfo($path, PATHINFO_FILENAME)]) : null;
        });
    }

    // A new state also swaps in that state's public holidays.
    public static function put(array $values): void
    {
        DB::transaction(function () use ($values) {
            $oldState = static::state();

            foreach ($values as $key => $value) {
                static::updateOrCreate(['key' => $key], ['value' => (string) $value]);
            }

            if (isset($values['state']) && $values['state'] !== $oldState->value) {
                CalendarDay::importHolidays(State::from($values['state']));
            }
        });
    }
}
