@extends('layouts.app')

@section('title', 'Nouvelle dépense')
@section('header', 'Nouvelle dépense')

@section('content')
    <div class="max-w-lg">
        <form method="POST" action="{{ route('expenses.store') }}">
            @csrf
            @include('expenses._form')
        </form>
    </div>
@endsection
