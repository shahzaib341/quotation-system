@extends('layouts.app')

@section('title', $customer->name)

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">{{ $customer->name }}</h1>
        <p class="text-slate-500 mt-1">{{ $customer->company ?? 'Individual Customer' }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('customers.edit', $customer) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Edit</a>
        <a href="{{ route('quotations.create') }}?customer_id={{ $customer->id }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">+ New Quotation</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold mb-4">Contact Details</h2>
        <dl class="space-y-3 text-sm">
            <div><dt class="text-slate-500">Email</dt><dd class="font-medium">{{ $customer->email ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Phone</dt><dd class="font-medium">{{ $customer->phone ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Address</dt><dd class="font-medium whitespace-pre-line">{{ $customer->address ?? '—' }}</dd></div>
        </dl>
    </div>

    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="font-semibold">Quotations ({{ $customer->quotations->count() }})</h2>
        </div>
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Number</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($customer->quotations as $quotation)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4"><a href="{{ route('quotations.show', $quotation) }}" class="text-indigo-600 hover:underline">{{ $quotation->quotation_number }}</a></td>
                        <td class="px-6 py-4">{{ $quotation->issue_date->format('M d, Y') }}</td>
                        <td class="px-6 py-4">@include('partials.status-badge', ['status' => $quotation->status])</td>
                        <td class="px-6 py-4 text-right font-medium">${{ number_format($quotation->total, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-8 text-center text-slate-500">No quotations for this customer.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
