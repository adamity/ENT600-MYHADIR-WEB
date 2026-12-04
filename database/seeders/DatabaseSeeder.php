<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'school_name' => 'SK Seri Harapan',
            'current_year' => '2026',
            'late_cutoff' => '07:30',
            'state' => 'Selangor',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        User::updateOrCreate(
            ['email' => 'admin@myhadir.test'],
            ['name' => 'Admin', 'password' => 'password', 'role' => Role::Admin],
        );

        $this->call([
            CalendarSeeder::class,
            DemoSeeder::class,
        ]);
    }
}
