<?php

namespace App\Http\Requests;

use App\Enums\OrderType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('order'));
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(OrderType::values())],
            'delivery_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['nullable', 'integer', 'exists:order_items,id'],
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
            'items.required' => 'La commande doit contenir au moins un article.',
            'items.*.description.required' => 'La description de l\'article est obligatoire.',
            'items.*.quantity.min' => 'La quantité doit être au moins 1.',
            'items.*.unit_price.min' => 'Le prix unitaire ne peut pas être négatif.',
        ];
    }
}