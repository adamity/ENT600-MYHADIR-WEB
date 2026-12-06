<button type="button" class="btn btn-sm btn-primary" onclick="document.getElementById('mark-{{ $row['student']->id }}').showModal()">Mark</button>

<dialog id="mark-{{ $row['student']->id }}" class="modal">
    <div class="modal-box text-left">
        <h3 class="text-lg font-bold">Mark {{ $row['student']->name }}</h3>
        <form method="POST" action="{{ route('attendance.store') }}">
            @csrf
            <input type="hidden" name="student_id" value="{{ $row['student']->id }}">
            <input type="hidden" name="date" value="{{ $date }}">

            <x-field label="Status">
                <select name="status" class="select w-full">
                    <option value="present">Present (late after the cutoff)</option>
                    <option value="absent">Absent</option>
                </select>
            </x-field>
            <x-field label="Arrival time" :hint="$date === today()->toDateString() ? 'Leave empty to use the time now.' : 'Needed when marking a past day present.'">
                <input type="time" name="checked_in_at" class="input w-full">
            </x-field>
            <x-field label="Reason">
                <input type="text" name="reason" required maxlength="255" placeholder="Forgot card, MC, family matter" class="input w-full">
            </x-field>

            <div class="modal-action">
                <button type="button" class="btn" onclick="this.closest('dialog').close()">Cancel</button>
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop"><button>Close</button></form>
</dialog>
