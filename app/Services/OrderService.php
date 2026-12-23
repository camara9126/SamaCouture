<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Client;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function create(Client $client, array $data): Order
    {
        return DB::transaction(function () use ($client, $data) {
            $items = $data['items'];
            $total = collect($items)->sum(
                fn ($item) => $item['quantity'] * $item['unit_price']
            );

            $order = Order::create([
                'user_id' => $client->user_id,
                'client_id' => $client->id,
                'reference' => $this->generateReference($client->user_id),
                'type' => $data['type'],
                'status' => OrderStatus::A_TRAITER,
                'delivery_date' => $data['delivery_date'] ?? null,
                'total_amount' => $total,
                'paid_amount' => 0,
                'notes' => $data['notes'] ?? null,
                'tracking_token' => (string) Str::uuid(),
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'measurement_sheet_id' => $item['measurement_sheet_id'] ?? null,
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            return $order->fresh(['items', 'client']);
        });
    }

    public function update(Order $order, array $data): Order
    {
        return DB::transaction(function () use ($order, $data) {
            $items = $data['items'];
            $total = collect($items)->sum(
                fn ($item) => $item['quantity'] * $item['unit_price']
            );

            $order->update([
                'type' => $data['type'],
                'delivery_date' => $data['delivery_date'] ?? null,
                'notes' => $data['notes'] ?? null,
                'total_amount' => $total,
            ]);

            // Supprimer les articles qui ne sont plus présents
            $existingIds = collect($items)->pluck('id')->filter()->all();
            $order->items()->whereNotIn('id', $existingIds ?: [0])->delete();

            // Mettre à jour ou créer les articles
            foreach ($items as $item) {
                $payload = [
                    'measurement_sheet_id' => $item['measurement_sheet_id'] ?? null,
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total' => $item['quantity'] * $item['unit_price'],
                ];

                if (! empty($item['id'])) {
                    $order->items()->whereKey($item['id'])->update($payload);
                } else {
                    $order->items()->create($payload);
                }
            }

            return $order->fresh(['items', 'client']);
        });
    }

    public function changeStatus(Order $order, OrderStatus $status): Order
    {
        $order->update(['status' => $status]);

        return $order->fresh();
    }

    public function delete(Order $order): void
    {
        $order->delete();
    }

    /**
     * Génère une référence unique du type CMD-2025-0001 par utilisateur.
     */
    protected function generateReference(int $userId): string
    {
        $year = now()->year;

        $last = Order::where('user_id', $userId)
            ->where('reference', 'like', "CMD-{$year}-%")
            ->orderByDesc('id')
            ->value('reference');

        $sequence = 1;
        if ($last) {
            $sequence = ((int) substr($last, -4)) + 1;
        }

        return sprintf('CMD-%d-%04d', $year, $sequence);
    }
}