<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Сброс пароля</title>
</head>
<body style="margin:0;padding:0;background:#f0f2f5;font-family:'Segoe UI',Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f2f5;padding:40px 0;">
  <tr>
    <td align="center">
      <table width="480" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.08);overflow:hidden;">

        <!-- Шапка -->
        <tr>
          <td style="background:#4f46e5;padding:28px 40px;text-align:center;">
            <h1 style="margin:0;color:#ffffff;font-size:1.4rem;font-weight:700;">DiplomaAuth</h1>
          </td>
        </tr>

        <!-- Тело -->
        <tr>
          <td style="padding:36px 40px;">
            <p style="margin:0 0 8px;font-size:1rem;color:#374151;">Здравствуйте, <strong>{{ $userName }}</strong>!</p>
            <p style="margin:0 0 24px;font-size:0.95rem;color:#6b7280;">
              Мы получили запрос на сброс пароля вашего аккаунта. Нажмите кнопку ниже, чтобы создать новый пароль.
            </p>

            <!-- Кнопка -->
            <div style="text-align:center;margin:0 0 28px;">
              <a href="{{ $resetUrl }}"
                 style="display:inline-block;background:#4f46e5;color:#ffffff;text-decoration:none;
                        padding:14px 36px;border-radius:8px;font-size:1rem;font-weight:600;">
                Сбросить пароль
              </a>
            </div>

            <p style="margin:0 0 8px;font-size:0.85rem;color:#9ca3af;text-align:center;">
              Ссылка действительна <strong>60 минут</strong>.
            </p>
            <p style="margin:0 0 16px;font-size:0.82rem;color:#d1d5db;text-align:center;">
              Если кнопка не работает, скопируйте ссылку:
            </p>
            <p style="margin:0;font-size:0.78rem;color:#6b7280;word-break:break-all;text-align:center;">
              <a href="{{ $resetUrl }}" style="color:#4f46e5;">{{ $resetUrl }}</a>
            </p>

            <hr style="border:none;border-top:1px solid #f3f4f6;margin:24px 0 16px;">
            <p style="margin:0;font-size:0.82rem;color:#9ca3af;">
              Если вы не запрашивали сброс пароля — проигнорируйте это письмо. Ваш пароль останется без изменений.
            </p>
          </td>
        </tr>

        <!-- Подвал -->
        <tr>
          <td style="background:#f8fafc;padding:16px 40px;text-align:center;border-top:1px solid #e5e7eb;">
            <p style="margin:0;font-size:0.78rem;color:#9ca3af;">© {{ date('Y') }} DiplomaAuth</p>
          </td>
        </tr>

      </table>
    </td>
  </tr>
</table>
</body>
</html>
