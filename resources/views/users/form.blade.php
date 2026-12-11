@php($list = ['teacher' => 'Teachers', 'parent' => 'Parents', 'admin' => 'Admins'][$user->role->value])

<x-layouts.app :title="$user->exists ? $user->name : 'Add ' . $user->role->value" :crumbs="[$list => route('users.index', ['role' => $user->role->value])]">
    @if ($user->exists)
        <x-slot:description>{{ ucfirst($user->role->value) }} account, {{ $user->is_active ? 'active' : 'deactivated' }}.</x-slot:description>
    @endif

    <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-3">
        <x-panel as="form" method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" title="Account details" class="lg:col-span-2">
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif

            <div class="px-4 pt-2 pb-4">
                <x-field label="Full name" name="name">
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="input w-full">
                </x-field>
                <div class="grid gap-x-4 sm:grid-cols-2">
                    <x-field label="Email" name="email" hint="Used to log in.">
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="input w-full">
                    </x-field>
                    <x-field label="Phone" name="phone">
                        <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="20" class="input w-full">
                    </x-field>
                </div>
                <div class="grid gap-x-4 sm:grid-cols-2">
                    <x-field label="Role" name="role">
                        <select name="role" class="select w-full">
                            @foreach (['teacher' => 'Teacher', 'parent' => 'Parent', 'admin' => 'Admin'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('role', $user->role->value) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-field>
                    <x-field label="Password" name="password" :hint="$user->exists ? 'Leave empty to keep the current password.' : 'At least 8 characters.'">
                        <input type="password" name="password" @required(! $user->exists) minlength="8" autocomplete="new-password" class="input w-full">
                    </x-field>
                </div>
            </div>

            <x-slot:footer>
                <a href="{{ route('users.index', ['role' => $user->role->value]) }}" class="btn btn-ghost">Cancel</a>
                <button class="btn btn-primary">Save</button>
            </x-slot:footer>
        </x-panel>

        @if ($user->exists)
            <div class="space-y-4">
                @if ($user->role->value === 'parent')
                    <x-panel title="Children" description="Link children from each pupil's page.">
                        <ul class="divide-y divide-base-content/10">
                            @forelse ($user->children as $child)
                                <li class="flex items-baseline justify-between gap-3 px-4 py-3 text-sm">
                                    <a href="{{ route('students.show', $child) }}" class="link link-hover font-medium">{{ $child->name }}</a>
                                    <span class="text-base-content/60">{{ ucfirst($child->pivot->relationship) }}</span>
                                </li>
                            @empty
                                <li class="px-4 py-3 text-sm text-base-content/60">No children linked yet.</li>
                            @endforelse
                        </ul>
                    </x-panel>
                @elseif ($user->role->value === 'teacher')
                    <x-panel title="Class teacher of">
                        <ul class="divide-y divide-base-content/10">
                            @forelse ($user->classrooms->sortByDesc('academic_year') as $classroom)
                                <li class="flex items-baseline justify-between gap-3 px-4 py-3 text-sm">
                                    <a href="{{ route('classrooms.show', $classroom) }}" class="link link-hover font-medium">{{ $classroom->name }}</a>
                                    <span class="text-base-content/60 tabular-nums">{{ $classroom->academic_year }}</span>
                                </li>
                            @empty
                                <li class="px-4 py-3 text-sm text-base-content/60">No class yet. Set it on the class page.</li>
                            @endforelse
                        </ul>
                    </x-panel>
                    <x-panel title="Teaches this year" description="Set on each class page.">
                        <ul class="divide-y divide-base-content/10">
                            @forelse ($user->teachings->groupBy('subject.name')->sortKeys() as $subjectName => $teachings)
                                <li class="px-4 py-3 text-sm">
                                    <p class="font-medium">{{ $subjectName }}</p>
                                    <p class="text-base-content/60">
                                        @foreach ($teachings->sortBy('classroom.name') as $teaching)
                                            <a href="{{ route('classrooms.show', $teaching->classroom) }}" class="link link-hover">{{ $teaching->classroom->name }}</a>@unless ($loop->last), @endunless
                                        @endforeach
                                    </p>
                                </li>
                            @empty
                                <li class="px-4 py-3 text-sm text-base-content/60">No subjects yet.</li>
                            @endforelse
                        </ul>
                    </x-panel>
                @endif

                @unless ($user->is(auth()->user()))
                    <x-panel as="form" method="POST" action="{{ route('users.toggle-active', $user) }}" title="Access">
                        @csrf
                        @method('PATCH')
                        <p class="p-4 text-sm text-base-content/60">
                            {{ $user->is_active ? 'This account can log in. Deactivating it blocks log in and keeps its history.' : 'This account can\'t log in. Its history is kept.' }}
                        </p>
                        <x-slot:footer>
                            <button @class(['btn btn-sm', 'btn-outline btn-error' => $user->is_active, 'btn-primary' => ! $user->is_active])>
                                {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </x-slot:footer>
                    </x-panel>
                @endunless
            </div>
        @endif
    </div>
</x-layouts.app>
