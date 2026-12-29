<?php

namespace App\Services;

use App\Models\SubscriptionRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SubscriptionApprovalService
{
    public function __construct(private SubscriptionService $subscriptions)
    {
    }

    public function approve(SubscriptionRequest $request, User $admin, ?string $note = null): void
    {
        DB::transaction(function () use ($request, $admin, $note) {
            $subscription = $request->subscription;

            // Enregistrer le paiement et prolonger l'abonnement
            $this->subscriptions->recordPayment($subscription, [
                'amount' => $request->amount,
                'method' => $request->method,
                'paid_at' => now()->toDateString(),
                'note' => 'Validé par admin' . ($request->reference ? ' — réf. ' . $request->reference : ''),
            ]);

            $request->update([
                'status' => 'approved',
                'admin_note' => $note,
                'reviewed_at' => now(),
                'reviewed_by' => $admin->id,
                'grace_ends_at' => null, // plus de grâce
            ]);
        });
    }

    public function reject(SubscriptionRequest $request, User $admin, ?string $note = null): void
    {
        $request->update([
            'status' => 'rejected',
            'admin_note' => $note,
            'reviewed_at' => now(),
            'reviewed_by' => $admin->id,
            'grace_ends_at' => null, // plus de grâce
        ]);
    }
}