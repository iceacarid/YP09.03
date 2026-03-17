<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password',
        'two_factor_code', 'two_factor_expires_at', 'two_factor_enabled',
        'two_factor_action_token', 'two_factor_action', 'two_factor_action_expires_at',
        'is_blocked', 'failed_login_attempts', 'blocked_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at'           => 'datetime',
            'password'                    => 'hashed',
            'two_factor_expires_at'       => 'datetime',
            'two_factor_action_expires_at'=> 'datetime',
            'blocked_at'                  => 'datetime',
            'is_blocked'                  => 'boolean',
            'two_factor_enabled'          => 'boolean',
        ];
    }

    // Генерация 6-значного кода при входе (2FA)
    public function generateTwoFactorCode(): void
    {
        $this->two_factor_code        = (string) rand(100000, 999999);
        $this->two_factor_expires_at  = now()->addMinutes(10);
        $this->save();
    }

    public function resetTwoFactorCode(): void
    {
        $this->two_factor_code       = null;
        $this->two_factor_expires_at = null;
        $this->save();
    }

    // Генерация токена подтверждения включения/отключения 2FA
    public function generateTwoFactorActionToken(string $action): string
    {
        $token = Str::random(64);
        $this->two_factor_action_token       = $token;
        $this->two_factor_action             = $action; // 'enable' | 'disable'
        $this->two_factor_action_expires_at  = now()->addMinutes(30);
        $this->save();
        return $token;
    }

    public function clearTwoFactorActionToken(): void
    {
        $this->two_factor_action_token      = null;
        $this->two_factor_action            = null;
        $this->two_factor_action_expires_at = null;
        $this->save();
    }

    public function isBlocked(): bool
    {
        return $this->is_blocked;
    }
}
