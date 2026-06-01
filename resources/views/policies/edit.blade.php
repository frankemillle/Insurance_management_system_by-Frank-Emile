@extends('layouts.app')

@section('title', 'Edit Policy')

@section('content')
    <div class="mb-6">
        <a href="{{ route('policies.show', $policy) }}" class="text-sm text-blue-600 hover:text-blue-700 mb-2 inline-block">&larr; Back to Policy</a>
        <h1 class="text-2xl font-bold">Edit Policy</h1>
        <p class="text-gray-500 mt-1">{{ $policy->policy_number }}</p>
    </div>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('policies.update', $policy) }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
            @csrf @method('PUT')

            <div>
                <label for="client_id" class="block text-sm font-medium text-gray-700 mb-1">Client *</label>
                <select id="client_id" name="client_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" @selected(old('client_id', $policy->client_id) == $client->id)>
                            {{ $client->full_name }} ({{ $client->phone }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Policy Type *</label>
                <select id="type" name="type" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    <option value="motor" @selected(old('type', $policy->type) === 'motor')>Motor Insurance</option>
                    <option value="medical" @selected(old('type', $policy->type) === 'medical')>Medical Insurance</option>
                    <option value="property" @selected(old('type', $policy->type) === 'property')>Property Insurance</option>
                    <option value="life" @selected(old('type', $policy->type) === 'life')>Life Insurance</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="premium_amount" class="block text-sm font-medium text-gray-700 mb-1">Premium Amount (RWF) *</label>
                    <input type="number" id="premium_amount" name="premium_amount" value="{{ old('premium_amount', $policy->premium_amount) }}" required min="0" step="0.01"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>
                <div>
                    <label for="coverage_amount" class="block text-sm font-medium text-gray-700 mb-1">Coverage Amount (RWF) *</label>
                    <input type="number" id="coverage_amount" name="coverage_amount" value="{{ old('coverage_amount', $policy->coverage_amount) }}" required min="0" step="0.01"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Start Date *</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $policy->start_date->format('Y-m-d')) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">End Date *</label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $policy->end_date->format('Y-m-d')) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">{{ old('description', $policy->description) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm transition">
                    Update Policy
                </button>
                <a href="{{ route('policies.show', $policy) }}"
                   class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg text-sm transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
