<?php

namespace App\Models;

use App\Enums\ActivityLevel;
use App\Enums\Role;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Activity extends Model
{
    protected $fillable = ['title', 'level', 'held_on', 'created_by'];

    protected function casts(): array
    {
        return [
            'level' => ActivityLevel::class,
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class)->withPivot('achievement');
    }

    // Activities are school-wide, so only an admin or the teacher who added one can change or delete it.
    public function editableBy(User $user): bool
    {
        return $user->role === Role::Admin || $this->created_by === $user->id;
    }
}
