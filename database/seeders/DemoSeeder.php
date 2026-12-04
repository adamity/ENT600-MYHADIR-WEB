<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Activity;
use App\Models\Attendance;
use App\Models\CalendarDay;
use App\Models\Classroom;
use App\Models\PbdRecord;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    private const AISYAH = 'Nur Aisyah binti Ahmad';

    private const TEACHERS = [
        4 => ['Pn. Rohana binti Yusof', 'rohana@myhadir.test'],
        5 => ['Pn. Lee Mei Ling', 'lee@myhadir.test'],
        6 => ['En. Faiz bin Rahman', 'faiz@myhadir.test'],
    ];

    // Aisyah comes first so she gets S2026-0412, the number on the concept card.
    private const PUPILS = [
        4 => [
            'Nur Aisyah binti Ahmad',
            'Ahmad Faris bin Zaki',
            'Kavitha a/p Ravi',
            'Siti Hajar binti Kamal',
            'Muhammad Danish bin Rosli',
            'Lim Wei Jie',
            'Tan Jia Hui',
            'Nurul Izzah binti Hamzah',
            'Arjun a/l Suresh',
            'Adam Haziq bin Kamarul',
        ],
        5 => [
            'Muhammad Hafiz bin Azman',
            'Wong Kai Xin',
            'Priya a/p Ganesan',
            'Nur Alya binti Rahim',
            'Chong Wei Ming',
            'Aiman Hakimi bin Shahrul',
            'Siti Aleeya binti Faizal',
            'Darshan a/l Kumar',
            'Ong Yi Ting',
            'Irfan Danial bin Hakim',
        ],
        6 => [
            'Muhammad Amir bin Ahmad',
            'Nur Hidayah binti Saiful',
            'Lee Jun Hao',
            'Thivya a/p Rajan',
            'Haikal bin Roslan',
            'Chan Mei Qi',
            'Puteri Balqis binti Norazman',
            'Vikram a/l Selvam',
            'Khairul Anwar bin Hisham',
            'Goh Shu Fen',
        ],
    ];

    private const FAMILIES = [
        ['Ahmad bin Ismail', 'ahmad@myhadir.test', 'father', [self::AISYAH, 'Muhammad Amir bin Ahmad']],
        ['Zainab binti Omar', 'zainab@myhadir.test', 'mother', [self::AISYAH, 'Muhammad Amir bin Ahmad']],
        ['Kamal bin Osman', 'kamal@myhadir.test', 'father', ['Siti Hajar binti Kamal']],
        ['Ravi a/l Muthu', 'ravi@myhadir.test', 'father', ['Kavitha a/p Ravi']],
        ['Lim Chee Keong', 'lim@myhadir.test', 'father', ['Lim Wei Jie']],
    ];

    private const SUBJECTS = ['Bahasa Melayu', 'Bahasa Inggeris', 'Matematik', 'Sains', 'Sejarah'];

    // [mid_year, end_year]; end of year matches the concept parent screen.
    private const AISYAH_PBD = [
        'Bahasa Melayu' => [3, 4],
        'Bahasa Inggeris' => [4, 5],
        'Matematik' => [4, 4],
        'Sains' => [3, 3],
        'Sejarah' => [3, 4],
    ];

    private const ABSENCE_REASONS = ['MC', 'Fever', 'Family matter', 'Hospital appointment'];

    public function run(): void
    {
        // Same "random" TP levels and attendance on every seed, so rehearsals look the same.
        mt_srand(2026);

        $password = Hash::make('password');

        $teachers = [];
        foreach (self::TEACHERS as $grade => [$name, $email]) {
            $teachers[$grade] = User::create(['name' => $name, 'email' => $email, 'password' => $password, 'role' => Role::Teacher]);
        }

        $pupils = $this->pupils($teachers);

        foreach (self::FAMILIES as [$name, $email, $relationship, $children]) {
            $parent = User::create(['name' => $name, 'email' => $email, 'password' => $password, 'role' => Role::Parent]);

            foreach ($children as $child) {
                $parent->children()->attach($pupils[$child]['student'], ['relationship' => $relationship]);
            }
        }

        $this->pbd($pupils);
        $this->activities($pupils, $teachers);
        $this->attendance($pupils);
    }

    /**
     * @param  array<int, User>  $teachers
     * @return array<string, array{student: Student, teacher_id: int}>
     */
    private function pupils(array $teachers): array
    {
        $pupils = [];
        $number = 412;

        foreach (self::PUPILS as $grade => $names) {
            $thisYear = Classroom::create(['name' => "{$grade} Bestari", 'grade' => $grade, 'academic_year' => 2026, 'class_teacher_id' => $teachers[$grade]->id]);
            $lastYear = Classroom::create(['name' => ($grade - 1) . ' Bestari', 'grade' => $grade - 1, 'academic_year' => 2025, 'class_teacher_id' => $teachers[$grade]->id]);

            foreach ($names as $name) {
                $studentNo = sprintf('S2026-%04d', $number++);

                $student = Student::create([
                    'student_no' => $studentNo,
                    'name' => $name,
                    // Fixed per pupil so printed demo cards keep working after a re-seed.
                    'qr_token' => $name === self::AISYAH ? '7F3K9QX2' : Str::upper(substr(sha1("myhadir-demo-{$studentNo}"), 0, 8)),
                ]);

                $student->enrolments()->createMany([
                    ['classroom_id' => $lastYear->id, 'academic_year' => 2025, 'joined_on' => '2025-02-17'],
                    ['classroom_id' => $thisYear->id, 'academic_year' => 2026, 'joined_on' => '2026-01-12'],
                ]);

                $pupils[$name] = ['student' => $student, 'teacher_id' => $teachers[$grade]->id];
            }
        }

        return $pupils;
    }

    private function pbd(array $pupils): void
    {
        $subjects = collect(self::SUBJECTS)->map(fn(string $name) => Subject::create(['name' => $name]));

        $rows = [];
        foreach ($pupils as $name => ['student' => $student, 'teacher_id' => $teacherId]) {
            foreach ($subjects as $subject) {
                $mid = mt_rand(2, 5);
                $end = min(6, $mid + mt_rand(0, 1));

                if ($name === self::AISYAH) {
                    [$mid, $end] = self::AISYAH_PBD[$subject->name];
                }

                foreach (['mid_year' => [$mid, '2026-06-12 14:00:00'], 'end_year' => [$end, '2026-11-10 14:00:00']] as $period => [$tp, $at]) {
                    $rows[] = [
                        'student_id' => $student->id,
                        'subject_id' => $subject->id,
                        'academic_year' => 2026,
                        'period' => $period,
                        'tp_level' => $tp,
                        'comment' => null,
                        'recorded_by' => $teacherId,
                        'created_at' => $at,
                        'updated_at' => $at,
                    ];
                }
            }
        }

        PbdRecord::insert($rows);
    }

    private function activities(array $pupils, array $teachers): void
    {
        $activities = [
            ['Pertandingan Pidato', 'district', '2026-11-05', 4, [self::AISYAH => '2nd place', 'Thivya a/p Rajan' => null]],
            ['Kuiz Matematik', 'district', '2026-09-24', 5, ['Chong Wei Ming' => '3rd place', 'Priya a/p Ganesan' => null]],
            ['Hari Sukan Sekolah', 'school', '2026-08-08', 6, [
                'Haikal bin Roslan' => '1st place, 100m',
                'Muhammad Amir bin Ahmad' => '2nd place, 100m',
                'Wong Kai Xin' => '1st place, long jump',
                'Ahmad Faris bin Zaki' => null,
                'Arjun a/l Suresh' => null,
            ]],
        ];

        foreach ($activities as [$title, $level, $heldOn, $grade, $participants]) {
            $activity = Activity::create(['title' => $title, 'level' => $level, 'held_on' => $heldOn, 'created_by' => $teachers[$grade]->id]);

            foreach ($participants as $name => $achievement) {
                $activity->students()->attach($pupils[$name]['student'], ['achievement' => $achievement]);
            }
        }
    }

    // The last 30 school days before today. Today stays empty for the live demo.
    private function attendance(array $pupils): void
    {
        $days = collect(CalendarDay::schoolDayMap(today()->subDays(70)->toDateString(), today()->subDay()->toDateString()))
            ->filter()
            ->keys()
            ->slice(-30)
            ->values();
        $lastDay = $days->last();

        // [checked_in_at, method, reason] for days the concept screens show, when they fall in range.
        $fixed = [
            self::AISYAH => [
                '2026-11-11' => [null, 'manual', 'MC'],
                '2026-11-12' => ['07:39:00', 'qr', null],
            ],
            'Muhammad Amir bin Ahmad' => [$lastDay => ['07:52:00', 'manual', 'Forgot card']],
            'Siti Hajar binti Kamal' => [$lastDay => [null, 'manual', 'MC']],
        ];

        $rows = [];
        foreach ($pupils as $name => ['student' => $student, 'teacher_id' => $teacherId]) {
            foreach ($days as $date) {
                $day = $fixed[$name][$date] ?? $this->randomDay($name === self::AISYAH);

                if ($day === null) {
                    continue;
                }

                [$time, $method, $reason] = $day;
                $at = $date . ' ' . ($time ?? '07:35:00');

                $rows[] = [
                    'student_id' => $student->id,
                    'date' => $date,
                    'status' => $time ? Attendance::statusAt($time)->value : 'absent',
                    'checked_in_at' => $time,
                    'method' => $method,
                    'reason' => $reason,
                    'recorded_by' => $teacherId,
                    'created_at' => $at,
                    'updated_at' => $at,
                ];
            }
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            Attendance::insert($chunk);
        }

        $this->auditLog($pupils, $lastDay);
    }

    // Mostly present, some late, a few absent (with a reason, or plain with no row), a few forgotten cards.
    private function randomDay(bool $alwaysOnTime): ?array
    {
        $roll = $alwaysOnTime ? 100 : mt_rand(1, 100);

        return match (true) {
            $roll <= 3 => [null, 'manual', self::ABSENCE_REASONS[mt_rand(0, count(self::ABSENCE_REASONS) - 1)]],
            $roll <= 5 => null,
            $roll <= 14 => [$this->timeBetween('07:31:00', '07:55:59'), 'qr', null],
            $roll <= 17 => [$this->timeBetween('07:00:00', '07:45:59'), 'manual', 'Forgot card'],
            default => [$this->timeBetween('06:45:00', '07:30:59'), 'qr', null],
        };
    }

    private function timeBetween(string $from, string $to): string
    {
        return gmdate('H:i:s', mt_rand(strtotime("1970-01-01 {$from} UTC"), strtotime("1970-01-01 {$to} UTC")));
    }

    // Every seeded manual entry gets its audit row, plus the QR reissue from the concept screen.
    // Inserted oldest first so the audit log reads in time order.
    private function auditLog(array $pupils, string $lastDay): void
    {
        $attendanceType = (new Attendance)->getMorphClass();

        $rows = Attendance::where('method', 'manual')->get()->map(fn(Attendance $attendance) => [
            'user_id' => $attendance->recorded_by,
            'action' => 'attendance.manual',
            'auditable_type' => $attendanceType,
            'auditable_id' => $attendance->id,
            'changes' => json_encode($attendance->only('status', 'checked_in_at', 'reason')),
            'created_at' => $attendance->created_at->toDateTimeString(),
        ]);

        $lim = $pupils['Lim Wei Jie']['student'];
        $rows->push([
            'user_id' => User::where('role', Role::Admin)->value('id'),
            'action' => 'student.qr_reissue',
            'auditable_type' => $lim->getMorphClass(),
            'auditable_id' => $lim->id,
            'changes' => json_encode(['old' => 'K7M2Q9XT', 'new' => $lim->qr_token]),
            'created_at' => "{$lastDay} 10:05:00",
        ]);

        DB::table('audit_logs')->insert($rows->sortBy('created_at')->values()->all());
    }
}
