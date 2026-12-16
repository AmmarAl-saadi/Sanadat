<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الحالة – لوحة المدير</title>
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

        /* ── STATS ── */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 16px rgba(60,80,180,.05);
            text-align: center;
        }

        .stat-num {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #4f6ef7, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 0.82rem;
            color: #6b7280;
            font-weight: 600;
        }

        /* ── FILTERS ── */
        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .filter-btn {
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.87rem;
            color: #4f6ef7;
            background: #fff;
            box-shadow: 0 2px 10px rgba(60,80,180,.07);
            transition: background .2s, color .2s;
        }

        .filter-btn:hover { background: #eef2ff; }
        .filter-btn.active { background: #4f6ef7; color: #fff; }

        /* ── TABLE CARD ── */
        .table-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 16px rgba(60,80,180,.08);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-bottom: 36px;
        }

        table { width: 100%; border-collapse: collapse; min-width: 900px; }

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

        .type-cell {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: #374151;
        }

        .dot { width: 7px; height: 7px; border-radius: 50%; flex: none; }

        .dot-visit      { background: #d97706; }
        .dot-delivery   { background: #059669; }
        .dot-receive    { background: #2563eb; }
        .dot-inspection { background: #7c3aed; }

        .status-cell {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.87rem;
            color: #6b7280;
        }

        .status-cell .dot { background: #cbd5e1; }
        .status-cell.is-done { color: #374151; }
        .status-cell.is-done .dot { background: #10b981; }

        .actions { display: flex; align-items: center; gap: 2px; flex-wrap: wrap; }

        .action-link, .action-btn {
            background: none;
            border: none;
            padding: 6px 9px;
            border-radius: 7px;
            font-family: 'Cairo', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            color: #5b6478;
            text-decoration: none;
            cursor: pointer;
            transition: background .15s, color .15s;
        }

        .action-link:hover, .action-btn:hover { background: #f1f3f9; color: #1e2a4a; }

        .alert-success {
            background: #d1fae5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .empty-state {
            padding: 40px;
            text-align: center;
            color: #9ca3af;
        }

        @media (max-width: 880px) {
            .stats-row { grid-template-columns: repeat(3, 1fr); gap: 10px; }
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

        @media (max-width: 560px) {
            .stats-row { grid-template-columns: 1fr; gap: 10px; }
            .main { padding: 0 16px; }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-brand">سنداتي | <span>لوحة المدير</span></div>
    <div class="nav-links">
        <a href="{{ route('voucher.index') }}">سند جديد</a>
        <a href="{{ route('voucher.history') }}">سنداتي</a>
        <a href="{{ route('admin.vouchers') }}">السندات العامة</a>
        <a href="{{ route('admin.status') }}" style="color:#fff; background:rgba(255,255,255,.12);">الحالة</a>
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

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="page-title">الحالة</div>
    <div class="page-subtitle">تابع السندات التي تم العمل عليها وتلك التي لم يتم العمل عليها بعد</div>

    {{-- Stats --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-num">{{ $doneCount + $pendingCount }}</div>
            <div class="stat-label">إجمالي السندات</div>
        </div>
        <div class="stat-card done-card">
            <div class="stat-num">{{ $doneCount }}</div>
            <div class="stat-label">تم العمل عليها</div>
        </div>
        <div class="stat-card pending-card">
            <div class="stat-num">{{ $pendingCount }}</div>
            <div class="stat-label">لم يتم العمل عليها</div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="filters">
        <a href="{{ route('admin.status', ['filter' => 'all']) }}"
           class="filter-btn {{ $filter === 'all' ? 'active' : '' }}">الكل</a>
        <a href="{{ route('admin.status', ['filter' => 'done']) }}"
           class="filter-btn {{ $filter === 'done' ? 'active' : '' }}">تم العمل عليها</a>
        <a href="{{ route('admin.status', ['filter' => 'pending']) }}"
           class="filter-btn {{ $filter === 'pending' ? 'active' : '' }}">لم يتم العمل عليها</a>
    </div>

    <div class="table-card">
        @if($vouchers->isEmpty())
            <div class="empty-state">
                @if($filter === 'done')
                    لا توجد سندات تم العمل عليها حتى الآن.
                @elseif($filter === 'pending')
                    لا توجد سندات متبقية — تم العمل على جميع السندات.
                @else
                    لا توجد أي سندات مصدرة في النظام حتى الآن.
                @endif
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>رقم السند</th>
                        <th>العميل</th>
                        <th>نوع السند</th>
                        <th>أنشئ بواسطة</th>
                        <th>التاريخ</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vouchers as $voucher)
                        @php
                            $typeLabel = match($voucher->voucher_type) {
                                'visit'      => 'سند صيانة',
                                'delivery'   => 'سند تسليم',
                                'receive'    => 'سند استلام',
                                'inspection' => 'كشف موقع',
                                default      => $voucher->voucher_type,
                            };
                        @endphp
                        <tr>
                            <td><strong style="color:#1e2a4a;font-weight:700;">#{{ str_pad($voucher->voucher_number, 5, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>{{ $voucher->customer_name }}</td>
                            <td><span class="type-cell"><span class="dot dot-{{ $voucher->voucher_type }}"></span>{{ $typeLabel }}</span></td>
                            <td>
                                <div>{{ $voucher->user ? $voucher->user->name : 'مستخدم محذوف' }}</div>
                                <div style="font-size:0.75rem; color:#6b7280;">{{ $voucher->user ? $voucher->user->email : '' }}</div>
                            </td>
                            <td>
                                @if($voucher->date)
                                    <div>{{ $voucher->date->format('d/m/Y') }}</div>
                                    <div style="font-size:0.75rem; color:#6b7280;">{{ $voucher->created_at ? $voucher->created_at->format('H:i') : '' }}</div>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                <span class="status-cell {{ $voucher->isDone() ? 'is-done' : '' }}">
                                    <span class="dot"></span>
                                    {{ $voucher->isDone() ? 'تم العمل عليها' : 'قيد الانتظار' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <form method="POST" action="{{ route('admin.voucher.status', $voucher) }}">
                                        @csrf
                                        <input type="hidden" name="status" value="{{ $voucher->isDone() ? 'pending' : 'done' }}">
                                        <button type="submit" class="action-btn">{{ $voucher->isDone() ? 'إلغاء الإنجاز' : 'تم العمل عليها' }}</button>
                                    </form>
                                    <a href="{{ route('voucher.show', $voucher) }}" class="action-link">عرض</a>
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
