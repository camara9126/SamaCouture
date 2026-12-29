@extends('layouts.guest')

@section('title', 'Se Connecter')

@section('content')
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="max-w-lg mx-auto">

        <h1 class="text-xl font-bold text-gray-900 mb-1">Se Connecter</h1>
        <p class="text-sm text-gray-500 mb-6">
            Renseignez vos informations pour vous connecter.
        </p>

        <form method="POST" action="{{ route('login') }}" >
            @csrf

            {{-- ===== Infos personnelles ===== --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4 space-y-3">

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
                    <input type="email" name="email" id="email" required
                           value="{{ old('email') }}"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Mot de passe *</label>
                    <input type="password" name="password" id="password" required  autocomplete="current-password"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                
                {{-- Actions --}}
                <div class="flex flex-col gap-3">
                    <button type="submit"
                            class="w-full bg-indigo-600 text-white rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-indigo-700">
                        Se connecter
                    </button>
                    <p class="text-center text-sm text-gray-500">
                        Vous n'avez pas encore de compte ?
                        <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">Creer un compte</a>
                    </p>
                </div>
            </div> 

            
        </form>
    </div>
@endsection
