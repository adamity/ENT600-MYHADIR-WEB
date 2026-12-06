<x-layouts.app :title="$user->exists ? 'Edit ' . $user->name : 'Add ' . $user->role->value">
    <div class="grid gap-6 lg:grid-cols-2">
        <form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="card bg-base-100 shadow-sm">
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif

            <div class="card-body">
                <x-field label="Full name" name="name">
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="input w-full">
                </x-field>
                <x-field label="Email" name="email" hint="Used to log in.">
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="input w-full">
                </x-field>
                <x-field label="Phone" name="phone">
                    <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="20" class="input w-full">
                </x-field>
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

                <div class="card-actions mt-4 justify-end">
                    <a href="{{ route('users.index', ['role' => $user->role->value]) }}" class="btn btn-ghost">Cancel</a>
                    <button class="btn btn-primary">Save</button>
                </div>
            </div>
        </form>

        @if ($user->exists)
            <div class="space-y-6">
                @if ($user->role->value === 'parent')
                    <div class="card bg-base-100 shadow-sm">
                        <div class="card-body">
                            <h3 class="card-title">Children</h3>
                            <p class="text-sm text-base-content/70">Link children from each pupil's page.</p>
                            <ul class="list">
                                @forelse ($user->children as $child)
                                    <li class="list-row">
                                        <a href="{{ route('students.show', $child) }}" class="link link-hover">{{ $child->name }}</a>
                                        <span class="text-base-content/70">{{ ucfirst($child->pivot->relationship) }}</span>
                                    </li>
                                @empty
                                    <li class="list-row text-base-content/70">No children linked yet.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                @elseif ($user->role->value === 'teacher')
                    <div class="card bg-base-100 shadow-sm">
                        <div class="card-body">
                            <h3 class="card-title">Class teacher of</h3>
                            <ul class="list">
                                @forelse ($user->classrooms->sortByDesc('academic_year') as $classroom)
                                    <li class="list-row">
                                        <a href="{{ route('classrooms.show', $classroom) }}" class="link link-hover">{{ $classroom->name }}</a>
                                        <span class="text-base-content/70">{{ $classroom->academic_year }}</span>
                                    </li>
                                @empty
                                    <li class="list-row text-base-content/70">No class yet. Set it on the class page.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                @endif

                @unless ($user->is(auth()->user()))
                    <form method="POST" action="{{ route('users.toggle-active', $user) }}" class="card bg-base-100 shadow-sm">
                        @csrf
                        @method('PATCH')
                        <div class="card-body">
                            <h3 class="card-title">Account</h3>
                            <p class="text-sm text-base-content/70">
                                {{ $user->is_active ? 'Active.' : 'Deactivated.' }} A deactivated account can't log in, but its history stays.
                            </p>
                            <div class="card-actions justify-end">
                                <button @class(['btn', 'btn-outline btn-error' => $user->is_active, 'btn-primary' => ! $user->is_active])>
                                    {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </div>
                        </div>
                    </form>
                @endunless
            </div>
        @endif
    </div>
</x-layouts.app>
