<x-app-layout>

    <div class="max-w-3xl mx-auto p-6">

        <h2 class="text-2xl font-semibold mb-6">Edit Product</h2>

        <div class="bg-white shadow rounded p-6">

            <form method="POST" action="{{ route('products.update', $product) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Name</label>
                    <input name="name" value="{{ $product->name }}" class="w-full border rounded px-3 py-2">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Brand</label>
                    <input name="brand" value="{{ $product->brand }}" class="w-full border rounded px-3 py-2">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Category</label>
                    <input name="category" value="{{ $product->category }}" class="w-full border rounded px-3 py-2">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">Description</label>
                    <textarea name="description" class="w-full border rounded px-3 py-2">{{ $product->description }}</textarea>
                </div>

                <div class="flex gap-3">

                    <button class="bg-green-600 text-white px-4 py-2 rounded">
                        Update Product
                    </button>

                    <a href="{{ route('products.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
                        Cancel
                    </a>

                </div>

            </form>

        </div>
    </div>

</x-app-layout>
