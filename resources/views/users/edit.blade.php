<x-app-layout>

    <div class="max-w-3xl mx-auto p-6">

        <h2 class="text-2xl font-semibold mb-6">Edit User</h2>

        <div class="bg-white shadow rounded p-6">

            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Name</label>
                    <input type="text" name="name" value="{{ $user->name }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="{{ $user->email }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                <div class="flex gap-3">

                    <button class="bg-green-600 text-white px-4 py-2 rounded">
                        Update User
                    </button>

                    <a href="{{ route('users.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
                        Cancel
                    </a>

                </div>

            </form>

        </div>
    </div>

</x-app-layout>
