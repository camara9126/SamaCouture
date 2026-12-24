@extends('layouts.app')

@section('title', 'Nouvelle fiche de mesures')
@section('header', 'Nouvelle fiche — ' . $client->name)

@section('content')
    <div class="max-w-lg">
        <form method="POST" action="{{ route('clients.measurement-sheets.store', $client) }}"
              enctype="multipart/form-data">
            @csrf
            @include('measurement-sheets._form')
        </form>
    </div>
@endsection