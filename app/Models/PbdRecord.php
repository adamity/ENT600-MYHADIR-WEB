<?php

namespace App\Models;

use App\Enums\PbdPeriod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PbdRecord extends Model
{
    protected $fillable = ['student_id', 'subject_id', 'academic_year', 'period', 'tp_level', 'comment', 'recorded_by'];

    protected function casts(): array
    {
        return [
            'period' => PbdPeriod::class,
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
