@extends('layouts.app')

@section('title', 'Create Policy')

@section('content')
    <div class="mb-6">
        <a href="{{ route('policies.index') }}" class="text-sm text-blue-600 hover:text-blue-700 mb-2 inline-block">&larr; Back to Policies</a>
        <h1 class="text-2xl font-bold">Create New Policy</h1>
        <p class="text-gray-500 mt-1">Draft a new insurance policy for a client</p>
    </div>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('policies.store') }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
            @csrf

            <div>
                <label for="client_id" class="block text-sm font-medium text-gray-700 mb-1">Client *</label>
                <select id="client_id" name="client_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    <option value="">Select a client...</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" @selected(old('client_id') == $client->id || request('client_id') == $client->id)>
                            {{ $client->full_name }} ({{ $client->phone }})
                        </option>
                    @endforeach
                </select>
                @error('client_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Policy Type *</label>
                <select id="type" name="type" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('type') border-red-500 @enderror">
                    <option value="">Select type...</option>
                    <option value="motor" @selected(old('type') === 'motor')>Motor Insurance</option>
                    <option value="medical" @selected(old('type') === 'medical')>Medical Insurance</option>
                    <option value="property" @selected(old('type') === 'property')>Property Insurance</option>
                    <option value="life" @selected(old('type') === 'life')>Life Insurance</option>
                </select>
                @error('type') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="premium_amount" class="block text-sm font-medium text-gray-700 mb-1">Premium Amount (RWF) *</label>
                    <input type="number" id="premium_amount" name="premium_amount" value="{{ old('premium_amount') }}" required min="0" step="0.01"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('premium_amount') border-red-500 @enderror">
                    @error('premium_amount') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="coverage_amount" class="block text-sm font-medium text-gray-700 mb-1">Coverage Amount (RWF) *</label>
                    <input type="number" id="coverage_amount" name="coverage_amount" value="{{ old('coverage_amount') }}" required min="0" step="0.01"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('coverage_amount') border-red-500 @enderror">
                    @error('coverage_amount') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Start Date *</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('start_date') border-red-500 @enderror">
                    @error('start_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">End Date *</label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('end_date') border-red-500 @enderror">
                    @error('end_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">{{ old('description') }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm transition">
                    Create Policy
                </button>
                <a href="{{ route('policies.index') }}"
                   class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg text-sm transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
