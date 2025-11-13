<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Super Admin Dashboard') - Fleet Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 text-white">
            <div class="p-4">
                <h1 class="text-xl font-bold">Fleet Management</h1>
                <p class="text-sm text-gray-400">Super Admin</p>
            </div>
            <nav class="mt-8">
                <a href="{{ route('super-admin.dashboard') }}" class="block px-4 py-2 hover:bg-gray-700 {{ request()->routeIs('super-admin.dashboard') ? 'bg-gray-700' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('super-admin.tenants.index') }}" class="block px-4 py-2 hover:bg-gray-700 {{ request()->routeIs('super-admin.tenants.*') ? 'bg-gray-700' : '' }}">
                    Tenants
                </a>
                <a href="{{ route('super-admin.users.index') }}" class="block px-4 py-2 hover:bg-gray-700 {{ request()->routeIs('super-admin.users.*') ? 'bg-gray-700' : '' }}">
                    Users
                </a>
                <a href="{{ route('super-admin.subscriptions.index') }}" class="block px-4 py-2 hover:bg-gray-700 {{ request()->routeIs('super-admin.subscriptions.*') ? 'bg-gray-700' : '' }}">
                    Subscriptions
                </a>
                <a href="{{ route('super-admin.plans.index') }}" class="block px-4 py-2 hover:bg-gray-700 {{ request()->routeIs('super-admin.plans.*') ? 'bg-gray-700' : '' }}">
                    Plans
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
