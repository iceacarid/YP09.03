<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TwoFactorController extends Controller
{
    public function showForm()
    {
        if (!session()->has('2fa:user:id')) {
            return redirect()->route('login');
        }
        return view('auth.2fa');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'two_factor_code' => ['required', 'digits:6'],
        ], [
            'two_factor_code.required' => 'Введите код подтверждения.',
            'two_factor_code.digits' => 'Код должен содержать 6 цифр.',
        ]);

        $userId = $request->session()->get('2fa:user:id');
        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->two_factor_code !== $request->two_factor_code ||
            now()->greaterThan($user->two_factor_expires_at)) {
            return back()->withErrors(['two_factor_code' => 'Неверный или истёкший код.']);
        }

        $user->resetTwoFactorCode();
        Auth::login($user);
        $request->session()->forget('2fa:user:id');
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
}
