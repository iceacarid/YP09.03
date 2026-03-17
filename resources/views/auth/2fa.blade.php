@extends('layouts.app')

@section('title', 'Двухфакторная аутентификация')

@section('content')
<h1>Подтверждение входа</h1>
<p class="subtitle">Двухфакторная аутентификация</p>

<div class="info-box">
    На ваш email отправлен 6-значный код подтверждения. Введите его ниже. Код действителен 10 минут.
</div>

@if($errors->any())
    <div class="alert alert-error">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('2fa.verify') }}" id="tfaForm" novalidate>
    @csrf

    <div class="form-group">
        <label for="two_factor_code">Код подтверждения</label>
        <input
            type="text"
            id="two_factor_code"
            name="two_factor_code"
            placeholder="000000"
            maxlength="6"
            style="letter-spacing: 0.5rem; font-size: 1.5rem; text-align: center;"
            class="{{ $errors->has('two_factor_code') ? 'error' : '' }}"
            autocomplete="one-time-code"
        >
        <div class="error-msg" id="codeError"></div>
    </div>

    <button type="submit" class="btn">Подтвердить</button>
    <a href="{{ route('login') }}"><button type="button" class="btn btn-secondary">Отмена</button></a>
</form>

<script>
document.getElementById('tfaForm').addEventListener('submit', function(e) {
    document.getElementById('codeError').textContent = '';
    const code = document.getElementById('two_factor_code').value.trim();
    if (!/^\d{6}$/.test(code)) {
        document.getElementById('codeError').textContent = 'Код должен содержать ровно 6 цифр.';
        document.getElementById('two_factor_code').classList.add('error');
        e.preventDefault();
    }
});
</script>
@endsection
