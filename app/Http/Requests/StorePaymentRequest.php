<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use App\Enums\PaymentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $clientId = $this->input('client_id');
        if (! $clientId) return false;

        $client = \App\Models\Client::find($clientId);

        return $client && $client->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'order_id' => ['nullable', 'integer', 'exists:orders,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'method' => ['required', Rule::in(PaymentMethod::values())],
            'type' => ['required', Rule::in(PaymentType::values())],
            'paid_at' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.required' => 'Le montant est obligatoire.',
            'amount.min' => 'Le montant doit être supérieur à 0.',
            'method.required' => 'Le moyen de paiement est obligatoire.',
            'method.in' => 'Le moyen de paiement est invalide.',
            'type.required' => 'Le type de paiement est obligatoire.',
            'type.in' => 'Le type de paiement est invalide.',
            'paid_at.required' => 'La date du paiement est obligatoire.',
        ];
    }
}