<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ t('الحالة') }} – {{ t('لوحة المدير') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    @include('partials.theme')

    <style>
        /* ── VOUCHER STATUS SPECIFIC STYLES ── */
        .main {
            max-width: 1200px;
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
            box-shadow: var(--shadow);
            text-align: center;
        }

        .stat-num {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--plum);
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 0.82rem;
            color: var(--text-muted);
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
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 700;
            font-size: 0.87rem;
            color: var(--plum);
            background: var(--milk);
            box-shadow: 0 2px 10px rgba(60,80,180,.07);
        }

        .filter-btn.active { background: var(--plum); color: var(--milk); }

        /* ── TABLE CARD ── */
        .table-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: var(--shadow);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-bottom: 36px;
        }

        table { width: 100%; border-collapse: collapse; min-width: 900px; }

        thead th {
            background: var(--milk);
            color: var(--plum);
            font-size: 0.85rem;
            font-weight: 700;
            padding: 14px 20px;
            text-align: start;
            border-bottom: 2px solid var(--border);
        }

        tbody tr { border-bottom: 1px solid var(--border); transition: background .15s; }
        tbody tr:last-child { border-bottom: none; }

        tbody td {
            padding: 14px 20px;
            font-size: 0.92rem;
            color: var(--text);
            vertical-align: middle;
        }

        .type-cell {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: var(--text);
        }

        .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex: none;
        }

        .dot-visit      { background: #d97706; }
        .dot-delivery   { background: #059669; }
        .dot-receive    { background: #2563eb; }
        .dot-inspection { background: #7c3aed; }

        .images-count { font-size: 0.85rem; color: var(--text-muted); }

        /* ── STATUS TOGGLE ── */
        .status-form {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .status-label {
            font-size: 0.85rem;
            color: var(--text-muted);
            min-width: 56px;
        }

        .status-label.is-done { color: var(--text); }

        .switch {
            position: relative;
            width: 38px;
            height: 22px;
            padding: 0;
            border: none;
            border-radius: 999px;
            background: var(--border-dark);
            cursor: pointer;
            flex: none;
            transition: background .18s ease;
        }

        .switch::after {
            content: "";
            position: absolute;
            top: 3px;
            inset-inline-start: 3px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 1px 2px rgba(0,0,20,.25);
            transition: transform .18s ease;
        }

        .switch.on { background: var(--success); }
        .switch.on::after { transform: translateX(-16px); }
        .switch:focus-visible { outline: 2px solid var(--plum); outline-offset: 2px; }

        /* ── ACTIONS ── */
        .actions {
            display: flex;
            align-items: center;
            gap: 2px;
            flex-wrap: wrap;
        }

        .action-link, .action-btn {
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

        .action-danger { color: var(--text-light); }

        .alert-success {
            background: var(--success-bg);
            border: 1px solid #6ee7b7;
            color: var(--success);
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .empty-state { text-align: center; padding: 40px; color: var(--text-light); }

        @media (max-width: 768px) {
            .stats-row {
                grid-template-columns: repeat(3, 1fr);
                gap: 8px;
                margin-bottom: 18px;
            }
            .stat-card { padding: 12px 8px; }
            .stat-num { font-size: 1.45rem; }
            .stat-label { font-size: 0.74rem; }
            .filter-btn { padding: 7px 14px; font-size: 0.82rem; }
        }
    </style>
</head>
<body>

@include('partials.nav', ['active' => 'admin.vouchers'])

<div class="main">

    <a href="{{ route('admin.dashboard') }}" class="back-link">{{ t('← العودة للوحة التحكم') }}</a>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="page-title">{{ t('الحالة') }}</div>
    <div class="page-subtitle">{{ t('متابعة حالة السندات وتحديثها') }}</div>

    {{-- Stats --}}
    @php
        $counts = $vouchers->groupBy('voucher_type');
    @endphp
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-num">{{ $vouchers->count() }}</div>
            <div class="stat-label">{{ t('إجمالي السندات') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $vouchers->where('is_completed', true)->count() }}</div>
            <div class="stat-label">{{ t('مكتملة') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $vouchers->where('is_completed', false)->count() }}</div>
            <div class="stat-label">{{ t('قيد الانتظار') }}</div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="filters">
        <a href="{{ route('admin.status') }}" class="filter-btn {{ !request('status') ? 'active' : '' }}">{{ t('الكل') }}</a>
        <a href="{{ route('admin.status', ['status' => 'pending']) }}" class="filter-btn {{ request('status') === 'pending' ? 'active' : '' }}">{{ t('قيد الانتظار') }}</a>
        <a href="{{ route('admin.status', ['status' => 'done']) }}" class="filter-btn {{ request('status') === 'done' ? 'active' : '' }}">{{ t('مكتملة') }}</a>
    </div>

    <div class="table-card">
        @if($vouchers->isEmpty())
            <div class="empty-state">{{ t('لا توجد سندات مطابقة.') }}</div>
        @else
            <table id="vouchers-table">
                <thead>
                    <tr>
                        <th>{{ t('رقم السند') }}</th>
                        <th>{{ t('العميل') }}</th>
                        <th>{{ t('نوع السند') }}</th>
                        <th>{{ t('أنشئ بواسطة') }}</th>
                        <th class="col-images">{{ t('الصور') }}</th>
                        <th>{{ t('التاريخ') }}</th>
                        <th>{{ t('الحالة') }}</th>
                        <th class="col-actions">{{ t('إجراءات') }}</th>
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
                        <tr data-number="{{ str_pad($voucher->voucher_number, 5, '0', STR_PAD_LEFT) }}" data-customer="{{ mb_strtolower($voucher->customer_name) }}" data-type="{{ $voucher->voucher_type }}" data-date="{{ $voucher->date ? $voucher->date->format('Y-m-d') : '' }}">
                            <td><strong style="color:var(--plum);font-weight:700;">#{{ str_pad($voucher->voucher_number, 5, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>{{ $voucher->customer_name }}</td>
                            <td><span class="type-cell"><span class="dot dot-{{ $voucher->voucher_type }}"></span>{{ $typeLabel }}</span></td>
                            <td>
                                <div>{{ $voucher->user ? $voucher->user->name : t('مستخدم محذوف') }}</div>
                                <div style="font-size:0.75rem; color:var(--text-light);">{{ $voucher->user ? $voucher->user->email : '' }}</div>
                            </td>
                            <td class="col-images">
                                @if($voucher->images_count > 0)
                                    <span class="images-count">{{ t(':count صور', ['count' => $voucher->images_count]) }}</span>
                                @else
                                    <span style="color:var(--border);font-size:.85rem;">—</span>
                                @endif
                            </td>
                            <td>
                                @if($voucher->date)
                                    <div>{{ $voucher->date->format('d/m/Y') }}</div>
                                    <div style="font-size:0.75rem; color:var(--text-light);">{{ $voucher->created_at ? $voucher->created_at->format('H:i') : '' }}</div>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.voucher.status', $voucher) }}" class="status-form">
                                    @csrf
                                    <input type="hidden" name="status" value="{{ $voucher->isDone() ? 'pending' : 'done' }}">
                                    <button type="submit"
                                            class="switch {{ $voucher->isDone() ? 'on' : '' }}"
                                            role="switch"
                                            aria-checked="{{ $voucher->isDone() ? 'true' : 'false' }}"
                                            title="{{ $voucher->isDone() ? t('إلغاء الإنجاز') : t('تمييز كتم العمل عليها') }}"></button>
                                    <span class="status-label {{ $voucher->isDone() ? 'is-done' : '' }}">{{ $voucher->isDone() ? t('مكتمل') : t('قيد الانتظار') }}</span>
                                </form>
                            </td>
                            <td class="col-actions">
                                <div class="actions">
                                    <a href="{{ route('voucher.show', $voucher) }}" class="action-link">{{ t('عرض') }}</a>
                                    <a href="{{ route('voucher.edit', $voucher) }}" class="action-link">{{ t('تعديل') }}</a>
                                    <a href="{{ route('voucher.reprint', $voucher) }}" class="action-link">{{ t('طباعة') }}</a>
                                    <form method="POST" action="{{ route('admin.voucher.delete', $voucher) }}"
                                          onsubmit="return confirm('{{ e(t('هل تريد حذف هذا السند؟')) }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-danger">{{ t('حذف') }}</button>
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