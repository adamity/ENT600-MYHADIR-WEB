<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $action = $request->validate(['action' => ['nullable', Rule::in(array_keys(AuditLog::ACTIONS))]])['action'] ?? null;

        return view('audit-log.index', [
            'action' => $action,
            'actions' => AuditLog::ACTIONS,
            'logs' => AuditLog::with([
                'user:id,name',
                'auditable' => fn(MorphTo $morph) => $morph->morphWith([Attendance::class => ['student:id,name']]),
            ])
                ->when($action, fn($query) => $query->where('action', $action))
                ->latest('id')
                ->paginate(50)
                ->withQueryString(),
        ]);
    }
}
