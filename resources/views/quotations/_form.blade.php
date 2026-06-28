@php
    $quotation = $quotation ?? null;
    $items = old('items', $quotation ? $quotation->items->map(fn ($item) => [
        'product_id' => $item->product_id,
        'description' => $item->description,
        'quantity' => $item->quantity,
        'unit_price' => $item->unit_price,
    ])->toArray() : [['product_id' => '', 'description' => '', 'quantity' => 1, 'unit_price' => '']]);
    $selectedCustomer = old('customer_id', $quotation?->customer_id ?? request('customer_id'));
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Customer *</label>
        <select name="customer_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            <option value="">Select customer</option>
            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" @selected($selectedCustomer == $customer->id)>{{ $customer->name }}</option>
            @endforeach
        </select>
        @error('customer_id')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Quotation Number *</label>
        <input type="text" name="quotation_number" value="{{ old('quotation_number', $quotation?->quotation_number ?? $quotationNumber) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
        @error('quotation_number')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Issue Date *</label>
        <input type="date" name="issue_date" value="{{ old('issue_date', $quotation?->issue_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Expiry Date</label>
        <input type="date" name="expiry_date" value="{{ old('expiry_date', $quotation?->expiry_date?->format('Y-m-d') ?? now()->addDays(30)->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Status *</label>
        <select name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            @foreach (['draft', 'sent', 'accepted', 'rejected'] as $status)
                <option value="{{ $status }}" @selected(old('status', $quotation?->status ?? 'draft') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Tax Rate (%)</label>
        <input type="number" step="0.01" min="0" max="100" name="tax_rate" value="{{ old('tax_rate', $quotation?->tax_rate ?? 10) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
</div>

<div class="mt-6">
    <label class="block text-sm font-medium text-slate-700 mb-1">Notes</label>
    <textarea name="notes" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('notes', $quotation?->notes ?? '') }}</textarea>
</div>

<div class="mt-8">
    <div class="flex items-center justify-between mb-3">
        <h3 class="font-semibold text-slate-900">Line Items</h3>
        <button type="button" id="add-item" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">+ Add Item</button>
    </div>
    <div id="items-container" class="space-y-3" data-products='@json($products)'>
        @foreach ($items as $index => $item)
            @include('quotations._item-row', ['index' => $index, 'item' => $item, 'products' => $products])
        @endforeach
    </div>
    @error('items')<p class="text-red-600 text-sm mt-2">{{ $message }}</p>@enderror
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('items-container');
    const products = JSON.parse(container.dataset.products || '[]');
    let itemIndex = container.querySelectorAll('.item-row').length;

    document.getElementById('add-item').addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'item-row grid grid-cols-12 gap-3 items-end bg-slate-50 p-3 rounded-lg';
        row.innerHTML = buildRowHtml(itemIndex, products);
        container.appendChild(row);
        itemIndex++;
        bindProductSelect(row);
    });

    container.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-item')) {
            const rows = container.querySelectorAll('.item-row');
            if (rows.length > 1) e.target.closest('.item-row').remove();
        }
    });

    function buildRowHtml(index, products) {
        let options = '<option value="">Select product</option>';
        products.forEach(p => {
            options += `<option value="${p.id}" data-price="${p.unit_price}" data-name="${p.name}">${p.name}</option>`;
        });
        return `
            <div class="col-span-3">
                <label class="block text-xs text-slate-500 mb-1">Product</label>
                <select name="items[${index}][product_id]" class="product-select w-full rounded-lg border border-slate-300 px-2 py-2 text-sm">${options}</select>
            </div>
            <div class="col-span-4">
                <label class="block text-xs text-slate-500 mb-1">Description *</label>
                <input type="text" name="items[${index}][description]" required class="item-description w-full rounded-lg border border-slate-300 px-2 py-2 text-sm">
            </div>
            <div class="col-span-2">
                <label class="block text-xs text-slate-500 mb-1">Qty *</label>
                <input type="number" step="0.01" min="0.01" name="items[${index}][quantity]" value="1" required class="w-full rounded-lg border border-slate-300 px-2 py-2 text-sm">
            </div>
            <div class="col-span-2">
                <label class="block text-xs text-slate-500 mb-1">Price *</label>
                <input type="number" step="0.01" min="0" name="items[${index}][unit_price]" required class="w-full rounded-lg border border-slate-300 px-2 py-2 text-sm">
            </div>
            <div class="col-span-1">
                <button type="button" class="remove-item w-full rounded-lg border border-red-200 text-red-600 px-2 py-2 text-sm hover:bg-red-50">×</button>
            </div>`;
    }

    function bindProductSelect(row) {
        const select = row.querySelector('.product-select');
        if (!select) return;
        select.addEventListener('change', function () {
            const option = this.options[this.selectedIndex];
            if (!option.value) return;
            row.querySelector('.item-description').value = option.dataset.name || '';
            row.querySelector('[name*="[unit_price]"]').value = option.dataset.price || '';
        });
    }

    container.querySelectorAll('.item-row').forEach(bindProductSelect);
});
</script>
