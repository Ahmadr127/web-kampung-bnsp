<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetPinMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function request(): View
    {
        return view('auth.forgot-password');
    }

    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::query()->where('email', $validated['email'])->first();

        if ($user) {
            $pin = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            $user->forceFill([
                'password_reset_pin' => $pin,
                'password_reset_expires_at' => now()->addMinutes(10),
            ])->save();

            Mail::to($user->email)->send(new PasswordResetPinMail($pin));
        }

        return redirect()->route('password.request')
            ->with('success', 'Jika email terdaftar, kami sudah mengirimkan PIN 6 digit untuk reset password.');
    }

    public function reset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'pin' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::query()->where('email', $validated['email'])->first();

        if (! $user || ! $user->password_reset_pin || ! $user->password_reset_expires_at || $user->password_reset_expires_at->isPast()) {
            return back()
                ->withErrors(['pin' => 'Kode PIN tidak valid atau sudah kadaluarsa.']);
        }

        if ($user->password_reset_pin !== $validated['pin']) {
            return back()
                ->withErrors(['pin' => 'Kode PIN yang Anda masukkan salah.']);
        }

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'password_reset_pin' => null,
            'password_reset_expires_at' => null,
        ])->save();

        return redirect()->route('home')
            ->with('success', 'Password berhasil diubah. Silakan masuk dengan password baru.');
    }
}
