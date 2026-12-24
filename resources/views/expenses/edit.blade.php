@extends('layouts.app')

@section('title', 'Modifier la dépense')
@section('header', 'Modifier la dépense')

@section('content')
    <div class="max-w-lg">
        <form method="POST" action="{{ route('expenses.update', $expense) }}">
            @csrf
            @method('PUT')
            @include('expenses._form')
        </form>

        {{-- Suppression --}}
        <form method="POST" action="{{ route('expenses.destroy', $expense) }}" class="mt-4"
              onsubmit="return confirm('Supprimer cette dépense ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-sm text-red-600 hover:underline">
                Supprimer cette dépense
            </button>
        </form>
    </div>
@endsection