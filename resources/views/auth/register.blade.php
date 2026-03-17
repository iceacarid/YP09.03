@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<h1>Регистрация</h1>
<p class="subtitle">Создайте новый аккаунт</p>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<style>
    .req-list {
        list-style: none;
        padding: 8px 0 4px 0;
        margin: 0;
    }
    .req-list li {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 0.82rem;
        padding: 3px 0;
        transition: color 0.2s;
        color: #9ca3af;
    }
    .req-list li.met {
        color: #16a34a;
    }
    .req-list li .req-icon {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: bold;
        flex-shrink: 0;
        background: #e5e7eb;
        color: #9ca3af;
        transition: background 0.2s, color 0.2s;
    }
    .req-list li.met .req-icon {
        background: #dcfce7;
        color: #16a34a;
    }
</style>

<form method="POST" action="{{ route('register') }}" id="registerForm" novalidate>
    @csrf

    <div class="form-group">
        <label for="name">Имя</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            placeholder="Введите ваше имя"
            class="{{ $errors->has('name') ? 'error' : '' }}"
        >
        @error('name')
            <div class="error-msg">{{ $message }}</div>
        @enderror
        <div class="error-msg" id="nameError"></div>
    </div>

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
        @error('email')
            <div class="error-msg">{{ $message }}</div>
        @enderror
        <div class="error-msg" id="emailError"></div>
    </div>

    <div class="form-group">
        <label for="password">Пароль</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Минимум 8 символов"
            class="{{ $errors->has('password') ? 'error' : '' }}"
            autocomplete="new-password"
        >
        @error('password')
            <div class="error-msg">{{ $message }}</div>
        @enderror

        {{-- Динамический список требований --}}
        <ul class="req-list" id="reqList">
            <li id="req-length"  data-key="length">
                <span class="req-icon">✗</span> Минимум 8 символов
            </li>
            <li id="req-upper"   data-key="upper">
                <span class="req-icon">✗</span> Заглавная буква (A–Z)
            </li>
            <li id="req-lower"   data-key="lower">
                <span class="req-icon">✗</span> Строчная буква (a–z)
            </li>
            <li id="req-digit"   data-key="digit">
                <span class="req-icon">✗</span> Цифра (0–9)
            </li>
            <li id="req-special" data-key="special">
                <span class="req-icon">✗</span> Спецсимвол (!@#$%^&* …)
            </li>
        </ul>
    </div>

    <div class="form-group">
        <label for="password_confirmation">Подтверждение пароля</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            placeholder="Повторите пароль"
            autocomplete="new-password"
        >
        <div class="error-msg" id="confirmError"></div>
    </div>

    <button type="submit" class="btn">Зарегистрироваться</button>
</form>

<div class="links">
    Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
</div>

<script>
(function () {
    const passwordInput = document.getElementById('password');
    const reqList       = document.getElementById('reqList');

    const rules = {
        length:  { test: p => p.length >= 8 },
        upper:   { test: p => /[A-Z]/.test(p) },
        lower:   { test: p => /[a-z]/.test(p) },
        digit:   { test: p => /[0-9]/.test(p) },
        special: { test: p => /[^A-Za-z0-9]/.test(p) },
    };

    function updateRequirements(password) {
        const met   = [];
        const unmet = [];

        Object.keys(rules).forEach(key => {
            const li   = document.getElementById('req-' + key);
            const icon = li.querySelector('.req-icon');
            const pass = rules[key].test(password);

            if (pass) {
                li.classList.add('met');
                icon.textContent = '✓';
                met.push(li);
            } else {
                li.classList.remove('met');
                icon.textContent = '✗';
                unmet.push(li);
            }
        });

        // Незелёные — вверх, зелёные — вниз
        [...unmet, ...met].forEach(li => reqList.appendChild(li));
    }

    // Живое обновление при вводе
    passwordInput.addEventListener('input', () => {
        updateRequirements(passwordInput.value);
    });

    // Валидация при сабмите
    document.getElementById('registerForm').addEventListener('submit', function (e) {
        let valid = true;

        document.querySelectorAll('[id$="Error"]').forEach(el => el.textContent = '');
        document.querySelectorAll('input').forEach(el => el.classList.remove('error'));

        const name     = document.getElementById('name').value.trim();
        const email    = document.getElementById('email').value.trim();
        const password = passwordInput.value;
        const confirm  = document.getElementById('password_confirmation').value;

        if (name.length < 2) {
            document.getElementById('nameError').textContent = 'Имя должно быть не менее 2 символов.';
            document.getElementById('name').classList.add('error');
            valid = false;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            document.getElementById('emailError').textContent = 'Введите корректный email.';
            document.getElementById('email').classList.add('error');
            valid = false;
        }

        // Обновим список требований принудительно
        updateRequirements(password);

        const allMet = Object.keys(rules).every(k => rules[k].test(password));
        if (!allMet) {
            passwordInput.classList.add('error');
            valid = false;
        }

        if (password !== confirm) {
            document.getElementById('confirmError').textContent = 'Пароли не совпадают.';
            document.getElementById('password_confirmation').classList.add('error');
            valid = false;
        }

        if (!valid) e.preventDefault();
    });
})();
</script>
@endsection
