<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ t('سنداتي') }} – {{ t('سجل السندات') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    @include('partials.theme')

    <style>
        /* ── HISTORY PAGE SPECIFIC STYLES ── */
        .main {
            max-width: 1100px;
            margin: 20px auto;
            padding: 0 16px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .page-title {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--plum);
        }

        .page-title span {
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.85em;
        }

        .page-title span::before {
            content: "—";
            margin-inline: 6px;
            color: var(--text-light);
            font-weight: 400;
        }

        .btn-new {
            background: var(--plum);
            color: var(--milk);
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            white-space: nowrap;
        }

        .btn-new:focus { outline: 2px solid var(--plum); outline-offset: 2px; }

        /* ── STATS ── */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 16px;
            box-shadow: var(--shadow);
            text-align: center;
        }

        .stat-num {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--plum);
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* ── TABLE ── */
        .table-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: var(--shadow);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        thead th {
            background: var(--milk);
            color: var(--plum);
            font-size: 0.8rem;
            font-weight: 700;
            padding: 10px 12px;
            text-align: start;
            border-bottom: 2px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
        }

        tbody td {
            padding: 12px 16px;
            font-size: 0.88rem;
            color: var(--text);
            vertical-align: middle;
        }

        .type-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .type-badge .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .dot-visit      { background: #d97706; }
        .dot-delivery   { background: #059669; }
        .dot-receive    { background: #2563eb; }
        .dot-inspection { background: #7c3aed; }

        .badge-visit      { background: #fef3c7; color: #92400e; }
        .badge-delivery   { background: #d1fae5; color: #065f46; }
        .badge-receive    { background: #dbeafe; color: #1e40af; }
        .badge-inspection { background: #ede9fe; color: #5b21b6; }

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

        /* ── SEARCH / FILTER ── */
        .search-bar {
            background: #fff;
            border-radius: 14px;
            box-shadow: var(--shadow);
            padding: 16px 18px;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-block: 0 28px; margin-inline: 0 auto;
            max-width: 600px;
        }

        .search-row {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
        }

        .search-input {
            flex: 1;
            min-width: 140px;
            border: 2px solid var(--border);
            border-radius: 10px;
            padding: 10px 14px;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 0.9rem;
            color: var(--text);
            outline: none;
            transition: border-color .2s;
        }

        .search-input:focus { border-color: var(--plum); }

        /* ── Customer autocomplete dropdown ── */
        .cust-wrap { position: relative; flex: 1; min-width: 140px; display: flex; }
        .cust-wrap .search-input { width: 100%; }

        .cust-drop {
            position: absolute;
            top: calc(100% + 6px);
            right: 0; left: 0;
            background: #fff;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 16px 40px rgba(15,23,42,.16);
            overflow: hidden;
            z-index: 60;
            max-height: 264px;
            display: flex;
            flex-direction: column;
            text-align: start;
        }

        .cust-drop-head {
            font-size: .85rem;
            font-weight: 700;
            color: var(--text-muted);
            background: var(--milk);
            border-bottom: 1px solid var(--border);
            padding: 10px 14px;
            line-height: 1.7;
        }

        .cust-drop-list { overflow-y: auto; scrollbar-width: thin; scrollbar-color: var(--border-dark) transparent; }
        .cust-drop-list::-webkit-scrollbar { width: 8px; }
        .cust-drop-list::-webkit-scrollbar-thumb { background: var(--border-dark); border-radius: 8px; }
        .cust-drop-list::-webkit-scrollbar-track { background: transparent; }

        .cust-item {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            text-align: start;
            background: #fff;
            border: none;
            border-bottom: 1px solid var(--border);
            padding: 11px 14px;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: .9rem;
            font-weight: 600;
            color: var(--text);
            cursor: pointer;
            transition: background .12s;
        }

        .cust-item:last-child { border-bottom: none; }
        .cust-item.active { background: var(--milk); }

        .cust-item .cust-name { flex: 1; }

        .cust-empty { padding: 14px; text-align: center; font-size: .85rem; color: var(--text-light); }

        .search-select,
        .search-date {
            border: 2px solid var(--border);
            border-radius: 10px;
            padding: 10px 12px;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 0.85rem;
            color: var(--text);
            background: #fff;
            outline: none;
            transition: border-color .2s;
        }

        .search-select:focus,
        .search-date:focus { border-color: var(--plum); }

        .filter-label {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--text-light);
        }

        .btn-clear {
            background: var(--milk-dark);
            color: var(--text-muted);
            border: none;
            border-radius: 10px;
            padding: 10px 16px;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
        }

        .search-hint {
            width: 100%;
            font-size: 0.78rem;
            color: var(--text-light);
            text-align: center;
            margin-top: 2px;
        }

        /* ── FILTERED TABLE ── */
        .no-results {
            padding: 40px;
            text-align: center;
            color: var(--text-light);
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: var(--text-light);
        }

        .empty-state h3 { color: var(--text); }

        @media (max-width: 768px) {
            .main { padding: 0 14px; margin: 14px auto; }
            .page-title { font-size: 1.4rem; }
            .stats-row {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
            .stat-card { padding: 12px 10px; }
            .stat-num { font-size: 1.45rem; }
            .stat-label { font-size: 0.74rem; }
        }

        @media (max-width: 680px) {
            .search-bar { max-width: 100%; padding: 12px; }
            .search-row { flex-wrap: wrap; align-items: stretch; gap: 8px; }
            .search-row .cust-wrap { flex: 1 1 100%; min-width: 0; }
            .search-row .filter-label { display: none; }
            .search-row .search-select,
            .search-row .search-date { flex: 1 1 calc(50% - 4px); min-width: 0; width: 100%; }
            .search-row .btn-clear { flex: 1 1 100%; }
        }
    </style>
</head>
<body>

{{-- ── NAVBAR ── --}}
@include('partials.nav', ['active' => 'voucher.history'])

<div class="main">

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="page-header">
        <div class="page-title">{{ t('سنداتي') }} <span>{{ t('سجل السندات') }}</span></div>
        <a href="{{ route('voucher.index') }}" class="btn-new">{{ t('+ سند جديد') }}</a>
    </div>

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
            <div class="stat-num">{{ $counts->get('visit', collect())->count() }}</div>
            <div class="stat-label">{{ t('سندات صيانة') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $counts->get('receive', collect())->count() }}</div>
            <div class="stat-label">{{ t('سندات استلام') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $counts->get('delivery', collect())->count() }}</div>
            <div class="stat-label">{{ t('سندات تسليم') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $counts->get('inspection', collect())->count() }}</div>
            <div class="stat-label">{{ t('كشف موقع') }}</div>
        </div>
    </div>

    <div class="search-bar">
        <div class="search-row">
            <div class="cust-wrap">
                <input type="search" id="voucher-search" value="{{ request('search') }}" placeholder="{{ t('ابحث باسم العميل أو رقم السند...') }}" class="search-input" autocomplete="off" role="combobox" aria-expanded="false" aria-autocomplete="list" aria-controls="customerDrop">
                <div class="cust-drop" id="customerDrop" role="listbox" style="display:none;">
                    <div class="cust-drop-head">{{ t('عملاء مسجلون') }}</div>
                    <div class="cust-drop-list" id="customerDropList"></div>
                </div>
            </div>
            <span class="filter-label">{{ t('النوع:') }}</span>
            <select id="voucher-type" class="search-select">
                <option value="">{{ t('كل الأنواع') }}</option>
                <option value="visit">{{ t('سند صيانة') }}</option>
                <option value="delivery">{{ t('سند تسليم') }}</option>
                <option value="receive">{{ t('سند استلام') }}</option>
                <option value="inspection">{{ t('كشف موقع') }}</option>
            </select>
            <span class="filter-label">{{ t('التاريخ:') }}</span>
            <input type="date" id="voucher-date" class="search-date">
            <button type="button" id="search-clear" class="btn-clear" style="display:none;">{{ t('إلغاء') }}</button>
        </div>
        <div class="search-hint">{{ t('اكتب اسم العميل أو رقم السند، أو اختر النوع أو التاريخ، وسيظهر كل ما يخصه مباشرة.') }}</div>
    </div>

    <div class="table-card">
        @if($vouchers->isEmpty())
            <div class="empty-state">
                <h3>{{ t('لا توجد سندات بعد') }}</h3>
                <p>{{ t('ابدأ بإنشاء سندك الأول الآن') }}</p>
            </div>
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
                            <td><span class="type-badge"><span class="dot dot-{{ $voucher->voucher_type }}"></span>{{ $typeLabel }}</span></td>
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
            <div class="no-results" id="no-results" style="display:none;">{{ t('لا توجد نتائج مطابقة لبحثك.') }}</div>
        @endif
    </div>
</div>

@include('partials.history-scripts')
</body>
</html>