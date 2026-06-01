@extends('layouts.app')

@section('title', 'My Dashboard')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Welcome, {{ auth()->user()->name }}</h1>
        <p class="text-gray-500 mt-1">Your Insurance Dashboard</p>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold">{{ $policyCount }}</p>
                    <p class="text-sm text-gray-500">Total Policies</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold">{{ $activePolicyCount }}</p>
                    <p class="text-sm text-gray-500">Active Policies</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold">{{ $pendingPolicyCount }}</p>
                    <p class="text-sm text-gray-500">Pending Policies</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold">{{ $claimCount }}</p>
                    <p class="text-sm text-gray-500">Claims Filed</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Policies --}}
    <div class="bg-white rounded-xl border border-gray-200 mb-6">
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-semibold">My Policies</h2>
            @if($client)
                <a href="{{ route('policies.create') }}?client_id={{ $client->id }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">+ Request New Policy</a>
            @endif
        </div>
        <div class="p-4">
            @if($myPolicies->count() > 0)
                <div class="space-y-3">
                    @foreach($myPolicies as $policy)
                        <a href="{{ route('policies.show', $policy) }}" class="flex items-center gap-3 p-2 hover:bg-gray-50 rounded-lg transition">
                            <div class="w-9 h-9 rounded-lg flex items-center justify-center text-xs font-bold uppercase
                                {{ $policy->status === 'active' ? 'bg-green-100 text-green-700' : ($policy->status === 'pending' ? 'bg-amber-100 text-amber-700' : ($policy->status === 'expired' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700')) }}">
                                {{ substr($policy->type, 0, 3) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium truncate">{{ $policy->policy_number }}</p>
                                <p class="text-xs text-gray-500">{{ ucfirst($policy->type) }} Insurance • RWF {{ number_format($policy->premium_amount, 0) }}</p>
                            </div>
                            <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                {{ $policy->status === 'active' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $policy->status === 'pending' ? 'bg-amber-100 text-amber-700' : '' }}
                                {{ $policy->status === 'expired' ? 'bg-red-100 text-red-700' : '' }}
                                {{ $policy->status === 'cancelled' ? 'bg-gray-100 text-gray-700' : '' }}">
                                {{ ucfirst($policy->status) }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-400 text-center py-4">
                    @if($client)
                        You have no policies yet. <a href="{{ route('policies.create') }}?client_id={{ $client->id }}" class="text-blue-600 hover:text-blue-700">Request one now</a>.
                    @else
                        No policies found. Please contact support.
                    @endif
                </p>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Payments --}}
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold">My Payments</h2>
                @if($myPolicies->where('status', 'pending')->count() > 0)
                    <a href="{{ route('payments.create') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">+ Make Payment</a>
                @endif
            </div>
            <div class="p-4">
                @if($myPayments->count() > 0)
                    <div class="space-y-3">
                        @foreach($myPayments as $payment)
                            <a href="{{ route('payments.show', $payment) }}" class="flex items-center gap-3 p-2 hover:bg-gray-50 rounded-lg transition">
                                <div class="w-9 h-9 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium truncate">{{ $payment->transaction_id }}</p>
                                    <p class="text-xs text-gray-500">{{ $payment->payment_date->format('d M Y') }} • {{ str_replace('_', ' ', ucfirst($payment->payment_method)) }}</p>
                                </div>
                                <span class="text-sm font-semibold text-green-600">RWF {{ number_format($payment->amount, 0) }}</span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-400 text-center py-4">No payments yet.</p>
                @endif
            </div>
        </div>

        {{-- Recent Claims --}}
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold">My Claims</h2>
                @if($activePolicyCount > 0)
                    <a href="{{ route('claims.create') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">+ File Claim</a>
                @endif
            </div>
            <div class="p-4">
                @if($myClaims->count() > 0)
                    <div class="space-y-3">
                        @foreach($myClaims as $claim)
                            <a href="{{ route('claims.show', $claim) }}" class="flex items-center gap-3 p-2 hover:bg-gray-50 rounded-lg transition">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center text-xs font-bold
                                    {{ $claim->status === 'approved' ? 'bg-green-100 text-green-700' : ($claim->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ substr($claim->claim_number, -4) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium truncate">{{ $claim->claim_number }}</p>
                                    <p class="text-xs text-gray-500">RWF {{ number_format($claim->claim_amount, 0) }} • {{ $claim->incident_date->format('d M Y') }}</p>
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
                    <p class="text-sm text-gray-400 text-center py-4">
                        @if($activePolicyCount > 0)
                            No claims yet. <a href="{{ route('claims.create') }}" class="text-blue-600 hover:text-blue-700">File one</a>.
                        @else
                            You need an active policy to file a claim.
                        @endif
                    </p>
                @endif
            </div>
        </div>
    </div>
@endsection
