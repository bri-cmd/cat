@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 shadow rounded mt-10">
    <h2 class="text-xl font-bold mb-4">Add New Product</h2>

    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="block font-semibold">Name</label>
            <input type="text" name="name" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="block font-semibold">Brand</label>
            <input type="text" name="brand" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="block font-semibold">Category</label>
            <input type="text" name="category" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="block font-semibold">Price (₱)</label>
            <input type="number" step="0.01" name="price" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="block font-semibold">Stock</label>
            <input type="number" name="stock" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="block font-semibold">Image</label>
            <input type="file" name="image" class="w-full">
        </div>

        <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">
            Add Product
        </button>
    </form>
</div>
@endsection
