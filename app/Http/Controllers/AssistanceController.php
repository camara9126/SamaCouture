<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AssistanceController extends Controller
{
    public function index(): View
    {
        $support = [
            'email' => config('services.support.email', 'support@smartcouture.com'),
            'phone' => config('services.support.phone', '+221 77 123 45 67'),
            'whatsapp' => config('services.support.whatsapp', '221771234567'),
            'hours' => config('services.support.hours', 'Lundi au vendredi, 9h — 18h'),
        ];

        return view('assistance.index', compact('support'));
    }
}