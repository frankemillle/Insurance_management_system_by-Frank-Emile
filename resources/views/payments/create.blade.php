@extends('layouts.app')

@section('title', 'Record Payment')

@section('content')
    <div class="mb-6">
        <a href="{{ route('payments.index') }}" class="text-sm text-blue-600 hover:text-blue-700 mb-2 inline-block">&larr; Back to Payments</a>
        <h1 class="text-2xl font-bold">Record Premium Payment</h1>
        <p class="text-gray-500 mt-1">Log a payment for an insurance policy</p>
    </div>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('payments.store') }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
            @csrf

            <div>
                <label for="policy_id" class="block text-sm font-medium text-gray-700 mb-1">Policy *</label>
                <select id="policy_id" name="policy_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('policy_id') border-red-500 @enderror">
                    <option value="">Select a policy...</option>
                    @foreach($policies as $policy)
                        <option value="{{ $policy->id }}" @selected(old('policy_id') == $policy->id || request('policy_id') == $policy->id)>
                            {{ $policy->policy_number }} — {{ $policy->client->full_name }} ({{ ucfirst($policy->type) }}, RWF {{ number_format($policy->premium_amount, 0) }})
                        </option>
                    @endforeach
                </select>
                @error('policy_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Amount (RWF) *</label>
                    <input type="number" id="amount" name="amount" value="{{ old('amount') }}" required min="0.01" step="0.01"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('amount') border-red-500 @enderror">
                    @error('amount') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">Payment Method *</label>
                    <select id="payment_method" name="payment_method" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('payment_method') border-red-500 @enderror">
                        <option value="">Select method...</option>
                        <option value="mobile_money" @selected(old('payment_method') === 'mobile_money')>Mobile Money (MoMo)</option>
                        <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Bank Transfer</option>
                        <option value="cash" @selected(old('payment_method') === 'cash')>Cash</option>
                    </select>
                    @error('payment_method') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="payment_date" class="block text-sm font-medium text-gray-700 mb-1">Payment Date *</label>
                    <input type="date" id="payment_date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>
                <div>
                    <label for="payment_reference" class="block text-sm font-medium text-gray-700 mb-1">Reference / Receipt #</label>
                    <input type="text" id="payment_reference" name="payment_reference" value="{{ old('payment_reference') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea id="notes" name="notes" rows="2"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">{{ old('notes') }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm transition">
                    Record Payment
                </button>
                <a href="{{ route('payments.index') }}"
                   class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg text-sm transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
