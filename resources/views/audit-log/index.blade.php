<x-layouts.app title="Audit log">
    <form method="GET" class="flex flex-wrap items-end gap-3">
        <x-field label="Show">
            <select name="action" class="select">
                <option value="">Everything</option>
                @foreach ($actions as $value => $label)
                    <option value="{{ $value }}" @selected($action === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </x-field>
        <button class="btn btn-primary mb-1">Filter</button>
    </form>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>When</th>
                            <th>Who</th>
                            <th>What</th>
                            <th>Pupil or day</th>
                            <th>Change</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td class="whitespace-nowrap">{{ $log->created_at->format('j M Y, g:i A') }}</td>
                                <td>{{ $log->user->name }}</td>
                                <td class="whitespace-nowrap">{{ $log->actionLabel() }}</td>
                                <td>{{ $log->subjectLabel() }}</td>
                                <td class="text-sm">{{ $log->changeSummary() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-base-content/70">Nothing logged yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-pager :paginator="$logs" />
        </div>
    </div>
</x-layouts.app>
