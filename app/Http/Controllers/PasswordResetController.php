<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function request()
    {
        return view('auth.forgot_password');
    }

    public function email(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();

        if ($user) {
            $token = Str::random(64);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                [
                    'token'      => Hash::make($token),
                    'created_at' => now(),
                ]
            );

            $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);

            // Kirim tautan reset keluar jalur HTTP agar token tidak bocor ke peminta tak terautentikasi.
            try {
                Mail::raw(
                    "Tautan pengaturan ulang kata sandi Toba Kuliner (berlaku 60 menit):\n\n{$resetUrl}\n\nAbaikan pesan ini jika Anda tidak meminta pengaturan ulang kata sandi.",
                    function ($message) use ($user) {
                        $message->to($user->email)
                            ->subject('Pengaturan Ulang Kata Sandi - Toba Kuliner');
                    }
                );
            } catch (\Throwable $e) {
                report($e);
            }
        }

        // Gunakan pesan seragam untuk mencegah enumerasi akun berdasarkan alamat email.
        return back()->with('success', 'Jika alamat email terdaftar, tautan pengaturan ulang kata sandi telah dikirim. Periksa kotak masuk Anda.');
    }

    public function form(Request $request, string $token)
    {
        $email = $request->query('email', '');
        return view('auth.reset_password', compact('token', 'email'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'token'    => 'required|string',
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (
            !$record ||
            !Hash::check($request->token, $record->token) ||
            Carbon::parse($record->created_at)->addMinutes(60)->isPast()
        ) {
            return back()->withErrors(['email' => 'Token pengaturan ulang kata sandi tidak valid atau sudah kedaluwarsa.']);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $user->update(['password' => $request->password]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Kata sandi berhasil diatur ulang. Silakan masuk.');
    }
}
