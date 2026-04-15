@extends('admin.layout')

@section('title', 'Profile - Hufu')
@section('header', 'My Information')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <!-- Basic Info -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Administrative Credentials</h3>
            
            <form action="/admin/profile/update" method="POST">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                        <input type="text" name="username" value="{{ $admin->username }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        <p class="mt-1 text-xs text-gray-500 italic">This is the identifier used to access the control panel.</p>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition-colors">
                            Update Username
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Security / Password -->
        <div id="password" class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Security & Access</h3>
            
            <form action="/admin/profile/password" method="POST">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                        <input type="password" name="password" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="••••••••">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="••••••••">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-pink-600 rounded-lg hover:bg-pink-700 transition-colors">
                            Change Master Password
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>

    <!-- Stats / Info -->
    <div class="mt-8 bg-gray-100 rounded-2xl p-6 border border-gray-200">
        <div class="flex items-center space-x-4">
            <div class="p-3 bg-white rounded-full shadow-sm text-indigo-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-900">Security Notice</p>
                <p class="text-xs text-gray-600">Your account holds <span class="font-bold text-indigo-600 uppercase">System Admin</span> privileges. Ensure your cryptographic master password utilizes mixed casing and unique character sets to maintain SaaS boundary integrity.</p>
            </div>
        </div>
    </div>
</div>
@endsection
