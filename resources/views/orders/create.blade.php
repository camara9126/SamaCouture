@extends('layouts.app')

@section('title', 'Nouvelle commande')
@section('header', 'Nouvelle commande')

@section('content')
    <div class="max-w-2xl">
        <form method="POST" action="{{ route('orders.store') }}">
            @csrf
            @include('orders._form')
        </form>
    </div>
@endsection