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

        if (! $this->subscriptions->isInGoodStanding($user->company)) {
            return redirect()->route('subscription.payment')
                ->with('error', 'Votre abonnement est expiré. Veuillez régler votre mensualité pour continuer.');
        }

        return $next($request);
    }
}