<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::where('is_admin', false)
            ->with(['company.activeSubscription.plan'])
            ->when($request->search, fn ($q, $search) => $q->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            }))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        abort_if($user->is_admin, 404);

        $user->load([
            'company.activeSubscription.plan',
            'company.activeSubscription.payments',
            'company.activeSubscription.requests',
        ]);

        return view('admin.users.show', compact('user'));
    }
}