@extends('layouts.app')

@section('title', 'Quotations')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Quotations</h1>
        <p class="text-slate-500 mt-1">Create and manage customer quotations</p>
    </div>
    <a href="{{ route('quotations.create') }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">+ New Quotation</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Number</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Customer</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Issue Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Total</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse ($quotations as $quotation)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4"><a href="{{ route('quotations.show', $quotation) }}" class="font-medium text-indigo-600 hover:underline">{{ $quotation->quotation_number }}</a></td>
                    <td class="px-6 py-4">{{ $quotation->customer->name }}</td>
                    <td class="px-6 py-4">{{ $quotation->issue_date->format('M d, Y') }}</td>
                    <td class="px-6 py-4">@include('partials.status-badge', ['status' => $quotation->status])</td>
                    <td class="px-6 py-4 text-right font-medium">${{ number_format($quotation->total, 2) }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('quotations.edit', $quotation) }}" class="text-sm text-slate-600 hover:text-indigo-600">Edit</a>
                        <form action="{{ route('quotations.destroy', $quotation) }}" method="POST" class="inline" onsubmit="return confirm('Delete this quotation?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:text-red-700">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-slate-500">No quotations found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $quotations->links() }}</div>
@endsection
