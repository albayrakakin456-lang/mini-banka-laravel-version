<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $sentTransactions = $user->sentTransactions()
            ->with('receiver')
            ->latest()
            ->limit(5)
            ->get();

        $receivedTransactions = $user->receivedTransactions()
            ->with('sender')
            ->latest()
            ->limit(5)
            ->get();

        $recentTransactions = $sentTransactions
            ->merge($receivedTransactions)
            ->sortByDesc('created_at')
            ->take(5);

        return view('panel', [
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
