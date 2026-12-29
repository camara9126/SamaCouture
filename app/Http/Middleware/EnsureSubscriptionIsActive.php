<?php

namespace App\Http\Middleware;

use App\Services\SubscriptionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscriptionIsActive
{
    public function __construct(private SubscriptionService $subscriptions)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->company) {
            return $next($request); // pas encore d'entreprise → on laisse passer (page company.edit)
        }

        $company = $user->company;
        if (! $this->subscriptions->isInGoodStanding($user->company)) {

            // Vérifier s'il y a une demande pending dont la grâce est expirée
            $expiredGrace = $company->activeSubscription?->requests()
                ->where('status', 'pending')
                ->where('grace_ends_at', '<=', now())
                ->exists();

            $message = $expiredGrace
                ? 'Votre période de grâce de 12h est expirée. La validation de votre paiement est en attente.'
                : 'Votre abonnement est expiré. Veuillez régler votre mensualité pour continuer.';

            return redirect()->route('subscription.payment')->with('error', $message);
        }

        return $next($request);
    }
}