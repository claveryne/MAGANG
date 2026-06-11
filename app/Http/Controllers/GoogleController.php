<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            // pakai stateless() jika mengalami masalah session,
            // untuk web normal bisa juga ->user() tanpa stateless()
            $googleUser = Socialite::driver('google')->stateless()->user();
            $email = $googleUser->getEmail();

            // // --- Optional: batasi hanya email kantor ---
            // $allowedDomain = 'namaperusahaan.com'; // ganti sesuai domain kantor
            // if (!Str::endsWith($email, '@' . $allowedDomain)) {
            //     return redirect()->route('login')->with('error', 'Gunakan email kantor (@' . $allowedDomain . ') untuk login.');
            // }

            // Create atau update user
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $googleUser->getName(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'password' => bcrypt(uniqid('google_', true)),
                ]
            );

            // Filter untuk mantan karyawan
            if ($user->karyawan && $user->karyawan->status_karyawan === 'Selesai') {
                Log::warning("🚫 Login ditolak untuk karyawan selesai: {$user->name} ({$user->email})");
                Auth::logout();
                abort(403, 'Akses ditolak: Status karyawan sudah selesai.');
            }

            Auth::login($user);

            // Jika Admin, maka akan ada pop up Pindah Tampilan
            if ($user->karyawan->detail->contains(fn($d) => $d->jabatan->nama_jabatan === 'Admin')) {
                session()->flash('show_admin_prompt', true);
            }

            return redirect()->route('daftar');
        } catch (\Exception $e) {
            Log::error('Google login error: '.$e->getMessage());
            return redirect()->route('login')->with('error', 'Login dengan Google gagal.');
        }
    }
}
