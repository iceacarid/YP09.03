@extends('layouts.app')

@section('title', 'Восстановление пароля')

@section('content')
<h1>Забыли пароль?</h1>
<p class="subtitle">Ссылка для сброса придёт на вашу почту</p>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-error">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('password.forgot.send') }}" id="forgotForm" novalidate>
    @csrf

    <div class="form-group">
        <label for="email">Email аккаунта</label>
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

    <button type="submit" class="btn">Отправить ссылку на почту</button>
</form>

<div class="links">
    <a href="{{ route('login') }}">Вернуться ко входу</a>
</div>

<script>
document.getElementById('forgotForm').addEventListener('submit', function(e) {
    document.getElementById('emailError').textContent = '';
    document.getElementById('email').classList.remove('error');
    const email = document.getElementById('email').value.trim();
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        document.getElementById('emailError').textContent = 'Введите корректный email.';
        document.getElementById('email').classList.add('error');
        e.preventDefault();
    }
});
</script>
@endsection
