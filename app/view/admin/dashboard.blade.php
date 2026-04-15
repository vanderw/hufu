@extends('admin.layout')

@section('title', 'Dashboard - Hufu')
@section('header', 'Dashboard Central')

@section('content')
<div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
    
    <!-- Pines UI inspired Stat Card -->
    <div class="p-6 bg-white border border-gray-200 rounded-2xl shadow-sm transition-shadow hover:shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Organizations</h3>
        </div>
        <div class="text-4xl font-bold text-indigo-600">{{ $stats['orgs_count'] }}</div>
    </div>

    <div class="p-6 bg-white border border-gray-200 rounded-2xl shadow-sm transition-shadow hover:shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Active Apps</h3>
        </div>
        <div class="text-4xl font-bold text-pink-600">{{ $stats['apps_count'] }}</div>
    </div>

    <div class="p-6 bg-white border border-gray-200 rounded-2xl shadow-sm transition-shadow hover:shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Registered Users</h3>
        </div>
        <div class="text-4xl font-bold text-green-600">{{ $stats['users_count'] }}</div>
    </div>

</div>

<div class="mt-8 p-6 bg-white border border-gray-200 rounded-2xl shadow-sm">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">System Alerts & Welcome</h3>
    <div class="p-4 bg-blue-50 text-blue-800 border border-blue-100 rounded-xl">
        <p class="font-medium">Welcome to the Hufu Dashboard!</p>
        <p class="text-sm mt-1 text-blue-600">The central authentication orchestrator is online. You are currently looking at live statistics loaded via Webman Blade templates seamlessly mixed with Alpine.js and Tailwind utility arrays.</p>
    </div>
</div>
@endsection
