@extends('layouts.app')

@section('title', $payment->transaction_id)

@section('content')
    <div class="mb-6">
        <a href="{{ route('payments.index') }}" class="text-sm text-blue-600 hover:text-blue-700 mb-2 inline-block">&larr; Back to Payments</a>
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">{{ $payment->transaction_id }}</h1>
                <p class="text-gray-500 mt-1">Payment Transaction Details</p>
            </div>
        </div>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <p class="text-sm text-gray-500">Amount</p>
                    <p class="text-3xl font-bold">RWF {{ number_format($payment->amount, 0) }}</p>
                </div>
                <span class="text-sm font-medium px-3 py-1 rounded-full
                    {{ $payment->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $payment->status === 'pending' ? 'bg-amber-100 text-amber-700' : '' }}
                    {{ $payment->status === 'failed' ? 'bg-red-100 text-red-700' : '' }}">
                    {{ ucfirst($payment->status) }}
                </span>
            </div>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between py-2 border-t border-gray-100">
                    <span class="text-gray-500">Policy</span>
                    <a href="{{ route('policies.show', $payment->policy) }}" class="text-blue-600 hover:text-blue-700 font-medium">
                        {{ $payment->policy->policy_number }}
                    </a>
                </div>
                <div class="flex justify-between py-2 border-t border-gray-100">
                    <span class="text-gray-500">Client</span>
                    <a href="{{ route('clients.show', $payment->policy->client) }}" class="text-blue-600 hover:text-blue-700">
                        {{ $payment->policy->client->full_name }}
                    </a>
                </div>
                <div class="flex justify-between py-2 border-t border-gray-100">
                    <span class="text-gray-500">Payment Method</span>
                    <span class="capitalize font-medium">{{ str_replace('_', ' ', $payment->payment_method) }}</span>
                </div>
                <div class="flex justify-between py-2 border-t border-gray-100">
                    <span class="text-gray-500">Payment Date</span>
                    <span>{{ $payment->payment_date->format('d M Y') }}</span>
                </div>
                @if($payment->payment_reference)
                <div class="flex justify-between py-2 border-t border-gray-100">
                    <span class="text-gray-500">Reference</span>
                    <span>{{ $payment->payment_reference }}</span>
                </div>
                @endif
                <div class="flex justify-between py-2 border-t border-gray-100">
                    <span class="text-gray-500">Recorded By</span>
                    <span>{{ $payment->recorder->name }}</span>
                </div>
                <div class="flex justify-between py-2 border-t border-gray-100 text-xs text-gray-400">
                    <span>Created: {{ $payment->created_at->format('d M Y H:i') }}</span>
                </div>
            </div>

            @if($payment->notes)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-sm text-gray-500 mb-1">Notes</p>
                    <p class="text-sm text-gray-700">{{ $payment->notes }}</p>
                </div>
            @endif
        </div>
    </div>
@endsection
