@php
    $labels = ['teacher' => 'Teachers', 'parent' => 'Parents', 'admin' => 'Admins'];
@endphp

<x-layouts.app :title="$labels[$role->value]">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="flex flex-wrap items-end gap-3">
            <div role="tablist" class="tabs tabs-box mb-1">
                @foreach ($labels as $value => $label)
                    <a role="tab" href="{{ route('users.index', ['role' => $value]) }}" @class(['tab', 'tab-active' => $role->value === $value])>{{ $label }}</a>
                @endforeach
            </div>
            <form method="GET" class="flex items-end gap-2">
                <input type="hidden" name="role" value="{{ $role->value }}">
                <x-field label="Search">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Name or email" class="input">
                </x-field>
                <button class="btn mb-1">Search</button>
            </form>
        </div>
        <a href="{{ route('users.create', ['role' => $role->value]) }}" class="btn btn-primary mb-1">Add {{ $role->value }}</a>
    </div>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            @if ($role->value === 'teacher')
                                <th>Class teacher of</th>
                            @elseif ($role->value === 'parent')
                                <th>Children</th>
                            @endif
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <div class="font-medium">{{ $user->name }}</div>
                                    <div class="text-sm text-base-content/70">{{ $user->email }}</div>
                                </td>
                                <td class="whitespace-nowrap">{{ $user->phone }}</td>
                                @if ($role->value === 'teacher')
                                    <td>{{ $user->classrooms->pluck('name')->join(', ') }}</td>
                                @elseif ($role->value === 'parent')
                                    <td>{{ $user->children->pluck('name')->join(', ') }}</td>
                                @endif
                                <td>
                                    @if ($user->is_active)
                                        <span class="badge badge-success badge-soft">Active</span>
                                    @else
                                        <span class="badge badge-ghost">Deactivated</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-base-content/70">Nobody here yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
