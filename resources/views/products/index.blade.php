@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Products</h1>
        <p class="text-slate-500 mt-1">Manage products and services</p>
    </div>
    <a href="{{ route('products.create') }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">+ Add Product</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">SKU</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Description</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Unit Price</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse ($products as $product)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4 font-medium">{{ $product->name }}</td>
                    <td class="px-6 py-4">{{ $product->sku ?? '—' }}</td>
                    <td class="px-6 py-4 text-slate-600 max-w-xs truncate">{{ $product->description ?? '—' }}</td>
                    <td class="px-6 py-4 text-right font-medium">${{ number_format($product->unit_price, 2) }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('products.edit', $product) }}" class="text-sm text-slate-600 hover:text-indigo-600">Edit</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:text-red-700">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">No products found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $products->links() }}</div>
@endsection
