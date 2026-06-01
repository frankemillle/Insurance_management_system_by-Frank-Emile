@extends('layouts.app')

@section('title', 'Agent Dashboard')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Welcome, {{ auth()->user()->name }}</h1>
        <p class="text-gray-500 mt-1">Agent Dashboard — Kigali Office</p>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold">{{ $myClientsCount }}</p>
                    <p class="text-sm text-gray-500">My Clients</p>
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
                    <p class="text-2xl font-bold">{{ $activePoliciesCount }}</p>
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
                    <p class="text-2xl font-bold">{{ $pendingPoliciesCount }}</p>
                    <p class="text-sm text-gray-500">Pending Payments</p>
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
                    <p class="text-2xl font-bold">{{ $underReviewClaims }}</p>
                    <p class="text-sm text-gray-500">Claims Under Review</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold">{{ $myPoliciesCount }}</p>
                    <p class="text-sm text-gray-500">Total Policies</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-cyan-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold">{{ $myClaimsCount }}</p>
                    <p class="text-sm text-gray-500">Total Claims Filed</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Clients --}}
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold">Recent Clients</h2>
                <a href="{{ route('clients.create') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">+ New</a>
            </div>
            <div class="p-4">
                @if($recentClients->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentClients as $client)
                            <a href="{{ route('clients.show', $client) }}" class="flex items-center gap-3 p-2 hover:bg-gray-50 rounded-lg transition">
                                <div class="w-9 h-9 bg-gray-100 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-medium text-gray-600">{{ strtoupper(substr($client->first_name, 0, 1)) }}{{ strtoupper(substr($client->last_name, 0, 1)) }}</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium truncate">{{ $client->full_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $client->phone }} • {{ $client->email }}</p>
                                </div>
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-400 text-center py-4">No clients yet. Start by creating one.</p>
                @endif
            </div>
        </div>

        {{-- Recent Policies --}}
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold">Recent Policies</h2>
                <a href="{{ route('policies.create') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">+ New</a>
            </div>
            <div class="p-4">
                @if($recentPolicies->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentPolicies as $policy)
                            <a href="{{ route('policies.show', $policy) }}" class="flex items-center gap-3 p-2 hover:bg-gray-50 rounded-lg transition">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center text-xs font-bold uppercase
                                    {{ $policy->status === 'active' ? 'bg-green-100 text-green-700' : ($policy->status === 'pending' ? 'bg-amber-100 text-amber-700' : ($policy->status === 'expired' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700')) }}">
                                    {{ substr($policy->type, 0, 3) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium truncate">{{ $policy->policy_number }}</p>
                                    <p class="text-xs text-gray-500">{{ $policy->client->full_name }} • RWF {{ number_format($policy->premium_amount, 0) }}</p>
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
                    <p class="text-sm text-gray-400 text-center py-4">No policies yet.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
