<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Name *</label>
    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
    @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
</div>
<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">SKU</label>
    <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
</div>
<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
    <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('description', $product->description ?? '') }}</textarea>
</div>
<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Unit Price *</label>
    <input type="number" step="0.01" min="0" name="unit_price" value="{{ old('unit_price', $product->unit_price ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
    @error('unit_price')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
</div>
