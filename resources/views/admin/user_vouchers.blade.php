<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سندات {{ $user->name }} – سنداتي</title>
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
        }

        .main {
            max-width: 1100px;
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

        .user-info-card {
            background: #fff;
            border-radius: 16px;
            padding: 22px 28px;
            box-shadow: 0 2px 12px rgba(60,80,180,.08);
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .user-avatar {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, #4f6ef7, #8b5cf6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: #fff;
            font-weight: 800;
            flex-shrink: 0;
        }

        .user-meta h3 { font-size: 1.1rem; font-weight: 700; }
        .user-meta p  { font-size: 0.88rem; color: #6b7280; }

        .table-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 16px rgba(60,80,180,.08);
            overflow: hidden;
        }

        table { width: 100%; border-collapse: collapse; }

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

        tbody td {
            padding: 14px 20px;
            font-size: 0.92rem;
            color: #374151;
            vertical-align: middle;
        }

        .badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .badge-visit      { background: #fef3c7; color: #92400e; }
        .badge-delivery   { background: #d1fae5; color: #065f46; }
        .badge-receive    { background: #dbeafe; color: #1e40af; }
        .badge-inspection { background: #f3e8ff; color: #6b21a8; }

        .actions { display: flex; gap: 8px; }

        .btn-reprint {
            background: #f0f4ff;
            color: #4f6ef7;
            border: none;
            border-radius: 8px;
            padding: 6px 14px;
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            font-size: 0.84rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-reprint:hover { background: #dce6ff; }

        .btn-danger {
            background: #fef2f2;
            color: #b91c1c;
            border: none;
            border-radius: 8px;
            padding: 6px 14px;
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            font-size: 0.84rem;
            cursor: pointer;
        }

        .btn-danger:hover { background: #fee2e2; }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: #9ca3af;
        }

        .alert-success {
            background: #d1fae5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        /* Responsive */
        .table-card {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        table { min-width: 600px; }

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
            .user-info-card {
                flex-direction: column;
                text-align: center;
                padding: 16px;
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

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.dashboard') }}" class="back-link">← العودة للوحة التحكم</a>

    <div class="user-info-card">
        <div class="user-avatar">{{ mb_substr($user->name, 0, 1) }}</div>
        <div class="user-meta">
            <h3>{{ $user->name }}</h3>
            <p>{{ $user->email }} · {{ $vouchers->count() }} سند</p>
        </div>
    </div>

    <div class="table-card">
        @if($vouchers->isEmpty())
            <div class="empty-state">لا توجد سندات لهذا المستخدم.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>رقم السند</th>
                        <th>العميل</th>
                        <th>النوع</th>
                        <th>التاريخ</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vouchers as $voucher)
                        @php
                            $badgeClass = match($voucher->voucher_type) {
                                'visit'      => 'badge-visit',
                                'delivery'   => 'badge-delivery',
                                'receive'    => 'badge-receive',
                                'inspection' => 'badge-inspection',
                                default      => '',
                            };
                            $typeLabel = match($voucher->voucher_type) {
                                'visit'      => 'سند صيانة',
                                'delivery'   => 'سند تسليم',
                                'receive'    => 'سند استلام',
                                'inspection' => 'كشف موقع',
                                default      => $voucher->voucher_type,
                            };
                        @endphp
                        <tr>
                            <td><strong style="color:#4f6ef7;">#{{ str_pad($voucher->voucher_number, 5, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>{{ $voucher->customer_name }}</td>
                            <td><span class="badge {{ $badgeClass }}">{{ $typeLabel }}</span></td>
                            <td>
                                @if($voucher->date)
                                    <div>{{ $voucher->date->format('d/m/Y') }}</div>
                                    <div style="font-size:0.75rem; color:#6b7280;">{{ $voucher->created_at ? $voucher->created_at->format('H:i') : '' }}</div>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('voucher.show', $voucher) }}" class="btn-view" style="background:#f0fdf4;color:#065f46;padding:6px 13px;border-radius:8px;font-weight:700;font-size:0.83rem;text-decoration:none;display:inline-block;">
                                        عرض
                                    </a>
                                    <a href="{{ route('voucher.edit', $voucher) }}" class="btn-view" style="background:#eff6ff;color:#1d4ed8;padding:6px 13px;border-radius:8px;font-weight:700;font-size:0.83rem;text-decoration:none;display:inline-block;">
                                        تعديل
                                    </a>
                                    <a href="{{ route('voucher.reprint', $voucher) }}" class="btn-reprint">
                                        طباعة PDF
                                    </a>
                                    <form method="POST" action="{{ route('admin.voucher.delete', $voucher) }}"
                                          onsubmit="return confirm('هل تريد حذف هذا السند؟')" style="display:inline;">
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
