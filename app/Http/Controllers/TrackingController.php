<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function show(string $token): View
    {
        $order = Order::where('tracking_token', $token)
            ->with(['client', 'items', 'user.company'])
            ->firstOrFail();

        return view('tracking.show', compact('order'));
    }
}