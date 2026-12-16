<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ t('إنشاء حساب') }} – {{ brand() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    @include('partials.theme')

    <style>
        /* ── REGISTER PAGE SPECIFIC STYLES ── */
        body {
            background: var(--milk);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .auth-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: var(--shadow);
            padding: 40px 32px;
            width: 100%;
            max-width: 420px;
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--plum);
        }

        .brand-sub {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-top: 4px;
        }

        h2 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--plum);
            margin-bottom: 24px;
            text-align: center;
        }

        .form-group { margin-bottom: 18px; }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 7px;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"],
        input[type="tel"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--border);
            border-radius: 10px;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 0.95rem;
            color: var(--text);
            transition: border-color .2s;
            background: #fff;
        }

        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="text"]:focus,
        input[type="tel"]:focus {
            outline: none;
            border-color: var(--plum);
        }

        .btn-submit {
            width: 100%;
            background: var(--plum);
            color: var(--milk);
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
        }

        .btn-submit:focus { outline: 2px solid var(--plum); outline-offset: 2px; }

        .divider-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }

        .divider-row::before,
        .divider-row::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .divider-row span {
            font-size: 0.78rem;
            color: var(--text-light);
            font-weight: 600;
            white-space: nowrap;
        }

        .login-link {
            text-align: center;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .login-link a {
            color: var(--plum);
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:focus { outline: 2px solid var(--plum); outline-offset: 2px; }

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
        .auth-lang {
            position: fixed;
            top: 18px;
            inset-inline-end: 20px;
            z-index: 10;
        }

        @media (max-width: 600px) {
            body {
                align-items: flex-start;
                padding: 58px 14px 24px;
            }
            .auth-card { padding: 26px 20px; }
            .auth-lang { top: 14px; inset-inline-end: 14px; }
            .brand-title { font-size: 1.55rem; }
            h2 { font-size: 1.15rem; margin-bottom: 18px; }
        }
    </style>
</head>
<body>

<div class="auth-lang">@include('partials.locale-switcher', ['light' => true])</div>

<div class="auth-card">
    <div class="brand">
        <div class="brand-title">{{ brand() }}</div>
        <div class="brand-sub">{{ t('نظام إصدار سندات الصيانة') }}</div>
    </div>

    <h2>{{ t('إنشاء حساب جديد') }}</h2>

    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name">{{ t('الاسم الكامل') }}</label>
            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   autocomplete="name"
                   placeholder="{{ t('أحمد محمد علي') }}">
        </div>

        <div class="form-group">
            <label for="email">{{ t('البريد الإلكتروني') }}</label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autocomplete="email"
                   placeholder="example@domain.com">
        </div>

        <div class="form-group">
            <label for="phone">{{ t('رقم الهاتف (اختياري)') }}</label>
            <input type="tel"
                   id="phone"
                   name="phone"
                   value="{{ old('phone') }}"
                   autocomplete="tel"
                   placeholder="05XXXXXXXX">
        </div>

        <div class="form-group">
            <label for="password">{{ t('كلمة المرور') }}</label>
            <input type="password"
                   id="password"
                   name="password"
                   required
                   autocomplete="new-password"
                   placeholder="••••••••">
        </div>

        <div class="form-group">
            <label for="password_confirmation">{{ t('تأكيد كلمة المرور') }}</label>
            <input type="password"
                   id="password_confirmation"
                   name="password_confirmation"
                   required
                   autocomplete="new-password"
                   placeholder="••••••••">
        </div>

        <button type="submit" class="btn-submit">{{ t('إنشاء الحساب') }}</button>
    </form>

    <div class="divider-row"><span>{{ t('أو') }}</span></div>

    <p class="login-link">
        {{ t('لديك حساب بالفعل؟') }} <a href="{{ route('login') }}">{{ t('تسجيل الدخول') }}</a>
    </p>
</div>

</body>
</html>