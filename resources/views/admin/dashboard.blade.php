@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-4">Admin Dashboard</h1>
<p>Welcome, {{ auth()->user()->name }}!</p>

<div class="grid grid-cols-4 gap-4 mt-6">
    <div class="bg-white p-4 rounded shadow text-center">
        <h2 class="text-xl font-bold">Rooms</h2>
        <p class="text-gray-600">{{ \App\Models\Room::count() }}</p>
    </div>
    <div class="bg-white p-4 rounded shadow text-center">
        <h2 class="text-xl font-bold">Tenants</h2>
        <p class="text-gray-600">{{ \App\Models\User::where('role','user')->count() }}</p>
    </div>
    <div class="bg-white p-4 rounded shadow text-center">
        <h2 class="text-xl font-bold">Payments</h2>
        <p class="text-gray-600">{{ \App\Models\Payment::count() }}</p>
    </div>
    <div class="bg-white p-4 rounded shadow text-center">
        <h2 class="text-xl font-bold">Announcements</h2>
        <p class="text-gray-600">{{ \App\Models\Announcement::count() }}</p>
    </div>
</div>
@endsection
