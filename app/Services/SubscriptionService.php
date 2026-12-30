<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    /**
     * Active le plan Standard pour une nouvelle entreprise.
     * Le 1er mois est gratuit : le paiement est dû à partir du 2e mois.
     */
    public function activateStandardForCompany(Company $company): Subscription
    {
        $plan = Plan::where('slug', 'standard')->firstOrFail();

        $start = now();
        $endOfFirstMonth = $start->copy()->addMonth();

        return Subscription::create([
            'company_id' => $company->id,
            'plan_id' => $plan->id,
            'starts_at' => $start->toDateString(),
            'ends_at' => $endOfFirstMonth->toDateString(),
            'next_payment_at' => $endOfFirstMonth->toDateString(), // paiement dû à partir du 2e mois
            'status' => 'active',
            'payment_link' => config('services.saspay.standard_payment_link'),
        ]);
    }

    /**
     * Enregistre un paiement d'abonnement et prolonge la période d'un mois.
     */
    public function recordPayment(Subscription $subscription, array $data): SubscriptionPayment
    {
        return DB::transaction(function () use ($subscription, $data) {
            $periodStart = $subscription->ends_at->copy();
            $periodEnd = $periodStart->copy()->addMonth();

            $payment = $subscription->payments()->create([
                'amount' => $data['amount'],
                'method' => $data['method'],
                'paid_at' => $data['paid_at'] ?? now()->toDateString(),
                'period_start' => $periodStart->toDateString(),
                'period_end' => $periodEnd->toDateString(),
                'note' => $data['note'] ?? null,
            ]);

            $subscription->update([
                'ends_at' => $periodEnd->toDateString(),
                'next_payment_at' => $periodEnd->toDateString(),
                'status' => 'active',
            ]);

            return $payment;
        });
    }

    /**
     * Vérifie si l'abonnement d'une entreprise est en règle.
     */
    public function isInGoodStanding(Company $company): bool
    {
        $subscription = $company->activeSubscription;

        if (! $subscription) {
            return false;
        }

        // Le 1er mois est gratuit : tant que next_payment_at est dans le futur, c'est bon
        if ($subscription->next_payment_at->isFuture()) {
            return true;
        }

        // Sinon, il faut qu'un paiement couvre la période courante
        if ($subscription->payments()
            ->where('period_end', '>=', now()->toDateString())
            ->exists()) {
            return true;
        }

        // Période de grâce : demande pending avec grace_ends_at dans le futur
        if ($subscription->requests()
            ->where('status', 'pending')
            ->where('grace_ends_at', '>', now())
            ->exists()) {
            return true;
        }

        return false;

    }
}