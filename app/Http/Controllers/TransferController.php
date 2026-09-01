<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransferController extends Controller
{
    public function create()
    {
        return view('transfer');
    }

    public function store(Request $request)
    {
        $request->merge([
            'iban' => strtoupper(str_replace(' ', '', (string) $request->input('iban'))),
        ]);

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string', 'max:255'],
                'iban' => ['required', 'string', 'size:26', 'regex:/^TR[0-9]{24}$/'],
                'amount' => ['required', 'numeric', 'min:0.01'],
            ],
            [
                'iban.required' => 'Alıcı IBAN alanı zorunludur.',
                'iban.size' => 'IBAN 26 karakter olmalıdır.',
                'iban.regex' => 'IBAN TR ile başlamalı ve yalnızca rakamlardan oluşmalıdır.',
                'amount.required' => 'Tutar alanı zorunludur.',
                'amount.numeric' => 'Tutar sayı olmalıdır.',
                'amount.min' => 'Gönderilecek tutar 0 TL’den büyük olmalıdır.',
                'name.required' => 'Alıcı adı alanı zorunludur.',
                'name.string' => 'Alıcı adı string olmalıdır.',
                'name.max' => 'Alıcı adı 255 karakterden fazla olamaz.',
                'description.string' => 'Açıklama yazı olmalıdır.',
                'description.max' => 'Açıklama en fazla 255 karakter olabilir.',
            ]
        );

        $receiverId = User::where('iban', $validated['iban'])->value('id');

        if (! $receiverId) {
            throw ValidationException::withMessages([
                'iban' => 'Bu IBAN numarasına ait kullanıcı bulunamadı.',
            ]);
        }

        if (Auth::id() === $receiverId) {
            throw ValidationException::withMessages([
                'iban' => 'Kendinize para gönderemezsiniz.',
            ]);
        }

        DB::transaction(function () use ($receiverId, $validated) {
            $users = User::query()
                ->whereIn('id', [Auth::id(), $receiverId])
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $sender = $users->get(Auth::id());
            $receiver = $users->get($receiverId);

            if ($sender->balance < $validated['amount']) {
                throw ValidationException::withMessages([
                    'amount' => 'Bakiyeniz yetersiz.',
                ]);
            }

            $sender->decrement('balance', $validated['amount']);
            $receiver->increment('balance', $validated['amount']);

            Transaction::create([
                'sender_id' => $sender->id,
                'receiver_id' => $receiver->id,
                'amount' => $validated['amount'],
                'description' => $validated['description'] ?? null,
            ]);
        });

        return redirect()->route('panel')
            ->with('success', 'Para transferi başarıyla gerçekleşti.');
    }
}
