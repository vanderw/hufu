<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hufu Admin')</title>
    <!-- Tailwind CSS (Play CDN for Pines UI support) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">
    
    <div class="flex h-screen overflow-hidden bg-gray-100" x-data="{ sidebarOpen: false }">
        
        <!-- Sidebar -->
        <aside class="flex flex-col w-64 h-screen px-4 py-8 overflow-y-auto bg-white border-r">
            <h2 class="text-3xl font-semibold text-gray-800">🐅 Hufu</h2>
            <div class="flex flex-col justify-between flex-1 mt-6">
                <nav class="space-y-2">
                    @php $path = request()->path(); @endphp
                    <a class="flex items-center px-4 py-2 rounded-md transition-colors duration-300 transform {{ strpos($path, '/admin/dashboard') !== false || $path === '/admin' ? 'text-gray-700 bg-gray-200' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-700' }}" href="/admin/dashboard">
                        <span class="mx-4 font-medium">Dashboard</span>
                    </a>
                    <a class="flex items-center px-4 py-2 rounded-md transition-colors duration-300 transform {{ strpos($path, '/admin/organizations') !== false ? 'text-gray-700 bg-gray-200' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-700' }}" href="/admin/organizations">
                        <span class="mx-4 font-medium">Organizations</span>
                    </a>
                    <a class="flex items-center px-4 py-2 rounded-md transition-colors duration-300 transform {{ strpos($path, '/admin/apps') !== false ? 'text-gray-700 bg-gray-200' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-700' }}" href="/admin/apps">
                        <span class="mx-4 font-medium">Apps</span>
                    </a>
                    <a class="flex items-center px-4 py-2 rounded-md transition-colors duration-300 transform {{ strpos($path, '/admin/users') !== false ? 'text-gray-700 bg-gray-200' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-700' }}" href="/admin/users">
                        <span class="mx-4 font-medium">Users</span>
                    </a>
                    <a class="flex items-center px-4 py-2 rounded-md transition-colors duration-300 transform {{ strpos($path, '/admin/settings') !== false ? 'text-gray-700 bg-gray-200' : 'text-gray-600 hover:bg-gray-200 hover:text-gray-700' }}" href="/admin/settings">
                        <span class="mx-4 font-medium">Settings</span>
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex flex-col flex-1 w-full overflow-hidden">
            <header class="flex items-center justify-between px-6 py-4 bg-white border-b shadow-sm">
                <div class="flex items-center text-xl font-semibold text-gray-800">
                    @yield('header', 'Overview')
                </div>
                <div class="flex items-center">
                    <span class="px-3 py-1 font-medium text-sm text-gray-600 bg-gray-100 rounded-full">System Admin</span>
                </div>
            </header>
            
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-8">
                @yield('content')
            </main>
        </div>

    </div>

</body>
</html>
