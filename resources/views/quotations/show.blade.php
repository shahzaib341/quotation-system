@extends('layouts.app')

@section('title', $quotation->quotation_number)

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">{{ $quotation->quotation_number }}</h1>
        <p class="text-slate-500 mt-1">For {{ $quotation->customer->name }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('quotations.edit', $quotation) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Edit</a>
        <a href="{{ route('customers.show', $quotation->customer) }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">View Customer</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
        <div><p class="text-sm text-slate-500">Status</p><div class="mt-1">@include('partials.status-badge', ['status' => $quotation->status])</div></div>
        <div><p class="text-sm text-slate-500">Issue Date</p><p class="font-medium">{{ $quotation->issue_date->format('M d, Y') }}</p></div>
        <div><p class="text-sm text-slate-500">Expiry Date</p><p class="font-medium">{{ $quotation->expiry_date?->format('M d, Y') ?? '—' }}</p></div>
        <div><p class="text-sm text-slate-500">Customer</p><p class="font-medium">{{ $quotation->customer->name }}</p><p class="text-sm text-slate-600">{{ $quotation->customer->email }}</p></div>
        @if ($quotation->notes)
            <div><p class="text-sm text-slate-500">Notes</p><p class="text-sm whitespace-pre-line">{{ $quotation->notes }}</p></div>
        @endif
    </div>

    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-200"><h2 class="font-semibold">Items</h2></div>
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Description</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Qty</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Unit Price</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($quotation->items as $item)
                    <tr>
                        <td class="px-6 py-4">{{ $item->description }}</td>
                        <td class="px-6 py-4 text-right">{{ number_format($item->quantity, 2) }}</td>
                        <td class="px-6 py-4 text-right">${{ number_format($item->unit_price, 2) }}</td>
                        <td class="px-6 py-4 text-right font-medium">${{ number_format($item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-slate-50">
                <tr><td colspan="3" class="px-6 py-3 text-right text-sm text-slate-600">Subtotal</td><td class="px-6 py-3 text-right font-medium">${{ number_format($quotation->subtotal, 2) }}</td></tr>
                <tr><td colspan="3" class="px-6 py-3 text-right text-sm text-slate-600">Tax ({{ number_format($quotation->tax_rate, 2) }}%)</td><td class="px-6 py-3 text-right font-medium">${{ number_format($quotation->tax_amount, 2) }}</td></tr>
                <tr><td colspan="3" class="px-6 py-3 text-right text-sm font-semibold text-slate-900">Total</td><td class="px-6 py-3 text-right text-lg font-bold text-indigo-600">${{ number_format($quotation->total, 2) }}</td></tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
