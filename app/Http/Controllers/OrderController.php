<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Client;
use App\Models\Order;
use App\Services\InvoiceService;
use App\Services\OrderService;
use App\Services\ReminderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orders,
        private InvoiceService $invoices,
        private ReminderService $reminders,
    ) {
    }

    public function index(Request $request): View
    {
        $orders = Order::forUser($request->user()->id)
            ->with(['client'])
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->search, fn ($q, $search) => $q->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                  ->orWhereHas('client', fn ($q) => $q->where('name', 'like', "%{$search}%"));
            }))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function create(Request $request): View
    {
        $clients = Client::forUser($request->user()->id)
            ->with(['measurementSheets.items'])
            ->orderBy('name')
            ->get();

        return view('orders.create', compact('clients'));
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $client = Client::findOrFail($request->validated('client_id'));
        $order = $this->orders->create($client, $request->validated());

        return redirect()->route('orders.show', $order)
            ->with('success', 'Commande créée.');
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['client', 'items.measurementSheet', 'payments']);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order): View
    {
        Gate::authorize('update', $order);

        $order->load(['items', 'client']);
        $clients = Client::forUser(auth()->id())
            ->with(['measurementSheets.items'])
            ->orderBy('name')
            ->get();

        return view('orders.edit', compact('order', 'clients'));
    }

    public function update(UpdateOrderRequest $request, Order $order): RedirectResponse
    {
        $this->orders->update($order, $request->validated());

        return redirect()->route('orders.show', $order)
            ->with('success', 'Commande mise à jour.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        Gate::authorize('delete', $order);

        $this->orders->delete($order);

        return redirect()->route('orders.index')
            ->with('success', 'Commande supprimée.');
    }

    public function changeStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $status = OrderStatus::from($request->validated('status'));
        $this->orders->changeStatus($order, $status);

        return back()->with('success', 'Statut mis à jour.');
    }

    public function invoice(Order $order)
    {
        Gate::authorize('view', $order);

        $pdf = $this->invoices->generate($order);
        $filename = $this->invoices->filename($order);

        return response($pdf)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', "inline; filename=\"{$filename}\"");
    }

    public function whatsappTracking(Order $order)
    {
        Gate::authorize('view', $order);

        $url = $this->reminders->whatsappTrackingLink($order);

        return redirect()->away($url);
    }
}