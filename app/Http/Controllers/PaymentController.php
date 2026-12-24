<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use App\Models\Client;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Gate;


class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments)
    {
    }

    public function index(Request $request): View
    {
        $payments = Payment::forUser($request->user()->id)
            ->with(['client', 'order'])
            ->orderByDesc('paid_at')
            ->paginate(20);

        return view('payments.index', compact('payments'));
    }

    public function create(Request $request): View
    {
        $clients = Client::forUser($request->user()->id)->orderBy('name')->get();
        $selectedClientId = $request->query('client_id');

        return view('payments.create', compact('clients', 'selectedClientId'));
    }

    public function store(StorePaymentRequest $request): RedirectResponse
    {
        $client = Client::findOrFail($request->input('client_id'));

        $this->payments->create($client, $request->validated());

        return redirect()->route('clients.show', $client)
            ->with('success', 'Paiement enregistré.');
    }

    public function edit(Payment $payment): View
    {
        Gate::authorize('update', $payment);

        $payment->load(['client', 'order']);
        $clients = Client::forUser(auth()->id())->orderBy('name')->get();

        return view('payments.edit', compact('payment', 'clients'));
    }

    public function update(UpdatePaymentRequest $request, Payment $payment): RedirectResponse
    {
        $this->payments->update($payment, $request->validated());

        return redirect()->route('clients.show', $payment->client_id)
            ->with('success', 'Paiement mis à jour.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        Gate::authorize('delete', $payment);

        $clientId = $payment->client_id;
        $this->payments->delete($payment);

        return redirect()->route('clients.show', $clientId)
            ->with('success', 'Paiement supprimé.');
    }
}