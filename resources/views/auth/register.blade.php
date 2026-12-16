<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب – سنداتي</title>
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
            padding: 24px 16px;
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

        .form-group { margin-bottom: 18px; }

        label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"],
        input[type="tel"] {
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

        .hint {
            font-size: 0.78rem;
            color: #9ca3af;
            margin-top: 4px;
        }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="brand">
        <div class="brand-title">سنداتي</div>
        <div class="brand-sub">نظام إدارة السندات الإلكترونية – DC Tech</div>
    </div>

    <h2>إنشاء حساب جديد</h2>

    @if ($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">الاسم الكامل</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}" placeholder="اياد العبادي" required>
        </div>

        <div class="form-group">
            <label for="email">البريد الإلكتروني</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" placeholder="example@email.com" required>
        </div>

        <div class="form-group">
            <label for="phone">رقم الهاتف</label>
            <input type="tel" id="phone" name="phone"
                   value="{{ old('phone') }}" placeholder="07XXXXXXXX" required>
        </div>

        <div class="form-group">
            <label for="password">كلمة المرور</label>
            <input type="password" id="password" name="password"
                   placeholder="••••••••" required>
            <div class="hint">6 أحرف على الأقل</div>
        </div>

        <div class="form-group">
            <label for="password_confirmation">تأكيد كلمة المرور</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn-primary">إنشاء الحساب</button>
    </form>

    <div class="divider">أو</div>

    <div class="link-row">
        لديك حساب بالفعل؟ <a href="{{ route('login') }}">تسجيل الدخول</a>
    </div>
</div>
</body>
</html>
