<?php

namespace App\Models;

use App\Enums\Role;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Student extends Model
{
    // The printed concept card encodes "SSMS:<token>"; the scanner accepts it with or without the prefix.
    public const QR_PREFIX = 'SSMS:';

    protected $fillable = ['student_no', 'name', 'qr_token'];

    protected static function booted(): void
    {
        static::creating(function (Student $student) {
            $student->qr_token ??= static::newQrToken();
        });
    }

    public static function newQrToken(): string
    {
        do {
            $token = Str::upper(Str::random(8));
        } while (static::where('qr_token', $token)->exists());

        return $token;
    }

    // Medium error correction so a scuffed printed card still scans.
    public function qrImage(): string
    {
        return (new QRCode(new QROptions(['eccLevel' => EccLevel::M])))->render(self::QR_PREFIX . $this->qr_token);
    }

    // Admins see every pupil, teachers the pupils in their classes, parents their linked children.
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if ($user->role === Role::Parent) {
            $query->whereRelation('guardians', 'users.id', $user->id);
        } elseif ($user->role !== Role::Admin) {
            $query->whereHas('enrolments', fn(Builder $query) => $query->whereIn('classroom_id', Classroom::visibleTo($user)->select('id')));
        }
    }

    public function enrolments(): HasMany
    {
        return $this->hasMany(Enrolment::class);
    }

    public function currentEnrolment(): HasOne
    {
        return $this->hasOne(Enrolment::class)->where('academic_year', Setting::currentYear());
    }

    public function guardians(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'guardian_student')->withPivot('relationship');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function pbdRecords(): HasMany
    {
        return $this->hasMany(PbdRecord::class);
    }

    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(Activity::class)->withPivot('achievement');
    }
}
