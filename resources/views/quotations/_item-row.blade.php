<div class="item-row grid grid-cols-12 gap-3 items-end bg-slate-50 p-3 rounded-lg">
    <div class="col-span-3">
        <label class="block text-xs text-slate-500 mb-1">Product</label>
        <select name="items[{{ $index }}][product_id]" class="product-select w-full rounded-lg border border-slate-300 px-2 py-2 text-sm">
            <option value="">Select product</option>
            @foreach ($products as $product)
                <option value="{{ $product->id }}" data-price="{{ $product->unit_price }}" data-name="{{ $product->name }}" @selected(($item['product_id'] ?? '') == $product->id)>{{ $product->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-span-4">
        <label class="block text-xs text-slate-500 mb-1">Description *</label>
        <input type="text" name="items[{{ $index }}][description]" value="{{ $item['description'] ?? '' }}" required class="item-description w-full rounded-lg border border-slate-300 px-2 py-2 text-sm">
    </div>
    <div class="col-span-2">
        <label class="block text-xs text-slate-500 mb-1">Qty *</label>
        <input type="number" step="0.01" min="0.01" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] ?? 1 }}" required class="w-full rounded-lg border border-slate-300 px-2 py-2 text-sm">
    </div>
    <div class="col-span-2">
        <label class="block text-xs text-slate-500 mb-1">Price *</label>
        <input type="number" step="0.01" min="0" name="items[{{ $index }}][unit_price]" value="{{ $item['unit_price'] ?? '' }}" required class="w-full rounded-lg border border-slate-300 px-2 py-2 text-sm">
    </div>
    <div class="col-span-1">
        <button type="button" class="remove-item w-full rounded-lg border border-red-200 text-red-600 px-2 py-2 text-sm hover:bg-red-50">×</button>
    </div>
</div>
