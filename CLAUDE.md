# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Проект

**DiplomaAuth** — система аутентификации для дипломного проекта.
Стек: Laravel 12 · PHP 8.3 · MySQL (XAMPP) · Blade · Yandex SMTP

---

## Команды

```bash
# Запуск сервера
php artisan serve                        # http://127.0.0.1:8000

# Миграции
php artisan migrate --force
php artisan migrate:fresh --force        # сбросить все таблицы и накатить заново

# Очистка кешей (обязательно после изменений в .env)
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Тесты
composer test                            # очищает кеш конфига, затем PHPUnit
php artisan test --filter ИмяКласса      # один тест

# Линтер
./vendor/bin/pint                        # Laravel Pint, стандарт PSR-12
```

**Требования перед запуском:** XAMPP → MySQL должен быть запущен на порту 3306.
База данных: `diploma_auth`, пользователь: `root`, пароль: пустой.

---

## Архитектура

### Контроллеры

| Контроллер | Задача |
|---|---|
| `Auth/RegisterController` | Валидация → `Hash::make` → `Auth::login` → редирект на dashboard |
| `Auth/LoginController` | Счётчик неудачных попыток → бан 10 мин после 5 ошибок → редирект на 2FA если включена |
| `Auth/TwoFactorController` | Проверка 6-значного кода из `users.two_factor_code` (живёт 10 мин) |
| `Auth/PasswordResetController` | Токен хранится хешированным в `password_reset_tokens`, ссылка живёт 60 мин |
| `DashboardController` | Профиль · смена пароля · включение/отключение 2FA через подтверждение по почте |

### Жизненный цикл 2FA

**Включение/отключение** требуют подтверждения по email:
1. Пользователь нажимает кнопку → `generateTwoFactorActionToken('enable'|'disable')` сохраняет 64-символьный токен на строке пользователя (живёт 30 мин).
2. Уходит письмо (`TwoFactorEnableMail` / `TwoFactorDisableMail`) со ссылкой на `GET /dashboard/2fa/confirm/{token}?action=enable|disable`.
3. `DashboardController@confirmTwoFactor` проверяет токен/действие/срок → меняет `users.two_factor_enabled`.

**Вход с 2FA:** `LoginController` → `User::generateTwoFactorCode()` (6 цифр, 10 мин) → `TwoFactorCodeMail` → разлогин → `session('2fa:user:id')` → страница `/2fa`.

### Поля модели User

```
two_factor_code / two_factor_expires_at           — одноразовый код при входе
two_factor_enabled                                — включена ли 2FA
two_factor_action_token / _action / _expires_at   — ожидающий токен enable/disable
is_blocked / blocked_at / failed_login_attempts   — временная блокировка
```

### Почта

Все письма — отдельные `App\Mail\*` Mailable-классы с Blade-шаблонами в `resources/views/emails/`.
Настроено на Yandex SMTP (`smtp.yandex.ru:587`, TLS). Учётные данные в `.env` (`MAIL_USERNAME`, `MAIL_PASSWORD`).

### Шаблоны

Один лейаут: `resources/views/layouts/app.blade.php` — только inline CSS, сборка Vite не нужна для работы.
Дашборд: переключение вкладок через JS `switchTab()`, активная вкладка сохраняется через `session('tab')`.
Список требований к паролю (`req-list`) используется в `register.blade.php` и `dashboard.blade.php` — невыполненные пункты всплывают вверх через `appendChild`.
