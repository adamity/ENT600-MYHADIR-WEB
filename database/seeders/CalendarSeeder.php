<?php

namespace Database\Seeders;

use App\Models\CalendarDay;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class CalendarSeeder extends Seeder
{
    // Public holidays of the school's state, from database/data/holidays.php.
    // Running this again never overwrites a day an admin has edited.
    public function run(): void
    {
        CalendarDay::importHolidays(Setting::state());
    }
}
