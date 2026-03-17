<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\TwoFactorCodeMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
    const MAX_ATTEMPTS = 5;
    const BAN_MINUTES  = 10;

    public function showForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email обязателен.',
            'email.email'       => 'Введите корректный email.',
            'password.required' => 'Пароль обязателен.',
        ]);

        $user = User::where('email', $request->email)->first();

        // Проверка временной блокировки
        if ($user && $user->is_blocked) {
            $unblocksAt = $user->blocked_at->addMinutes(self::BAN_MINUTES);

            if (now()->lessThan($unblocksAt)) {
                $minutesLeft = (int) ceil(now()->diffInSeconds($unblocksAt) / 60);
                return back()
                    ->withErrors(['email' => "Аккаунт заблокирован. Повторите через {$minutesLeft} мин."])
                    ->withInput(['email' => $request->email]);
            }

            // Бан истёк — сбрасываем
            $user->is_blocked            = false;
            $user->failed_login_attempts = 0;
            $user->blocked_at            = null;
            $user->save();
        }

        if (Auth::attempt(
            ['email' => $request->email, 'password' => $request->password],
            $request->filled('remember')
        )) {
            $user = Auth::user();
            $user->failed_login_attempts = 0;
            $user->save();

            // 2FA: если включена — отправляем код на почту
            if ($user->two_factor_enabled) {
                $user->generateTwoFactorCode();

                Mail::to($user->email)
                    ->send(new TwoFactorCodeMail($user->two_factor_code, $user->name));

                Auth::logout();
                $request->session()->put('2fa:user:id', $user->id);
                return redirect()->route('2fa.form');
            }

            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        // Неверные данные — увеличиваем счётчик
        if ($user) {
            $user->failed_login_attempts++;

            if ($user->failed_login_attempts >= self::MAX_ATTEMPTS) {
                $user->is_blocked = true;
                $user->blocked_at = now();
                $user->save();

                return back()
                    ->withErrors(['email' => 'Превышено 5 попыток. Аккаунт заблокирован на ' . self::BAN_MINUTES . ' минут.'])
                    ->withInput(['email' => $request->email]);
            }

            $user->save();
            $remaining = self::MAX_ATTEMPTS - $user->failed_login_attempts;

            return back()
                ->withErrors(['email' => "Неверный пароль. Осталось попыток: {$remaining}."])
                ->withInput(['email' => $request->email]);
        }

        return back()
            ->withErrors(['email' => 'Пользователь с таким email не найден.'])
            ->withInput(['email' => $request->email]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Вы вышли из системы.');
    }
}
