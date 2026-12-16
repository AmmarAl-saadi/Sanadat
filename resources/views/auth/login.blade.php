<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول – سنداتي</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #f0f4ff 0%, #e8f0fe 50%, #f3e8ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(60, 80, 180, 0.13);
            padding: 48px 40px 40px;
            width: 100%;
            max-width: 440px;
        }

        .brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand-title {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #4f6ef7, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .brand-sub {
            font-size: 0.9rem;
            color: #7c8bad;
            margin-top: 4px;
        }

        h2 {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1e2a4a;
            margin-bottom: 24px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-family: 'Cairo', sans-serif;
            font-size: 0.95rem;
            color: #1e2a4a;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
            background: #f9faff;
        }

        input:focus {
            border-color: #4f6ef7;
            box-shadow: 0 0 0 3px rgba(79, 110, 247, 0.12);
            background: #fff;
        }

        .btn-primary {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #4f6ef7, #8b5cf6);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-family: 'Cairo', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            transition: opacity .2s, transform .15s;
        }

        .btn-primary:hover { opacity: 0.92; transform: translateY(-1px); }
        .btn-primary:active { transform: translateY(0); }

        .divider {
            text-align: center;
            color: #9ca3af;
            font-size: 0.85rem;
            margin: 18px 0;
            position: relative;
        }
        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 38%;
            height: 1px;
            background: #e5e7eb;
        }
        .divider::before { right: 0; }
        .divider::after  { left: 0; }

        .link-row {
            text-align: center;
            font-size: 0.9rem;
            color: #6b7280;
        }

        .link-row a {
            color: #4f6ef7;
            font-weight: 700;
            text-decoration: none;
        }

        .link-row a:hover { text-decoration: underline; }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.88rem;
            margin-bottom: 16px;
        }

        .alert-pending {
            background: linear-gradient(135deg, #fef9c3, #fef3c7);
            border: 1px solid #fcd34d;
            color: #92400e;
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 0.9rem;
            margin-bottom: 16px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .alert-pending .icon { font-size: 1.3rem; flex-shrink: 0; }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }

        .remember-row input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #4f6ef7;
        }

        .remember-row label {
            margin: 0;
            font-size: 0.88rem;
            color: #6b7280;
        }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="brand">
        <div class="brand-title">سنداتي</div>
        <div class="brand-sub">نظام إدارة السندات الإلكترونية – DC Tech</div>
    </div>

    <h2>تسجيل الدخول</h2>

    @if(session('pending'))
        <div class="alert-pending">
            <span class="icon">⏳</span>
            <span>{{ session('pending') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">البريد الإلكتروني</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" placeholder="example@email.com" required>
        </div>

        <div class="form-group">
            <label for="password">كلمة المرور</label>
            <input type="password" id="password" name="password"
                   placeholder="••••••••" required>
        </div>

        <div class="remember-row">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">تذكرني</label>
        </div>

        <button type="submit" class="btn-primary">دخول</button>
    </form>

    <div class="divider">أو</div>

    <div class="link-row">
        ليس لديك حساب؟ <a href="{{ route('register') }}">إنشاء حساب جديد</a>
    </div>
</div>
</body>
</html>
