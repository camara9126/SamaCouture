<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboard)
    {
    }

    public function index(): View|RedirectResponse
    {
        if (auth()->user()->isAdmin()) {
            
            return redirect()->route('admin.dashboard');
        }

        $summary = $this->dashboard->summary(auth()->id());

        return view('dashboard', compact('summary'));
    }
}