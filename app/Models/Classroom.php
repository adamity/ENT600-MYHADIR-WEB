<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classroom extends Model
{
    protected $fillable = ['name', 'grade', 'academic_year', 'class_teacher_id'];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'class_teacher_id');
    }

    public function enrolments(): HasMany
    {
        return $this->hasMany(Enrolment::class);
    }

    public function scopeForYear(Builder $query, int $year): void
    {
        $query->where('academic_year', $year)->orderBy('grade')->orderBy('name');
    }

    // One class on one day, as the teacher's screen shows it: Present, Late, Absent, Not yet.
    public function daySheet(string $date): array
    {
        $enrolments = $this->enrolments()->activeOn($date)->with('student:id,name,student_no')->get();
        $records = Attendance::where('date', $date)
            ->whereIn('student_id', $enrolments->pluck('student_id'))
            ->get()
            ->keyBy('student_id');

        $isSchoolDay = CalendarDay::isSchoolDay($date);
        $missing = $isSchoolDay ? Attendance::missingStatus($date) : null;

        $pupils = $enrolments
            ->map(fn($enrolment) => [
                'student' => $enrolment->student,
                ...Attendance::dayEntry($records->get($enrolment->student_id), $missing),
            ])
            ->sortBy('student.name')
            ->values();

        $counts = $pupils->countBy('status');

        return [
            'date' => $date,
            'is_school_day' => $isSchoolDay,
            'late_cutoff' => Setting::lateCutoff(),
            'counts' => [
                'present' => $counts['present'] ?? 0,
                'late' => $counts['late'] ?? 0,
                'absent' => $counts['absent'] ?? 0,
                'not_yet' => $counts['not_yet'] ?? 0,
            ],
            'pupils' => $pupils,
        ];
    }
}
