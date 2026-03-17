<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Код подтверждения</title>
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
              Ваш код для входа в аккаунт:
            </p>

            <!-- Большой код -->
            <div style="text-align:center;margin:0 0 28px;">
              <span style="display:inline-block;background:#f0f0ff;border:2px dashed #4f46e5;border-radius:10px;padding:16px 36px;font-size:2.2rem;font-weight:700;letter-spacing:0.5rem;color:#4f46e5;">
                {{ $code }}
              </span>
            </div>

            <p style="margin:0 0 8px;font-size:0.88rem;color:#9ca3af;text-align:center;">
              Код действителен <strong>10 минут</strong>.
            </p>
            <p style="margin:0;font-size:0.85rem;color:#d1d5db;text-align:center;">
              Если вы не пытались войти — проигнорируйте это письмо.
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
