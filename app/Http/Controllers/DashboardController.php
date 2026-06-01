<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Client;
use App\Models\Policy;
use App\Models\PremiumPayment;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }

        if ($user->isAgent()) {
            return $this->agentDashboard($user);
        }

        return $this->customerDashboard($user);
    }

    private function agentDashboard($user): View
    {
        $myClientsCount = Client::where('created_by', $user->id)->count();
        $myPoliciesCount = Policy::where('created_by', $user->id)->count();
        $activePoliciesCount = Policy::where('created_by', $user->id)->where('status', 'active')->count();
        $pendingPoliciesCount = Policy::where('created_by', $user->id)->where('status', 'pending')->count();
        $myClaimsCount = Claim::where('filed_by', $user->id)->count();
        $underReviewClaims = Claim::where('filed_by', $user->id)->where('status', 'under_review')->count();

        $recentClients = Client::where('created_by', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $recentPolicies = Policy::where('created_by', $user->id)
            ->with('client')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.agent', compact(
            'myClientsCount',
            'myPoliciesCount',
            'activePoliciesCount',
            'pendingPoliciesCount',
            'myClaimsCount',
            'underReviewClaims',
            'recentClients',
            'recentPolicies'
        ));
    }

    private function customerDashboard($user): View
    {
        $client = $user->clientRecord;

        if (! $client) {
            $myPolicies = collect();
            $myPayments = collect();
            $myClaims = collect();
            $policyCount = 0;
            $activePolicyCount = 0;
            $pendingPolicyCount = 0;
            $claimCount = 0;
            $underReviewCount = 0;
        } else {
            $myPolicies = Policy::where('client_id', $client->id)
                ->with('client')
                ->latest()
                ->take(5)
                ->get();

            $myPayments = PremiumPayment::whereHas('policy', function ($q) use ($client) {
                $q->where('client_id', $client->id);
            })->with(['policy', 'recorder'])
                ->latest()
                ->take(5)
                ->get();

            $myClaims = Claim::whereHas('policy', function ($q) use ($client) {
                $q->where('client_id', $client->id);
            })->with(['policy', 'filer'])
                ->latest()
                ->take(5)
                ->get();

            $policyCount = Policy::where('client_id', $client->id)->count();
            $activePolicyCount = Policy::where('client_id', $client->id)->where('status', 'active')->count();
            $pendingPolicyCount = Policy::where('client_id', $client->id)->where('status', 'pending')->count();
            $claimCount = $myClaims->count();
            $underReviewCount = Claim::whereHas('policy', function ($q) use ($client) {
                $q->where('client_id', $client->id);
            })->where('status', 'under_review')->count();
        }

        return view('dashboard.customer', compact(
            'myPolicies',
            'myPayments',
            'myClaims',
            'policyCount',
            'activePolicyCount',
            'pendingPolicyCount',
            'claimCount',
            'underReviewCount',
            'client'
        ));
    }

    private function adminDashboard(): View
    {
        $totalClients = Client::count();
        $totalPolicies = Policy::count();
        $activePolicies = Policy::where('status', 'active')->count();
        $expiredPolicies = Policy::where('status', 'expired')->count();

        $totalPayments = PremiumPayment::where('status', 'completed')->sum('amount');
        $pendingPayments = PremiumPayment::where('status', 'pending')->count();

        $claimsUnderReview = Claim::where('status', 'under_review')->count();
        $approvedClaims = Claim::where('status', 'approved')->count();
        $rejectedClaims = Claim::where('status', 'rejected')->count();
        $totalClaimAmount = Claim::where('status', 'approved')->sum('approved_amount');

        $paymentStats = PremiumPayment::select('payment_method', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
            ->where('status', 'completed')
            ->groupBy('payment_method')
            ->get();

        $recentClaims = Claim::with(['policy.client', 'filer'])
            ->latest()
            ->take(5)
            ->get();

        $recentPayments = PremiumPayment::with(['policy.client', 'recorder'])
            ->latest()
            ->take(5)
            ->get();

        $agentsCount = \App\Models\User::where('role', 'agent')->count();
        $customersCount = \App\Models\User::where('role', 'customer')->count();

        return view('dashboard.admin', compact(
            'totalClients',
            'totalPolicies',
            'activePolicies',
            'expiredPolicies',
            'totalPayments',
            'pendingPayments',
            'claimsUnderReview',
            'approvedClaims',
            'rejectedClaims',
            'totalClaimAmount',
            'paymentStats',
            'recentClaims',
            'recentPayments',
            'agentsCount',
            'customersCount'
        ));
    }
}
