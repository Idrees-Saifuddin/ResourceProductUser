<x-app-layout>

    <div class="max-w-7xl mx-auto p-6">

        <div class="flex justify-between items-center mb-6">

            <h2 class="text-2xl font-semibold">Products</h2>

            <a href="{{ route('products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
                + Add Product
            </a>

        </div>

        <div class="bg-white shadow rounded overflow-hidden">

            <table class="w-full text-sm">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">Name</th>
                        <th class="p-3 text-left">Brand</th>
                        <th class="p-3 text-left">Category</th>
                        <th class="p-3 text-left">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($products as $product)
                        <tr class="border-t">

                            <td class="p-3">{{ $product->name }}</td>
                            <td class="p-3">{{ $product->brand }}</td>
                            <td class="p-3">{{ $product->category }}</td>

                            <td class="p-3 flex gap-2">

                                <a href="{{ route('products.edit', $product) }}"
                                    class="bg-yellow-500 text-white px-3 py-1 rounded">
                                    Edit
                                </a>

                                <form action="{{ route('products.destroy', $product) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button class="bg-red-600 text-white px-3 py-1 rounded">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>
