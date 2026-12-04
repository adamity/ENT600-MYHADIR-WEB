<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrolment extends Model
{
    protected $fillable = ['student_id', 'classroom_id', 'academic_year', 'joined_on', 'left_on'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    // School years run January to December, so a date's calendar year is its academic year.
    public function scopeActiveOn(Builder $query, string $date): void
    {
        $query->where('academic_year', (int) substr($date, 0, 4))
            ->where('joined_on', '<=', $date)
            ->where(fn(Builder $query) => $query->whereNull('left_on')->orWhere('left_on', '>=', $date));
    }

    public function isActiveOn(string $date): bool
    {
        return (int) $this->academic_year === (int) substr($date, 0, 4)
            && $this->joined_on <= $date
            && ($this->left_on === null || $this->left_on >= $date);
    }
}
