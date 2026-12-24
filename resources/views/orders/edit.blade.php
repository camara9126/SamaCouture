@extends('layouts.app')

@section('title', 'Modifier la commande')
@section('header', 'Modifier ' . $order->reference)

@section('content')
    <div class="max-w-2xl">
        <form method="POST" action="{{ route('orders.update', $order) }}">
            @csrf
            @method('PUT')
            @include('orders._form')
        </form>
    </div>
@endsection