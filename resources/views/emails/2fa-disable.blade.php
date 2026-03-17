<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"></head>
<body style="margin:0;padding:0;background:#f0f2f5;font-family:'Segoe UI',Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f2f5;padding:40px 0;">
  <tr><td align="center">
    <table width="480" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.08);overflow:hidden;">

      <tr><td style="background:#dc2626;padding:28px 40px;text-align:center;">
        <h1 style="margin:0;color:#fff;font-size:1.4rem;font-weight:700;">DiplomaAuth</h1>
      </td></tr>

      <tr><td style="padding:36px 40px;">
        <p style="margin:0 0 6px;font-size:1rem;color:#374151;">Здравствуйте, <strong>{{ $userName }}</strong>!</p>
        <p style="margin:0 0 24px;font-size:0.95rem;color:#6b7280;">
          Вы запросили <strong>отключение двухфакторной аутентификации</strong>.<br>
          Нажмите кнопку ниже для подтверждения отключения.
        </p>

        <div style="text-align:center;margin:0 0 28px;">
          <a href="{{ $confirmUrl }}"
             style="display:inline-block;background:#dc2626;color:#fff;text-decoration:none;
                    padding:14px 36px;border-radius:8px;font-size:1rem;font-weight:600;">
            Отключить двухфакторную аутентификацию
          </a>
        </div>

        <p style="margin:0 0 8px;font-size:0.85rem;color:#9ca3af;text-align:center;">
          Ссылка действительна <strong>30 минут</strong>.
        </p>
        <p style="margin:0 0 16px;font-size:0.82rem;color:#d1d5db;text-align:center;">
          Если кнопка не работает, скопируйте ссылку:
        </p>
        <p style="margin:0;font-size:0.78rem;color:#6b7280;word-break:break-all;text-align:center;">
          <a href="{{ $confirmUrl }}" style="color:#dc2626;">{{ $confirmUrl }}</a>
        </p>

        <hr style="border:none;border-top:1px solid #f3f4f6;margin:24px 0 16px;">
        <p style="margin:0;font-size:0.82rem;color:#9ca3af;">
          Если вы не делали этот запрос — просто проигнорируйте письмо. Ваша 2FA останется включённой.
        </p>
      </td></tr>

      <tr><td style="background:#f8fafc;padding:16px 40px;text-align:center;border-top:1px solid #e5e7eb;">
        <p style="margin:0;font-size:0.78rem;color:#9ca3af;">© {{ date('Y') }} DiplomaAuth</p>
      </td></tr>

    </table>
  </td></tr>
</table>
</body>
</html>
