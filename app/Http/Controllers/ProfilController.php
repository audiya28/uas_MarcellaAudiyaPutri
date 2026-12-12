<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilController extends Controller
{
    /**
     * Menampilkan halaman pengaturan profil dan foto profil admin.
     */
    public function edit(): View
    {
        return view('admin.profil', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Memperbarui nama dan foto profil admin.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:100'],
                'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'name.required' => 'Nama lengkap wajib diisi.',
                'name.max' => 'Nama lengkap maksimal 100 karakter.',
                'avatar.image' => 'File yang diunggah harus berupa gambar.',
                'avatar.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
                'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
            ]
        );

        $data = [
            'name' => $validated['name'],
        ];

        if ($request->boolean('hapus_foto') && $user->avatar) {
            if (Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = null;
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('profil', 'public');
        }

        $user->update($data);

        return redirect()
            ->route('profil.edit')
            ->with('success', 'Profil dan foto admin berhasil diperbarui.');
    }
}
