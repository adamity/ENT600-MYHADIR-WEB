<?php

namespace App\Models;

use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
            'is_active' => 'boolean',
        ];
    }

    public function classrooms(): HasMany
    {
        return $this->hasMany(Classroom::class, 'class_teacher_id');
    }

    public function teachings(): HasMany
    {
        return $this->hasMany(Teaching::class, 'teacher_id');
    }

    public function children(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'guardian_student')->withPivot('relationship');
    }

    public function deviceTokens(): HasMany
    {
        return $this->hasMany(DeviceToken::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    // Same rules as the lists: each model's visibleTo scope.
    public function canView(Student|Classroom $record): bool
    {
        return $record::visibleTo($this)->whereKey($record->getKey())->exists();
    }

    // Admins can give any TP; a teacher only for a subject they teach in that class.
    public function canGrade(?int $classroomId, int $subjectId): bool
    {
        return $this->role === Role::Admin
            || $this->teachings()->where('classroom_id', $classroomId)->where('subject_id', $subjectId)->exists();
    }
}
