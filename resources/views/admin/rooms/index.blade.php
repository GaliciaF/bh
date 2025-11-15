@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Rooms List</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('rooms.create') }}" class="btn btn-primary mb-3">Add New Room</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Room Number</th>
                <th>Type</th>
                <th>Capacity</th>
                <th>Rate</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rooms as $room)
                <tr class="{{ $room->status == 'Occupied' ? 'table-danger' : '' }}">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $room->room_number }}</td>
                    <td>
                        @if($room->type == 'Bedspacer')
                            <span class="badge bg-success">Bedspacer</span>
                        @elseif($room->type == 'Private')
                            <span class="badge bg-primary">Private</span>
                        @else
                            <span class="badge bg-secondary">{{ $room->type }}</span>
                        @endif
                    </td>
                    <td>{{ $room->capacity }}</td>
                    <td>{{ number_format($room->rate, 2) }}</td>
                    <td>
                        <span class="badge {{ $room->status == 'Occupied' ? 'bg-danger' : 'bg-success' }}">
                            {{ $room->status }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure you want to delete this room?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No rooms found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
