<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user()->load('poli');

        return view('profile.password', compact('user'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password_baru' => ['required', 'string', 'min:8', 'different:password_lama'],
            'password_baru_confirmation' => ['required', 'same:password_baru'],
        ], [
            'password_lama.current_password' => 'Password lama tidak sesuai.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.different' => 'Password baru harus berbeda dari password lama.',
            'password_baru_confirmation.required' => 'Konfirmasi password baru wajib diisi.',
            'password_baru_confirmation.same' => 'Konfirmasi password baru tidak cocok.',
        ], [
            'password_lama' => 'password lama',
            'password_baru' => 'password baru',
        ]);

        $user = $request->user();
        $user->password = $validated['password_baru'];
        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
