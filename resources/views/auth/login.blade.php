@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<h1>Вход</h1>
<p class="subtitle">Войдите в ваш аккаунт</p>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->has('email'))
    <div class="alert alert-error">{{ $errors->first('email') }}</div>
@endif

<form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
    @csrf

    <div class="form-group">
        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="example@mail.ru"
            class="{{ $errors->has('email') ? 'error' : '' }}"
        >
        <div class="error-msg" id="emailError"></div>
    </div>

    <div class="form-group">
        <label for="password">Пароль</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Введите пароль"
        >
        <div class="error-msg" id="passwordError"></div>
    </div>

    <div class="form-group">
        <div class="checkbox-group">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember" style="font-weight:400; margin-bottom:0;">Запомнить меня</label>
        </div>
    </div>

    <button type="submit" class="btn">Войти</button>
</form>

<div class="links">
    <a href="{{ route('password.forgot') }}">Забыли пароль?</a>
    &nbsp;·&nbsp;
    <a href="{{ route('register') }}">Зарегистрироваться</a>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    let valid = true;
    document.querySelectorAll('[id$="Error"]').forEach(el => el.textContent = '');
    document.querySelectorAll('input[type]').forEach(el => el.classList.remove('error'));

    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        document.getElementById('emailError').textContent = 'Введите корректный email.';
        document.getElementById('email').classList.add('error');
        valid = false;
    }

    if (!password) {
        document.getElementById('passwordError').textContent = 'Введите пароль.';
        document.getElementById('password').classList.add('error');
        valid = false;
    }

    if (!valid) e.preventDefault();
});
</script>
@endsection
