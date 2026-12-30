<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionRequest;
use App\Models\Subscription;
use App\Services\SubscriptionApprovalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function __construct(private SubscriptionApprovalService $approvals)
    {
    }

    public function index(Request $request): View
    {
        $requests = SubscriptionRequest::with(['subscription.company.user'])
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.subscriptions.index', compact('requests'));
    }

    public function show(SubscriptionRequest $subscriptionRequest): View
    {
        $subscriptionRequest->load(['subscription.company.user', 'subscription.plan', 'reviewer']);

        return view('admin.subscriptions.show', compact('subscriptionRequest'));
    }

    public function approve(Request $request, SubscriptionRequest $subscriptionRequest): RedirectResponse
    {
        $this->approvals->approve($subscriptionRequest, $request->user(), $request->input('admin_note'));

        return redirect()->route('admin.subscriptions.show', $subscriptionRequest)
            ->with('success', 'Paiement validé. L\'abonnement a été prolongé.');
    }

    public function reject(Request $request, SubscriptionRequest $subscriptionRequest): RedirectResponse
    {
        $this->approvals->reject($subscriptionRequest, $request->user(), $request->input('admin_note'));

        return redirect()->route('admin.subscriptions.show', $subscriptionRequest)
            ->with('success', 'Demande rejetée.');
    }

    public function updateLink(Request $request, Subscription $subscription): RedirectResponse
    {
        $data = $request->validate([
            'payment_link' => ['nullable', 'url', 'max:255'],
        ]);

        $subscription->update(['payment_link' => $data['payment_link']]);

        return back()->with('success', 'Lien de paiement mis à jour.');
    }
}