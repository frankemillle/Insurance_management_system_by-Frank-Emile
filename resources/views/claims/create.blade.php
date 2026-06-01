@extends('layouts.app')

@section('title', 'File Claim')

@section('content')
    <div class="mb-6">
        <a href="{{ route('claims.index') }}" class="text-sm text-blue-600 hover:text-blue-700 mb-2 inline-block">&larr; Back to Claims</a>
        <h1 class="text-2xl font-bold">File New Claim</h1>
        <p class="text-gray-500 mt-1">Report an incident and file an insurance claim</p>
    </div>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('claims.store') }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
            @csrf

            <div>
                <label for="policy_id" class="block text-sm font-medium text-gray-700 mb-1">Policy *</label>
                <select id="policy_id" name="policy_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('policy_id') border-red-500 @enderror">
                    <option value="">Select an active policy...</option>
                    @foreach($policies as $policy)
                        <option value="{{ $policy->id }}" @selected(old('policy_id') == $policy->id || request('policy_id') == $policy->id)>
                            {{ $policy->policy_number }} — {{ $policy->client->full_name }} ({{ ucfirst($policy->type) }})
                        </option>
                    @endforeach
                </select>
                @error('policy_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                <p class="text-xs text-gray-400 mt-1">Only active policies are shown. The system will validate coverage dates automatically.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="incident_date" class="block text-sm font-medium text-gray-700 mb-1">Incident Date *</label>
                    <input type="date" id="incident_date" name="incident_date" value="{{ old('incident_date') }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('incident_date') border-red-500 @enderror">
                    @error('incident_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="claim_amount" class="block text-sm font-medium text-gray-700 mb-1">Claim Amount (RWF) *</label>
                    <input type="number" id="claim_amount" name="claim_amount" value="{{ old('claim_amount') }}" required min="0.01" step="0.01"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('claim_amount') border-red-500 @enderror">
                    @error('claim_amount') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Incident Description *</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('description') border-red-500 @enderror"
                          placeholder="Describe what happened, when, where, and any other relevant details...">{{ old('description') }}</textarea>
                @error('description') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 text-sm text-amber-800">
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="font-medium">Automatic Validation</p>
                        <p class="mt-1">The system will verify that the selected policy was active on the incident date and that premiums have been paid. Claims are initially marked as <strong>Under Review</strong> pending manager approval.</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm transition">
                    File Claim
                </button>
                <a href="{{ route('claims.index') }}"
                   class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg text-sm transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
