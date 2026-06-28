<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Name *</label>
    <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:ring-indigo-500">
    @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
</div>
<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Company</label>
    <input type="text" name="company" value="{{ old('company', $customer->company ?? '') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:ring-indigo-500">
</div>
<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
    <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:ring-indigo-500">
    @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
</div>
<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
    <input type="text" name="phone" value="{{ old('phone', $customer->phone ?? '') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:ring-indigo-500">
</div>
<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Address</label>
    <textarea name="address" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:ring-indigo-500">{{ old('address', $customer->address ?? '') }}</textarea>
</div>
