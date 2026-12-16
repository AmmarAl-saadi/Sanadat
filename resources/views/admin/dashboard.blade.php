<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة المدير – سنداتي</title>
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
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 24px;
        }

        .page-title { font-size: 1.9rem; font-weight: 800; margin-bottom: 6px; }
        .page-subtitle { color: #6b7280; font-size: 0.9rem; margin-bottom: 32px; }

        /* ── STATS ── */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 36px;
        }

        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 22px 26px;
            box-shadow: 0 2px 12px rgba(60,80,180,.07);
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .stat-card.pending-card { border: 2px solid #fcd34d; background: #fffbeb; }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .icon-blue   { background: #eff6ff; }
        .icon-purple { background: #f5f3ff; }
        .icon-green  { background: #f0fdf4; }
        .icon-amber  { background: #fef3c7; }

        .stat-info .num { font-size: 1.8rem; font-weight: 800; color: #1e2a4a; }
        .stat-info .label { font-size: 0.85rem; color: #6b7280; }

        /* ── ALERTS ── */
        .alert-success {
            background: #d1fae5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-weight: 600;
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

        /* ── PENDING SECTION ── */
        .pending-banner {
            background: linear-gradient(135deg, #fffbeb, #fef3c7);
            border: 2px solid #fcd34d;
            border-radius: 16px;
            padding: 18px 24px;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .pending-banner .icon { font-size: 2rem; }

        .pending-banner .text h3 { font-size: 1rem; font-weight: 700; color: #92400e; }
        .pending-banner .text p  { font-size: 0.85rem; color: #a16207; margin-top: 2px; }

        /* ── SECTION TITLE ── */
        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e2a4a;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title .cnt {
            background: #ef4444;
            color: #fff;
            border-radius: 20px;
            padding: 1px 9px;
            font-size: .75rem;
            font-weight: 700;
        }

        /* ── TABLE CARD ── */
        .table-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 16px rgba(60,80,180,.08);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-bottom: 36px;
        }

        table { width: 100%; border-collapse: collapse; min-width: 750px; }

        thead th {
            background: #f8f9ff;
            color: #4f6ef7;
            font-size: 0.85rem;
            font-weight: 700;
            padding: 14px 20px;
            text-align: right;
            border-bottom: 2px solid #e8ecf5;
        }

        tbody tr { border-bottom: 1px solid #f0f2f8; transition: background .15s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f8f9ff; }
        tbody tr.pending-row { background: #fffbeb; }
        tbody tr.pending-row:hover { background: #fef3c7; }

        tbody td {
            padding: 14px 20px;
            font-size: 0.92rem;
            color: #374151;
            vertical-align: middle;
        }


        .badge-status {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .badge-active  { background: #d1fae5; color: #065f46; }
        .badge-pending { background: #fef3c7; color: #92400e; }

        .btn-view {
            background: #f0f4ff;
            color: #4f6ef7;
            border: none;
            border-radius: 8px;
            padding: 6px 13px;
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            font-size: 0.83rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background .2s;
        }

        .btn-view:hover { background: #dce6ff; }

        .btn-approve {
            background: #d1fae5;
            color: #065f46;
            border: none;
            border-radius: 8px;
            padding: 6px 13px;
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            font-size: 0.83rem;
            cursor: pointer;
            transition: background .2s;
        }

        .btn-approve:hover { background: #a7f3d0; }

        .btn-revoke {
            background: #fef3c7;
            color: #92400e;
            border: none;
            border-radius: 8px;
            padding: 6px 13px;
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            font-size: 0.83rem;
            cursor: pointer;
            transition: background .2s;
        }

        .btn-revoke:hover { background: #fde68a; }

        .btn-danger {
            background: #fef2f2;
            color: #b91c1c;
            border: none;
            border-radius: 8px;
            padding: 6px 13px;
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            font-size: 0.83rem;
            cursor: pointer;
            transition: background .2s;
        }

        .btn-danger:hover { background: #fee2e2; }

        .actions { display: flex; gap: 7px; flex-wrap: wrap; }

        .badge-count {
            display: inline-block;
            background: #eff6ff;
            color: #1d4ed8;
            border-radius: 20px;
            padding: 2px 10px;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: #9ca3af;
        }

        /* Responsive Styles */
        @media (max-width: 860px) {
            .stats-row {
                grid-template-columns: repeat(2, 1fr);
                gap: 14px;
                margin-bottom: 24px;
            }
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

        @media (max-width: 680px) {
            .main {
                margin: 20px auto;
                padding: 0 16px;
            }
            .stats-row {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            .page-title {
                font-size: 1.6rem;
            }
            .pending-banner {
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 14px;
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
        <a href="{{ route('admin.status') }}">الحالة</a>
        <a href="{{ route('admin.dashboard') }}" style="color:#fff; background:rgba(255,255,255,.12);">المستخدمين</a>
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

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom: 24px;">
        <div>
            <div class="page-title">لوحة التحكم</div>
            <div class="page-subtitle" style="margin-bottom:0;">إدارة المستخدمين وسنداتهم بشكل شامل</div>
        </div>
        <div style="display:flex; gap:10px;">
            <a href="{{ route('admin.user.create') }}" style="background: #10b981; color: #fff; text-decoration: none; padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 0.9rem;">
                ＋ إضافة مستخدم جديد
            </a>
            <a href="{{ route('admin.vouchers') }}" style="background: #4f6ef7; color: #fff; text-decoration: none; padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 0.9rem;">
                📋 عرض كل السندات
            </a>
        </div>
    </div>

    {{-- Pending Banner --}}
    @if($pendingCount > 0)
    <div class="pending-banner">
        <div class="icon">🔔</div>
        <div class="text">
            <h3>يوجد {{ $pendingCount }} {{ $pendingCount == 1 ? 'حساب جديد' : 'حسابات جديدة' }} بانتظار الموافقة</h3>
            <p>يرجى مراجعة الحسابات المميزة باللون الأصفر أدناه وتفعيلها.</p>
        </div>
    </div>
    @endif

    {{-- Stats --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon icon-blue">👥</div>
            <div class="stat-info">
                <div class="num">{{ $users->count() }}</div>
                <div class="label">إجمالي المستخدمين</div>
            </div>
        </div>
        <div class="stat-card {{ $pendingCount > 0 ? 'pending-card' : '' }}">
            <div class="stat-icon icon-amber">⏳</div>
            <div class="stat-info">
                <div class="num">{{ $pendingCount }}</div>
                <div class="label">بانتظار الموافقة</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-purple">📄</div>
            <div class="stat-info">
                <div class="num">{{ $totalVouchers }}</div>
                <div class="label">إجمالي السندات</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-green">✅</div>
            <div class="stat-info">
                <div class="num">{{ $users->where('is_approved', true)->count() }}</div>
                <div class="label">مستخدمون نشطون</div>
            </div>
        </div>
    </div>

    {{-- Users Table --}}
    <div class="section-title">
        <span>👤</span> المستخدمون
        @if($pendingCount > 0)
            <span class="cnt">{{ $pendingCount }} جديد</span>
        @endif
    </div>

    <div class="table-card">
        @if($users->isEmpty())
            <div class="empty-state">لا يوجد مستخدمون مسجلون بعد.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>رقم الهاتف</th>
                        <th>الحالة</th>
                        <th>عدد السندات</th>
                        <th>تاريخ الانضمام</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users->sortBy('is_approved') as $user)
                        <tr class="{{ !$user->is_approved ? 'pending-row' : '' }}">
                            <td>
                                <strong>{{ $user->name }}</strong>
                                @if(!$user->is_approved)
                                    <span style="font-size:.75rem;color:#92400e;background:#fef3c7;border-radius:6px;padding:1px 7px;margin-right:6px;">جديد</span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td style="direction:ltr;text-align:right;">{{ $user->phone ?? '—' }}</td>
                            <td>
                                @if($user->is_approved)
                                    <span class="badge-status badge-active">مفعّل</span>
                                @else
                                    <span class="badge-status badge-pending">بانتظار الموافقة</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge-count">{{ $user->vouchers_count }}</span>
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="actions">
                                    {{-- Approve / Revoke --}}
                                    <form method="POST" action="{{ route('admin.user.approve', $user) }}">
                                        @csrf
                                        @if(!$user->is_approved)
                                            <button type="submit" class="btn-approve">✅ تفعيل</button>
                                        @else
                                            <button type="submit" class="btn-revoke"
                                                    onclick="return confirm('هل تريد إلغاء تفعيل هذا الحساب؟')">
                                                إلغاء التفعيل
                                            </button>
                                        @endif
                                    </form>

                                    <a href="{{ route('admin.user.vouchers', $user) }}" class="btn-view">السندات</a>

                                    <form method="POST" action="{{ route('admin.user.delete', $user) }}"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم وجميع سنداته؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</div>
</body>
</html>
