<?php

namespace App\Models;

use App\Enums\AttendanceMethod;
use App\Enums\AttendanceStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Attendance extends Model
{
    protected $fillable = ['student_id', 'date', 'status', 'checked_in_at', 'method', 'reason', 'recorded_by'];

    protected function casts(): array
    {
        return [
            'status' => AttendanceStatus::class,
            'method' => AttendanceMethod::class,
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    // Late is decided once, at check-in, so changing the cutoff later never rewrites history.
    public static function statusAt(string $time): AttendanceStatus
    {
        return substr($time, 0, 5) > Setting::lateCutoff() ? AttendanceStatus::Late : AttendanceStatus::Present;
    }

    // Plain absence is never stored: an enrolled pupil with no row on a school day is
    // absent once the day is over, and "not yet" while it is still today.
    public static function missingStatus(string $date): ?string
    {
        $today = today()->toDateString();

        return match (true) {
            $date < $today => AttendanceStatus::Absent->value,
            $date === $today => 'not_yet',
            default => null,
        };
    }

    public static function clock(?string $time): string
    {
        return $time ? Carbon::parse($time)->format('g:i A') : '';
    }

    public static function dayEntry(?self $attendance, ?string $missingStatus): array
    {
        return [
            'status' => $attendance?->status->value ?? $missingStatus,
            'checked_in_at' => $attendance?->checked_in_at,
            'method' => $attendance?->method->value,
            'reason' => $attendance?->reason,
            'attendance_id' => $attendance?->id,
        ];
    }
}
