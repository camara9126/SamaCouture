<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPayment;
use App\Services\SubscriptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function __construct(private SubscriptionService $subscriptions)
    {
    }

    public function showPaymentForm(Request $request): View
    {
        $company = $request->user()->company;
        $subscription = $company?->activeSubscription;

        return view('subscription.payment', compact('company', 'subscription'));
    }

    public function pay(Request $request): RedirectResponse
    {
        $company = $request->user()->company;
        $subscription = $company?->activeSubscription;

        if (! $subscription) {
            return back()->with('error', 'Aucun abonnement actif.');
        }

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'method' => ['required', 'in:espece,wave,orange_money,carte,virement'],
            'paid_at' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $this->subscriptions->recordPayment($subscription, $data);

        return redirect()->route('dashboard')
            ->with('success', 'Paiement d\'abonnement enregistré. Merci !');
    }

    public function submitRequest(Request $request): RedirectResponse
    {
        $company = $request->user()->company;
        $subscription = $company?->activeSubscription;

        if (! $subscription) {
            return back()->with('error', 'Aucun abonnement actif.');
        }

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'method' => ['required', 'in:espece,wave,orange_money,carte,virement'],
            'reference' => ['nullable', 'string', 'max:255'],
            'proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ]);

        $proofPath = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('subscription-proofs', 'public');
        }

        $subscription->requests()->create([
            'amount' => $data['amount'],
            'method' => $data['method'],
            'reference' => $data['reference'] ?? null,
            'proof_path' => $proofPath,
            'status' => 'pending',
            'grace_ends_at' => now()->addHours(12),
        ]);

        return redirect()->route('subscription.payment')
            ->with('success', 'Votre demande a été envoyée. Vous pouvez continuer à travailler pendant 12h en attendant la validation.');
    }
}