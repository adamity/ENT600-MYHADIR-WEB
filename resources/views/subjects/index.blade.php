<x-layouts.app title="Subjects">
    <form method="POST" action="{{ route('subjects.store') }}" class="flex flex-wrap items-end gap-2">
        @csrf
        <x-field label="New subject">
            <input type="text" name="name" required maxlength="100" placeholder="Pendidikan Islam" class="input">
        </x-field>
        <button class="btn btn-primary mb-1">Add</button>
    </form>

    <div class="card max-w-3xl bg-base-100 shadow-sm">
        <div class="card-body">
            <p class="text-sm text-base-content/70">One subject covers Tahun 1 to 6. A subject with PBD records can be renamed but not deleted.</p>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>PBD records</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($subjects as $subject)
                            <tr>
                                <td>
                                    <form method="POST" action="{{ route('subjects.update', $subject) }}" class="join">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ $subject->name }}" required maxlength="100" class="input input-sm join-item">
                                        <button class="btn btn-sm join-item">Rename</button>
                                    </form>
                                </td>
                                <td>{{ $subject->pbd_records_count }}</td>
                                <td class="text-right">
                                    @if ($subject->pbd_records_count === 0)
                                        <form method="POST" action="{{ route('subjects.destroy', $subject) }}" onsubmit="return confirm('Delete this subject?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-ghost btn-sm">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-base-content/70">No subjects yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
