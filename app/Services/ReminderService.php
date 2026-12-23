<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Order;
use App\Support\Money;

class ReminderService
{
    /**
     * Lien WhatsApp pré-rempli pour rappeler une dette à un client.
     */
    public function whatsappDebtLink(Client $client, float $amountDue, ?Order $order = null): string
    {
        $company = $client->user->company;
        $companyName = $company?->name ?? config('app.name');

        $message = "Bonjour {$client->name}, ";
        $message .= "un solde de " . Money::xof($amountDue) . " reste à régler";
        if ($order) {
            $message .= " pour la commande {$order->reference}";
        }
        $message .= " auprès de {$companyName}. Merci de votre confiance.";

        return $this->buildWhatsappUrl($client->phone, $message, $company?->country_code);
    }

    /**
     * Lien WhatsApp pour envoyer le lien de suivi d'une commande.
     */
    public function whatsappTrackingLink(Order $order): string
    {
        $company = $order->user->company;
        $companyName = $company?->name ?? config('app.name');
        $url = route('tracking.show', ['token' => $order->tracking_token]);

        $message = "Bonjour {$order->client->name}, suivez l'avancement de votre commande {$order->reference} chez {$companyName} : {$url}";

        return $this->buildWhatsappUrl($order->client->phone, $message, $company?->country_code);
    }

    /**
     * Construit l'URL wa.me avec un numéro international.
     * - Si le numéro commence par "+" ou par l'indicatif pays, on le garde tel quel (chiffres uniquement).
     * - Sinon, on préfixe avec le country_code de l'entreprise.
     * - Si le numéro local commence par "0", on retire ce "0".
     */
    protected function buildWhatsappUrl(string $phone, string $message, ?string $countryCode = null): string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        // Retirer le 0 initial d'un numéro local
        if (str_starts_with($digits, '0')) {
            $digits = ltrim($digits, '0');
        }

        // Si le numéro ne commence pas déjà par l'indicatif pays, on le préfixe
        if ($countryCode && ! str_starts_with($digits, $countryCode)) {
            $digits = $countryCode . $digits;
        }

        $encoded = rawurlencode($message);

        return "https://wa.me/{$digits}?text={$encoded}";
    }
}