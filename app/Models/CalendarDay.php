<?php

namespace App\Models;

use App\Enums\CalendarSource;
use App\Enums\State;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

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
     * Whether each date in the range is a school day. A date with no row follows the state's school week.
     *
     * @return array<string, bool>
     */
    public static function schoolDayMap(string $from, string $to): array
    {
        $rows = static::whereBetween('date', [$from, $to])->pluck('is_school_day', 'date');
        $weekend = Setting::state()->weekend();

        $map = [];
        foreach (CarbonPeriod::create($from, $to) as $day) {
            $map[$day->toDateString()] = $rows[$day->toDateString()] ?? ! in_array($day->dayOfWeekIso, $weekend);
        }

        return $map;
    }

    public static function isSchoolDay(string $date): bool
    {
        return static::schoolDayMap($date, $date)[$date];
    }

    // Every date of a month (Y-m) with its school-day flag, label and source.
    public static function month(string $month): Collection
    {
        $from = "{$month}-01";
        $to = Carbon::parse($from)->endOfMonth()->toDateString();
        $rows = static::whereBetween('date', [$from, $to])->get()->keyBy('date');

        return collect(static::schoolDayMap($from, $to))
            ->map(fn(bool $isSchoolDay, string $date) => [
                'date' => $date,
                'is_school_day' => $isSchoolDay,
                'label' => $rows->get($date)?->label,
                'source' => $rows->get($date)?->source,
            ])
            ->values();
    }

    // Marked as an admin edit so re-importing holidays leaves the day alone.
    public static function setByAdmin(string $date, bool $isSchoolDay, ?string $label): self
    {
        $day = static::firstOrNew(['date' => $date]);
        $old = $day->exists
            ? $day->only('is_school_day', 'label')
            : ['is_school_day' => static::isSchoolDay($date), 'label' => null];

        $day->fill(['is_school_day' => $isSchoolDay, 'label' => $label, 'source' => CalendarSource::Admin])->save();

        AuditLog::record('calendar.update', null, [
            'date' => $date,
            'old' => $old,
            'new' => $day->only('is_school_day', 'label'),
        ]);

        return $day;
    }

    // Swaps in the state's public holidays from database/data/holidays.php. Days an admin edited stay as they are.
    public static function importHolidays(State $state): void
    {
        $holidays = collect(require database_path('data/holidays.php'))
            ->flatMap(fn(array $states) => $states[$state->value] ?? []);

        DB::transaction(function () use ($holidays) {
            static::where('source', CalendarSource::Auto)->delete();

            static::insert($holidays
                ->except(static::where('source', CalendarSource::Admin)->pluck('date')->all())
                ->map(fn(string $label, string $date) => [
                    'date' => $date,
                    'is_school_day' => false,
                    'label' => $label,
                    'source' => CalendarSource::Auto->value,
                ])
                ->values()
                ->all());
        });
    }
}
