<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class PasswordResetController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.required' => 'Email обязателен.',
            'email.email'    => 'Введите корректный email.',
            'email.exists'   => 'Пользователь с таким email не найден.',
        ]);

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        $resetUrl = route('password.reset.form', [
            'token' => $token,
            'email' => $request->email,
        ]);

        $user = User::where('email', $request->email)->first();

        Mail::to($request->email)
            ->send(new PasswordResetMail($resetUrl, $user->name));

        return back()->with('success', 'Ссылка для сброса пароля отправлена на ' . $request->email);
    }

    public function showResetForm(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email', 'exists:users,email'],
            'token'    => ['required'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->mixedCase()->numbers()->symbols(),
            ],
        ], [
            'email.required'     => 'Email обязателен.',
            'email.exists'       => 'Пользователь с таким email не найден.',
            'token.required'     => 'Токен обязателен.',
            'password.required'  => 'Пароль обязателен.',
            'password.confirmed' => 'Пароли не совпадают.',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return back()->withErrors(['token' => 'Недействительная ссылка сброса пароля.']);
        }

        if (now()->diffInMinutes($record->created_at) > 60) {
            return back()->withErrors(['token' => 'Ссылка для сброса пароля истекла (60 минут).']);
        }

        $user = User::where('email', $request->email)->first();
        $user->password              = Hash::make($request->password);
        $user->failed_login_attempts = 0;
        $user->is_blocked            = false;
        $user->blocked_at            = null;
        $user->save();

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')
            ->with('success', 'Пароль успешно изменён. Войдите с новым паролем.');
    }
}
