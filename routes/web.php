<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\MeasurementItemController;
use App\Http\Controllers\MeasurementSheetController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\QuickMeasureController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\AssistanceController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;


// Landing Page
Route::get('/', function() {
    return view('sites.index');
});

// --- Routes publiques ---
Route::get('/suivi/{token}', [TrackingController::class, 'show'])->name('tracking.show');

// ---Routes Admin ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Utilisateurs
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');

    // Demandes d'abonnement
    Route::get('/subscriptions', [AdminSubscriptionController::class, 'index'])
        ->name('subscriptions.index');

    Route::get('/subscriptions/{subscriptionRequest}', [AdminSubscriptionController::class, 'show'])
        ->name('subscriptions.show');

    Route::post('/subscriptions/{subscriptionRequest}/approve', [AdminSubscriptionController::class, 'approve'])
        ->name('subscriptions.approve');

    Route::post('/subscriptions/{subscriptionRequest}/reject', [AdminSubscriptionController::class, 'reject'])
        ->name('subscriptions.reject');

    Route::put('/subscriptions/{subscription}/link', [AdminSubscriptionController::class, 'updateLink'])
    ->name('subscriptions.update-link');
});


// --- Routes Utilisateurs authentifiées (Breeze) ---
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Entreprise (1 par user)
    Route::get('/company', [CompanyController::class, 'edit'])->name('company.edit');
    Route::put('/company', [CompanyController::class, 'update'])->name('company.update');

    // Assistance
    Route::get('/assistance', [AssistanceController::class, 'index'])->name('assistance.index');

    // Subscription
    Route::get('/abonnement/paiement', [SubscriptionController::class, 'showPaymentForm'])
        ->name('subscription.payment');
    Route::post('/abonnement/paiement', [SubscriptionController::class, 'pay'])
        ->name('subscription.pay');

    // Demande Abonnement
    Route::post('/abonnement/demande', [SubscriptionController::class, 'submitRequest'])
        ->name('subscription.request');


    // --- Routes métier (abonnement actif requis) ---
    Route::middleware(['subscription.active'])->group(function () {
        // Clients
        Route::resource('clients', ClientController::class);

        // Mesure rapide
        Route::get('/mesure-rapide', [QuickMeasureController::class, 'create'])->name('quick-measure.create');
        Route::post('/mesure-rapide', [QuickMeasureController::class, 'store'])->name('quick-measure.store');

        // Fiches de mesures (imbriquées dans client)
        Route::resource('clients.measurement-sheets', MeasurementSheetController::class)
            ->except(['index', 'show'])
            ->shallow();

        // Mesures (imbriquées dans fiche)
        Route::resource('measurement-sheets.measurement-items', MeasurementItemController::class)
            ->except(['index', 'show'])
            ->shallow();

        // Commandes
        Route::resource('orders', OrderController::class);
        Route::patch('/orders/{order}/status', [OrderController::class, 'changeStatus'])
            ->name('orders.status');

        // Paiements
        Route::resource('payments', PaymentController::class)->except(['show']);

        // Dépenses
        Route::resource('expenses', ExpenseController::class)->except(['show']);

        // Dettes
        Route::get('/debts', [DebtController::class, 'index'])->name('debts.index');

        // Facture PDF
        Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])
            ->name('orders.invoice');

        // Lien WhatsApp de suivi
        Route::get('/orders/{order}/whatsapp-tracking', [OrderController::class, 'whatsappTracking'])
            ->name('orders.whatsapp-tracking');

        // Rappel WhatsApp de dette
        Route::get('/clients/{client}/whatsapp-debt', [ClientController::class, 'whatsappDebt'])
            ->name('clients.whatsapp-debt');
    });
});




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
