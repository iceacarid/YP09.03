@extends('layouts.app')

@section('title', 'Личный кабинет')
@section('container-class', 'wide')

@section('content')

<style>
    .tabs { display:flex; gap:4px; margin-bottom:24px; border-bottom:2px solid #e5e7eb; }
    .tab-btn {
        padding:10px 20px; border:none; background:none; cursor:pointer;
        font-size:0.95rem; color:#6b7280; border-bottom:2px solid transparent;
        margin-bottom:-2px; font-weight:500; transition:color 0.15s;
    }
    .tab-btn.active { color:#4f46e5; border-bottom-color:#4f46e5; }
    .tab-pane { display:none; }
    .tab-pane.active { display:block; }
    .profile-row {
        display:flex; justify-content:space-between; align-items:center;
        padding:13px 0; border-bottom:1px solid #f3f4f6;
    }
    .profile-label { font-size:0.88rem; color:#6b7280; }
    .profile-value { font-weight:600; color:#111827; }
    .req-list { list-style:none; padding:8px 0 4px; margin:0; }
    .req-list li {
        display:flex; align-items:center; gap:7px;
        font-size:0.82rem; padding:3px 0; color:#9ca3af; transition:color 0.15s;
    }
    .req-list li.met { color:#16a34a; }
    .req-list li .req-icon {
        width:16px; height:16px; border-radius:50%;
        display:inline-flex; align-items:center; justify-content:center;
        font-size:0.7rem; font-weight:bold; flex-shrink:0;
        background:#e5e7eb; color:#9ca3af; transition:background 0.15s,color 0.15s;
    }
    .req-list li.met .req-icon { background:#dcfce7; color:#16a34a; }
    .tfa-card {
        background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px;
        padding:24px; margin-bottom:16px;
    }
    .tfa-card h3 { font-size:1rem; margin-bottom:8px; color:#1e293b; display:flex; align-items:center; gap:10px; }
    .tfa-card p  { font-size:0.85rem; color:#64748b; margin-bottom:16px; line-height:1.6; }
    .badge { display:inline-block; padding:3px 10px; border-radius:20px; font-size:0.78rem; font-weight:600; }
    .badge-green { background:#dcfce7; color:#16a34a; }
    .badge-gray  { background:#e5e7eb; color:#374151; }
    .badge-yellow{ background:#fef9c3; color:#92400e; }
    .user-greeting { font-size:1rem; color:#6b7280; text-align:center; margin-bottom:20px; }
    .user-greeting strong { color:#111827; }
    /* Попап */
    .modal-overlay {
        display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45);
        z-index:1000; align-items:center; justify-content:center;
    }
    .modal-overlay.show { display:flex; }
    .modal {
        background:#fff; border-radius:14px; padding:32px 28px; max-width:420px; width:90%;
        box-shadow:0 8px 40px rgba(0,0,0,0.18); text-align:center;
    }
    .modal-icon { font-size:2.5rem; margin-bottom:14px; }
    .modal h2 { font-size:1.15rem; color:#111827; margin-bottom:10px; }
    .modal p  { font-size:0.88rem; color:#6b7280; margin-bottom:24px; line-height:1.6; }
    .modal-actions { display:flex; gap:10px; justify-content:center; }
    .modal-actions .btn { width:auto; padding:10px 24px; margin:0; }
    .btn-outline {
        padding:10px 24px; border:2px solid #e5e7eb; background:none;
        border-radius:8px; cursor:pointer; font-size:0.95rem; font-weight:500;
        color:#374151; transition:border-color 0.15s;
    }
    .btn-outline:hover { border-color:#9ca3af; }
</style>

<h1>Личный кабинет</h1>
<p class="user-greeting">Вы вошли как <strong>{{ Auth::user()->name }}</strong></p>

@php $activeTab = session('tab', 'profile'); @endphp

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<div class="tabs">
    <button class="tab-btn {{ $activeTab === 'profile'  ? 'active' : '' }}" onclick="switchTab('profile', this)">Профиль</button>
    <button class="tab-btn {{ $activeTab === 'password' ? 'active' : '' }}" onclick="switchTab('password', this)">Сменить пароль</button>
    <button class="tab-btn {{ $activeTab === '2fa'      ? 'active' : '' }}" onclick="switchTab('2fa', this)">Двухфакторная аутентификация</button>
</div>

{{-- ===== ПРОФИЛЬ ===== --}}
<div id="tab-profile" class="tab-pane {{ $activeTab === 'profile' ? 'active' : '' }}">
    <div class="profile-row">
        <span class="profile-label">Имя</span>
        <span class="profile-value">{{ Auth::user()->name }}</span>
    </div>
    <div class="profile-row">
        <span class="profile-label">Email</span>
        <span class="profile-value">{{ Auth::user()->email }}</span>
    </div>
    <div class="profile-row">
        <span class="profile-label">Дата регистрации</span>
        <span class="profile-value">{{ Auth::user()->created_at->format('d.m.Y') }}</span>
    </div>
    <div class="profile-row">
        <span class="profile-label">Двухфакторная аутентификация</span>
        <span class="profile-value">
            @if(Auth::user()->two_factor_enabled)
                <span class="badge badge-green">Включена</span>
            @else
                <span class="badge badge-gray">Отключена</span>
            @endif
        </span>
    </div>

    <form method="POST" action="{{ route('logout') }}" style="margin-top:28px;">
        @csrf
        <button type="submit" class="btn btn-secondary">Выйти из аккаунта</button>
    </form>
</div>

{{-- ===== СМЕНА ПАРОЛЯ ===== --}}
<div id="tab-password" class="tab-pane {{ $activeTab === 'password' ? 'active' : '' }}">

    @if($activeTab === 'password' && $errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('dashboard.changePassword') }}" id="changePassForm" novalidate>
        @csrf

        <div class="form-group">
            <label for="current_password">Текущий пароль</label>
            <input type="password" id="current_password" name="current_password"
                   placeholder="Введите текущий пароль"
                   class="{{ $errors->has('current_password') ? 'error' : '' }}">
            <div class="error-msg" id="curPassErr">
                @error('current_password') {{ $message }} @enderror
            </div>
        </div>

        <div class="form-group" style="margin-top:20px;">
            <label for="new_password">Новый пароль</label>
            <input type="password" id="new_password" name="password"
                   placeholder="Минимум 8 символов"
                   class="{{ $errors->has('password') ? 'error' : '' }}"
                   autocomplete="new-password">

            <ul class="req-list" id="reqList">
                <li id="req-length"  data-key="length" ><span class="req-icon">✗</span> Минимум 8 символов</li>
                <li id="req-upper"   data-key="upper"  ><span class="req-icon">✗</span> Заглавная буква (A–Z)</li>
                <li id="req-lower"   data-key="lower"  ><span class="req-icon">✗</span> Строчная буква (a–z)</li>
                <li id="req-digit"   data-key="digit"  ><span class="req-icon">✗</span> Цифра (0–9)</li>
                <li id="req-special" data-key="special"><span class="req-icon">✗</span> Спецсимвол (!@#$%…)</li>
            </ul>
            <div class="error-msg" id="newPassErr">
                @error('password') {{ $message }} @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Повторите новый пароль</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   placeholder="Ещё раз новый пароль"
                   autocomplete="new-password">
            <div class="error-msg" id="newPassConfErr"></div>
        </div>

        <button type="submit" class="btn">Сохранить пароль</button>
    </form>
</div>

{{-- ===== 2FA ===== --}}
<div id="tab-2fa" class="tab-pane {{ $activeTab === '2fa' ? 'active' : '' }}">
    <div class="tfa-card">
        <h3>
            Двухфакторная аутентификация
            @if(Auth::user()->two_factor_enabled)
                <span class="badge badge-green">● Включена</span>
            @elseif(Auth::user()->two_factor_action === 'enable')
                <span class="badge badge-yellow">⏳ Ожидает подтверждения</span>
            @else
                <span class="badge badge-gray">Отключена</span>
            @endif
        </h3>

        @if(Auth::user()->two_factor_enabled)
            <p>
                При входе на ваш email <strong>{{ Auth::user()->email }}</strong> будет приходить
                6-значный код подтверждения. Код действителен 10 минут.
            </p>
            {{-- Кнопка открывает попап --}}
            <button type="button" class="btn btn-danger" style="width:auto;padding:10px 24px;"
                    onclick="document.getElementById('disableModal').classList.add('show')">
                Отключить 2FA
            </button>

        @elseif(Auth::user()->two_factor_action === 'enable')
            <p>
                Письмо с подтверждением отправлено на <strong>{{ Auth::user()->email }}</strong>.
                Перейдите по ссылке в письме для активации 2FA.<br>
                <small style="color:#9ca3af;">Ссылка действительна 30 минут.</small>
            </p>
            {{-- Повторная отправка --}}
            <form method="POST" action="{{ route('dashboard.2fa.enable') }}">
                @csrf
                <button type="submit" class="btn btn-secondary" style="width:auto;padding:9px 20px;font-size:0.88rem;">
                    Отправить письмо повторно
                </button>
            </form>

        @else
            <p>
                После включения при каждом входе на <strong>{{ Auth::user()->email }}</strong>
                будет приходить 6-значный код для подтверждения личности.
            </p>
            <form method="POST" action="{{ route('dashboard.2fa.enable') }}">
                @csrf
                <button type="submit" class="btn" style="width:auto;padding:10px 24px;">
                    Включить 2FA
                </button>
            </form>
        @endif
    </div>

    <div style="font-size:0.83rem;color:#64748b;margin-top:4px;line-height:1.7;">
        <strong>Как работает:</strong><br>
        1. Нажмите «Включить 2FA» — на почту придёт письмо с кнопкой подтверждения.<br>
        2. После подтверждения 2FA становится активной (загорается зелёным).<br>
        3. При каждом входе на почту приходит 6-значный код.<br>
        4. Для отключения — нажмите «Отключить 2FA», подтвердите в попапе и перейдите по ссылке из письма.
    </div>
</div>

{{-- ===== МОДАЛЬНОЕ ОКНО: подтверждение отключения 2FA ===== --}}
<div id="disableModal" class="modal-overlay" onclick="if(event.target===this) this.classList.remove('show')">
    <div class="modal">
        <div class="modal-icon">🔒</div>
        <h2>Отключить двухфакторную аутентификацию?</h2>
        <p>
            Это снизит безопасность вашего аккаунта.<br>
            На почту <strong>{{ Auth::user()->email }}</strong> будет отправлено письмо
            со ссылкой для подтверждения отключения.
        </p>
        <div class="modal-actions">
            <button class="btn-outline" onclick="document.getElementById('disableModal').classList.remove('show')">
                Отмена
            </button>
            <form method="POST" action="{{ route('dashboard.2fa.disable') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-danger" style="margin:0;">
                    Отправить письмо
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function switchTab(name, btn) {
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    btn.classList.add('active');
}

(function () {
    const newPass = document.getElementById('new_password');
    if (!newPass) return;

    const reqList = document.getElementById('reqList');
    const rules = {
        length:  p => p.length >= 8,
        upper:   p => /[A-Z]/.test(p),
        lower:   p => /[a-z]/.test(p),
        digit:   p => /[0-9]/.test(p),
        special: p => /[^A-Za-z0-9]/.test(p),
    };

    function updateReqs(pwd) {
        const met = [], unmet = [];
        Object.keys(rules).forEach(key => {
            const li   = document.getElementById('req-' + key);
            const icon = li.querySelector('.req-icon');
            if (rules[key](pwd)) {
                li.classList.add('met'); icon.textContent = '✓'; met.push(li);
            } else {
                li.classList.remove('met'); icon.textContent = '✗'; unmet.push(li);
            }
        });
        [...unmet, ...met].forEach(li => reqList.appendChild(li));
    }

    newPass.addEventListener('input', () => updateReqs(newPass.value));

    document.getElementById('changePassForm').addEventListener('submit', function (e) {
        let valid = true;
        ['curPassErr','newPassErr','newPassConfErr']
            .forEach(id => document.getElementById(id).textContent = '');
        document.querySelectorAll('#changePassForm input').forEach(i => i.classList.remove('error'));

        const cur  = document.getElementById('current_password').value;
        const pwd  = newPass.value;
        const conf = document.getElementById('password_confirmation').value;

        if (!cur) {
            document.getElementById('curPassErr').textContent = 'Введите текущий пароль.';
            document.getElementById('current_password').classList.add('error');
            valid = false;
        }

        updateReqs(pwd);
        if (!Object.keys(rules).every(k => rules[k](pwd))) {
            document.getElementById('newPassErr').textContent = 'Пароль не соответствует требованиям.';
            newPass.classList.add('error');
            valid = false;
        } else if (cur && pwd === cur) {
            document.getElementById('newPassErr').textContent = 'Новый пароль не может совпадать с текущим.';
            newPass.classList.add('error');
            valid = false;
        }
        if (pwd !== conf) {
            document.getElementById('newPassConfErr').textContent = 'Новые пароли не совпадают.';
            document.getElementById('password_confirmation').classList.add('error');
            valid = false;
        }

        if (!valid) e.preventDefault();
    });
})();
</script>
@endsection
