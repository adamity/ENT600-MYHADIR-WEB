<x-layouts.app title="Audit log">
    <x-slot:description>Manual attendance, attendance edits, QR card reissues and calendar changes, with who made them.</x-slot:description>

    <form method="GET" class="flex flex-wrap items-center gap-2">
        <label class="select w-full sm:w-auto">
            <span class="label">Show</span>
            <select name="action">
                <option value="">Everything</option>
                @foreach ($actions as $value => $label)
                    <option value="{{ $value }}" @selected($action === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <button class="btn">Filter</button>
    </form>

    <x-panel>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>When</th>
                        <th>What</th>
                        <th>Pupil or day</th>
                        <th>Change</th>
                        <th>By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="whitespace-nowrap text-base-content/60 tabular-nums">{{ $log->created_at->format('j M Y, g:i A') }}</td>
                            <td class="whitespace-nowrap font-medium">{{ $log->actionLabel() }}</td>
                            <td>{{ $log->subjectLabel() }}</td>
                            <td class="text-base-content/60">{{ $log->changeSummary() }}</td>
                            <td class="whitespace-nowrap">
                                <span class="inline-flex items-center gap-2">
                                    <x-avatar :name="$log->user->name" class="size-6" />
                                    {{ $log->user->name }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-base-content/60">Nothing logged yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pager :paginator="$logs" />
    </x-panel>
</x-layouts.app>
