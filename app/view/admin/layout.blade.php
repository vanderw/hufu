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
                <div class="flex items-center space-x-4">
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                            <span class="px-3 py-1 font-medium text-sm text-gray-600 bg-gray-100 rounded-full hover:bg-gray-200 transition-colors">
                                {{ request()->session()->get('admin_username', 'System Admin') }}
                                <svg class="inline-block w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </span>
                        </button>
                        
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 w-48 mt-2 origin-top-right bg-white border border-gray-200 divide-y divide-gray-100 rounded-md shadow-lg outline-none z-50"
                             x-cloak>
                            <div class="py-1">
                                <a href="/admin/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">My Information</a>
                                <a href="/admin/profile#password" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Update Password</a>
                            </div>
                            <div class="py-1">
                                <form action="/admin/logout" method="POST">
                                    <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50">Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-8">
                @yield('content')
            </main>
        </div>

    </div>

</body>
</html>
