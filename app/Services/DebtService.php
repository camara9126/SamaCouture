<?php

namespace App\Services;

use App\Models\Client;
use Illuminate\Support\Collection;

class DebtService
{
    /**
     * Retourne la liste des clients avec dette > 0, triés par ancienneté.
     * Chaque entrée : client, total_due, oldest_debt_date.
     */
    public function listDebts(int $userId): Collection
    {
        return Client::forUser($userId)
            ->with(['orders' => function ($q) {
                $q->whereColumn('total_amount', '>', 'paid_amount');
            }])
            ->get()
            ->map(function (Client $client) {
                $orders = $client->orders;
                $totalDue = $orders->sum(fn ($o) => $o->total_amount - $o->paid_amount);
                $oldest = $orders->min('created_at');

                return (object) [
                    'client' => $client,
                    'total_due' => (float) $totalDue,
                    'oldest_debt_at' => $oldest,
                    'orders_count' => $orders->count(),
                ];
            })
            ->filter(fn ($row) => $row->total_due > 0)
            ->sortBy('oldest_debt_at')
            ->values();
    }

    /**
     * Dette totale d'un client.
     */
    public function clientTotalDue(Client $client): float
    {
        return (float) $client->orders()
            ->whereColumn('total_amount', '>', 'paid_amount')
            ->sum(\DB::raw('total_amount - paid_amount'));
    }
}