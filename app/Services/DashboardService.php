<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Order;
use App\Models\Payment;

class DashboardService
{
    public function summary(int $userId, ?string $from = null, ?string $to = null): array
    {
        $from = $from ?? now()->startOfMonth()->toDateString();
        $to = $to ?? now()->endOfMonth()->toDateString();

        $revenue = Payment::forUser($userId)
            ->whereBetween('paid_at', [$from, $to])
            ->sum('amount');

        $expenses = Expense::forUser($userId)
            ->whereBetween('spent_at', [$from, $to])
            ->sum('amount');

        $ordersCount = Order::forUser($userId)
            ->whereBetween('created_at', [$from, $to])
            ->count();

        $lateOrders = Order::forUser($userId)
            ->where('status', '!=', 'livre')
            ->whereDate('delivery_date', '<', now())
            ->count();

        return [
            'revenue' => (float) $revenue,
            'expenses' => (float) $expenses,
            'net' => (float) $revenue - (float) $expenses,
            'orders_count' => $ordersCount,
            'late_orders' => $lateOrders,
        ];
    }
}