<?php

namespace App\Http\Controllers;

use App\Mail\TwoFactorEnableMail;
use App\Mail\TwoFactorDisableMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    // ──────────────────────────────────────────
    //  Смена пароля
    // ──────────────────────────────────────────
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password'         => [
                'required', 'confirmed',
                Password::min(8)->mixedCase()->numbers()->symbols(),
            ],
        ], [
            'current_password.required' => 'Введите текущий пароль.',
            'password.required'         => 'Введите новый пароль.',
            'password.confirmed'        => 'Новые пароли не совпадают.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Текущий пароль неверен.'])
                ->with('tab', 'password');
        }

        if (Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors(['password' => 'Новый пароль не может совпадать с текущим.'])
                ->with('tab', 'password');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()
            ->with('success', 'Пароль успешно изменён.')
            ->with('tab', 'password');
    }

    // ──────────────────────────────────────────
    //  Запрос на ВКЛЮЧЕНИЕ 2FA
    // ──────────────────────────────────────────
    public function requestEnableTwoFactor()
    {
        $user  = Auth::user();

        if ($user->two_factor_enabled) {
            return back()->with('tab', '2fa')->with('info', '2FA уже включена.');
        }

        $token      = $user->generateTwoFactorActionToken('enable');
        $confirmUrl = route('2fa.confirm', ['token' => $token, 'action' => 'enable']);

        Mail::to($user->email)->send(new TwoFactorEnableMail($confirmUrl, $user->name));

        return back()
            ->with('tab', '2fa')
            ->with('success', 'Письмо с подтверждением отправлено на ' . $user->email . '. Перейдите по ссылке в письме.');
    }

    // ──────────────────────────────────────────
    //  Запрос на ОТКЛЮЧЕНИЕ 2FA
    // ──────────────────────────────────────────
    public function requestDisableTwoFactor()
    {
        $user = Auth::user();

        if (!$user->two_factor_enabled) {
            return back()->with('tab', '2fa')->with('info', '2FA уже отключена.');
        }

        $token      = $user->generateTwoFactorActionToken('disable');
        $confirmUrl = route('2fa.confirm', ['token' => $token, 'action' => 'disable']);

        Mail::to($user->email)->send(new TwoFactorDisableMail($confirmUrl, $user->name));

        return back()
            ->with('tab', '2fa')
            ->with('success', 'Письмо с подтверждением отключения отправлено на ' . $user->email . '.');
    }

    // ──────────────────────────────────────────
    //  Подтверждение по ссылке из письма
    // ──────────────────────────────────────────
    public function confirmTwoFactor(Request $request, string $token)
    {
        $action = $request->query('action'); // 'enable' | 'disable'
        $user   = Auth::user();

        if (
            $user->two_factor_action_token !== $token ||
            $user->two_factor_action       !== $action ||
            now()->greaterThan($user->two_factor_action_expires_at)
        ) {
            return redirect()->route('dashboard')
                ->with('tab', '2fa')
                ->with('error', 'Ссылка недействительна или истекла. Запросите новую.');
        }

        if ($action === 'enable') {
            $user->two_factor_enabled = true;
            $user->clearTwoFactorActionToken();
            return redirect()->route('dashboard')
                ->with('tab', '2fa')
                ->with('success', '✓ Двухфакторная аутентификация успешно включена!');
        }

        if ($action === 'disable') {
            $user->two_factor_enabled = false;
            $user->clearTwoFactorActionToken();
            return redirect()->route('dashboard')
                ->with('tab', '2fa')
                ->with('success', 'Двухфакторная аутентификация отключена.');
        }

        return redirect()->route('dashboard')->with('tab', '2fa');
    }
}
