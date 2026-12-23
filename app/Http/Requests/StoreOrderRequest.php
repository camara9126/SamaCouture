<?php

namespace App\Http\Requests;

use App\Enums\OrderType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        $clientId = $this->input('client_id');

        if (! $clientId) {
            return false;
        }

        $client = \App\Models\Client::find($clientId);

        return $client && $client->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'type' => ['required', Rule::in(OrderType::values())],
            'delivery_date' => ['nullable', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:2000'],
            
            // Articles
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.measurement_sheet_id' => ['nullable', 'integer', 'exists:measurement_sheets,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Le type de commande est obligatoire.',
            'type.in' => 'Le type de commande est invalide.',
            'delivery_date.after_or_equal' => 'La date de livraison ne peut pas être dans le passé.',
            'items.required' => 'La commande doit contenir au moins un article.',
            'items.min' => 'La commande doit contenir au moins un article.',
            'items.*.description.required' => 'La description de l\'article est obligatoire.',
            'items.*.quantity.min' => 'La quantité doit être au moins 1.',
            'items.*.unit_price.min' => 'Le prix unitaire ne peut pas être négatif.',
        ];
    }
}