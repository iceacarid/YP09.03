<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DiplomaAuth')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 420px;
        }
        .container.wide { max-width: 600px; }
        h1 { font-size: 1.8rem; color: #333; margin-bottom: 8px; text-align: center; }
        .subtitle { color: #666; font-size: 0.9rem; text-align: center; margin-bottom: 28px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-weight: 600; color: #444; margin-bottom: 6px; font-size: 0.9rem; }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.2s;
            outline: none;
        }
        input:focus { border-color: #4f46e5; }
        input.error { border-color: #e53e3e; }
        .error-msg { color: #e53e3e; font-size: 0.82rem; margin-top: 4px; }
        .btn {
            width: 100%;
            padding: 13px;
            background: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 8px;
        }
        .btn:hover { background: #4338ca; }
        .btn-secondary {
            background: #6b7280;
            margin-top: 10px;
        }
        .btn-secondary:hover { background: #4b5563; }
        .btn-danger {
            background: #e53e3e;
            margin-top: 10px;
        }
        .btn-danger:hover { background: #c53030; }
        .links { text-align: center; margin-top: 20px; font-size: 0.88rem; }
        .links a { color: #4f46e5; text-decoration: none; }
        .links a:hover { text-decoration: underline; }
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        .alert-success { background: #f0fff4; color: #276749; border: 1px solid #c6f6d5; }
        .alert-error { background: #fff5f5; color: #c53030; border: 1px solid #fed7d7; }
        .password-hint {
            font-size: 0.78rem;
            color: #777;
            margin-top: 4px;
        }
        .checkbox-group { display: flex; align-items: center; gap: 8px; }
        .checkbox-group input { width: auto; }
        .info-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 14px;
            margin-bottom: 20px;
            font-size: 0.88rem;
            color: #1e40af;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .badge-green { background: #c6f6d5; color: #276749; }
        .badge-gray { background: #e5e7eb; color: #374151; }
        .profile-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        .profile-label { font-size: 0.88rem; color: #6b7280; }
        .profile-value { font-weight: 600; color: #111827; }
    </style>
</head>
<body>
    <div class="container @yield('container-class')">
        @yield('content')
    </div>
</body>
</html>
