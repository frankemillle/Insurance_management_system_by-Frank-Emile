<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        // Customers can only see their own client record
        if ($user->isCustomer()) {
            $client = $user->clientRecord;

            if (! $client) {
                $clients = collect();
                return view('clients.index', compact('clients'));
            }

            // Redirect to the single client show page
            return redirect()->route('clients.show', $client);
        }

        $query = Client::with('creator');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('id_number', 'like', "%{$search}%");
            });
        }

        $clients = $query->latest()->paginate(15);

        return view('clients.index', compact('clients'));
    }

    public function create(): View
    {
        // Customers cannot create new clients
        if (auth()->user()->isCustomer()) {
            abort(403, 'Unauthorized.');
        }

        return view('clients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        // Customers cannot create new clients
        if (auth()->user()->isCustomer()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:clients'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'id_number' => ['nullable', 'string', 'max:50', 'unique:clients'],
        ]);

        $validated['created_by'] = auth()->id();

        Client::create($validated);

        return redirect()->route('clients.index')
            ->with('success', 'Client created successfully.');
    }

    public function show(Client $client): View
    {
        $user = auth()->user();

        // Customers can only view their own client record
        if ($user->isCustomer() && $client->user_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }

        $client->load(['creator', 'policies' => function ($query) {
            $query->with(['payments', 'claims'])->latest();
        }]);

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client): View
    {
        // Customers cannot edit clients
        if (auth()->user()->isCustomer()) {
            abort(403, 'Unauthorized.');
        }

        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:clients,email,' . $client->id],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'id_number' => ['nullable', 'string', 'max:50', 'unique:clients,id_number,' . $client->id],
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')
            ->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Only administrators can delete records.');
        }

        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Client deleted successfully.');
    }

    public function search(Request $request): \Illuminate\Http\JsonResponse
    {
        $query = $request->get('q');

        $clients = Client::where(function ($q) use ($query) {
            $q->where('first_name', 'like', "%{$query}%")
              ->orWhere('last_name', 'like', "%{$query}%")
              ->orWhere('phone', 'like', "%{$query}%")
              ->orWhere('email', 'like', "%{$query}%");
        })->take(10)->get(['id', 'first_name', 'last_name', 'phone', 'email']);

        return response()->json($clients->map(fn ($c) => [
            'id' => $c->id,
            'text' => "{$c->full_name} ({$c->phone})",
        ]));
    }
}
