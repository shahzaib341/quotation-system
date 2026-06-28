@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
    <p class="text-slate-500 mt-1">Overview of your quotation system</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <a href="{{ route('customers.index') }}" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:border-indigo-300 transition">
        <p class="text-sm font-medium text-slate-500">Customers</p>
        <p class="text-3xl font-bold text-slate-900 mt-2">{{ $customersCount }}</p>
    </a>
    <a href="{{ route('products.index') }}" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:border-indigo-300 transition">
        <p class="text-sm font-medium text-slate-500">Products</p>
        <p class="text-3xl font-bold text-slate-900 mt-2">{{ $productsCount }}</p>
    </a>
    <a href="{{ route('quotations.index') }}" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:border-indigo-300 transition">
        <p class="text-sm font-medium text-slate-500">Quotations</p>
        <p class="text-3xl font-bold text-slate-900 mt-2">{{ $quotationsCount }}</p>
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-lg font-semibold">Recent Quotations</h2>
        <a href="{{ route('quotations.create') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">+ New Quotation</a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Number</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($recentQuotations as $quotation)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4">
                            <a href="{{ route('quotations.show', $quotation) }}" class="font-medium text-indigo-600 hover:underline">{{ $quotation->quotation_number }}</a>
                        </td>
                        <td class="px-6 py-4">{{ $quotation->customer->name }}</td>
                        <td class="px-6 py-4">{{ $quotation->issue_date->format('M d, Y') }}</td>
                        <td class="px-6 py-4">
                            @include('partials.status-badge', ['status' => $quotation->status])
                        </td>
                        <td class="px-6 py-4 text-right font-medium">${{ number_format($quotation->total, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">No quotations yet. <a href="{{ route('quotations.create') }}" class="text-indigo-600 hover:underline">Create one</a></td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
