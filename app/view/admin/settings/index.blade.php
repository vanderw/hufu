@extends('admin.layout')

@section('title', 'Global Settings - Hufu')
@section('header', 'System Configuration')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-semibold text-gray-800">Architectural Parameters</h2>
    <p class="text-sm text-gray-500 mt-1">These key-value pairs govern the foundational behavior explicitly across all SaaS Apps.</p>
</div>

<div class="w-full max-w-4xl bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden p-8">
    <form action="/admin/settings/update" method="POST">
        <div class="space-y-8">
            
            <!-- Branding Map -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b border-gray-100 pb-2">Platform Identity</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Company / Platform Name</label>
                        <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'Hufu Service' }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                        <p class="text-xs text-gray-500 mt-1">This overrides default branding identifiers globally.</p>
                    </div>
                </div>
            </div>

            <!-- Security Thresholds -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b border-gray-100 pb-2">Cryptographic Thresholds</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">JWT Expiration Lifecycle (Seconds)</label>
                        <input type="number" name="jwt_expiration" value="{{ $settings['jwt_expiration'] ?? '7200' }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                        <p class="text-xs text-gray-500 mt-1">How quickly End-User sessions become formally invalid.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Allowed Geographical Origins</label>
                        <input type="text" name="allowed_geo" value="{{ $settings['allowed_geo'] ?? '*' }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                        <p class="text-xs text-gray-500 mt-1">Enter ISO codes separated by commas (US, GB). Default `*`.</p>
                    </div>
                </div>
            </div>
            
            <div class="pt-4 border-t border-gray-100 flex justify-end">
                 <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white font-medium rounded-lg shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors">
                    Commit Changes
                 </button>
            </div>
        </div>
    </form>
</div>
@endsection
