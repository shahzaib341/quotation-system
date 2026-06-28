@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="mb-8"><h1 class="text-2xl font-bold text-slate-900">Edit Product</h1></div>
<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 max-w-2xl">
    <form action="{{ route('products.update', $product) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        @include('products._form')
        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Update Product</button>
            <a href="{{ route('products.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
        </div>
    </form>
</div>
@endsection
