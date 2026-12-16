<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>السندات العامة – لوحة المدير</title>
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
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
            margin-bottom: 32px;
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

        @media (max-width: 880px) {
            .stats-row {
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
            }
        }
        @media (max-width: 680px) {
            .stats-row {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
        }
        @media (max-width: 480px) {
            .stats-row {
                grid-template-columns: 1fr;
                gap: 10px;
            }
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

        .images-count { font-size: 0.85rem; color: #6b7280; }

        /* ── STATUS TOGGLE ── */
        .status-form {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .status-label {
            font-size: 0.85rem;
            color: #6b7280;
            min-width: 56px;
        }

        .status-label.is-done { color: #374151; }

        .switch {
            position: relative;
            width: 38px;
            height: 22px;
            padding: 0;
            border: none;
            border-radius: 999px;
            background: #dfe3ec;
            cursor: pointer;
            flex: none;
            transition: background .18s ease;
        }

        .switch::after {
            content: "";
            position: absolute;
            top: 3px;
            right: 3px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 1px 2px rgba(0,0,20,.25);
            transition: transform .18s ease;
        }

        .switch:hover { background: #cfd5e2; }
        .switch.on { background: #10b981; }
        .switch.on:hover { background: #0ea371; }
        .switch.on::after { transform: translateX(-16px); }
        .switch:focus-visible { outline: 2px solid #4f6ef7; outline-offset: 2px; }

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
            font-family: 'Cairo', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            color: #5b6478;
            text-decoration: none;
            cursor: pointer;
            transition: background .15s, color .15s;
        }

        .action-link:hover, .action-btn:hover { background: #f1f3f9; color: #1e2a4a; }

        .action-danger { color: #9aa3b5; }
        .action-danger:hover { background: #fdf2f2; color: #b91c1c; }

        .alert-success {
            background: #d1fae5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        /* ── SEARCH / FILTER ── */
        .search-bar {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 2px 16px rgba(60,80,180,.08);
            padding: 16px 18px;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin: 0 0 28px auto;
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
            border: 2px solid #e5eaf4;
            border-radius: 10px;
            padding: 10px 14px;
            font-family: 'Cairo', sans-serif;
            font-size: 0.9rem;
            color: #1e2a4a;
            outline: none;
            transition: border-color .2s;
        }

        .search-input:focus { border-color: #4f6ef7; }

        /* ── Customer autocomplete dropdown ── */
        .cust-wrap { position: relative; flex: 1; min-width: 140px; display: flex; }
        .cust-wrap .search-input { width: 100%; }
        .cust-drop {
            position: absolute;
            top: calc(100% + 6px);
            right: 0; left: 0;
            background: #fff;
            border: 1.5px solid #dbe4f0;
            border-radius: 12px;
            box-shadow: 0 16px 40px rgba(15,23,42,.16);
            overflow: hidden;
            z-index: 60;
            max-height: 264px;
            display: flex;
            flex-direction: column;
            text-align: right;
        }
        .cust-drop-head {
            font-size: .85rem;
            font-weight: 700;
            color: #475569;
            background: #f8fafc;
            border-bottom: 1px solid #eef2f7;
            padding: 10px 14px;
            line-height: 1.7;
        }
        .cust-drop-list { overflow-y: auto; scrollbar-width: thin; scrollbar-color: #b6c6e2 transparent; }
        .cust-drop-list::-webkit-scrollbar { width: 8px; }
        .cust-drop-list::-webkit-scrollbar-thumb { background: #c3d0e8; border-radius: 8px; }
        .cust-drop-list::-webkit-scrollbar-track { background: transparent; }
        .cust-item {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            text-align: right;
            background: #fff;
            border: none;
            border-bottom: 1px solid #f1f5f9;
            padding: 11px 14px;
            font-family: 'Cairo', sans-serif;
            font-size: .9rem;
            font-weight: 600;
            color: #1e2a4a;
            cursor: pointer;
            transition: background .12s;
        }
        .cust-item:last-child { border-bottom: none; }
        .cust-item:hover, .cust-item.active { background: #eef2ff; }
        .cust-item .cust-name { flex: 1; }
        .cust-empty { padding: 14px; text-align: center; font-size: .85rem; color: #94a3b8; }

        .search-select,
        .search-date {
            border: 2px solid #e5eaf4;
            border-radius: 10px;
            padding: 10px 12px;
            font-family: 'Cairo', sans-serif;
            font-size: 0.85rem;
            color: #1e2a4a;
            background: #fff;
            outline: none;
            transition: border-color .2s;
        }

        .search-select:focus,
        .search-date:focus { border-color: #4f6ef7; }

        .filter-label {
            font-size: 0.78rem;
            font-weight: 700;
            color: #6b7280;
        }

        .btn-clear {
            background: #f1f5f9;
            color: #475569;
            border: none;
            border-radius: 10px;
            padding: 10px 16px;
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
        }

        .btn-clear:hover { background: #e2e8f0; }

        .search-hint {
            width: 100%;
            font-size: 0.78rem;
            color: #9ca3af;
            text-align: center;
            margin-top: 2px;
        }

        /* ── FILTERED TABLE ── */
        .no-results {
            padding: 40px;
            text-align: center;
            color: #9ca3af;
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
        <a href="{{ route('admin.vouchers') }}" style="color:#fff; background:rgba(255,255,255,.12);">السندات العامة</a>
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

    <a href="{{ route('admin.dashboard') }}" class="back-link">← العودة للوحة التحكم</a>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="page-title">السندات العامة</div>
    <div class="page-subtitle">قائمة بجميع السندات المصدرة بواسطة كافة المستخدمين</div>

    <div class="search-bar">
        <div class="search-row">
            <div class="cust-wrap">
                <input type="search" id="voucher-search" value="{{ request('search') }}" placeholder="ابحث باسم العميل أو رقم السند..." class="search-input" autocomplete="off" role="combobox" aria-expanded="false" aria-autocomplete="list" aria-controls="customerDrop">
                <div class="cust-drop" id="customerDrop" role="listbox" style="display:none;">
                    <div class="cust-drop-head">عملاء مسجلون</div>
                    <div class="cust-drop-list" id="customerDropList"></div>
                </div>
            </div>
            <span class="filter-label">النوع:</span>
            <select id="voucher-type" class="search-select">
                <option value="">كل الأنواع</option>
                <option value="visit">سند صيانة</option>
                <option value="delivery">سند تسليم</option>
                <option value="receive">سند استلام</option>
                <option value="inspection">كشف موقع</option>
            </select>
            <span class="filter-label">التاريخ:</span>
            <input type="date" id="voucher-date" class="search-date">
            <button type="button" id="search-clear" class="btn-clear" style="display:none;">إلغاء</button>
        </div>
        <div class="search-hint">اكتب اسم العميل أو رقم السند، أو اختر النوع أو التاريخ، وسيظهر كل ما يخصه مباشرة.</div>
    </div>

    {{-- Stats --}}
    @php
        $counts = $vouchers->groupBy('voucher_type');
    @endphp
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-num">{{ $vouchers->count() }}</div>
            <div class="stat-label">إجمالي السندات</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $counts->get('visit', collect())->count() }}</div>
            <div class="stat-label">سندات صيانة</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $counts->get('receive', collect())->count() }}</div>
            <div class="stat-label">سندات استلام</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $counts->get('delivery', collect())->count() }}</div>
            <div class="stat-label">سندات تسليم</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $counts->get('inspection', collect())->count() }}</div>
            <div class="stat-label">كشف موقع</div>
        </div>
    </div>

    <div class="table-card">
        @if($vouchers->isEmpty())
            <div style="padding:40px; text-align:center; color:#9ca3af;">لا توجد أي سندات مصدرة في النظام حتى الآن.</div>
        @else
            <table id="vouchers-table">
                <thead>
                    <tr>
                        <th>رقم السند</th>
                        <th>العميل</th>
                        <th>نوع السند</th>
                        <th>أنشئ بواسطة</th>
                        <th class="col-images">الصور</th>
                        <th>التاريخ</th>
                        <th>الحالة</th>
                        <th class="col-actions">إجراءات</th>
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
                        <tr data-number="{{ str_pad($voucher->voucher_number, 5, '0', STR_PAD_LEFT) }}" data-customer="{{ mb_strtolower($voucher->customer_name) }}" data-type="{{ $voucher->voucher_type }}" data-date="{{ $voucher->date ? $voucher->date->format('Y-m-d') : '' }}">
                            <td><strong style="color:#1e2a4a;font-weight:700;">#{{ str_pad($voucher->voucher_number, 5, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>{{ $voucher->customer_name }}</td>
                            <td><span class="type-cell"><span class="dot dot-{{ $voucher->voucher_type }}"></span>{{ $typeLabel }}</span></td>
                            <td>
                                <div>{{ $voucher->user ? $voucher->user->name : 'مستخدم محذوف' }}</div>
                                <div style="font-size:0.75rem; color:#6b7280;">{{ $voucher->user ? $voucher->user->email : '' }}</div>
                            </td>
                            <td class="col-images">
                                @if($voucher->images_count > 0)
                                    <span class="images-count">{{ $voucher->images_count }} صور</span>
                                @else
                                    <span style="color:#d1d5db;font-size:.85rem;">—</span>
                                @endif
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
                                <form method="POST" action="{{ route('admin.voucher.status', $voucher) }}" class="status-form">
                                    @csrf
                                    <input type="hidden" name="status" value="{{ $voucher->isDone() ? 'pending' : 'done' }}">
                                    <button type="submit"
                                            class="switch {{ $voucher->isDone() ? 'on' : '' }}"
                                            role="switch"
                                            aria-checked="{{ $voucher->isDone() ? 'true' : 'false' }}"
                                            title="{{ $voucher->isDone() ? 'إلغاء الإنجاز' : 'تمييز كتم العمل عليها' }}"></button>
                                    <span class="status-label {{ $voucher->isDone() ? 'is-done' : '' }}">{{ $voucher->isDone() ? 'مكتمل' : 'قيد الانتظار' }}</span>
                                </form>
                            </td>
                            <td class="col-actions">
                                <div class="actions">
                                    <a href="{{ route('voucher.show', $voucher) }}" class="action-link">عرض</a>
                                    <a href="{{ route('voucher.edit', $voucher) }}" class="action-link">تعديل</a>
                                    <a href="{{ route('voucher.reprint', $voucher) }}" class="action-link">طباعة</a>
                                    <form method="POST" action="{{ route('admin.voucher.delete', $voucher) }}"
                                          onsubmit="return confirm('هل تريد حذف هذا السند؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-danger">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="no-results" id="no-results" style="display:none;">لا توجد نتائج مطابقة لبحثك.</div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('voucher-search');
    var typeSelect = document.getElementById('voucher-type');
    var dateInput = document.getElementById('voucher-date');
    var clearBtn = document.getElementById('search-clear');
    var table = document.getElementById('vouchers-table');
    if (!input || !table) return;

    var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr'));
    var noResults = document.getElementById('no-results');

    function applyFilter() {
        var q = input.value.trim().toLowerCase();
        var t = typeSelect.value;
        var d = dateInput.value;
        var count = 0;

        rows.forEach(function (row) {
            var num = (row.getAttribute('data-number') || '').toLowerCase();
            var cust = (row.getAttribute('data-customer') || '').toLowerCase();
            var type = row.getAttribute('data-type') || '';
            var date = row.getAttribute('data-date') || '';

            var match = true;
            if (q !== '' && num.indexOf(q) === -1 && cust.indexOf(q) === -1) match = false;
            if (t !== '' && type !== t) match = false;
            if (d !== '' && date !== d) match = false;

            row.style.display = match ? '' : 'none';
            if (match) count++;
        });

        clearBtn.style.display = (input.value.trim() !== '' || t !== '' || d !== '') ? 'inline-block' : 'none';
        if (noResults) noResults.style.display = count === 0 ? 'block' : 'none';
    }

    input.addEventListener('input', applyFilter);
    typeSelect.addEventListener('change', applyFilter);
    dateInput.addEventListener('change', applyFilter);

    clearBtn.addEventListener('click', function () {
        input.value = '';
        typeSelect.value = '';
        dateInput.value = '';
        input.focus();
        applyFilter();
    });

    applyFilter();
});
</script>

<script>
/* ── Customer autocomplete for search (registered names) ── */
(function () {
    var input = document.getElementById('voucher-search');
    var panel = document.getElementById('customerDrop');
    var list  = document.getElementById('customerDropList');
    if (!input || !panel || !list) return;

    var names = @json($customerNames ?? []);
    var active = -1;

    function close() {
        panel.style.display = 'none';
        input.setAttribute('aria-expanded', 'false');
        active = -1;
    }

    function pick(name) {
        input.value = name;
        close();
        input.dispatchEvent(new Event('input', { bubbles: true }));
        input.focus();
    }

    function render() {
        var q = input.value.trim();
        var ql = q.toLowerCase();
        var visible = names.filter(function (n) { return !q || n.toLowerCase().indexOf(ql) !== -1; }).slice(0, 50);
        list.innerHTML = '';
        active = -1;

        visible.forEach(function (n) {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'cust-item';
            b.setAttribute('role', 'option');
            var label = document.createElement('span');
            label.className = 'cust-name';
            label.textContent = n;
            b.appendChild(label);
            b.addEventListener('mousedown', function (e) { e.preventDefault(); pick(n); });
            list.appendChild(b);
        });

        if (!visible.length) {
            var em = document.createElement('div');
            em.className = 'cust-empty';
            em.textContent = q === '' ? 'لا يوجد عملاء مسجلون بعد' : 'لا يوجد عميل مسجل بهذا الاسم — يمكنك إكمال الكتابة للبحث';
            list.appendChild(em);
        }

        panel.style.display = 'flex';
        input.setAttribute('aria-expanded', 'true');
    }

    function setActive(i) {
        var items = list.querySelectorAll('.cust-item');
        if (!items.length) return;
        active = (i + items.length) % items.length;
        items.forEach(function (el, idx) {
            if (idx === active) { el.classList.add('active'); el.scrollIntoView({ block: 'nearest' }); }
            else { el.classList.remove('active'); }
        });
    }

    input.addEventListener('focus', render);
    input.addEventListener('input', render);
    input.addEventListener('keydown', function (e) {
        if (panel.style.display === 'none') return;
        if (e.key === 'ArrowDown') { e.preventDefault(); setActive(active + 1); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(active - 1); }
        else if (e.key === 'Enter') {
            var items = list.querySelectorAll('.cust-item');
            if (active >= 0 && items[active]) { e.preventDefault(); pick(items[active].querySelector('.cust-name').textContent); }
        }
        else if (e.key === 'Escape') { close(); }
    });
    input.addEventListener('blur', function () { setTimeout(close, 120); });
})();
</script>

</body>
</html>
