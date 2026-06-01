@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Admin Dashboard</h1>
        <p class="text-gray-500 mt-1">Overview — Kigali Office</p>
    </div>

    {{-- Key Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold">{{ $totalClients }}</p>
                    <p class="text-sm text-gray-500">Total Clients</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold">{{ $activePolicies }}</p>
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
                    <p class="text-2xl font-bold">{{ $claimsUnderReview }}</p>
                    <p class="text-sm text-gray-500">Claims Under Review</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold">RWF {{ number_format($totalPayments, 0) }}</p>
                    <p class="text-sm text-gray-500">Total Collected</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Secondary Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Total Policies</p>
            <p class="text-xl font-bold">{{ $totalPolicies }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Expired Policies</p>
            <p class="text-xl font-bold text-red-600">{{ $expiredPolicies }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Pending Payments</p>
            <p class="text-xl font-bold text-amber-600">{{ $pendingPayments }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Approved Claims</p>
            <p class="text-xl font-bold text-green-600">{{ $approvedClaims }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Rejected Claims</p>
            <p class="text-xl font-bold text-red-600">{{ $rejectedClaims }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Total Paid Out</p>
            <p class="text-xl font-bold">RWF {{ number_format($totalClaimAmount, 0) }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Claims --}}
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold">Recent Claims</h2>
                <a href="{{ route('claims.index') }}" class="text-sm text-blue-600 hover:text-blue-700">View All</a>
            </div>
            <div class="p-4">
                @if($recentClaims->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentClaims as $claim)
                            <a href="{{ route('claims.show', $claim) }}" class="flex items-center gap-3 p-2 hover:bg-gray-50 rounded-lg transition">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center text-xs font-bold
                                    {{ $claim->status === 'approved' ? 'bg-green-100 text-green-700' : ($claim->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ substr($claim->claim_number, -4) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium truncate">{{ $claim->policy->client->full_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $claim->claim_number }} • RWF {{ number_format($claim->claim_amount, 0) }}</p>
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
                    <p class="text-sm text-gray-400 text-center py-4">No claims yet.</p>
                @endif
            </div>
        </div>

        {{-- Payment Stats & Recent --}}
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold">Payment Methods</h2>
                <a href="{{ route('payments.index') }}" class="text-sm text-blue-600 hover:text-blue-700">View All</a>
            </div>
            <div class="p-4">
                @if($paymentStats->count() > 0)
                    <div class="space-y-3">
                        @foreach($paymentStats as $stat)
                            <div class="flex items-center justify-between p-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium capitalize">{{ str_replace('_', ' ', $stat->payment_method) }}</span>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold">RWF {{ number_format($stat->total, 0) }}</p>
                                    <p class="text-xs text-gray-500">{{ $stat->count }} transactions</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-400 text-center py-4">No payment data yet.</p>
                @endif
            </div>

            @if($recentPayments->count() > 0)
                <div class="border-t border-gray-200 p-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Recent Payments</p>
                    <div class="space-y-2">
                        @foreach($recentPayments as $payment)
                            <a href="{{ route('payments.show', $payment) }}" class="flex items-center justify-between p-2 hover:bg-gray-50 rounded-lg transition">
                                <div>
                                    <p class="text-sm font-medium">{{ $payment->policy->client->full_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $payment->transaction_id }}</p>
                                </div>
                                <span class="text-sm font-semibold text-green-600">RWF {{ number_format($payment->amount, 0) }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
