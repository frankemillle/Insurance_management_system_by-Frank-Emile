@extends('layouts.app')

@section('title', $policy->policy_number)

@section('content')
    <div class="mb-6">
        <a href="{{ route('policies.index') }}" class="text-sm text-blue-600 hover:text-blue-700 mb-2 inline-block">&larr; Back to Policies</a>
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">{{ $policy->policy_number }}</h1>
                <p class="text-gray-500 mt-1">
                    <a href="{{ route('clients.show', $policy->client) }}" class="text-blue-600 hover:text-blue-700">{{ $policy->client->full_name }}</a>
                    &middot;
                    <span class="capitalize">{{ $policy->type }} Insurance</span>
                </p>
            </div>
            <div class="flex gap-2">
                @if($policy->status === 'pending')
                    <form method="POST" action="{{ route('policies.activate', $policy) }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg text-sm transition">
                            Activate Policy
                        </button>
                    </form>
                @endif
                @if(in_array($policy->status, ['pending', 'active']))
                    <form method="POST" action="{{ route('policies.cancel', $policy) }}" onsubmit="return confirm('Cancel this policy?')">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 font-medium rounded-lg text-sm transition">
                            Cancel
                        </button>
                    </form>
                @endif
                <a href="{{ route('payments.create', ['policy_id' => $policy->id]) }}"
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm transition">
                    + Record Payment
                </a>
            </div>
        </div>
    </div>

    {{-- Policy Details --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h2 class="font-semibold mb-3">Policy Details</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Status</span>
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full
                            {{ $policy->status === 'active' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $policy->status === 'pending' ? 'bg-amber-100 text-amber-700' : '' }}
                            {{ $policy->status === 'expired' ? 'bg-red-100 text-red-700' : '' }}
                            {{ $policy->status === 'cancelled' ? 'bg-gray-100 text-gray-700' : '' }}">
                            {{ ucfirst($policy->status) }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Type</span>
                        <span class="capitalize font-medium">{{ $policy->type }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Premium</span>
                        <span class="font-medium">RWF {{ number_format($policy->premium_amount, 0) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Coverage</span>
                        <span class="font-medium">RWF {{ number_format($policy->coverage_amount, 0) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Start Date</span>
                        <span>{{ $policy->start_date->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">End Date</span>
                        <span>{{ $policy->end_date->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Duration</span>
                        <span>{{ $policy->start_date->diffInDays($policy->end_date) }} days</span>
                    </div>
                    <div class="flex justify-between text-xs text-gray-400 pt-2 border-t border-gray-100">
                        <span>Created by {{ $policy->creator->name }}</span>
                        <span>{{ $policy->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
                @if($policy->description)
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <p class="text-xs text-gray-500 mb-1">Description</p>
                        <p class="text-sm text-gray-700">{{ $policy->description }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            {{-- Payments --}}
            <div class="bg-white rounded-xl border border-gray-200">
                <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                    <h2 class="font-semibold">Premium Payments ({{ $policy->payments->count() }})</h2>
                    <a href="{{ route('payments.create', ['policy_id' => $policy->id]) }}" class="text-sm text-blue-600 hover:text-blue-700">+ Record</a>
                </div>
                <div class="p-4">
                    @if($policy->payments->count() > 0)
                        <div class="space-y-2">
                            @foreach($policy->payments as $payment)
                                <div class="flex items-center justify-between p-2 hover:bg-gray-50 rounded-lg transition">
                                    <div>
                                        <p class="text-sm font-medium">{{ $payment->transaction_id }}</p>
                                        <p class="text-xs text-gray-500">
                                            {{ $payment->payment_date->format('d M Y') }}
                                            &middot;
                                            <span class="capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</span>
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-semibold {{ $payment->status === 'completed' ? 'text-green-600' : ($payment->status === 'failed' ? 'text-red-600' : 'text-amber-600') }}">
                                            RWF {{ number_format($payment->amount, 0) }}
                                        </p>
                                        <span class="text-xs font-medium
                                            {{ $payment->status === 'completed' ? 'text-green-600' : ($payment->status === 'failed' ? 'text-red-600' : 'text-amber-600') }}">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-400 text-center py-4">No payments recorded yet.</p>
                    @endif
                </div>
            </div>

            {{-- Claims --}}
            <div class="bg-white rounded-xl border border-gray-200">
                <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                    <h2 class="font-semibold">Claims ({{ $policy->claims->count() }})</h2>
                    <a href="{{ route('claims.create', ['policy_id' => $policy->id]) }}" class="text-sm text-blue-600 hover:text-blue-700">+ File Claim</a>
                </div>
                <div class="p-4">
                    @if($policy->claims->count() > 0)
                        <div class="space-y-2">
                            @foreach($policy->claims as $claim)
                                <a href="{{ route('claims.show', $claim) }}" class="flex items-center justify-between p-2 hover:bg-gray-50 rounded-lg transition">
                                    <div>
                                        <p class="text-sm font-medium">{{ $claim->claim_number }}</p>
                                        <p class="text-xs text-gray-500">{{ $claim->incident_date->format('d M Y') }} &middot; RWF {{ number_format($claim->claim_amount, 0) }}</p>
                                    </div>
                                    <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                        {{ $claim->status === 'approved' ? 'bg-green-100 text-green-700' : '' }}
                                        {{ $claim->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                                        {{ $claim->status === 'under_review' ? 'bg-amber-100 text-amber-700' : '' }}">
                                        {{ str_replace('_', ' ', ucfirst($claim->status)) }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-400 text-center py-4">No claims filed yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
