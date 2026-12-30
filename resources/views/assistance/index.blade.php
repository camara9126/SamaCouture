@extends('layouts.app')

@section('title', 'Assistance')
@section('header', 'Assistance')

@section('content')
    <div class="max-w-lg space-y-4">

        {{-- Intro --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <h2 class="text-sm font-semibold text-gray-900 mb-1">Besoin d'aide ?</h2>
            <p class="text-sm text-gray-600">
                Notre équipe est là pour vous accompagner. Contactez-nous par le canal qui vous convient.
            </p>
        </div>

        {{-- WhatsApp --}}
        <a href="https://wa.me/{{ $support['whatsapp'] }}?text={{ rawurlencode('Bonjour, j\'ai besoin d\'aide avec SamaCouture.') }}"
           target="_blank" rel="noopener"
           class="flex items-center gap-3 bg-green-600 text-white rounded-xl p-4 hover:bg-green-700">
            <x-icon name="check" class="w-6 h-6 shrink-0" />
            <div class="min-w-0">
                <p class="text-sm font-semibold">WhatsApp</p>
                <p class="text-xs text-green-100">{{ $support['phone'] }}</p>
            </div>
        </a>

        {{-- Email --}}
        <a href="mailto:{{ $support['email'] }}"
           class="flex items-center gap-3 bg-white border border-gray-200 rounded-xl p-4 hover:bg-gray-50">
            <x-icon name="receipt" class="w-6 h-6 text-indigo-600 shrink-0" />
            <div class="min-w-0">
                <p class="text-sm font-semibold text-gray-900">Email</p>
                <p class="text-xs text-gray-500">{{ $support['email'] }}</p>
            </div>
        </a>

        {{-- Téléphone --}}
        <a href="tel:{{ preg_replace('/\s+/', '', $support['phone']) }}"
           class="flex items-center gap-3 bg-white border border-gray-200 rounded-xl p-4 hover:bg-gray-50">
            <x-icon name="cash" class="w-6 h-6 text-indigo-600 shrink-0" />
            <div class="min-w-0">
                <p class="text-sm font-semibold text-gray-900">Téléphone</p>
                <p class="text-xs text-gray-500">{{ $support['phone'] }}</p>
            </div>
        </a>

        {{-- Horaires --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-500 uppercase">Horaires</p>
            <p class="text-sm text-gray-900 mt-1">{{ $support['hours'] }}</p>
        </div>

        {{-- FAQ rapide (optionnel) --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <h3 class="text-sm font-semibold text-gray-900 mb-2">Questions fréquentes</h3>
            <ul class="text-sm text-gray-600 space-y-1">
                <li>• Comment payer mon abonnement ? → Page « Abonnement »</li>
                <li>• Comment créer une commande ? → Bouton « Nouvelle commande »</li>
                <li>• Comment prendre les mesures ? → Bouton « Prendre les mesures »</li>
            </ul>
        </div>
    </div>
@endsection