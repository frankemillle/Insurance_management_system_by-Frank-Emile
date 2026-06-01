<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Policy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClaimController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $query = Claim::with(['policy.client', 'filer', 'reviewer']);

        // Customers can only see claims for their own policies
        if ($user->isCustomer()) {
            $client = $user->clientRecord;
            if (! $client) {
                $claims = collect();
                return view('claims.index', compact('claims'));
            }
            $query->whereHas('policy', function ($q) use ($client) {
                $q->where('client_id', $client->id);
            });
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('claim_number', 'like', "%{$search}%")
                  ->orWhereHas('policy.client', function ($cq) use ($search) {
                      $cq->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%");
                  });
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $claims = $query->latest()->paginate(15);

        return view('claims.index', compact('claims'));
    }

    public function create(): View
    {
        $user = auth()->user();

        $query = Policy::with('client')->where('status', 'active');

        // Customers can only file claims on their own policies
        if ($user->isCustomer()) {
            $client = $user->clientRecord;
            if (! $client) {
                return redirect()->route('claims.index')
                    ->with('error', 'No client profile found. Please contact support.');
            }
            $query->where('client_id', $client->id);
        }

        $policies = $query->orderBy('policy_number')->get();

        return view('claims.create', compact('policies'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'policy_id' => ['required', 'exists:policies,id'],
            'incident_date' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['required', 'string', 'max:5000'],
            'claim_amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        $user = auth()->user();

        $policy = Policy::with('client')->findOrFail($validated['policy_id']);

        // Customers can only file claims on their own policies
        if ($user->isCustomer()) {
            $client = $user->clientRecord;
            if (! $client || $policy->client_id !== $client->id) {
                return back()->withErrors(['policy_id' => 'Invalid policy selected.'])->withInput();
            }
        }

        // Validate the claim
        if ($policy->status !== 'active') {
            return back()->withErrors(['policy_id' => 'This policy is not active. Claims can only be filed on active policies.'])->withInput();
        }

        if ($policy->end_date->isPast()) {
            return back()->withErrors(['policy_id' => 'This policy has expired. Claims cannot be filed on expired policies.'])->withInput();
        }

        // Validate incident date falls within policy coverage period
        $incidentDate = \Carbon\Carbon::parse($validated['incident_date']);
        if ($incidentDate->lt($policy->start_date) || $incidentDate->gt($policy->end_date)) {
            return back()->withErrors(['incident_date' => 'The incident date must fall within the policy coverage period (' . $policy->start_date->format('d M Y') . ' - ' . $policy->end_date->format('d M Y') . ').'])->withInput();
        }

        // Verify premium payments have been made
        $hasPaidPremium = $policy->payments()
            ->where('status', 'completed')
            ->exists();

        if (!$hasPaidPremium) {
            return back()->withErrors(['policy_id' => 'Cannot file a claim on this policy. No completed premium payments found.'])->withInput();
        }

        $validated['claim_number'] = 'CLM-' . strtoupper(uniqid());
        $validated['status'] = 'under_review';
        $validated['filed_by'] = auth()->id();

        Claim::create($validated);

        return redirect()->route('claims.index')
            ->with('success', 'Claim filed successfully. Status is Under Review.');
    }

    public function show(Claim $claim): View
    {
        $claim->load(['policy.client', 'filer', 'reviewer']);
        return view('claims.show', compact('claim'));
    }

    public function approve(Request $request, Claim $claim): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Only admins can approve claims.');
        }

        if ($claim->status !== 'under_review') {
            return back()->with('error', 'Only claims under review can be approved.');
        }

        $validated = $request->validate([
            'approved_amount' => ['required', 'numeric', 'min:0.01', 'max:' . $claim->claim_amount],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $claim->update([
            'status' => 'approved',
            'approved_amount' => $validated['approved_amount'],
            'admin_notes' => $validated['admin_notes'],
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->route('claims.show', $claim)
            ->with('success', 'Claim approved successfully. Payout amount: RWF ' . number_format($validated['approved_amount'], 2));
    }

    public function reject(Request $request, Claim $claim): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Only admins can reject claims.');
        }

        if ($claim->status !== 'under_review') {
            return back()->with('error', 'Only claims under review can be rejected.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:5000'],
        ]);

        $claim->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->route('claims.show', $claim)
            ->with('success', 'Claim rejected successfully.');
    }
}
