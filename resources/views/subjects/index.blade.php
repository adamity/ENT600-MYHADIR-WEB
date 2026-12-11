<x-layouts.app title="Subjects">
    <x-slot:description>One subject covers Tahun 1 to 6. Set who teaches it on each class page. A subject with PBD records can be renamed but not deleted.</x-slot:description>

    <x-panel class="max-w-3xl">
        <x-slot:actions>
            <form method="POST" action="{{ route('subjects.store') }}" class="join">
                @csrf
                <input type="text" name="name" required maxlength="100" placeholder="Pendidikan Islam" aria-label="New subject" class="input input-sm join-item w-56">
                <button class="btn btn-sm btn-primary join-item">Add subject</button>
            </form>
        </x-slot:actions>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th class="text-right">Classes</th>
                        <th class="text-right">PBD records</th>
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
                                    <input type="text" name="name" value="{{ $subject->name }}" required maxlength="100" aria-label="Subject name" class="input input-sm join-item w-56">
                                    <button class="btn btn-sm join-item">Rename</button>
                                </form>
                            </td>
                            <td class="text-right tabular-nums">{{ $subject->classes_count }}</td>
                            <td class="text-right tabular-nums">{{ $subject->pbd_records_count }}</td>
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
                            <td colspan="4" class="text-base-content/60">No subjects yet. Add the first one above.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-panel>
</x-layouts.app>
