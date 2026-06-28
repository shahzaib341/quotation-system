@extends('layouts.app')

@section('title', 'Customers')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Customers</h1>
        <p class="text-slate-500 mt-1">Manage your customer records</p>
    </div>
    <a href="{{ route('customers.create') }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">+ Add Customer</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Company</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Phone</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse ($customers as $customer)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4">
                        <a href="{{ route('customers.show', $customer) }}" class="font-medium text-indigo-600 hover:underline">{{ $customer->name }}</a>
                    </td>
                    <td class="px-6 py-4">{{ $customer->company ?? '—' }}</td>
                    <td class="px-6 py-4">{{ $customer->email ?? '—' }}</td>
                    <td class="px-6 py-4">{{ $customer->phone ?? '—' }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('customers.edit', $customer) }}" class="text-sm text-slate-600 hover:text-indigo-600">Edit</a>
                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Delete this customer?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:text-red-700">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">No customers found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $customers->links() }}</div>
@endsection
