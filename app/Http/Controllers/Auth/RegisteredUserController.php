<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Services\SubscriptionService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function __construct(private SubscriptionService $subscriptions)
    {
    }

    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            // Utilisateur
            'prenom' => ['required', 'string', 'max:255'],
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],

            // Entreprise
            'company_name' => ['required', 'string', 'max:255'],
            'company_phone' => ['required', 'string', 'max:30'],
            'company_country_code' => ['required', 'string', 'max:5', 'regex:/^[0-9]+$/'],
            'company_address' => ['nullable', 'string', 'max:255'],
            'company_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = DB::transaction(function () use ($data, $request) {
            // 1. Créer l'utilisateur
            $user = User::create([
                'name' => $data['prenom']. ' '. $data['nom'],
                'prenom' => $data['prenom'],
                'nom' => $data['nom'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            // 2. Créer l'entreprise
            $companyData = [
                'name' => $data['company_name'],
                'phone' => $data['company_phone'],
                'country_code' => $data['company_country_code'],
                'address' => $data['company_address'] ?? null,
            ];

            if ($request->hasFile('company_logo')) {
                $companyData['logo_path'] = $request->file('company_logo')
                    ->store('logos', 'public');
            }

            $company = $user->company()->create($companyData);

            // 3. L'observer CompanyObserver::created() active automatiquement le plan Standard.
            //    On ne fait rien de plus ici.

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('dashboard', absolute: false)
            ->with('success', 'Bienvenue ! Votre compte et votre entreprise sont créés. Votre abonnement Standard est actif pour 1 mois offert.');
    }
}