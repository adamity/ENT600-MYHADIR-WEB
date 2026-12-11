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
use App\Models\Teaching;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    private const AISYAH = 'Nur Aisyah binti Ahmad';

    private const PJPK = 'Pendidikan Jasmani dan Pendidikan Kesihatan (PJPK)';

    private const SUBJECTS = [
        'Bahasa Melayu', 'Bahasa Inggeris', 'Matematik', 'Sains', 'Pendidikan Islam', 'Pendidikan Moral', 'Sejarah',
        'Pendidikan Seni Visual', 'Pendidikan Muzik', self::PJPK,
    ];

    private const CLASSES = ['A' => 'Amanah', 'B' => 'Bestari', 'C' => 'Cemerlang', 'D' => 'Dedikasi'];

    // Seven teachers a year, the same plan for Years 1 to 6: [class teacher of, [subject => classes it is taught in]].
    // At rough KSSR loads per class (BM and BI 10 periods a week, Matematik and Pendidikan Islam 6, Pendidikan Moral 4,
    // Sains and PJPK 3, Sejarah and PSV 2, Muzik 1) each teacher has 22 to 30 periods, so 24 classes need 42 teachers.
    // Every class teacher teaches in their own class. Sejarah starts in Year 4.
    private const STAFFING = [
        ['B', ['Bahasa Melayu' => 'AB', 'Pendidikan Seni Visual' => 'ABCD']],
        ['A', ['Bahasa Inggeris' => 'AB', self::PJPK => 'AB']],
        ['C', ['Bahasa Melayu' => 'CD', self::PJPK => 'CD']],
        ['D', ['Bahasa Inggeris' => 'CD', 'Pendidikan Muzik' => 'ABCD', 'Sejarah' => 'CD']],
        [null, ['Matematik' => 'ABCD', 'Sains' => 'AB']],
        [null, ['Pendidikan Islam' => 'ABCD', 'Sejarah' => 'AB']],
        [null, ['Pendidikan Moral' => 'ABCD', 'Sains' => 'CD']],
    ];

    // [name, login] for each year in STAFFING order. Rohana, Lee and Faiz teach 4, 5 and 6 Bestari, the classes the demo uses.
    private const TEACHERS = [
        1 => [
            ['Pn. Noraini binti Hassan', 'noraini'], ['Cik Tan Hui Ling', 'tan'], ['Pn. Suraya binti Mokhtar', 'suraya'],
            ['Pn. Kalaivani a/p Subramaniam', 'kalaivani'], ['En. Azlan bin Ishak', 'azlan'],
            ['Ustazah Rosmah binti Yaacob', 'rosmah'], ['Pn. Wong Siew Lan', 'wong'],
        ],
        2 => [
            ['Pn. Haslinda binti Omar', 'haslinda'], ['Cik Nurul Ain binti Salleh', 'nurulain'], ['En. Shahrizal bin Kassim', 'shahrizal'],
            ['Pn. Chong Pei Yee', 'chong'], ['Pn. Zuraidah binti Jaafar', 'zuraidah'],
            ['Ustaz Mohd Khairi bin Abdullah', 'khairi'], ['En. Muthusamy a/l Velu', 'muthusamy'],
        ],
        3 => [
            ['Pn. Faridah binti Rahmat', 'faridah'], ['Pn. Anitha a/p Krishnan', 'anitha'], ['Cik Syahirah binti Ramli', 'syahirah'],
            ['En. Ng Wei Kiat', 'ng'], ['Pn. Rozita binti Mansor', 'rozita'],
            ['Ustazah Hafizah binti Daud', 'hafizah'], ['Pn. Teh Bee Lian', 'teh'],
        ],
        4 => [
            ['Pn. Rohana binti Yusof', 'rohana'], ['Pn. Norhayati binti Zainal', 'norhayati'], ['En. Kamarulzaman bin Hamid', 'kamarulzaman'],
            ['Cik Priyanka a/p Raman', 'priyanka'], ['En. Ong Kok Leong', 'ong'],
            ['Ustaz Ahmad Rizal bin Mahmud', 'rizal'], ['Pn. Saraswathy a/p Muniandy', 'saraswathy'],
        ],
        5 => [
            ['Pn. Lee Mei Ling', 'lee'], ['Pn. Azizah binti Ibrahim', 'azizah'], ['En. Hafiz bin Sulaiman', 'hafiz'],
            ['Pn. Yap Swee Mei', 'yap'], ['Cik Nadia binti Hashim', 'nadia'],
            ['Ustazah Mardhiah binti Yusoff', 'mardhiah'], ['En. Rajendran a/l Pillai', 'rajendran'],
        ],
        6 => [
            ['En. Faiz bin Rahman', 'faiz'], ['Pn. Juliana binti Abu Bakar', 'juliana'], ['Pn. Goh Lay Hoon', 'goh'],
            ['En. Zulkifli bin Aziz', 'zulkifli'], ['Pn. Shanti a/p Govindasamy', 'shanti'],
            ['Ustaz Hairul Nizam bin Yahya', 'hairul'], ['Pn. Chan Siew Ping', 'chan'],
        ],
    ];

    // The pupils the concept screens and activities name, all in the Bestari classes. Aisyah comes first so she gets
    // S2026-0412, the number on the concept card.
    private const NAMED_PUPILS = [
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

    // [mid_year, end_year]; end of year matches the concept parent screen.
    private const AISYAH_PBD = [
        'Bahasa Melayu' => [3, 4],
        'Bahasa Inggeris' => [4, 5],
        'Matematik' => [4, 4],
        'Sains' => [3, 3],
        'Sejarah' => [3, 4],
    ];

    // [title, level, date, organiser's login, years, how many pupils to pick, achievements in finishing order, named pupils].
    private const ACTIVITIES = [
        ['Kem Kepimpinan Pengawas', 'school', '2026-02-27', 'zulkifli', [5, 6], 12, [], []],
        ['Pertandingan Bercerita', 'school', '2026-03-19', 'faridah', [1, 2, 3], 8, ['1st place', '2nd place', '3rd place'], []],
        ['Larian Merentas Desa', 'school', '2026-04-23', 'juliana', [4, 5, 6], 30, ['1st place', '2nd place', '3rd place'], []],
        ['MSSD Olahraga', 'district', '2026-05-14', 'goh', [4, 5, 6], 8, ['1st place, 100m', '2nd place, long jump', '3rd place, 200m'], []],
        ['Pertandingan Tilawah Al-Quran', 'district', '2026-06-18', 'hairul', [], 0, [], [
            'Nurul Izzah binti Hamzah' => '2nd place',
            'Khairul Anwar bin Hisham' => null,
        ]],
        ['Spelling Bee', 'school', '2026-07-09', 'azizah', [3, 4, 5, 6], 10, ['1st place', '2nd place', '3rd place'], []],
        ['Pertandingan Catur', 'district', '2026-07-30', 'ong', [4, 5, 6], 4, ['5th place'], []],
        ['Hari Sukan Sekolah', 'school', '2026-08-08', 'faiz', [1, 2, 3, 4, 5, 6], 20, [], [
            'Haikal bin Roslan' => '1st place, 100m',
            'Muhammad Amir bin Ahmad' => '2nd place, 100m',
            'Wong Kai Xin' => '1st place, long jump',
            'Ahmad Faris bin Zaki' => null,
            'Arjun a/l Suresh' => null,
        ]],
        ['Olimpiad Matematik Kebangsaan', 'national', '2026-08-22', 'shanti', [6], 2, ['Bronze medal'], []],
        ['Kuiz Matematik', 'district', '2026-09-24', 'nadia', [], 0, [], ['Chong Wei Ming' => '3rd place', 'Priya a/p Ganesan' => null]],
        ['Pertandingan Mewarna', 'school', '2026-10-08', 'noraini', [1, 2, 3], 15, ['1st place', '2nd place', '3rd place'], []],
        ['Karnival Sains', 'state', '2026-10-22', 'rajendran', [5, 6], 4, ['Gold award', 'Silver award'], []],
        ['Pertandingan Pidato', 'district', '2026-11-05', 'rohana', [], 0, [], [self::AISYAH => '2nd place', 'Thivya a/p Rajan' => null]],
    ];

    private const ABSENCE_REASONS = ['MC', 'Fever', 'Family matter', 'Hospital appointment'];

    private const MALAY_BOYS = [
        'Muhammad Adam', 'Muhammad Aiman', 'Ahmad Danish', 'Aqil', 'Arif', 'Amirul Hakim', 'Faris', 'Hafiy', 'Harith', 'Hazim',
        'Irfan', 'Luqman', 'Naufal', 'Rayyan', 'Syafiq', 'Umar', 'Zarif', 'Zikri', 'Akmal', 'Ammar', 'Danial', 'Firdaus',
        'Izzat', 'Mikhail', 'Nabil', 'Qayyum', 'Razin', 'Syahmi', 'Yusuf', 'Zafran',
    ];

    private const MALAY_GIRLS = [
        'Aleesya', 'Alya Maisarah', 'Amani', 'Aqilah', 'Batrisyia', 'Damia', 'Dhia Zahra', 'Farah', 'Hana', 'Humaira',
        'Insyirah', 'Irdina', 'Khadijah', 'Maryam', 'Nadhirah', 'Nur Qistina', 'Nur Iman', 'Nurul Huda', 'Qaisara', 'Raihana',
        'Safiyya', 'Sofea', 'Syifa', 'Wardah', 'Yasmin', 'Zahra', 'Zulaikha', 'Adriana', 'Izzah', 'Sumayyah',
    ];

    private const MALAY_MEN = [
        'Azman', 'Rosli', 'Hamzah', 'Kamarul', 'Shahrul', 'Faizal', 'Hakim', 'Saiful', 'Roslan', 'Hisham', 'Zaki', 'Rahim',
        'Ismail', 'Ibrahim', 'Hassan', 'Zulkifli', 'Razak', 'Hashim', 'Azhar', 'Jamal', 'Mustafa', 'Nizam', 'Rizal',
        'Sulaiman', 'Fauzi', 'Halim', 'Idris', 'Mazlan', 'Rahman', 'Shamsul', 'Yazid', 'Zainal', 'Amran', 'Badrul',
        'Johari', 'Kamil', 'Osman', 'Rashid', 'Syukri', 'Yusri',
    ];

    private const MALAY_WOMEN = [
        'Aminah', 'Faridah', 'Hasnah', 'Kartini', 'Latifah', 'Mariam', 'Norliza', 'Rohani', 'Rosnah', 'Salmah',
        'Siti Aishah', 'Suhaila', 'Zaleha', 'Zuraini', 'Nor Azura', 'Haslina', 'Rafidah', 'Noor Hayati',
    ];

    private const CHINESE_SURNAMES = [
        'Tan', 'Lee', 'Wong', 'Ng', 'Chong', 'Ong', 'Goh', 'Chan', 'Teh', 'Yap', 'Low', 'Lau', 'Cheah', 'Khoo', 'Ho',
        'Chin', 'Liew', 'Foo', 'Koh',
    ];

    private const CHINESE_BOYS = [
        'Wei Jie', 'Jun Hao', 'Wei Ming', 'Zi Xuan', 'Jia Le', 'Hao Ran', 'Zhi Hao', 'Kai Wen', 'Yong Sheng', 'Zi Yang',
        'Jian Hong', 'Wei Lun', 'Yi Xiang', 'Jun Wei',
    ];

    private const CHINESE_GIRLS = [
        'Jia Hui', 'Kai Xin', 'Yi Ting', 'Mei Qi', 'Shu Fen', 'Xin Yi', 'Yu Xuan', 'Jing Yi', 'Wen Xuan', 'Rui En',
        'Jia Ying', 'Chen Xi', 'Hui Min', 'Ee Lyn', 'Sze Ying',
    ];

    private const CHINESE_MEN = ['Chee Keong', 'Kok Wai', 'Boon Hock', 'Wai Kit', 'Chun Hong', 'Seng Huat', 'Kian Meng', 'Yew Leong', 'Soon Lee', 'Teck Seng'];

    private const CHINESE_WOMEN = ['Mei Ling', 'Siew Lan', 'Pei Yee', 'Lay Hoon', 'Bee Lian', 'Swee Mei', 'Siew Ping', 'Hui Ling', 'Ai Ling', 'Poh Choo'];

    private const INDIAN_BOYS = [
        'Arjun', 'Darshan', 'Vikram', 'Kavin', 'Harish', 'Pravin', 'Sanjay', 'Tharun', 'Rishi', 'Nithish', 'Dinesh', 'Gokul',
        'Kishore', 'Mugilan', 'Rohan', 'Sharvin', 'Yuvan', 'Jeevan',
    ];

    private const INDIAN_GIRLS = [
        'Priya', 'Thivya', 'Harini', 'Divya', 'Keerthana', 'Nila', 'Shalini', 'Tharshini', 'Yashini', 'Pavithra', 'Sanjana',
        'Kaviya', 'Dharshini', 'Ishwarya', 'Lavanya', 'Meera', 'Nandhini', 'Vaishnavi',
    ];

    private const INDIAN_MEN = [
        'Ravi', 'Suresh', 'Ganesan', 'Kumar', 'Rajan', 'Selvam', 'Muthu', 'Krishnan', 'Ramasamy', 'Subramaniam', 'Arumugam',
        'Murugan', 'Raju', 'Sivakumar', 'Maniam', 'Nathan', 'Velu', 'Gopal', 'Balan', 'Sundram',
    ];

    private const INDIAN_WOMEN = ['Kamala', 'Lakshmi', 'Malathi', 'Parvathy', 'Rani', 'Sarojini', 'Shanthi', 'Thilaga', 'Uma', 'Vasanthi'];

    public function run(): void
    {
        // Same "random" names, class sizes, TP levels and attendance on every seed, so rehearsals look the same.
        mt_srand(2026);

        $password = Hash::make('password');
        $subjects = collect(self::SUBJECTS)->mapWithKeys(fn(string $name) => [$name => Subject::create(['name' => $name])]);
        $teachers = $this->teachers($password);
        $pupils = $this->pupils($this->classes($teachers, $subjects));

        $this->parents($pupils, $password);
        $this->pbd($pupils, $subjects);
        $this->activities($pupils, $teachers);
        $this->attendance($pupils);
    }

    /** @return array<string, User> keyed by login */
    private function teachers(string $password): array
    {
        $teachers = [];

        foreach (self::TEACHERS as $staff) {
            foreach ($staff as [$name, $login]) {
                $teachers[$login] = User::create(['name' => $name, 'email' => "{$login}@myhadir.test", 'password' => $password, 'role' => Role::Teacher]);
            }
        }

        return $teachers;
    }

    // This year's classes with their subject teachers, plus last year's (one year lower, same teacher) to show history.
    /** @return array<int, array<string, array{now: Classroom, before: ?Classroom}>> */
    private function classes(array $teachers, Collection $subjects): array
    {
        $classes = [];
        $classTeacherSlot = array_flip(array_filter(array_column(self::STAFFING, 0)));

        foreach (self::TEACHERS as $grade => $staff) {
            $team = array_map(fn(array $teacher) => $teachers[$teacher[1]], $staff);

            foreach (self::CLASSES as $letter => $name) {
                $classTeacherId = $team[$classTeacherSlot[$letter]]->id;
                $classes[$grade][$letter] = [
                    'now' => Classroom::create(['name' => "{$grade} {$name}", 'grade' => $grade, 'academic_year' => 2026, 'class_teacher_id' => $classTeacherId]),
                    'before' => $grade > 1
                        ? Classroom::create(['name' => ($grade - 1) . " {$name}", 'grade' => $grade - 1, 'academic_year' => 2025, 'class_teacher_id' => $classTeacherId])
                        : null,
                ];
            }

            foreach (self::STAFFING as $slot => [, $load]) {
                foreach ($load as $subject => $letters) {
                    if ($subject === 'Sejarah' && $grade < 4) {
                        continue;
                    }

                    foreach (str_split($letters) as $letter) {
                        Teaching::create([
                            'classroom_id' => $classes[$grade][$letter]['now']->id,
                            'subject_id' => $subjects[$subject]->id,
                            'teacher_id' => $team[$slot]->id,
                        ]);
                    }
                }
            }
        }

        return $classes;
    }

    /** @return array<string, array{student: Student, classroom: Classroom}> */
    private function pupils(array $classes): array
    {
        $pupils = [];
        $number = 412;

        // Named pupils first, so they keep the student numbers and QR tokens of demo cards printed before.
        foreach (self::NAMED_PUPILS as $grade => $names) {
            foreach ($names as $name) {
                $pupils[$name] = $this->enrol($name, $number++, $classes[$grade]['B']);
            }
        }

        foreach ($classes as $byLetter) {
            foreach ($byLetter as $class) {
                $size = mt_rand(10, 15);

                for ($count = collect($pupils)->where('classroom.id', $class['now']->id)->count(); $count < $size; $count++) {
                    do {
                        $name = $this->pupilName();
                    } while (isset($pupils[$name]));

                    $pupils[$name] = $this->enrol($name, $number++, $class);
                }
            }
        }

        return $pupils;
    }

    private function enrol(string $name, int $number, array $class): array
    {
        $studentNo = sprintf('S2026-%04d', $number);

        $student = Student::create([
            'student_no' => $studentNo,
            'name' => $name,
            // Fixed per pupil so printed demo cards keep working after a re-seed.
            'qr_token' => $name === self::AISYAH ? '7F3K9QX2' : Str::upper(substr(sha1("myhadir-demo-{$studentNo}"), 0, 8)),
        ]);

        if ($class['before']) {
            $student->enrolments()->create(['classroom_id' => $class['before']->id, 'academic_year' => 2025, 'joined_on' => '2025-02-17']);
        }

        $student->enrolments()->create(['classroom_id' => $class['now']->id, 'academic_year' => 2026, 'joined_on' => '2026-01-12']);

        return ['student' => $student, 'classroom' => $class['now']];
    }

    // Roughly a Selangor national school: mostly Malay pupils, some Chinese and Indian.
    private function pupilName(): string
    {
        $boy = mt_rand(0, 1) === 1;
        $roll = mt_rand(1, 100);

        return match (true) {
            $roll <= 70 => $this->pick($boy ? self::MALAY_BOYS : self::MALAY_GIRLS) . ($boy ? ' bin ' : ' binti ') . $this->pick(self::MALAY_MEN),
            $roll <= 85 => $this->pick(self::CHINESE_SURNAMES) . ' ' . $this->pick($boy ? self::CHINESE_BOYS : self::CHINESE_GIRLS),
            default => $this->pick($boy ? self::INDIAN_BOYS : self::INDIAN_GIRLS) . ($boy ? ' a/l ' : ' a/p ') . $this->pick(self::INDIAN_MEN),
        };
    }

    // The concept-screen families as they are; every other pupil gets one parent account, usually the father.
    private function parents(array $pupils, string $password): void
    {
        $linked = [];

        foreach (self::FAMILIES as [$name, $email, $relationship, $children]) {
            $parent = User::create(['name' => $name, 'email' => $email, 'password' => $password, 'role' => Role::Parent]);

            foreach ($children as $child) {
                $parent->children()->attach($pupils[$child]['student'], ['relationship' => $relationship]);
                $linked[$child] = true;
            }
        }

        $logins = [];

        foreach ($pupils as $name => ['student' => $student]) {
            if (isset($linked[$name])) {
                continue;
            }

            [$parentName, $relationship] = $this->parentOf($name);
            $login = Str::slug(Str::before($parentName, ' ')) . '.' . Str::slug(Str::afterLast($parentName, ' '));
            $logins[$login] = ($logins[$login] ?? 0) + 1;

            $parent = User::create([
                'name' => $parentName,
                'email' => $login . ($logins[$login] > 1 ? $logins[$login] : '') . '@myhadir.test',
                'password' => $password,
                'role' => Role::Parent,
            ]);
            $parent->children()->attach($student, ['relationship' => $relationship]);
        }
    }

    // The father's name follows the pupil's: "Aqil bin Zaki" is the son of Zaki, "Tan Jia Hui" the daughter of a Tan.
    private function parentOf(string $pupil): array
    {
        $mother = mt_rand(1, 4) === 1;

        if (preg_match('/ bin(?:ti)? (.+)$/', $pupil, $match)) {
            return $mother
                ? [$this->pick(self::MALAY_WOMEN) . ' binti ' . $this->pick(self::MALAY_MEN), 'mother']
                : ["{$match[1]} bin " . $this->pick(array_diff(self::MALAY_MEN, [$match[1]])), 'father'];
        }

        if (preg_match('/ a\/[lp] (.+)$/', $pupil, $match)) {
            return $mother
                ? [$this->pick(self::INDIAN_WOMEN) . ' a/p ' . $this->pick(self::INDIAN_MEN), 'mother']
                : ["{$match[1]} a/l " . $this->pick(array_diff(self::INDIAN_MEN, [$match[1]])), 'father'];
        }

        return $mother
            ? [$this->pick(self::CHINESE_SURNAMES) . ' ' . $this->pick(self::CHINESE_WOMEN), 'mother']
            : [Str::before($pupil, ' ') . ' ' . $this->pick(self::CHINESE_MEN), 'father'];
    }

    // Each pupil gets a TP for every subject their class takes, from the teacher who teaches it there.
    private function pbd(array $pupils, Collection $subjects): void
    {
        $names = $subjects->pluck('name', 'id');
        $teachings = Teaching::orderBy('subject_id')->get()->groupBy('classroom_id');
        $rows = [];

        foreach ($pupils as $name => ['student' => $student, 'classroom' => $classroom]) {
            // Muslim pupils take Pendidikan Islam, the others Pendidikan Moral.
            $skip = Str::contains($name, [' bin ', ' binti ']) ? 'Pendidikan Moral' : 'Pendidikan Islam';

            foreach ($teachings[$classroom->id] as $teaching) {
                $subject = $names[$teaching->subject_id];

                if ($subject === $skip) {
                    continue;
                }

                $mid = mt_rand(2, 5);
                $end = min(6, $mid + mt_rand(0, 1));

                if ($name === self::AISYAH && isset(self::AISYAH_PBD[$subject])) {
                    [$mid, $end] = self::AISYAH_PBD[$subject];
                }

                foreach (['mid_year' => [$mid, '2026-06-12 14:00:00'], 'end_year' => [$end, '2026-11-10 14:00:00']] as $period => [$tp, $at]) {
                    $rows[] = [
                        'student_id' => $student->id,
                        'subject_id' => $teaching->subject_id,
                        'academic_year' => 2026,
                        'period' => $period,
                        'tp_level' => $tp,
                        'comment' => null,
                        'recorded_by' => $teaching->teacher_id,
                        'created_at' => $at,
                        'updated_at' => $at,
                    ];
                }
            }
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            PbdRecord::insert($chunk);
        }
    }

    private function activities(array $pupils, array $teachers): void
    {
        foreach (self::ACTIVITIES as [$title, $level, $heldOn, $organiser, $years, $count, $achievements, $named]) {
            $activity = Activity::create(['title' => $title, 'level' => $level, 'held_on' => $heldOn, 'created_by' => $teachers[$organiser]->id]);

            $candidates = collect($pupils)
                ->filter(fn(array $pupil, string $name) => in_array($pupil['classroom']->grade, $years) && ! array_key_exists($name, $named))
                ->keys()
                ->all();
            $participants = $named;

            foreach ($this->pickSome($candidates, $count) as $place => $name) {
                $participants[$name] = $achievements[$place] ?? null;
            }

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
        foreach ($pupils as $name => ['student' => $student, 'classroom' => $classroom]) {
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
                    'recorded_by' => $classroom->class_teacher_id,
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

        foreach (array_chunk($rows->sortBy('created_at')->values()->all(), 500) as $chunk) {
            DB::table('audit_logs')->insert($chunk);
        }
    }

    private function pick(array $list): string
    {
        $list = array_values($list);

        return $list[mt_rand(0, count($list) - 1)];
    }

    // Distinct picks, in the order drawn.
    private function pickSome(array $list, int $count): array
    {
        $picked = [];

        while (count($picked) < min($count, count($list))) {
            $picked[$this->pick($list)] = true;
        }

        return array_keys($picked);
    }
}
