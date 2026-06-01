<?php

namespace App\Http\Controllers;

use App\Models\Policy;
use App\Models\PremiumPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $query = PremiumPayment::with(['policy.client', 'recorder']);

        // Customers can only see payments for their own policies
        if ($user->isCustomer()) {
            $client = $user->clientRecord;
            if (! $client) {
                $payments = collect();
                return view('payments.index', compact('payments'));
            }
            $query->whereHas('policy', function ($q) use ($client) {
                $q->where('client_id', $client->id);
            });
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                  ->orWhere('payment_reference', 'like', "%{$search}%")
                  ->orWhereHas('policy.client', function ($cq) use ($search) {
                      $cq->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%");
                  });
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($method = $request->get('payment_method')) {
            $query->where('payment_method', $method);
        }

        $payments = $query->latest()->paginate(15);

        return view('payments.index', compact('payments'));
    }

    public function create(): View
    {
        $user = auth()->user();

        $query = Policy::with('client')->whereIn('status', ['pending', 'active']);

        // Customers can only make payments on their own policies
        if ($user->isCustomer()) {
            $client = $user->clientRecord;
            if (! $client) {
                return redirect()->route('payments.index')
                    ->with('error', 'No client profile found. Please contact support.');
            }
            $query->where('client_id', $client->id);
        }

        $policies = $query->orderBy('policy_number')->get();

        return view('payments.create', compact('policies'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'policy_id' => ['required', 'exists:policies,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'in:mobile_money,bank_transfer,cash'],
            'payment_reference' => ['nullable', 'string', 'max:255'],
            'payment_date' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = auth()->user();
        $policy = Policy::with('client')->findOrFail($validated['policy_id']);

        // Customers can only make payments on their own policies
        if ($user->isCustomer()) {
            $client = $user->clientRecord;
            if (! $client || $policy->client_id !== $client->id) {
                return back()->withErrors(['policy_id' => 'Invalid policy selected.'])->withInput();
            }
        }

        $validated['transaction_id'] = 'TXN-' . strtoupper(uniqid());
        $validated['status'] = 'completed';
        $validated['recorded_by'] = auth()->id();

        $payment = PremiumPayment::create($validated);

        // Auto-activate policy if payment is completed and policy is pending
        if ($policy->status === 'pending') {
            $policy->update(['status' => 'active']);
        }

        return redirect()->route('payments.index')
            ->with('success', 'Payment recorded successfully. Policy has been activated.');
    }

    public function show(PremiumPayment $payment): View
    {
        $payment->load(['policy.client', 'recorder']);
        return view('payments.show', compact('payment'));
    }

    public function destroy(PremiumPayment $payment): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Only administrators can delete records.');
        }

        $policy = $payment->policy;

        $payment->delete();

        // If the policy only had this payment and is active, revert to pending
        if ($policy->status === 'active' && $policy->payments()->count() === 0) {
            $policy->update(['status' => 'pending']);
        }

        return redirect()->route('payments.index')
            ->with('success', 'Payment deleted successfully.');
    }
}
