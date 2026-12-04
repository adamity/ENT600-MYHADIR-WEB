<?php

namespace Database\Seeders;

use App\Enums\CalendarSource;
use App\Models\CalendarDay;
use Illuminate\Database\Seeder;

class CalendarSeeder extends Seeder
{
    // Selangor public holidays 2026, from publicholidays.com.my (official list: kabinet.gov.my).
    private const HOLIDAYS = [
        '2026-01-01' => "New Year's Day",
        '2026-02-01' => 'Thaipusam',
        '2026-02-02' => 'Thaipusam holiday',
        '2026-02-17' => 'Chinese New Year',
        '2026-02-18' => 'Chinese New Year holiday',
        '2026-03-07' => 'Nuzul Al-Quran',
        '2026-03-20' => 'Hari Raya Aidilfitri holiday',
        '2026-03-21' => 'Hari Raya Aidilfitri',
        '2026-03-22' => 'Hari Raya Aidilfitri holiday',
        '2026-03-23' => 'Hari Raya Aidilfitri holiday',
        '2026-05-01' => 'Labour Day',
        '2026-05-27' => 'Hari Raya Haji',
        '2026-05-31' => 'Wesak Day',
        '2026-06-01' => "Agong's Birthday",
        '2026-06-02' => 'Wesak Day holiday',
        '2026-06-17' => 'Awal Muharram',
        '2026-08-25' => "Prophet Muhammad's Birthday",
        '2026-08-31' => 'Merdeka Day',
        '2026-09-16' => 'Malaysia Day',
        '2026-11-08' => 'Deepavali',
        '2026-11-09' => 'Deepavali holiday',
        '2026-12-11' => "Sultan of Selangor's Birthday",
        '2026-12-25' => 'Christmas Day',
    ];

    // Only holidays need rows: a date with no row counts as a school day on Mon to Fri.
    // Running this again never overwrites a day an admin has edited.
    public function run(): void
    {
        $editedByAdmin = CalendarDay::where('source', CalendarSource::Admin)->pluck('date')->all();

        $rows = collect(self::HOLIDAYS)
            ->except($editedByAdmin)
            ->map(fn(string $label, string $date) => [
                'date' => $date,
                'is_school_day' => false,
                'label' => $label,
                'source' => CalendarSource::Auto->value,
            ])
            ->values()
            ->all();

        CalendarDay::upsert($rows, ['date'], ['is_school_day', 'label', 'source']);
    }
}
