@php
    $labels = ['teacher' => 'Teachers', 'parent' => 'Parents', 'admin' => 'Admins'];
    $about = [
        'teacher' => 'Teachers take attendance with the app and keep PBD and activities on the web.',
        'parent' => 'Parents see their own children in the app. Link children from each pupil\'s page.',
        'admin' => 'Admins manage school records. Give each person their own account so the audit log shows who did what.',
    ];
@endphp

<x-layouts.app :title="$labels[$role->value]">
    <x-slot:description>{{ $about[$role->value] }}</x-slot:description>
    <x-slot:actions>
        <a href="{{ route('users.create', ['role' => $role->value]) }}" class="btn btn-primary">Add {{ $role->value }}</a>
    </x-slot:actions>

    <form method="GET" class="flex flex-wrap items-center gap-2">
        <input type="hidden" name="role" value="{{ $role->value }}">
        <label class="input w-full sm:w-72">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 opacity-50" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z" />
            </svg>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Name or email" aria-label="Search {{ strtolower($labels[$role->value]) }}">
        </label>
        <button class="btn">Search</button>
        @if (request()->filled('q'))
            <a href="{{ route('users.index', ['role' => $role->value]) }}" class="btn btn-ghost">Clear</a>
        @endif
    </form>

    <x-panel>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th class="hidden md:table-cell">Phone</th>
                        @if ($role->value === 'teacher')
                            <th>Class teacher of</th>
                            <th>Teaches</th>
                        @elseif ($role->value === 'parent')
                            <th>Children</th>
                        @endif
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="hover:bg-base-200/60">
                            <td>
                                <div class="flex items-center gap-3">
                                    <x-avatar :name="$user->name" class="size-9" />
                                    <div class="min-w-0">
                                        <a href="{{ route('users.edit', $user) }}" class="link link-hover font-medium">{{ $user->name }}</a>
                                        <div class="text-sm text-base-content/60">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="hidden whitespace-nowrap tabular-nums md:table-cell">{{ $user->phone }}</td>
                            @if ($role->value === 'teacher')
                                <td class="whitespace-nowrap">{{ $user->classrooms->pluck('name')->join(', ') }}</td>
                                <td>{{ $user->teachings->pluck('subject.name')->unique()->sort()->join(', ') }}</td>
                            @elseif ($role->value === 'parent')
                                <td>{{ $user->children->pluck('name')->join(', ') }}</td>
                            @endif
                            <td>
                                <span class="inline-flex items-center gap-2 whitespace-nowrap">
                                    <span @class(['size-2.5 rounded-xs', 'bg-success' => $user->is_active, 'bg-base-content/20' => ! $user->is_active])></span>
                                    {{ $user->is_active ? 'Active' : 'Deactivated' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-base-content/60">
                                {{ request()->filled('q') ? 'Nobody matches. Try another name or email.' : 'Nobody here yet. Add the first one with Add ' . $role->value . '.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pager :paginator="$users" />
    </x-panel>
</x-layouts.app>
