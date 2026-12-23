<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboard)
    {
    }

    public function index(): View
    {
        $summary = $this->dashboard->summary(auth()->id());

        return view('dashboard', compact('summary'));
    }
}