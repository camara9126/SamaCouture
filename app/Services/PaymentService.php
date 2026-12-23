<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function create(Client $client, array $data): Payment
    {
        return DB::transaction(function () use ($client, $data) {
            $payment = Payment::create([
                'order_id' => $data['order_id'] ?? null,
                'client_id' => $client->id,
                'amount' => $data['amount'],
                'method' => $data['method'],
                'type' => $data['type'],
                'paid_at' => $data['paid_at'],
                'note' => $data['note'] ?? null,
            ]);

            if ($payment->order_id) {
                $this->recalculateOrderPaidAmount($payment->order);
            }

            return $payment->fresh();
        });
    }

    public function update(Payment $payment, array $data): Payment
    {
        return DB::transaction(function () use ($payment, $data) {
            $oldOrderId = $payment->order_id;

            $payment->update([
                'order_id' => $data['order_id'] ?? null,
                'amount' => $data['amount'],
                'method' => $data['method'],
                'type' => $data['type'],
                'paid_at' => $data['paid_at'],
                'note' => $data['note'] ?? null,
            ]);

            // Recalculer l'ancienne commande si le paiement a changé de commande
            if ($oldOrderId && $oldOrderId !== $payment->order_id) {
                $oldOrder = Order::find($oldOrderId);
                if ($oldOrder) {
                    $this->recalculateOrderPaidAmount($oldOrder);
                }
            }

            if ($payment->order_id) {
                $this->recalculateOrderPaidAmount($payment->order);
            }

            return $payment->fresh();
        });
    }

    public function delete(Payment $payment): void
    {
        DB::transaction(function () use ($payment) {
            $order = $payment->order;
            $payment->delete();

            if ($order) {
                $this->recalculateOrderPaidAmount($order);
            }
        });
    }

    /**
     * Recalcule paid_amount d'une commande à partir de ses paiements.
     */
    public function recalculateOrderPaidAmount(Order $order): void
    {
        $paid = $order->payments()->sum('amount');
        $order->update(['paid_amount' => $paid]);
    }
}