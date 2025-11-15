<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User - JBRC Boarding House</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class="flex min-h-screen bg-gray-100">

    {{-- Sidebar --}}
    <aside class="w-64 bg-green-700 text-white min-h-screen p-4">
        <h1 class="text-2xl font-bold mb-6">User Panel</h1>
        <nav class="flex flex-col space-y-3">
            <a href="{{ route('user.dashboard') }}" class="hover:bg-green-600 px-3 py-2 rounded">Dashboard</a>
            <a href="{{ route('user.announcements') }}" class="hover:bg-green-600 px-3 py-2 rounded">Announcements</a>
            <a href="{{ route('user.payments') }}" class="hover:bg-green-600 px-3 py-2 rounded">Payments</a>
            <a href="{{ route('user.roominfo') }}" class="hover:bg-green-600 px-3 py-2 rounded">Room Info</a>
            <a href="{{ route('user.profile') }}" class="hover:bg-green-600 px-3 py-2 rounded">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="mt-4 bg-red-600 hover:bg-red-500 px-3 py-2 rounded w-full text-left">Logout</button>
            </form>
        </nav>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 p-6">
        @yield('content')
    </main>

</body>
</html>
