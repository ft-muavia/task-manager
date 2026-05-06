<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <!-- NAVBAR -->
    <nav class="bg-blue-600 text-white px-6 py-3 flex justify-between">
        <a href="/dashboard" class="font-bold text-lg">Task Manager</a>
        <div class="flex gap-4">
            <a href="/tasks" class="hover:underline">My Tasks</a>
            <a href="/weather" class="hover:underline">Weather</a>
            <a href="/profile" class="hover:underline">Profile</a>
            @if (auth()->user()->role === 'admin')
                <a href="/admin" class="hover:underline text-yellow-300">Admin Panel</a>
            @endif
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="hover:underline">Logout</button>
            </form>
        </div>
    </nav>

    <!-- PAGE HEADING -->
    <div class="bg-white shadow px-6 py-4">
        <h2 class="text-xl font-bold text-gray-800">
            @yield('title') {{-- #1 khaali jagah: Page title --}}
        </h2>
    </div>

    <!-- MAIN CONTENT -->
    <div class="max-w-7xl mx-auto px-4 py-6">
        @yield('content') {{-- #2 khaali jagah: Asli content --}}
    </div>

</body>

</html>
