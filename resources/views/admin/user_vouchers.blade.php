<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ t('سندات :name', ['name' => $user->name]) }} – {{ brand() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    @include('partials.theme')

    <style>
        /* ── USER VOUCHERS SPECIFIC STYLES ── */
        .main {
            max-width: 1100px;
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

        .user-info-card {
            background: #fff;
            border-radius: 16px;
            padding: 22px 28px;
            box-shadow: var(--shadow);
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .user-avatar {
            width: 52px;
            height: 52px;
            background: var(--plum);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: var(--milk);
            font-weight: 800;
            flex-shrink: 0;
        }

        .user-meta h3 { font-size: 1.1rem; font-weight: 700; color: var(--plum); }
        .user-meta p  { font-size: 0.88rem; color: var(--text-muted); }

        .voucher-count {
            margin-inline-start: auto;
            background: var(--milk);
            color: var(--plum);
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.95rem;
        }

        /* ── TABLE ── */
        .table-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: var(--shadow);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table { width: 100%; border-collapse: collapse; min-width: 720px; }

        thead th {
            background: var(--milk);
            color: var(--plum);
            font-size: 0.83rem;
            font-weight: 700;
            padding: 12px 16px;
            text-align: start;
            border-bottom: 2px solid var(--border);
        }

        tbody tr { border-bottom: 1px solid var(--border); vertical-align: top; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr.done { background: var(--success-bg); }

        tbody td { padding: 13px 16px; font-size: 0.9rem; color: var(--text); }

        .badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 0.76rem;
            font-weight: 700;
        }

        .badge-done { background: var(--success-bg); color: #047857; }
        .badge-pending { background: var(--warning-bg); color: #92400e; }

        .badge-visit      { background: #fef3c7; color: #92400e; }
        .badge-delivery   { background: #d1fae5; color: #065f46; }
        .badge-receive    { background: #dbeafe; color: #1e40af; }
        .badge-inspection { background: #ede9fe; color: #5b21b6; }

        .actions { display: flex; gap: 7px; flex-wrap: wrap; align-items: center; }

        .action-link {
            background: none;
            border: none;
            padding: 6px 9px;
            border-radius: 7px;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--text-muted);
            text-decoration: none;
            cursor: pointer;
        }

        .empty-state { text-align: center; padding: 48px 24px; color: var(--text-light); }

        @media (max-width: 768px) {
            .main { margin: 20px auto; padding: 0 14px; }
            .user-info-card { flex-wrap: wrap; gap: 10px; padding: 16px; }
            .voucher-count { margin-inline-start: 0; }
        }
    </style>
</head>
<body>

@include('partials.nav', ['active' => 'admin.dashboard'])

<div class="main">

    <a href="{{ route('admin.dashboard') }}" class="back-link">{{ t('← العودة للوحة التحكم') }}</a>

    <div class="user-info-card">
        <div class="user-avatar">{{ mb_substr($user->name, 0, 1) }}</div>
        <div class="user-meta">
            <h3>{{ $user->name }}</h3>
            <p>{{ $user->email }}</p>
        </div>
        <div class="voucher-count">{{ t(':count سند', ['count' => $user->vouchers_count]) }}</div>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-card">
        @if($vouchers->isEmpty())
            <div class="empty-state">{{ t('لا توجد سندات لهذا المستخدم.') }}</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>{{ t('رقم السند') }}</th>
                        <th>{{ t('العميل') }}</th>
                        <th>{{ t('النوع') }}</th>
                        <th>{{ t('التاريخ') }}</th>
                        <th>{{ t('الحالة') }}</th>
                        <th>{{ t('إجراءات') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vouchers as $voucher)
                        @php
                            $typeLabel = match($voucher->voucher_type) {
                                'visit'      => t('سند صيانة'),
                                'delivery'   => t('سند تسليم'),
                                'receive'    => t('سند استلام'),
                                'inspection' => t('كشف موقع'),
                                default      => $voucher->voucher_type,
                            };
                        @endphp
                        <tr class="{{ $voucher->isDone() ? 'done' : '' }}">
                            <td><strong style="color:var(--plum);font-weight:700;">#{{ str_pad($voucher->voucher_number, 5, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>{{ $voucher->customer_name }}</td>
                            <td><span class="badge badge-{{ $voucher->voucher_type }}">{{ $typeLabel }}</span></td>
                            <td>{{ $voucher->date ? $voucher->date->format('d/m/Y') : '—' }}</td>
                            <td>
                                @if($voucher->isDone())
                                    <span class="badge badge-done">{{ t('مكتمل') }}</span>
                                @else
                                    <span class="badge badge-pending">{{ t('قيد الانتظار') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('voucher.show', $voucher) }}" class="action-link">{{ t('عرض') }}</a>
                                    <a href="{{ route('voucher.reprint', $voucher) }}" class="action-link" target="_blank">{{ t('طباعة') }}</a>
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