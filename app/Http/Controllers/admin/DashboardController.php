<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Order;
use App\Models\Subscription;
use App\Models\SubscriptionRequest;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users_count' => User::where('is_admin', false)->count(),
            'companies_count' => Company::count(),
            'active_subscriptions' => Subscription::where('status', 'active')
                ->whereDate('ends_at', '>=', now())->count(),
            'pending_requests' => SubscriptionRequest::where('status', 'pending')->count(),
            'orders_count' => Order::count(),
        ];

        $pendingRequests = SubscriptionRequest::where('status', 'pending')
            ->with(['subscription.company.user'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingRequests'));
    }
}