<?php

namespace App\Services;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceService
{
    /**
     * Génère la facture PDF d'une commande et retourne le contenu binaire.
     */
    public function generate(Order $order): string
    {
        $order->load(['client', 'items.measurementSheet', 'payments', 'user.company']);

        $pdf = Pdf::loadView('pdf.invoice', [
            'order' => $order,
            'company' => $order->user->company,
            'client' => $order->client,
        ])->setPaper('a4');

        return $pdf->output();
    }

    /**
     * Nom de fichier proposé au téléchargement.
     */
    public function filename(Order $order): string
    {
        return 'facture-' . $order->reference . '.pdf';
    }
}