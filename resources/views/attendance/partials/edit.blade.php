<button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('edit-{{ $row['attendance_id'] }}').showModal()">Edit</button>

<dialog id="edit-{{ $row['attendance_id'] }}" class="modal">
    <div class="modal-box text-left">
        <h3 class="text-lg font-semibold">Edit {{ $row['student']->name }}</h3>
        <form method="POST" action="{{ route('attendance.update', $row['attendance_id']) }}">
            @csrf
            @method('PUT')

            <x-field label="Status">
                <select name="status" class="select w-full">
                    @foreach (['present' => 'Present', 'late' => 'Late', 'absent' => 'Absent'] as $value => $label)
                        <option value="{{ $value }}" @selected($row['status'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </x-field>
            <x-field label="Arrival time" hint="Ignored when absent.">
                <input type="time" name="checked_in_at" value="{{ substr($row['checked_in_at'] ?? '', 0, 5) }}" class="input w-full">
            </x-field>
            <x-field label="Reason" hint="The change is saved in the audit log.">
                <input type="text" name="reason" required maxlength="255" value="{{ $row['reason'] }}" class="input w-full">
            </x-field>

            <div class="modal-action">
                <button type="button" class="btn" onclick="this.closest('dialog').close()">Cancel</button>
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop"><button>Close</button></form>
</dialog>
