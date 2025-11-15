@extends('layouts.user')

@section('content')
<h1 class="text-3xl font-bold mb-4">Dashboard</h1>
<p>Welcome, {{ auth()->user()->name }}!</p>

<div class="grid grid-cols-2 gap-4 mt-6">
    <div class="bg-white p-4 rounded shadow text-center">
        <h2 class="text-xl font-bold">Room Info</h2>
        <p class="text-gray-600">{{ auth()->user()->room?->room_number ?? 'No Room Assigned' }}</p>
    </div>
    <div class="bg-white p-4 rounded shadow text-center">
        <h2 class="text-xl font-bold">Payments</h2>
        <p class="text-gray-600">{{ auth()->user()->payments()->count() }} Total</p>
    </div>
</div>
@endsection
