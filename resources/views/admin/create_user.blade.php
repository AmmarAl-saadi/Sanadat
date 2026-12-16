<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء مستخدم جديد – لوحة المدير</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Cairo', sans-serif;
            background: #f4f6fb;
            color: #1e2a4a;
            min-height: 100vh;
        }

        nav {
            background: #182235;
            padding: 0 32px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 12px rgba(0,0,20,.15);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-brand { font-size: 1.4rem; font-weight: 800; color: #fff; }
        .nav-brand span {
            background: linear-gradient(135deg, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links { display: flex; align-items: center; gap: 16px; }
        .nav-links a {
            color: #93a5c4;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 6px 14px;
            border-radius: 8px;
            transition: background .2s, color .2s;
        }
        .nav-links a:hover { background: rgba(255,255,255,.1); color: #fff; }

        .nav-user { display: flex; align-items: center; gap: 12px; }
        .nav-user span { color: #c7d2e7; font-weight: 600; font-size: 0.9rem; }

        .btn-logout {
            background: rgba(239,68,68,.15);
            color: #fca5a5;
            border: none;
            border-radius: 8px;
            padding: 6px 14px;
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            font-size: 0.88rem;
            cursor: pointer;
            transition: background .2s;
        }

        .btn-logout:hover { background: rgba(239,68,68,.28); }

        .main {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 24px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #4f6ef7;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .back-link:hover { text-decoration: underline; }

        .page-title { font-size: 1.9rem; font-weight: 800; margin-bottom: 6px; }
        .page-subtitle { color: #6b7280; font-size: 0.9rem; margin-bottom: 32px; }

        /* ── CARD ── */
        .card {
            background: #fff;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 2px 16px rgba(60,80,180,.08);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            font-size: 0.88rem;
            margin-bottom: 8px;
            color: #1e2a4a;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #cbd5e1;
            border-radius: 10px;
            font-family: 'Cairo', sans-serif;
            font-size: 0.92rem;
            color: #0f172a;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input:focus, .form-group select:focus {
            border-color: #4f6ef7;
        }

        .btn-submit {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 14px;
            width: 100%;
            font-family: 'Cairo', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .btn-submit:hover {
            opacity: 0.9;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                height: auto;
                padding: 14px;
                gap: 12px;
            }
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-brand">سنداتي | <span>لوحة المدير</span></div>
    <div class="nav-links">
        <a href="{{ route('voucher.index') }}">سند جديد</a>
        <a href="{{ route('voucher.history') }}">سنداتي</a>
        <a href="{{ route('tasks.index') }}">المهام</a>
        <a href="{{ route('admin.vouchers') }}">السندات العامة</a>
        <a href="{{ route('admin.dashboard') }}">المستخدمين</a>
    </div>
    <div class="nav-user">
        <span>{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn-logout">خروج</button>
        </form>
    </div>
</nav>

<div class="main">

    <a href="{{ route('admin.dashboard') }}" class="back-link">← العودة للوحة التحكم</a>

    <div class="page-title">إضافة مستخدم جديد</div>
    <div class="page-subtitle">إنشاء حساب مستخدم جديد وتفعيله بشكل مباشر وتلقائي</div>

    @if ($errors->any())
        <div class="alert-error">
            <ul style="list-style-type: none; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('admin.user.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>الاسم الكامل</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="الاسم ثلاثي أو ثنائي" required>
            </div>

            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="user@domain.com" required>
            </div>

            <div class="form-group">
                <label>رقم الهاتف</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="07xxxxxxxx" required>
            </div>

            <div class="form-group">
                <label>كلمة المرور</label>
                <input type="password" name="password" placeholder="أدخل 6 خانات على الأقل" required>
            </div>

            <input type="hidden" name="role" value="user">

            <button type="submit" class="btn-submit">حفظ وإنشاء الحساب</button>
        </form>
    </div>
</div>

</body>
</html>
