@extends('layouts.app')

@section('title', 'Policies')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold">{{ auth()->user()->isCustomer() ? 'My Policies' : 'Insurance Policies' }}</h1>
            <p class="text-gray-500 mt-1">{{ auth()->user()->isCustomer() ? 'View and request insurance policies' : 'Manage all policy contracts' }}</p>
        </div>
        <a href="{{ route('policies.create') }}"
           class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            {{ auth()->user()->isCustomer() ? 'Request Policy' : 'New Policy' }}
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('policies.index') }}" class="mb-6">
        <div class="flex gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search policy number, client name, phone..."
                   class="flex-1 min-w-[200px] px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">

            <select name="status"
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                <option value="">All Statuses</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="expired" @selected(request('status') === 'expired')>Expired</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
            </select>

            <select name="type"
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                <option value="">All Types</option>
                <option value="motor" @selected(request('type') === 'motor')>Motor</option>
                <option value="medical" @selected(request('type') === 'medical')>Medical</option>
                <option value="property" @selected(request('type') === 'property')>Property</option>
                <option value="life" @selected(request('type') === 'life')>Life</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white font-medium rounded-lg text-sm transition">Filter</button>
            @if(request('search') || request('status') || request('type'))
                <a href="{{ route('policies.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg text-sm transition">Clear</a>
            @endif
        </div>
    </form>

    {{-- Policies Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Policy #</th>
                        @if(!auth()->user()->isCustomer())
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Client</th>
                        @endif
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Type</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Status</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Premium</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Period</th>
                        <th class="text-right px-4 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($policies as $policy)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3">
                                <a href="{{ route('policies.show', $policy) }}" class="font-medium text-blue-600 hover:text-blue-700">
                                    {{ $policy->policy_number }}
                                </a>
                            </td>
                            @if(!auth()->user()->isCustomer())
                            <td class="px-4 py-3">
                                <a href="{{ route('clients.show', $policy->client) }}" class="text-gray-700 hover:text-blue-600">
                                    {{ $policy->client->full_name }}
                                </a>
                            </td>
                            @endif
                            <td class="px-4 py-3 capitalize">{{ $policy->type }}</td>
                            <td class="px-4 py-3">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                    {{ $policy->status === 'active' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $policy->status === 'pending' ? 'bg-amber-100 text-amber-700' : '' }}
                                    {{ $policy->status === 'expired' ? 'bg-red-100 text-red-700' : '' }}
                                    {{ $policy->status === 'cancelled' ? 'bg-gray-100 text-gray-700' : '' }}">
                                    {{ ucfirst($policy->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">RWF {{ number_format($policy->premium_amount, 0) }}</td>
                            <td class="px-4 py-3 text-gray-500 text-xs">{{ $policy->start_date->format('d/m/Y') }} - {{ $policy->end_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('policies.show', $policy) }}"
                                       class="p-1.5 text-gray-400 hover:text-blue-600 transition" title="View">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    @if(!auth()->user()->isCustomer())
                                    <a href="{{ route('policies.edit', $policy) }}"
                                       class="p-1.5 text-gray-400 hover:text-amber-600 transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isCustomer() ? '6' : '7' }}" class="px-4 py-8 text-center text-gray-400">
                                @if(request('search') || request('status') || request('type'))
                                    No policies found matching your filters.
                                @else
                                    No policies yet. <a href="{{ route('policies.create') }}" class="text-blue-600 hover:text-blue-700">Create one</a>.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($policies->hasPages())
            <div class="p-4 border-t border-gray-200">
                {{ $policies->links() }}
            </div>
        @endif
    </div>
@endsection
