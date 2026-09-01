<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate(
            [
                'start_date' => ['nullable', 'date'],
                'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            ],
            [
                'start_date.date' => 'Başlangıç tarihi geçerli olmalıdır.',
                'end_date.date' => 'Bitiş tarihi geçerli olmalıdır.',
                'end_date.after_or_equal' => 'Bitiş tarihi başlangıç tarihinden önce olamaz.',
            ]
        );

        $user = User::findOrFail(Auth::id());

        $sentQuery = $user->sentTransactions()->with('receiver');
        $receivedQuery = $user->receivedTransactions()->with('sender');

        if (! empty($validated['start_date'])) {
            $sentQuery->whereDate('created_at', '>=', $validated['start_date']);
            $receivedQuery->whereDate('created_at', '>=', $validated['start_date']);
        }

        if (! empty($validated['end_date'])) {
            $sentQuery->whereDate('created_at', '<=', $validated['end_date']);
            $receivedQuery->whereDate('created_at', '<=', $validated['end_date']);
        }

        $transactions = $sentQuery->get()
            ->merge($receivedQuery->get())
            ->sortByDesc('created_at');

        return view('transactions', [
            'transactions' => $transactions,
        ]);
    }
}
