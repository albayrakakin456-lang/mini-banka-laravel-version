<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile');
    }

    public function update(Request $request)
    {
        $request->validate(
            [
                'profile_image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            ],
            [
                'profile_image.required' => 'Lütfen bir profil fotoğrafı seçiniz.',
                'profile_image.image' => 'Seçilen dosya bir resim olmalıdır.',
                'profile_image.mimes' => 'Sadece JPG, JPEG ve PNG dosyaları yüklenebilir.',
                'profile_image.max' => 'Fotoğraf en fazla 2 MB olabilir.',
            ]
        );

        $user = Auth::user();
        $oldImagePath = $user->profile_image;
        $path = $request->file('profile_image')->store('profile_images', 'public');

        $user->profile_image = $path;
        $user->save();

        if ($oldImagePath && $oldImagePath !== $path) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Profil fotoğrafı güncellendi.');
    }
}
