@extends('admin.layout')

@section('title', 'Apps - Hufu')
@section('header', 'Apps Management')

@section('content')
<div x-data="{ 
    showModal: false, 
    isEditing: false,
    formData: {
        id: '',
        name: '',
        organization_id: ''
    },
    methods: {
        GITHUB: { enabled: false, client_id: '', client_secret: '' },
        EMAIL_PASSWORD: { enabled: true }
    },
    resetForm() {
        this.isEditing = false;
        this.formData = { id: '', name: '', organization_id: '' };
        this.methods = {
            GITHUB: { enabled: false, client_id: '', client_secret: '' },
            EMAIL_PASSWORD: { enabled: true }
        };
    },
    editApp(app) {
        this.isEditing = true;
        this.formData = {
            id: app.id,
            name: app.name,
            organization_id: app.organization_id
        };
        
        // Reset methods first
        this.methods = {
            GITHUB: { enabled: false, client_id: '', client_secret: '' },
            EMAIL_PASSWORD: { enabled: false }
        };

        // Populate from app.login_methods
        app.login_methods.forEach(m => {
            const code = m.login_method_code.toUpperCase();
            if (this.methods[code]) {
                this.methods[code].enabled = true;
                if (m.login_method_params) {
                    Object.assign(this.methods[code], m.login_method_params);
                }
            }
        });
        this.showModal = true;
    }
}">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-gray-800">Tenant Apps</h2>
        <button @click="resetForm(); showModal = true" class="px-4 py-2 bg-pink-600 text-white rounded-lg shadow-sm hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:ring-offset-2 transition-colors">
            + Register New App
        </button>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th scope="col" class="px-6 py-4">App ID</th>
                        <th scope="col" class="px-6 py-4">App Name</th>
                        <th scope="col" class="px-6 py-4">App Secret</th>
                        <th scope="col" class="px-6 py-4">Organization</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($apps as $app)
                    <tr class="bg-white border-b hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-600 whitespace-nowrap">#{{ $app->id }}</td>
                        <td class="px-6 py-4 text-gray-900 font-semibold">{{ $app->name }}</td>
                        <td class="px-6 py-4 font-mono text-xs text-pink-600 font-semibold bg-pink-50 px-2 py-1 rounded inline-block mt-2">{{ $app->app_secret ?? 'Not Set' }}</td>
                        <td class="px-6 py-4">
                            @if($app->organization)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                    {{ $app->organization->name }}
                                </span>
                            @else
                                <span class="text-gray-400 italic">Unbound</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right flex justify-end items-center space-x-2">
                            <button @click="editApp({{ json_encode($app) }})" class="font-medium text-indigo-600 hover:text-indigo-900">Edit</button>
                            <form action="/admin/apps/delete" method="POST" onsubmit="return confirm('Are you sure you want to delete this App?');">
                                <input type="hidden" name="id" value="{{ $app->id }}">
                                <button type="submit" class="font-medium text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-400">
                            No apps have been registered yet.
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
                <h3 class="text-lg font-bold text-gray-900" x-text="isEditing ? 'Edit Application' : 'Register New App'"></h3>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>
            
            <form action="/admin/apps/store" method="POST">
                <input type="hidden" name="id" x-model="formData.id">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Target Organization</label>
                        <select name="organization_id" x-model="formData.organization_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-pink-500 focus:border-pink-500">
                            <option value="">Select Tenant...</option>
                            @foreach($organizations as $org)
                            <option value="{{ $org->id }}">{{ $org->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">App Name</label>
                        <input type="text" name="name" x-model="formData.name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-pink-500 focus:border-pink-500" placeholder="e.g. Acme Billing Dashboard">
                    </div>

                    <!-- Configurable Methods -->
                    <div class="border-t border-gray-200 pt-4 mt-2">
                        <h4 class="text-sm font-bold text-gray-800 mb-3">Authentication Capabilities</h4>
                        
                        <!-- Email -->
                        <div class="mb-3">
                            <label class="flex items-center space-x-2">
                                <input type="checkbox" name="methods[EMAIL_PASSWORD][enabled]" value="1" x-model="methods.EMAIL_PASSWORD.enabled" class="rounded text-pink-600 focus:ring-pink-500 h-4 w-4 border-gray-300">
                                <span class="text-sm text-gray-700 font-medium">Standard Email & Password</span>
                            </label>
                            <div x-show="methods.EMAIL_PASSWORD.enabled" class="ml-6 mt-1 text-xs text-gray-500">
                                Users explicitly provision local databases schemas.
                            </div>
                        </div>

                        <!-- Github Options -->
                        <div class="mb-3">
                            <label class="flex items-center space-x-2">
                                <input type="checkbox" name="methods[GITHUB][enabled]" value="1" x-model="methods.GITHUB.enabled" class="rounded text-pink-600 focus:ring-pink-500 h-4 w-4 border-gray-300">
                                <span class="text-sm text-gray-700 font-medium">GitHub OAuth SSO</span>
                            </label>
                            
                            <div x-show="methods.GITHUB.enabled" x-cloak class="ml-6 mt-3 space-y-3 bg-gray-50 p-3 rounded-md border border-gray-200">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Client ID</label>
                                    <input type="text" name="methods[GITHUB][client_id]" x-model="methods.GITHUB.client_id" :required="methods.GITHUB.enabled" class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-pink-500 focus:border-pink-500 outline-none" placeholder="Target App ID">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Client Secret</label>
                                    <input type="password" name="methods[GITHUB][client_secret]" x-model="methods.GITHUB.client_secret" :required="methods.GITHUB.enabled" class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-pink-500 focus:border-pink-500 outline-none" placeholder="App Secret Hash">
                                </div>
                                <p class="text-[10px] text-gray-500 mt-2">Callback URI configuration bound to: <code class="bg-gray-200 px-1 py-0.5 rounded text-gray-700">/api/login/oauth/github/callback</code></p>
                            </div>
                        </div>
                    </div>

                    <div x-show="!isEditing" class="bg-yellow-50 p-3 rounded-lg flex items-start text-sm text-yellow-800">
                        <svg class="h-5 w-5 text-yellow-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        App Secret will be cryptographically generated upon submission automatically.
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" @click="showModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-pink-600 rounded-lg hover:bg-pink-700" x-text="isEditing ? 'Save Changes' : 'Provision Application'"></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
