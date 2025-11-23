<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Restaurant Management')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg flex flex-col justify-between min-h-screen">
        
        <div>
          <div class="flex items-center gap-2 pt-5 px-6">
                <img src="/logo.png" alt="Logo" class="h-10 w-10">
                <span class="font-bold text-lg">Restaurant Management</span>
            </div>
            <nav class="mt-6 px-6">
                <a href="{{ route('dashboard') }}" class="block py-2 px-4 rounded hover:bg-blue-100 mb-2 {{ request()->routeIs('dashboard') ? 'bg-blue-200 font-semibold' : '' }}">Dashboard</a>
                <a href="{{ route('menu-items.index') }}" class="block py-2 px-4 rounded hover:bg-blue-100 mb-2 {{ request()->routeIs('menu-items.index') ? 'bg-blue-200 font-semibold' : '' }}">Menu</a>
                <a href="{{ route('categories.index') }}" class="block py-2 px-4 rounded hover:bg-blue-100 mb-2 {{ request()->routeIs('categories.index') ? 'bg-blue-200 font-semibold' : '' }}">Categories</a>
            </nav>
        </div>
        <div class="px-6 py-4 border-t">
            <div class="flex items-center gap-2">
                <span class="font-medium">{{ auth()->user()->name ?? 'User' }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="ml-2 text-red-500 hover:underline">Logout</button>
                </form>
            </div>
        </div>
    </aside>
    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        <!-- Header moved to sidebar -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
</body>
</html>
