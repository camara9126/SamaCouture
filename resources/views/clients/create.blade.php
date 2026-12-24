@extends('layouts.app')

@section('title', 'Nouveau client')
@section('header', 'Nouveau client')

@section('content')
    <div class="max-w-lg">
        <form method="POST" action="{{ route('clients.store') }}">
            @csrf
            @include('clients._form')
        </form>
    </div>
@endsection