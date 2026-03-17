@extends('layouts.app')

@section('title', 'Сброс пароля')

@section('content')
<h1>Новый пароль</h1>
<p class="subtitle">Введите новый пароль для вашего аккаунта</p>

@if($errors->any())
    <div class="alert alert-error">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('password.reset') }}" id="resetForm" novalidate>
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email }}">

    <div class="form-group">
        <label for="password">Новый пароль</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Минимум 8 символов"
            class="{{ $errors->has('password') ? 'error' : '' }}"
        >
        <div class="password-hint">
            Заглавные и строчные буквы, цифры, спецсимволы, минимум 8 символов.
        </div>
        <div class="error-msg" id="passwordError"></div>
    </div>

    <div class="form-group">
        <label for="password_confirmation">Подтверждение пароля</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            placeholder="Повторите пароль"
        >
        <div class="error-msg" id="confirmError"></div>
    </div>

    <button type="submit" class="btn">Сохранить пароль</button>
</form>

<script>
document.getElementById('resetForm').addEventListener('submit', function(e) {
    let valid = true;
    document.querySelectorAll('[id$="Error"]').forEach(el => el.textContent = '');
    document.querySelectorAll('input[type="password"]').forEach(el => el.classList.remove('error'));

    const password = document.getElementById('password').value;
    const confirm = document.getElementById('password_confirmation').value;

    const hasUpper = /[A-Z]/.test(password);
    const hasLower = /[a-z]/.test(password);
    const hasDigit = /[0-9]/.test(password);
    const hasSpecial = /[^A-Za-z0-9]/.test(password);

    if (password.length < 8 || !hasUpper || !hasLower || !hasDigit || !hasSpecial) {
        document.getElementById('passwordError').textContent =
            'Пароль должен содержать минимум 8 символов, заглавные и строчные буквы, цифры и спецсимволы.';
        document.getElementById('password').classList.add('error');
        valid = false;
    }

    if (password !== confirm) {
        document.getElementById('confirmError').textContent = 'Пароли не совпадают.';
        document.getElementById('password_confirmation').classList.add('error');
        valid = false;
    }

    if (!valid) e.preventDefault();
});
</script>
@endsection
