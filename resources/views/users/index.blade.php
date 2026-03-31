<x-app-layout>

    <div class="max-w-7xl mx-auto p-6">

        <div class="flex justify-between mb-6">
            <h2 class="text-xl font-semibold">Users</h2>

            <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
                + Add User
            </a>
        </div>

        <table class="w-full bg-white shadow rounded">

            <tr class="bg-gray-100">
                <th class="p-3">Name</th>
                <th class="p-3">Email</th>
                <th class="p-3">Actions</th>
            </tr>

            @foreach ($users as $user)
                <tr class="border-t">
                    <td class="p-3">{{ $user->name }}</td>
                    <td class="p-3">{{ $user->email }}</td>

                    <td class="p-3 flex gap-2">

                        <a href="{{ route('users.edit', $user) }}" class="bg-yellow-400 text-white px-3 py-1 rounded">
                            Edit
                        </a>

                        <form action="{{ route('users.destroy', $user) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button class="bg-red-500 text-white px-3 py-1 rounded">
                                Delete
                            </button>

                        </form>

                    </td>
                </tr>
            @endforeach

        </table>

    </div>

</x-app-layout>
