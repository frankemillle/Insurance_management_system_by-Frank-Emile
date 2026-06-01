@extends('layouts.app')

@section('title', $client->full_name)

@section('content')
    <div class="mb-6">
        <a href="{{ route('clients.index') }}" class="text-sm text-blue-600 hover:text-blue-700 mb-2 inline-block">&larr; Back to Clients</a>
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">{{ $client->full_name }}</h1>
                <p class="text-gray-500 mt-1">Client Profile</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('clients.edit', $client) }}"
                   class="px-4 py-2 bg-amber-100 hover:bg-amber-200 text-amber-700 font-medium rounded-lg text-sm transition">
                    Edit
                </a>
                <a href="{{ route('policies.create', ['client_id' => $client->id]) }}"
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm transition">
                    + New Policy
                </a>
            </div>
        </div>
    </div>

    {{-- Client Info --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <span class="text-lg font-bold text-blue-600">{{ strtoupper(substr($client->first_name, 0, 1)) }}{{ strtoupper(substr($client->last_name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <p class="font-semibold">{{ $client->full_name }}</p>
                        <p class="text-xs text-gray-500">Created by {{ $client->creator->name }}</p>
                    </div>
                </div>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between py-1">
                        <span class="text-gray-500">Email</span>
                        <span>{{ $client->email }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-gray-500">Phone</span>
                        <span>{{ $client->phone }}</span>
                    </div>
                    @if($client->id_number)
                    <div class="flex justify-between py-1">
                        <span class="text-gray-500">ID Number</span>
                        <span>{{ $client->id_number }}</span>
                    </div>
                    @endif
                    @if($client->date_of_birth)
                    <div class="flex justify-between py-1">
                        <span class="text-gray-500">Date of Birth</span>
                        <span>{{ $client->date_of_birth->format('d M Y') }}</span>
                    </div>
                    @endif
                    @if($client->address)
                    <div class="pt-1">
                        <span class="text-gray-500 block mb-1">Address</span>
                        <p class="text-gray-700">{{ $client->address }}</p>
                    </div>
                    @endif
                    <div class="flex justify-between py-1 text-xs text-gray-400 pt-2 border-t border-gray-100">
                        <span>Created: {{ $client->created_at->format('d M Y') }}</span>
                        <span>Updated: {{ $client->updated_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            {{-- Policies --}}
            <div class="bg-white rounded-xl border border-gray-200">
                <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                    <h2 class="font-semibold">Insurance Policies ({{ $client->policies->count() }})</h2>
                </div>
                <div class="p-4">
                    @if($client->policies->count() > 0)
                        <div class="space-y-3">
                            @foreach($client->policies as $policy)
                                <a href="{{ route('policies.show', $policy) }}" class="block p-3 border border-gray-100 rounded-lg hover:bg-gray-50 transition">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-medium text-sm">{{ $policy->policy_number }}</span>
                                        <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                            {{ $policy->status === 'active' ? 'bg-green-100 text-green-700' : '' }}
                                            {{ $policy->status === 'pending' ? 'bg-amber-100 text-amber-700' : '' }}
                                            {{ $policy->status === 'expired' ? 'bg-red-100 text-red-700' : '' }}
                                            {{ $policy->status === 'cancelled' ? 'bg-gray-100 text-gray-700' : '' }}">
                                            {{ ucfirst($policy->status) }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-4 text-xs text-gray-500">
                                        <span class="capitalize">{{ $policy->type }}</span>
                                        <span>Premium: RWF {{ number_format($policy->premium_amount, 0) }}</span>
                                        <span>{{ $policy->start_date->format('d M Y') }} - {{ $policy->end_date->format('d M Y') }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-400 text-center py-4">No policies yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
