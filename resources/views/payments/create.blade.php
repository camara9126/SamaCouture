@extends('layouts.app')

@section('title', 'Nouveau paiement')
@section('header', 'Nouveau paiement')

@section('content')
    <div class="max-w-lg">
        <form method="POST" action="{{ route('payments.store') }}">
            @csrf
            @include('payments._form')
        </form>
    </div>
@endsection