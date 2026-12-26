<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Facture {{ $order->reference }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        .container { padding: 30px; }
        .header { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .logo { max-width: 120px; max-height: 80px; }
        .company { text-align: right; }
        .company h1 { font-size: 16px; margin-bottom: 4px; }
        .company p { font-size: 11px; color: #6b7280; }
        .title { font-size: 20px; font-weight: bold; margin-bottom: 20px; color: #111827; }
        .section { margin-bottom: 20px; }
        .section h2 { font-size: 13px; font-weight: bold; margin-bottom: 8px; color: #374151; }
        .client p { font-size: 12px; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        thead { background-color: #f3f4f6; }
        th { text-align: left; padding: 8px; font-size: 11px; font-weight: bold; border-bottom: 2px solid #d1d5db; }
        td { padding: 8px; font-size: 11px; border-bottom: 1px solid #e5e7eb; }
        .text-right { text-align: right; }
        .totals { width: 300px; margin-left: auto; }
        .totals tr td { border: none; padding: 4px 8px; }
        .totals .label { color: #6b7280; }
        .totals .value { text-align: right; font-weight: bold; }
        .totals .grand { border-top: 2px solid #111827; padding-top: 8px; font-size: 14px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 10px; font-weight: bold; }
        .badge-paid { background: #d1fae5; color: #065f46; }
        .badge-due { background: #fee2e2; color: #991b1b; }
        .footer { position: fixed; bottom: 20px; left: 30px; right: 30px; text-align: center; font-size: 10px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="container">

        {{-- En-tête : logo + entreprise --}}
        <div class="header">
            <div>
                @if ($company?->logo_path)
                    <img src="{{ public_path('storage/' . $company->logo_path) }}" alt="Logo" class="logo">
                @endif
            </div>
            <div class="company">
                <h1>{{ $company?->name ?? 'SmartCouture' }}</h1>
                @if ($company?->phone)
                    <p>Tél : {{ $company->phone }}</p>
                @endif
                @if ($company?->address)
                    <p>{{ $company->address }}</p>
                @endif
            </div>
        </div>

        <div class="title">Facture {{ $order->reference }}</div>

        {{-- Infos commande + client --}}
        <div class="section" style="display: flex; justify-content: space-between;">
            <div class="client" style="width: 50%;">
                <h2>Client</h2>
                <p><strong>{{ $client->name }}</strong></p>
                <p>{{ $client->phone }}</p>
                @if ($client->email)
                    <p>{{ $client->email }}</p>
                @endif
            </div>
            <div style="width: 45%; text-align: right;">
                <h2>Détails</h2>
                <p>Date : {{ $order->created_at->format('d/m/Y') }}</p>
                <p>Type : {{ $order->type->label() }}</p>
                @if ($order->delivery_date)
                    <p>Livraison : {{ $order->delivery_date->format('d/m/Y') }}</p>
                @endif
                <p>Statut : {{ $order->status->label() }}</p>
            </div>
        </div>

        {{-- Articles --}}
        <div class="section">
            <h2>Articles</h2>
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th class="text-right">Qté</th>
                        <th class="text-right">Prix unitaire</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>
                                {{ $item->description }}
                                @if ($item->measurementSheet)
                                    <br><span style="font-size: 10px; color: #6b7280;">
                                        Fiche : {{ $item->measurementSheet->name }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-right">{{ $item->quantity }}</td>
                            <td class="text-right">{{ \App\Support\Money::xof($item->unit_price) }}</td>
                            <td class="text-right">{{ \App\Support\Money::xof($item->total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Totaux --}}
        <table class="totals">
            <tr>
                <td class="label">Total</td>
                <td class="value">{{ \App\Support\Money::xof($order->total_amount) }}</td>
            </tr>
            <tr>
                <td class="label">Payé</td>
                <td class="value" style="color: #065f46;">{{ \App\Support\Money::xof($order->paid_amount) }}</td>
            </tr>
            <tr class="grand">
                <td class="label" style="font-weight: bold; color: #111827;">Reste dû</td>
                <td class="value" style="color: {{ $order->remainingAmount() > 0 ? '#991b1b' : '#065f46' }};">
                    {{ \App\Support\Money::xof($order->remainingAmount()) }}
                </td>
            </tr>
        </table>

        {{-- Paiements --}}
        @if ($order->payments->isNotEmpty())
            <div class="section" style="margin-top: 30px;">
                <h2>Paiements</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Moyen</th>
                            <th>Type</th>
                            <th class="text-right">Montant</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->payments as $payment)
                            <tr>
                                <td>{{ $payment->paid_at->format('d/m/Y') }}</td>
                                <td>{{ $payment->method->label() }}</td>
                                <td>{{ $payment->type->label() }}</td>
                                <td class="text-right">{{ \App\Support\Money::xof($payment->amount) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Notes --}}
        @if ($order->notes)
            <div class="section">
                <h2>Notes</h2>
                <p style="font-size: 11px; color: #4b5563;">{{ $order->notes }}</p>
            </div>
        @endif

        <div class="footer">
            {{ $company?->name ?? 'SmartCouture' }} — Facture générée le {{ now()->format('d/m/Y à H:i') }}
        </div>
    </div>
</body>
</html>