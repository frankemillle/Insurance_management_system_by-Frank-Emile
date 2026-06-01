<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Policy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PolicyController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $query = Policy::with(['client', 'creator']);

        // Customers can only see their own policies
        if ($user->isCustomer()) {
            $client = $user->clientRecord;
            if (! $client) {
                $policies = collect();
                return view('policies.index', compact('policies'));
            }
            $query->where('client_id', $client->id);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('policy_number', 'like', "%{$search}%")
                  ->orWhereHas('client', function ($cq) use ($search) {
                      $cq->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($type = $request->get('type')) {
            $query->where('type', $type);
        }

        $policies = $query->latest()->paginate(15);

        return view('policies.index', compact('policies'));
    }

    public function create(): View
    {
        $user = auth()->user();

        // Customers auto-assign to their client record
        if ($user->isCustomer()) {
            $client = $user->clientRecord;
            if (! $client) {
                return redirect()->route('policies.index')
                    ->with('error', 'No client profile found. Please contact support.');
            }
            $clients = collect([$client]);
            return view('policies.create', compact('clients'));
        }

        $clients = Client::orderBy('first_name')->get();
        return view('policies.create', compact('clients'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'type' => ['required', 'in:motor,medical,property,life'],
            'premium_amount' => ['required', 'numeric', 'min:0'],
            'coverage_amount' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = auth()->user();

        // Customers can only create policies for their own client record
        if ($user->isCustomer()) {
            $client = $user->clientRecord;
            if (! $client || $validated['client_id'] != $client->id) {
                return back()->withErrors(['client_id' => 'Invalid client.'])->withInput();
            }
        }

        $validated['policy_number'] = 'POL-' . strtoupper(substr($validated['type'], 0, 3)) . '-' . strtoupper(uniqid());
        $validated['status'] = 'pending';
        $validated['created_by'] = auth()->id();

        Policy::create($validated);

        return redirect()->route('policies.index')
            ->with('success', 'Policy created successfully. Status is Pending Payment.');
    }

    public function show(Policy $policy): View
    {
        $policy->load(['client', 'creator', 'payments' => function ($query) {
            $query->latest();
        }, 'claims' => function ($query) {
            $query->latest();
        }]);

        return view('policies.show', compact('policy'));
    }

    public function edit(Policy $policy): View
    {
        if (auth()->user()->isCustomer()) {
            abort(403, 'Unauthorized.');
        }

        $clients = Client::orderBy('first_name')->get();
        return view('policies.edit', compact('policy', 'clients'));
    }

    public function update(Request $request, Policy $policy): RedirectResponse
    {
        if (auth()->user()->isCustomer()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'type' => ['required', 'in:motor,medical,property,life'],
            'premium_amount' => ['required', 'numeric', 'min:0'],
            'coverage_amount' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $policy->update($validated);

        return redirect()->route('policies.index')
            ->with('success', 'Policy updated successfully.');
    }

    public function destroy(Policy $policy): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Only administrators can delete records.');
        }

        $policy->delete();

        return redirect()->route('policies.index')
            ->with('success', 'Policy deleted successfully.');
    }

    public function activate(Policy $policy): RedirectResponse
    {
        if (auth()->user()->isCustomer()) {
            abort(403, 'Unauthorized.');
        }

        if ($policy->status !== 'pending') {
            return back()->with('error', 'Only pending policies can be activated.');
        }

        $policy->update(['status' => 'active']);

        return redirect()->route('policies.show', $policy)
            ->with('success', 'Policy activated successfully.');
    }

    public function cancel(Policy $policy): RedirectResponse
    {
        if (auth()->user()->isCustomer()) {
            abort(403, 'Unauthorized.');
        }

        if (!in_array($policy->status, ['pending', 'active'])) {
            return back()->with('error', 'Policy cannot be cancelled in its current state.');
        }

        $policy->update(['status' => 'cancelled']);

        return redirect()->route('policies.show', $policy)
            ->with('success', 'Policy cancelled successfully.');
    }
}
