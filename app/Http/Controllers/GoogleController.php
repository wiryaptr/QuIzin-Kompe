<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('login')
                ->withErrors(['email' => 'Gagal masuk dengan Google. Coba lagi.']);
        }

        // 1. Sudah pernah login dengan Google
        $user = User::where('google_id', $googleUser->getId())->first();

        // 2. Email sudah terdaftar: hubungkan ke akun lama
        if (! $user) {
            $emailVerified = data_get($googleUser->user, 'email_verified', false);

            if (! $emailVerified) {
                return redirect()->route('login')
                    ->withErrors(['email' => 'Email Google belum terverifikasi.']);
            }

            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                $user->google_id = $googleUser->getId();
                $user->save();
            }
        }

        // 3. Belum ada: buat akun baru
        if (! $user) {
            $user = new User();
            $user->name = $googleUser->getName() ?? Str::before($googleUser->getEmail(), '@');
            $user->email = $googleUser->getEmail();
            $user->google_id = $googleUser->getId();
            $user->password = Hash::make(Str::random(32));
            $user->email_verified_at = now();
            $user->save();
        }

        Auth::login($user, true);

        return redirect()->intended(route('dashboard'));
    }
}
