<?php

namespace App\Http\Controllers;

use App\Services\DebtService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DebtController extends Controller
{
    public function __construct(private DebtService $debts)
    {
    }

    public function index(Request $request): View
    {
        $debts = $this->debts->listDebts($request->user()->id);

        return view('debts.index', compact('debts'));
    }
}