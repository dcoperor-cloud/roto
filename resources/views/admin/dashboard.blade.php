<x-admin-layout>
    <x-slot name="header">Dashboard</x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="p-6 bg-white shadow-sm rounded-lg border-l-4 border-red-600">
            <h4 class="font-bold text-gray-800">Banners</h4>
            <p class="text-sm text-gray-500 mt-1">Manage homepage banners</p>
        </div>
        <div class="p-6 bg-white shadow-sm rounded-lg border-l-4 border-blue-600">
            <h4 class="font-bold text-gray-800">Products</h4>
            <p class="text-sm text-gray-500 mt-1">Manage product listings</p>
        </div>
        <div class="p-6 bg-white shadow-sm rounded-lg border-l-4 border-green-600">
            <h4 class="font-bold text-gray-800">Certifications</h4>
            <p class="text-sm text-gray-500 mt-1">Manage certifications</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="p-6 bg-white shadow-sm rounded-lg border-l-4 border-yellow-600">
            <h4 class="font-bold text-gray-800">Clientele</h4>
            <p class="text-sm text-gray-500 mt-1">Manage client listings</p>
        </div>
        <div class="p-6 bg-white shadow-sm rounded-lg border-l-4 border-purple-600">
            <h4 class="font-bold text-gray-800">News & Events</h4>
            <p class="text-sm text-gray-500 mt-1">Manage news articles</p>
        </div>
        <div class="p-6 bg-white shadow-sm rounded-lg border-l-4 border-gray-600">
            <h4 class="font-bold text-gray-800">Profile</h4>
            <p class="text-sm text-gray-500 mt-1">Manage admin profile</p>
        </div>
    </div>
</x-admin-layout>