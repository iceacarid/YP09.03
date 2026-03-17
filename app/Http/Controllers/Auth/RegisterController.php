<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'min:2', 'max:100'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->mixedCase()->numbers()->symbols(),
            ],
        ], [
            'name.required'     => 'Имя обязательно.',
            'name.min'          => 'Имя должно быть не менее 2 символов.',
            'email.required'    => 'Email обязателен.',
            'email.email'       => 'Введите корректный email.',
            'email.unique'      => 'Этот email уже зарегистрирован.',
            'password.required' => 'Пароль обязателен.',
            'password.confirmed'=> 'Пароли не совпадают.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Автоматически входим после регистрации
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Добро пожаловать, ' . $user->name . '! Регистрация прошла успешно.');
    }
}
