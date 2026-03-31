<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Products Card -->
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-3">Products</h3>

                    <p class="text-gray-600 mb-4">
                        Manage your products here.
                    </p>

                    <div class="flex gap-3">
                        <a href="{{ route('products.index') }}"
                            class="bg-gray-800 text-white px-4 py-2 rounded">
                            View Products
                        </a>

                        <a href="{{ route('products.create') }}"
                            class="bg-blue-500 text-white px-4 py-2 rounded">
                            Add Product
                        </a>
                    </div>

                </div>

                <!-- Users Card -->
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-3">Users</h3>

                    <p class="text-gray-600 mb-4">
                        Manage application users.
                    </p>

                    <div class="flex gap-3">
                        <a href="{{ route('users.index') }}"
                            class="bg-gray-800 text-white px-4 py-2 rounded">
                            View Users
                        </a>

                        <a href="{{ route('users.create') }}"
                            class="bg-green-500 text-white px-4 py-2 rounded">
                            Add User
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>