<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ t('تسجيل الدخول') }} – {{ brand() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    @include('partials.theme')

    <style>
        /* ── LOGIN PAGE SPECIFIC STYLES ── */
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
        input[type="text"] {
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
        input[type="text"]:focus {
            outline: none;
            border-color: var(--plum);
        }

        .forgot-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            color: var(--text-muted);
            cursor: pointer;
        }

        .remember-me input {
            width: 16px;
            height: 16px;
            accent-color: var(--plum);
        }

        .forgot-link {
            font-size: 0.85rem;
            color: var(--plum);
            text-decoration: none;
            font-weight: 600;
        }

        .forgot-link:focus { outline: 2px solid var(--plum); outline-offset: 2px; }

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

        .register-link {
            text-align: center;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .register-link a {
            color: var(--plum);
            font-weight: 700;
            text-decoration: none;
        }

        .register-link a:focus { outline: 2px solid var(--plum); outline-offset: 2px; }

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

        .alert-success {
            background: var(--success-bg);
            border: 1px solid #6ee7b7;
            color: var(--success);
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        @media (max-width: 600px) {
            body {
                align-items: flex-start;
                padding: 58px 14px 24px;
            }
            .auth-card { padding: 26px 20px; }
            .auth-lang { top: 14px; inset-inline-end: 14px; }
            .brand-title { font-size: 1.55rem; }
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

    <h2>{{ t('تسجيل الدخول') }}</h2>

    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @if(session('pending'))
        <div class="alert-success">{{ session('pending') }}</div>
    @endif

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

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
            <label for="password">{{ t('كلمة المرور') }}</label>
            <input type="password"
                   id="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="••••••••">
        </div>

        <div class="forgot-row">
            <label class="remember-me">
                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> {{ t('تذكرني') }}
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-link">{{ t('نسيت كلمة المرور؟') }}</a>
            @endif
        </div>

        <button type="submit" class="btn-submit">{{ t('دخول') }}</button>
    </form>

    <div class="divider-row"><span>{{ t('أو') }}</span></div>

    @if (Route::has('register'))
        <p class="register-link">
            {{ t('لا تملك حساباً؟') }} <a href="{{ route('register') }}">{{ t('إنشاء حساب جديد') }}</a>
        </p>
    @endif
</div>

</body>
</html>