<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function create()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255', 'regex:/^[\p{L}\s]+$/u'],
                'email' => ['required', 'email', 'unique:users,email'],
                'password' => ['required', 'string', 'min:6'],
            ],
            [
                'name.required' => 'Ad soyad alanı zorunludur.',
                'name.string' => 'Ad soyad yazı olmalıdır.',
                'name.max' => 'Ad soyad en fazla 255 karakter olabilir.',
                'name.regex' => 'Ad soyad sadece harflerden oluşmalıdır.',
                'email.required' => 'E-posta alanı zorunludur.',
                'email.email' => 'Geçerli bir e-posta adresi giriniz.',
                'email.unique' => 'Bu e-posta adresi zaten kayıtlı.',
                'password.required' => 'Şifre alanı zorunludur.',
                'password.min' => 'Şifre en az 6 karakter olmalıdır.',
            ]
        );

        do {
            $iban = 'TR'.str_pad((string) random_int(0, 999999999), 24, '0', STR_PAD_LEFT);
        } while (User::where('iban', $iban)->exists());

        do {
            $accountNo = str_pad((string) random_int(0, 999999999), 10, '0', STR_PAD_LEFT);
        } while (User::where('account_no', $accountNo)->exists());

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'iban' => $iban,
            'account_no' => $accountNo,
        ]);

        return redirect()->route('login')
            ->with('success', 'Kayıt başarılı! Şimdi giriş yapabilirsiniz.');
    }
}
