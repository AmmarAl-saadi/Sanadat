<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ t('إنشاء مستخدم جديد') }} – {{ t('لوحة المدير') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    @include('partials.theme')

    <style>
        /* ── CREATE USER SPECIFIC STYLES ── */
        .main {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 24px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--plum);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .page-title { font-size: 1.9rem; font-weight: 800; color: var(--plum); margin-bottom: 6px; }
        .page-subtitle { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 32px; }

        /* ── CARD ── */
        .card {
            background: #fff;
            border-radius: var(--radius-xl);
            padding: 30px;
            box-shadow: var(--shadow);
        }

        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 7px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            border: 2px solid var(--border);
            border-radius: var(--radius);
            padding: 10px 14px;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 0.95rem;
            color: var(--text);
            outline: none;
            background: #fff;
            transition: border-color .2s;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--plum);
        }

        .btn-submit {
            background: var(--success);
            color: var(--milk);
            border: none;
            border-radius: var(--radius);
            padding: 14px;
            width: 100%;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-submit:focus { outline: 2px solid var(--success); outline-offset: 2px; }

        .alert-error {
            background: var(--danger-bg);
            border: 1px solid #fecaca;
            color: var(--danger);
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .alert-error li { list-style: none; }

        @media (max-width: 768px) {
            .main { margin: 20px auto; padding: 0 14px; }
        }
    </style>
</head>
<body>

@include('partials.nav', ['active' => 'admin.dashboard'])

<div class="main">

    <a href="{{ route('admin.dashboard') }}" class="back-link">{{ t('← العودة للوحة التحكم') }}</a>

    <div class="page-title">{{ t('إضافة مستخدم جديد') }}</div>
    <div class="page-subtitle">{{ t('إنشاء حساب مستخدم جديد وتفعيله بشكل مباشر وتلقائي') }}</div>

    @if ($errors->any())
        <div class="alert-error">
            <ul style="list-style-type: none; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('admin.user.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>{{ t('الاسم الكامل') }}</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="{{ t('الاسم ثلاثي أو ثنائي') }}" required>
            </div>

            <div class="form-group">
                <label>{{ t('البريد الإلكتروني') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="user@domain.com" required>
            </div>

            <div class="form-group">
                <label>{{ t('رقم الهاتف') }}</label>
                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="05XXXXXXXX">
            </div>

            <div class="form-group">
                <label>{{ t('كلمة المرور') }}</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="form-group">
                <label>{{ t('تأكيد كلمة المرور') }}</label>
                <input type="password" name="password_confirmation" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-submit">{{ t('إنشاء المستخدم وتفعيله') }}</button>
        </form>
    </div>
</div>

</body>
</html>