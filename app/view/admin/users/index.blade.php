@extends('admin.layout')

@section('title', 'User Management - Hufu')
@section('header', 'Global User Matrix')

@section('content')
<div x-data="{ showModal: false }">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Identity Directory</h2>
            <p class="text-sm text-gray-500 mt-1">Review, audit, or disable compromised connections explicitly.</p>
        </div>
        <button @click="showModal = true" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors">
            + Provision Admin
        </button>
    </div>

<div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                <tr>
                    <th scope="col" class="px-6 py-4">ID</th>
                    <th scope="col" class="px-6 py-4">End User</th>
                    <th scope="col" class="px-6 py-4">Source Context</th>
                    <th scope="col" class="px-6 py-4">Registration Method</th>
                    <th scope="col" class="px-6 py-4">Status</th>
                    <th scope="col" class="px-6 py-4 text-right">Sanctions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr class="bg-white border-b hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-mono text-gray-400 whitespace-nowrap">#{{ $user->id }}</td>
                    
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            @if($user->avatar)
                                <img class="w-8 h-8 rounded-full mr-3 border border-gray-200" src="{{ $user->avatar }}" alt="avatar">
                            @else
                                <div class="w-8 h-8 rounded-full mr-3 bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs">
                                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <div class="font-semibold text-gray-900">{{ $user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $user->email ?? $user->phone ?? 'No Contact Info' }}</div>
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        @if($user->app)
                            <div class="text-xs font-medium text-gray-800">{{ $user->app->name }}</div>
                            @if($user->organization)
                                <div class="text-[10px] text-gray-400 mt-0.5">via {{ $user->organization->name }}</div>
                            @endif
                        @else
                            <span class="text-gray-400 italic text-xs">System / Direct</span>
                        @endif
                    </td>

                    <td class="px-6 py-4">
                        <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs font-mono border border-gray-200">
                            {{ strtoupper($user->register_method_code) }}
                        </span>
                    </td>

                    <td class="px-6 py-4">
                        @if($user->status === 1)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                Active
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">
                                Suspended
                            </span>
                        @endif
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex justify-end space-x-2">
                            <form action="/admin/users/toggle" method="POST">
                                <input type="hidden" name="id" value="{{ $user->id }}">
                                @if($user->status === 1)
                                    <button type="submit" class="text-xs font-medium text-amber-600 hover:text-amber-900 bg-amber-50 hover:bg-amber-100 px-3 py-1.5 rounded transition-colors">Suspend</button>
                                @else
                                    <button type="submit" class="text-xs font-medium text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-3 py-1.5 rounded transition-colors">Restore</button>
                                @endif
                            </form>
                            <form action="/admin/users/delete" method="POST" onsubmit="return confirm('WARNING: Are you absolutely sure you want to permanently delete this user? This action cannot be reversed.');">
                                <input type="hidden" name="id" value="{{ $user->id }}">
                                <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded transition-colors">Drop</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                        No users have registered into the system yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Alpine Modal -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center overflow-auto bg-black bg-opacity-50">
        <div @click.away="showModal = false" class="bg-white rounded-xl shadow-lg w-full max-w-md mx-4 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">Provision System UI Administrator</h3>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>
            
            <form action="/admin/users/store" method="POST">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                        <input type="text" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="e.g. Admin Alpha">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="e.g. root@hufu.local">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" @click="showModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Provision Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
