<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

class AuditLog extends Model
{
    public const UPDATED_AT = null;

    public const ACTIONS = [
        'attendance.manual' => 'Manual attendance',
        'attendance.update' => 'Attendance edited',
        'student.qr_reissue' => 'New QR card',
        'calendar.update' => 'Calendar edited',
    ];

    private const FIELDS = [
        'status' => 'Status',
        'checked_in_at' => 'Arrived',
        'reason' => 'Reason',
        'is_school_day' => 'School day',
        'label' => 'Label',
    ];

    protected $fillable = ['user_id', 'action', 'auditable_type', 'auditable_id', 'changes'];

    protected function casts(): array
    {
        return [
            'changes' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    public static function record(string $action, ?Model $auditable, array $changes = []): self
    {
        return static::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'auditable_type' => $auditable?->getMorphClass(),
            'auditable_id' => $auditable?->getKey(),
            'changes' => $changes ?: null,
        ]);
    }

    public function actionLabel(): string
    {
        return self::ACTIONS[$this->action] ?? $this->action;
    }

    public function subjectLabel(): string
    {
        $date = $this->getAttribute('changes')['date'] ?? null;

        return match (true) {
            $this->auditable instanceof Attendance => $this->auditable->student->name . ', ' . Carbon::parse($this->auditable->date)->format('j M Y'),
            $this->auditable instanceof Student => $this->auditable->name,
            $date !== null => Carbon::parse($date)->format('j M Y'),
            default => '',
        };
    }

    // Edits store {old, new}; the rest store the values that were saved.
    // Read via getAttribute: inside the model, $this->changes is Eloquent's own dirty-tracking property.
    public function changeSummary(): string
    {
        $changes = $this->getAttribute('changes') ?? [];
        $old = $changes['old'] ?? null;
        $new = $changes['new'] ?? null;

        if (is_array($old) && is_array($new)) {
            return collect($new)
                ->filter(fn($value, $key) => ($old[$key] ?? null) !== $value)
                ->map(fn($value, $key) => (self::FIELDS[$key] ?? $key) . ': ' . self::show($old[$key] ?? null, $key) . ' → ' . self::show($value, $key))
                ->implode(', ') ?: 'No change';
        }

        if ($old !== null && $new !== null) {
            return self::show($old) . ' → ' . self::show($new);
        }

        return collect($changes)->map(fn($value, $key) => (self::FIELDS[$key] ?? $key) . ': ' . self::show($value, $key))->implode(', ');
    }

    private static function show(mixed $value, string|int|null $key = null): string
    {
        return match (true) {
            $value === null => 'none',
            is_bool($value) => $value ? 'yes' : 'no',
            $key === 'checked_in_at' => Attendance::clock($value),
            default => (string) $value,
        };
    }
}
