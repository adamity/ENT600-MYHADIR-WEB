<?php

namespace App\Models;

use App\Enums\CalendarSource;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Model;

class CalendarDay extends Model
{
    protected $primaryKey = 'date';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['date', 'is_school_day', 'label', 'source'];

    protected function casts(): array
    {
        return [
            'is_school_day' => 'boolean',
            'source' => CalendarSource::class,
        ];
    }

    /**
     * Whether each date in the range is a school day. A date with no row falls back to Mon to Fri.
     *
     * @return array<string, bool>
     */
    public static function schoolDayMap(string $from, string $to): array
    {
        $rows = static::whereBetween('date', [$from, $to])->pluck('is_school_day', 'date');

        $map = [];
        foreach (CarbonPeriod::create($from, $to) as $day) {
            $map[$day->toDateString()] = $rows[$day->toDateString()] ?? $day->isWeekday();
        }

        return $map;
    }

    public static function isSchoolDay(string $date): bool
    {
        return static::schoolDayMap($date, $date)[$date];
    }
}
