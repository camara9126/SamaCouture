<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Client;
use App\Services\DebtService;
use App\Services\ReminderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Gate;

class ClientController extends Controller
{
    public function __construct(
        private DebtService $debts,
        private ReminderService $reminders,
    ) {
    }

    public function index(Request $request): View
    {
        $clients = Client::forUser($request->user()->id)
            ->withCount(['orders', 'measurementSheets'])
            ->when($request->search, fn ($q, $search) => $q->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('clients.index', compact('clients'));
    }

    public function create(): View
    {
        return view('clients.create');
    }

    public function store(StoreClientRequest $request): RedirectResponse
    {
        $client = Client::create([
            'user_id' => $request->user()->id,
            ...$request->validated(),
        ]);

        return redirect()->route('clients.show', $client)
            ->with('success', 'Client créé.');
    }

    public function show(Client $client): View
    {
        Gate::authorize('view', $client);

        $client->load([
            'measurementSheets.items',
            'orders' => fn ($q) => $q->orderByDesc('created_at'),
            'payments' => fn ($q) => $q->orderByDesc('paid_at'),
        ]);

        $totalDue = $this->debts->clientTotalDue($client);

        return view('clients.show', compact('client', 'totalDue'));
    }

    public function edit(Client $client): View
    {
        Gate::authorize('update', $client);

        return view('clients.edit', compact('client'));
    }

    public function update(UpdateClientRequest $request, Client $client): RedirectResponse
    {
        $client->update($request->validated());

        return redirect()->route('clients.show', $client)
            ->with('success', 'Client mis à jour.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        Gate::authorize('delete', $client);

        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Client supprimé.');
    }

    /**
     * Redirige vers WhatsApp avec un rappel de dette pré-rempli.
     */
    public function whatsappDebt(Client $client)
    {
        Gate::authorize('view', $client);

        $totalDue = $this->debts->clientTotalDue($client);

        if ($totalDue <= 0) {
            return back()->with('error', 'Ce client n\'a aucune dette.');
        }

        $url = $this->reminders->whatsappDebtLink($client, $totalDue);

        return redirect()->away($url);
    }
}