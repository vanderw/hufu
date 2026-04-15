@extends('admin.layout')

@section('title', 'Organizations - Hufu')
@section('header', 'Organizations Management')

@section('content')
<div x-data="{ 
    showModal: false, 
    isEditing: false,
    formData: {
        id: '',
        name: '',
        description: ''
    },
    resetForm() {
        this.isEditing = false;
        this.formData = { id: '', name: '', description: '' };
    },
    editOrg(org) {
        this.isEditing = true;
        this.formData = {
            id: org.id,
            name: org.name,
            description: org.description || ''
        };
        this.showModal = true;
    }
}">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-gray-800">All Tenants</h2>
        <button @click="resetForm(); showModal = true" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors">
            + Create Organization
        </button>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th scope="col" class="px-6 py-4">ID</th>
                        <th scope="col" class="px-6 py-4">Organization Name</th>
                        <th scope="col" class="px-6 py-4">Created At</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($organizations as $org)
                    <tr class="bg-white border-b hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $org->id }}</td>
                        <td class="px-6 py-4 text-gray-800 font-semibold">{{ $org->name }}</td>
                        <td class="px-6 py-4">{{ $org->created_at }}</td>
                        <td class="px-6 py-4 text-right flex justify-end items-center space-x-2">
                            <button @click="editOrg({{ json_encode($org) }})" class="font-medium text-indigo-600 hover:text-indigo-900">Edit</button>
                            <form action="/admin/organizations/delete" method="POST" onsubmit="return confirm('Are you sure you want to delete this Organization?');">
                                <input type="hidden" name="id" value="{{ $org->id }}">
                                <button type="submit" class="font-medium text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-400">
                            No organizations found.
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
                <h3 class="text-lg font-bold text-gray-900" x-text="isEditing ? 'Edit Organization' : 'Create New Organization'"></h3>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>
            
            <form action="/admin/organizations/store" method="POST">
                <input type="hidden" name="id" x-model="formData.id">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Organization Name</label>
                        <input type="text" name="name" x-model="formData.name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="e.g. Acme Corp">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" x-model="formData.description" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Optional description..."></textarea>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" @click="showModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700" x-text="isEditing ? 'Save Changes' : 'Save Organization'"></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
