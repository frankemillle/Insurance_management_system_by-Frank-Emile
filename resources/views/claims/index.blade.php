@extends('layouts.app')

@section('title', 'Claims')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold">{{ auth()->user()->isCustomer() ? 'My Claims' : 'Insurance Claims' }}</h1>
            <p class="text-gray-500 mt-1">{{ auth()->user()->isCustomer() ? 'View and file insurance claims' : 'Manage and review all claims' }}</p>
        </div>
        <a href="{{ route('claims.create') }}"
           class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            File Claim
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('claims.index') }}" class="mb-6">
        <div class="flex gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search claim number or client name..."
                   class="flex-1 min-w-[200px] px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">

            <select name="status"
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                <option value="">All Statuses</option>
                <option value="under_review" @selected(request('status') === 'under_review')>Under Review</option>
                <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white font-medium rounded-lg text-sm transition">Filter</button>
            @if(request('search') || request('status'))
                <a href="{{ route('claims.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg text-sm transition">Clear</a>
            @endif
        </div>
    </form>

    {{-- Claims Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Claim #</th>
                        @if(!auth()->user()->isCustomer())
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Client</th>
                        @endif
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Policy</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Incident Date</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Claim Amount</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Status</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Filed By</th>
                        <th class="text-right px-4 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($claims as $claim)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3">
                                <a href="{{ route('claims.show', $claim) }}" class="font-medium text-blue-600 hover:text-blue-700">
                                    {{ $claim->claim_number }}
                                </a>
                            </td>
                            @if(!auth()->user()->isCustomer())
                            <td class="px-4 py-3">{{ $claim->policy->client->full_name }}</td>
                            @endif
                            <td class="px-4 py-3">
                                <a href="{{ route('policies.show', $claim->policy) }}" class="text-blue-600 hover:text-blue-700">
                                    {{ $claim->policy->policy_number }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-gray-500">{{ $claim->incident_date->format('d M Y') }}</td>
                            <td class="px-4 py-3 font-medium">RWF {{ number_format($claim->claim_amount, 0) }}</td>
                            <td class="px-4 py-3">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                    {{ $claim->status === 'approved' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $claim->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                                    {{ $claim->status === 'under_review' ? 'bg-amber-100 text-amber-700' : '' }}">
                                    @if($claim->status === 'under_review')
                                        Under Review
                                    @else
                                        {{ ucfirst($claim->status) }}
                                    @endif
                                </span>
                            </td>
                            @if(!auth()->user()->isCustomer())
                            <td class="px-4 py-3 text-gray-500">{{ $claim->filer->name }}</td>
                            @endif
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('claims.show', $claim) }}"
                                   class="p-1.5 text-gray-400 hover:text-blue-600 transition inline-block" title="View">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isCustomer() ? '6' : '8' }}" class="px-4 py-8 text-center text-gray-400">
                                @if(request('search') || request('status'))
                                    No claims found matching your filters.
                                @else
                                    No claims yet. <a href="{{ route('claims.create') }}" class="text-blue-600 hover:text-blue-700">File one</a>.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($claims->hasPages())
            <div class="p-4 border-t border-gray-200">
                {{ $claims->links() }}
            </div>
        @endif
    </div>
@endsection
