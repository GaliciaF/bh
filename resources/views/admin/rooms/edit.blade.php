@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Edit Room</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('rooms.update', $room->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label for="room_number">Room Number</label>
            <input type="text" name="room_number" id="room_number" class="form-control" 
                   value="{{ old('room_number', $room->room_number) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="type">Type</label>
            <select name="type" id="type" class="form-control" required>
                <option value="">Select Type</option>
                <option value="Bedspacer" {{ old('type', $room->type) == 'Bedspacer' ? 'selected' : '' }}>Bedspacer</option>
                <option value="Private" {{ old('type', $room->type) == 'Private' ? 'selected' : '' }}>Private</option>
            </select>

            <!-- Live Badge Preview -->
            <div class="mt-2">
                <span id="typeBadge" class="badge">Preview</span>
            </div>
        </div>

        <div class="form-group mb-3">
            <label for="capacity">Capacity</label>
            <input type="number" name="capacity" id="capacity" class="form-control" 
                   value="{{ old('capacity', $room->capacity) }}" min="1" required>
        </div>

        <div class="form-group mb-3">
            <label for="rate">Rate</label>
            <input type="number" name="rate" id="rate" class="form-control" 
                   step="0.01" value="{{ old('rate', $room->rate) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Room</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    const typeSelect = document.getElementById('type');
    const typeBadge = document.getElementById('typeBadge');

    function updateBadge() {
        const type = typeSelect.value;
        if(type === 'Bedspacer') {
            typeBadge.textContent = 'Bedspacer';
            typeBadge.className = 'badge bg-success';
        } else if(type === 'Private') {
            typeBadge.textContent = 'Private';
            typeBadge.className = 'badge bg-primary';
        } else {
            typeBadge.textContent = 'Select Type';
            typeBadge.className = 'badge bg-secondary';
        }
    }

    typeSelect.addEventListener('change', updateBadge);
    document.addEventListener('DOMContentLoaded', updateBadge);
</script>
@endsection
