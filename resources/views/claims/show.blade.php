@extends('layouts.app')

@section('title', $claim->claim_number)

@section('content')
    <div class="mb-6">
        <a href="{{ route('claims.index') }}" class="text-sm text-blue-600 hover:text-blue-700 mb-2 inline-block">&larr; Back to Claims</a>
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">{{ $claim->claim_number }}</h1>
                <p class="text-gray-500 mt-1">
                    <a href="{{ route('clients.show', $claim->policy->client) }}" class="text-blue-600 hover:text-blue-700">{{ $claim->policy->client->full_name }}</a>
                    &middot;
                    <a href="{{ route('policies.show', $claim->policy) }}" class="text-blue-600 hover:text-blue-700">{{ $claim->policy->policy_number }}</a>
                </p>
            </div>
            <span class="text-sm font-medium px-3 py-1 rounded-full
                {{ $claim->status === 'approved' ? 'bg-green-100 text-green-700' : '' }}
                {{ $claim->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                {{ $claim->status === 'under_review' ? 'bg-amber-100 text-amber-700' : '' }}">
                @if($claim->status === 'under_review')
                    Under Review
                @else
                    {{ ucfirst($claim->status) }}
                @endif
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Claim Details --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="font-semibold mb-4">Claim Details</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between py-2 border-t border-gray-100">
                        <span class="text-gray-500">Incident Date</span>
                        <span class="font-medium">{{ $claim->incident_date->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-t border-gray-100">
                        <span class="text-gray-500">Claim Amount</span>
                        <span class="font-medium">RWF {{ number_format($claim->claim_amount, 0) }}</span>
                    </div>
                    @if($claim->approved_amount)
                    <div class="flex justify-between py-2 border-t border-gray-100">
                        <span class="text-gray-500">Approved Amount</span>
                        <span class="font-medium text-green-600">RWF {{ number_format($claim->approved_amount, 0) }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between py-2 border-t border-gray-100">
                        <span class="text-gray-500">Filed By</span>
                        <span>{{ $claim->filer->name }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-t border-gray-100">
                        <span class="text-gray-500">Filed On</span>
                        <span>{{ $claim->created_at->format('d M Y H:i') }}</span>
                    </div>
                    @if($claim->reviewed_by)
                    <div class="flex justify-between py-2 border-t border-gray-100">
                        <span class="text-gray-500">Reviewed By</span>
                        <span>{{ $claim->reviewer->name }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-t border-gray-100">
                        <span class="text-gray-500">Reviewed On</span>
                        <span>{{ $claim->reviewed_at->format('d M Y H:i') }}</span>
                    </div>
                    @endif
                </div>

                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-sm text-gray-500 mb-2">Incident Description</p>
                    <p class="text-sm text-gray-700 leading-relaxed">{{ $claim->description }}</p>
                </div>

                @if($claim->admin_notes)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-sm text-gray-500 mb-2">Admin Notes</p>
                    <p class="text-sm text-gray-700 leading-relaxed">{{ $claim->admin_notes }}</p>
                </div>
                @endif

                @if($claim->rejection_reason)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-sm text-red-600 font-medium mb-2">Rejection Reason</p>
                    <div class="p-3 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-sm text-red-700">{{ $claim->rejection_reason }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4">
            {{-- Policy Info --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Policy Details</h3>
                <div class="space-y-2 text-sm">
                    <p><a href="{{ route('policies.show', $claim->policy) }}" class="text-blue-600 hover:text-blue-700 font-medium">{{ $claim->policy->policy_number }}</a></p>
                    <p class="text-gray-500 capitalize">{{ $claim->policy->type }} Insurance</p>
                    <p class="text-gray-500">Coverage: RWF {{ number_format($claim->policy->coverage_amount, 0) }}</p>
                    <p class="text-gray-500">Premium: RWF {{ number_format($claim->policy->premium_amount, 0) }}</p>
                    <p class="text-gray-500 text-xs">{{ $claim->policy->start_date->format('d M Y') }} - {{ $claim->policy->end_date->format('d M Y') }}</p>
                </div>
            </div>

            {{-- Admin Actions --}}
            @if(auth()->user()->isAdmin() && $claim->status === 'under_review')
                <div class="bg-white rounded-xl border border-gray-200 p-4">
                    <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Manager Actions</h3>

                    {{-- Approve --}}
                    <form method="POST" action="{{ route('claims.approve', $claim) }}" class="mb-3">
                        @csrf
                        <div class="space-y-2">
                            <label for="approved_amount" class="block text-sm font-medium text-gray-700">Approved Amount (RWF)</label>
                            <input type="number" id="approved_amount" name="approved_amount" step="0.01" min="0.01" max="{{ $claim->claim_amount }}"
                                   value="{{ $claim->claim_amount }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition">
                            <p class="text-xs text-gray-400">Max: RWF {{ number_format($claim->claim_amount, 0) }}</p>
                            <textarea name="admin_notes" rows="2" placeholder="Admin notes (optional)"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"></textarea>
                            <button type="submit"
                                    class="w-full py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg text-sm transition">
                                Approve Payout
                            </button>
                        </div>
                    </form>

                    {{-- Reject --}}
                    <form method="POST" action="{{ route('claims.reject', $claim) }}" onsubmit="return confirm('Are you sure you want to reject this claim? This action cannot be undone.')">
                        @csrf
                        <div class="space-y-2">
                            <label for="rejection_reason" class="block text-sm font-medium text-gray-700">Rejection Reason *</label>
                            <textarea id="rejection_reason" name="rejection_reason" rows="3" required
                                      placeholder="Explain why this claim is being rejected..."
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition"></textarea>
                            <button type="submit"
                                    class="w-full py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg text-sm transition">
                                Reject Claim
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection
