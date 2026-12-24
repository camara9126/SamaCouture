@extends('layouts.app')

@section('title', 'Modifier le client')
@section('header', 'Modifier le client')

@section('content')
    <div class="max-w-lg">
        <form method="POST" action="{{ route('clients.update', $client) }}">
            @csrf
            @method('PUT')
            @include('clients._form')
        </form>
    </div>
@endsection