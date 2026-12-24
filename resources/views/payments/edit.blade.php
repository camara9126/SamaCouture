@extends('layouts.app')

@section('title', 'Modifier le paiement')
@section('header', 'Modifier le paiement')

@section('content')
    <div class="max-w-lg">
        <form method="POST" action="{{ route('payments.update', $payment) }}">
            @csrf
            @method('PUT')
            @include('payments._form')
        </form>

        {{-- Suppression --}}
        <form method="POST" action="{{ route('payments.destroy', $payment) }}" class="mt-4"
              onsubmit="return confirm('Supprimer ce paiement ? Le montant payé de la commande sera recalculé.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-sm text-red-600 hover:underline">
                Supprimer ce paiement
            </button>
        </form>
    </div>
@endsection