<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ t('لوحة المدير') }} – {{ brand() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    @include('partials.theme')

    <style>
        /* ── DASHBOARD SPECIFIC STYLES ── */
        .main {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 24px;
        }

        .page-title { font-size: 1.9rem; font-weight: 800; color: var(--plum); margin-bottom: 6px; }
        .page-subtitle { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 32px; }

        /* ── PENDING SECTION ── */
        .pending-banner {
            background: var(--warning-bg);
            border: 2px solid var(--warning);
            border-radius: var(--radius-lg);
            padding: 18px 24px;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .pending-banner .icon { font-size: 2rem; color: var(--warning); }

        .pending-banner .text h3 { font-size: 1rem; font-weight: 700; color: #92400e; }
        .pending-banner .text p  { font-size: 0.85rem; color: #a16207; margin-top: 2px; }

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
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .stat-card.pending-card { border: 2px solid var(--warning); background: var(--warning-bg); }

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

        .icon-plum      { background: var(--milk); color: var(--plum); }
        .icon-amber     { background: var(--warning-bg); color: var(--warning); }
        .icon-purple    { background: #ede9fe; color: #5b21b6; }
        .icon-green     { background: var(--success-bg); color: var(--success); }

        .stat-info { display: flex; flex-direction: column; }
        .stat-info .num  { font-size: 2rem; font-weight: 800; color: var(--plum); }
        .stat-info .label { font-size: 0.85rem; color: var(--text-muted); }

        /* ── SECTION TITLE ── */
        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .section-title h3 { font-size: 1.2rem; font-weight: 800; color: var(--plum); }
        .section-title .cnt { font-size: 0.85rem; font-weight: 600; color: var(--warning); background: var(--warning-bg); padding: 2px 10px; border-radius: 20px; }

        /* ── TABLE ── */
        .table-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: var(--shadow);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table { width: 100%; border-collapse: collapse; min-width: 700px; }

        thead th {
            background: var(--milk);
            color: var(--plum);
            font-size: 0.8rem;
            font-weight: 700;
            padding: 12px 16px;
            text-align: start;
            border-bottom: 2px solid var(--border);
        }

        tbody tr { border-bottom: 1px solid var(--border); vertical-align: middle; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr.pending-row { background: var(--warning-bg); }

        tbody td {
            padding: 14px 20px;
            font-size: 0.92rem;
            color: var(--text);
        }

        .badge-status {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .badge-active  { background: var(--success-bg); color: var(--success); }
        .badge-pending { background: var(--warning-bg); color: #92400e; }

        .btn-view {
            background: var(--milk);
            color: var(--plum);
            border: none;
            border-radius: 8px;
            padding: 6px 13px;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 700;
            font-size: 0.83rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-approve {
            background: var(--success);
            color: var(--milk);
            border: none;
            border-radius: 8px;
            padding: 6px 13px;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 700;
            font-size: 0.83rem;
            cursor: pointer;
        }

        .btn-revoke {
            background: var(--warning);
            color: var(--milk);
            border: none;
            border-radius: 8px;
            padding: 6px 13px;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 700;
            font-size: 0.83rem;
            cursor: pointer;
        }

        .btn-danger {
            background: var(--danger-bg);
            color: var(--danger);
            border: none;
            border-radius: 8px;
            padding: 6px 13px;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 700;
            font-size: 0.83rem;
            cursor: pointer;
        }

        .actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }

        .empty-state { text-align: center; padding: 48px 24px; color: var(--text-light); }

        @media (max-width: 768px) {
            .stats-row { grid-template-columns: repeat(2, 1fr); gap: 10px; margin-bottom: 24px; }
            .stat-card { padding: 14px 12px; }
            .stat-info .num { font-size: 1.5rem; }
            .stat-info .label { font-size: 0.78rem; }
            .section-title { flex-wrap: wrap; gap: 8px; }
        }
    </style>
</head>
<body>

@include('partials.nav', ['active' => 'admin.dashboard'])

<div class="main">

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom: 24px;">
        <div>
            <div class="page-title">{{ t('لوحة التحكم') }}</div>
            <div class="page-subtitle" style="margin-bottom:0;">{{ t('إدارة المستخدمين وسنداتهم بشكل شامل') }}</div>
        </div>
        <div style="display:flex; flex-wrap:wrap; gap:10px;">
            <a href="{{ route('admin.user.create') }}" style="background: var(--success); color: var(--milk); text-decoration: none; padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 0.9rem;">
                {{ t('+ إضافة مستخدم جديد') }}
            </a>
            <a href="{{ route('admin.vouchers') }}" style="background: var(--plum); color: var(--milk); text-decoration: none; padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 0.9rem;">
                {{ t('عرض كل السندات') }}
            </a>
        </div>
    </div>

    {{-- Pending Banner --}}
    @if($pendingCount > 0)
    <div class="pending-banner">
        <div class="text">
            <h3>{{ t($pendingCount == 1 ? ':count حساب جديد بانتظار الموافقة' : ':count حسابات جديدة بانتظار الموافقة', ['count' => $pendingCount]) }}</h3>
            <p>{{ t('يرجى مراجعة الحسابات المميزة باللون الأصفر أدناه وتفعيلها.') }}</p>
        </div>
    </div>
    @endif

    {{-- Stats --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-info">
                <div class="num">{{ $users->count() }}</div>
                <div class="label">{{ t('إجمالي المستخدمين') }}</div>
            </div>
        </div>
        <div class="stat-card {{ $pendingCount > 0 ? 'pending-card' : '' }}">
            <div class="stat-info">
                <div class="num">{{ $pendingCount }}</div>
                <div class="label">{{ t('بانتظار الموافقة') }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-info">
                <div class="num">{{ $totalVouchers }}</div>
                <div class="label">{{ t('إجمالي السندات') }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-info">
                <div class="num">{{ $users->where('is_approved', true)->count() }}</div>
                <div class="label">{{ t('مستخدمون نشطون') }}</div>
            </div>
        </div>
    </div>

    {{-- Users Table --}}
    <div class="section-title">
        {{ t('المستخدمون') }}
        @if($pendingCount > 0)
            <span class="cnt">{{ t(':count جديد', ['count' => $pendingCount]) }}</span>
        @endif
    </div>

    <div class="table-card">
        @if($users->isEmpty())
            <div class="empty-state">{{ t('لا يوجد مستخدمون مسجلون بعد.') }}</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>{{ t('الاسم') }}</th>
                        <th>{{ t('البريد الإلكتروني') }}</th>
                        <th>{{ t('رقم الهاتف') }}</th>
                        <th>{{ t('الحالة') }}</th>
                        <th>{{ t('عدد السندات') }}</th>
                        <th>{{ t('تاريخ الانضمام') }}</th>
                        <th>{{ t('إجراءات') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users->sortBy('is_approved') as $user)
                        <tr class="{{ !$user->is_approved ? 'pending-row' : '' }}">
                            <td>
                                <strong>{{ $user->name }}</strong>
                                @if(!$user->is_approved)
                                    <span style="font-size:.75rem;color:#92400e;background:var(--warning-bg);border-radius:6px;padding:1px 7px;margin-inline-start:6px;">{{ t('جديد') }}</span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td style="direction:ltr;text-align:right;">{{ $user->phone ?? '—' }}</td>
                            <td>
                                @if($user->is_approved)
                                    <span class="badge-status badge-active">{{ t('مفعّل') }}</span>
                                @else
                                    <span class="badge-status badge-pending">{{ t('بانتظار الموافقة') }}</span>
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
                                            <button type="submit" class="btn-approve">{{ t('تفعيل') }}</button>
                                        @else
                                            <button type="submit" class="btn-revoke"
                                                    onclick="return confirm('{{ e(t('هل تريد إلغاء تفعيل هذا الحساب؟')) }}')">
                                                {{ t('إلغاء التفعيل') }}
                                            </button>
                                        @endif
                                    </form>

                                    <a href="{{ route('admin.user.vouchers', $user) }}" class="btn-view">{{ t('السندات') }}</a>

                                    <form method="POST" action="{{ route('admin.user.delete', $user) }}"
                                          onsubmit="return confirm('{{ e(t('هل أنت متأكد من حذف هذا المستخدم وجميع سنداته؟')) }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">{{ t('حذف') }}</button>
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