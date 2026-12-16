<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="نظام إصدار سندات الصيانة - Ammar Al-Saadi">
    <title>إصدار السندات | الابداع الرقمي</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary:     #0d6efd;
            --primary-dark:#0a58ca;
            --accent:      #0d6efd;
            --bg:          #f4f6f9;
            --card:        #ffffff;
            --card2:       #f8fafc;
            --border:      #cbd5e1;
            --text:        #0f172a;
            --muted:       #475569;
            --success:     #10b981;
            --danger:      #ef4444;
            --radius:      12px;
            --shadow:      0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
        }

        html, body { height: 100%; }

        body {
            font-family: 'Cairo', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        .main-container {
            padding: 20px;
        }

        /* ───── Header ───── */
        .page-header {
            text-align: center;
            margin-bottom: 36px;
            position: relative;
        }
        .page-header .logo-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            margin-bottom: 8px;
        }
        .logo-icon {
            width: 52px; height: 52px;
            background: linear-gradient(135deg, #0d6efd, #00c6ff);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 26px;
            box-shadow: 0 4px 20px rgba(13,110,253,.3);
        }
        .page-header h1 {
            font-size: 2rem; font-weight: 800;
            background: linear-gradient(90deg, #0a58ca, #0d6efd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: var(--primary);
        }
        .page-header p { color: var(--muted); font-size: .95rem; margin-top: 4px; }

        /* ───── Card ───── */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 32px;
            max-width: 900px;
            margin: 0 auto 28px;
        }
        .card-title {
            font-size: 1.1rem; font-weight: 700;
            color: var(--accent);
            margin-bottom: 22px;
            display: flex; align-items: center; gap: 8px;
        }
        .card-title::before {
            content: '';
            display: block; width: 4px; height: 20px;
            background: linear-gradient(to bottom, #0d6efd, #00c6ff);
            border-radius: 4px;
        }

        /* ───── Form grid ───── */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 18px;
        }
        .form-row.three { grid-template-columns: 1fr 1fr 1fr; }
        .form-row.full  { grid-template-columns: 1fr; }

        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group label {
            font-size: .85rem; font-weight: 600; color: var(--muted);
            letter-spacing: .02em;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            background: #ffffff;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-family: 'Cairo', sans-serif;
            font-size: .95rem;
            padding: 10px 14px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(13,110,253,.15);
        }
        .form-group textarea { resize: vertical; min-height: 80px; }

        /* ───── Customer autocomplete dropdown ───── */
        .cust-wrap { position: relative; }
        .cust-wrap input { width: 100%; }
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
        .cust-drop-list { overflow-y: auto; }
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
            font-size: .92rem;
            font-weight: 600;
            color: var(--text);
            cursor: pointer;
            transition: background .12s;
        }
        .cust-item:last-child { border-bottom: none; }
        .cust-item:hover, .cust-item.active { background: #eff4ff; }
        .cust-item .cust-name { flex: 1; }
        .cust-item-new { color: #0d6efd; }
        .cust-empty {
            padding: 14px;
            text-align: center;
            font-size: .85rem;
            color: #94a3b8;
        }

        /* ───── Voucher type selector ───── */
        .type-selector { display: flex; gap: 14px; flex-wrap: wrap; }
        .type-option { display: none; }
        .type-label {
            flex: 1; min-width: 150px;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            padding: 14px 18px;
            border: 2px solid var(--border);
            border-radius: 10px;
            cursor: pointer;
            font-size: .95rem; font-weight: 600;
            color: var(--muted);
            transition: all .22s;
            background: #ffffff;
            position: relative;
            overflow: hidden;
        }
        .type-label .check-icon {
            width: 22px; height: 22px;
            border: 2px solid var(--border);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px;
            transition: all .22s;
            flex-shrink: 0;
        }
        .type-option:checked + .type-label {
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(13,110,253,.05);
            box-shadow: 0 0 0 3px rgba(13,110,253,.12);
        }
        .type-option:checked + .type-label .check-icon {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }
        .type-option:checked + .type-label .check-icon::after { content: '✓'; }
        .type-label .type-icon { font-size: 1.3rem; }

        /* ───── Table ───── */
        .items-table-wrap { overflow-x: auto; margin-top: 6px; }
        .items-table {
            width: 100%; border-collapse: collapse;
            font-size: .88rem;
        }
        .items-table th {
            background: var(--card2);
            border: 1px solid var(--border);
            padding: 10px 12px;
            color: var(--text);
            font-weight: 700; white-space: nowrap;
        }
        .items-table td {
            border: 1px solid var(--border);
            padding: 6px 8px;
            background: #ffffff;
        }
        .items-table td input {
            background: transparent;
            border: none;
            color: var(--text);
            font-family: 'Cairo', sans-serif;
            font-size: .88rem;
            width: 100%;
            outline: none;
            padding: 4px 6px;
        }
        .items-table td input:focus {
            background: rgba(13,110,253,.05);
            border-radius: 4px;
        }
        .items-table .no-cell {
            text-align: center; color: var(--muted);
            font-weight: 700; width: 42px;
        }
        .items-table .remove-btn {
            background: none; border: none; cursor: pointer;
            color: var(--danger); font-size: 1rem;
            padding: 4px 8px;
            border-radius: 4px;
            transition: background .15s;
        }
        .items-table .remove-btn:hover { background: rgba(239,68,68,.08); }

        /* ───── Buttons ───── */
        .btn {
            font-family: 'Cairo', sans-serif;
            font-weight: 700; font-size: 1rem;
            border: none; cursor: pointer;
            border-radius: 10px;
            padding: 12px 26px;
            transition: all .2s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-add {
            background: #ffffff;
            color: var(--primary);
            border: 1.5px dashed var(--border);
            margin-top: 12px;
        }
        .btn-add:hover { border-color: var(--primary); background: rgba(13,110,253,.04); }

        .btn-generate {
            background: linear-gradient(135deg, #0d6efd, #00c6ff);
            color: #fff;
            width: 100%;
            justify-content: center;
            font-size: 1.1rem;
            padding: 15px;
            box-shadow: 0 4px 20px rgba(13,110,253,.25);
            margin-top: 8px;
        }
        .btn-generate:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(13,110,253,.35);
        }
        .btn-generate:active { transform: translateY(0); }

        /* ───── Divider ───── */
        .divider { border: none; border-top: 1px solid var(--border); margin: 24px 0; }

        /* ───── Footer ───── */
        .page-footer {
            text-align: center; color: var(--muted);
            font-size: .82rem; margin-top: 16px;
        }

        /* ───── Spinner overlay ───── */
        .spinner-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(255,255,255,.9);
            z-index: 999;
            align-items: center; justify-content: center;
            flex-direction: column; gap: 16px;
        }
        .spinner-overlay.active { display: flex; }
        .spinner {
            width: 56px; height: 56px;
            border: 5px solid rgba(13,110,253,.15);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin .8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .spinner-text { color: var(--text); font-size: 1rem; }

        @media (max-width: 600px) {
            .form-row, .form-row.three { grid-template-columns: 1fr; }
            .card { padding: 20px 14px; }
        }
        /* ───── Navbar ───── */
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
            z-index: 200;
        }
        .nav-brand {
            font-size: 1.4rem;
            font-weight: 800;
            color: #fff;
            text-decoration: none;
        }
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
            white-space: nowrap;
        }
        .nav-links a:hover {
            background: rgba(255,255,255,.1);
            color: #fff;
        }
        .nav-links a.active {
            color: #fff !important;
            background: rgba(255,255,255,.12) !important;
        }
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
            white-space: nowrap;
        }
        .btn-logout:hover { background: rgba(239,68,68,.28); }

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

@if(auth()->check())
<nav>
    <div class="nav-brand">سنداتي | <span>لوحة المدير</span></div>
    <div class="nav-links">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('voucher.index') }}" class="active">سند جديد</a>
            <a href="{{ route('voucher.history') }}">سنداتي</a>
            <a href="{{ route('tasks.index') }}">المهام</a>
            <a href="{{ route('admin.vouchers') }}">السندات العامة</a>
            <a href="{{ route('admin.dashboard') }}">المستخدمين</a>
        @else
            <a href="{{ route('voucher.index') }}" class="active">سند جديد</a>
            <a href="{{ route('voucher.history') }}">سنداتي</a>
            <a href="{{ route('tasks.index') }}">المهام</a>
        @endif
    </div>
    <div class="nav-user">
        <span>{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn-logout">خروج</button>
</form>

<script>
/* ── Customer autocomplete (registered names + free text) ── */
(function () {
    function init() {
    var input = document.getElementById('customer_name');
    var panel = document.getElementById('customerDrop');
    var list  = document.getElementById('customerDropList');
    if (!input || !panel || !list) return;

    var names = @json($customerNames ?? []);
    var visible = [];
    var active = -1;

    function close() {
        panel.style.display = 'none';
        input.setAttribute('aria-expanded', 'false');
        active = -1;
    }

    function render() {
        var q = input.value.trim();
        var ql = q.toLowerCase();
        visible = names.filter(function (n) { return !q || n.toLowerCase().indexOf(ql) !== -1; }).slice(0, 50);
        var exact = names.some(function (n) { return n.toLowerCase() === ql; });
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
            b.addEventListener('mousedown', function (e) {
                e.preventDefault();
                input.value = n;
                close();
                input.focus();
            });
            list.appendChild(b);
        });

        if (q !== '' && !exact) {
            var nb = document.createElement('button');
            nb.type = 'button';
            nb.className = 'cust-item cust-item-new';
            var nl = document.createElement('span');
            nl.className = 'cust-name';
            nl.textContent = 'استخدام "' + q + '" كعميل جديد';
            nb.appendChild(nl);
            nb.addEventListener('mousedown', function (e) {
                e.preventDefault();
                close();
                input.focus();
            });
            list.appendChild(nb);
        }

        if (!visible.length && (q === '' || exact)) {
            var em = document.createElement('div');
            em.className = 'cust-empty';
            em.textContent = 'لا يوجد عملاء مسجلون بعد — اكتب الاسم وسيُحفظ مع السند';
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
            if (idx === active) {
                el.classList.add('active');
                el.scrollIntoView({ block: 'nearest' });
            } else {
                el.classList.remove('active');
            }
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
            if (active >= 0 && items[active] && !items[active].classList.contains('cust-item-new')) {
                e.preventDefault();
                input.value = items[active].querySelector('.cust-name').textContent;
                close();
            }
        }
        else if (e.key === 'Escape') { close(); }
    });
    input.addEventListener('blur', function () { setTimeout(close, 120); });
    }
    if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); } else { init(); }
})();
</script>
    </div>
</nav>
@endif

<!-- Spinner -->
<div class="spinner-overlay" id="spinnerOverlay">
    <div class="spinner"></div>
    <div class="spinner-text">جارٍ إنشاء ملف PDF…</div>
</div>

<!-- Header -->
<header class="page-header">
    <div class="logo-row">
        <div class="logo-icon">🖨️</div>
        <h1>الابداع الرقمي – DC Tech</h1>
    </div>
    <p>نظام إصدار السندات الإلكترونية | Digital Voucher System</p>
</header>

@php
    $isEdit = isset($voucher);
    $actionUrl = $isEdit ? route('voucher.update', $voucher) : route('voucher.generate');
@endphp

<form id="voucherForm" action="{{ $actionUrl }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- ─── Voucher Info ─── --}}
    <div class="card">
        <div class="card-title">{{ $isEdit ? 'تعديل بيانات السند' : 'بيانات السند' }}</div>
        <div class="form-row three">
            <div class="form-group">
                <label>السيد / السادة *</label>
                <div class="cust-wrap">
                    <input type="text" name="customer_name" id="customer_name"
                           placeholder="اسم العميل — اكتب اسماً جديداً أو اختر من القائمة" value="{{ old('customer_name', $isEdit ? $voucher->customer_name : '') }}" required
                           autocomplete="off" role="combobox" aria-expanded="false" aria-autocomplete="list" aria-controls="customerDrop">
                    <div class="cust-drop" id="customerDrop" role="listbox" style="display:none;">
                        <div class="cust-drop-head">عملاء مسجلون — اختر أو اكتب اسماً جديداً</div>
                        <div class="cust-drop-list" id="customerDropList"></div>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>رقم السند</label>
                <input type="number" name="voucher_number" id="voucher_number"
                       value="{{ $isEdit ? $voucher->voucher_number : $nextNumber }}" min="1" readonly required>
            </div>
            <div class="form-group">
                <label>التاريخ</label>
                <input type="date" name="date" id="date"
                       value="{{ old('date', $isEdit ? ($voucher->date ? $voucher->date->format('Y-m-d') : '') : now()->format('Y-m-d')) }}">
            </div>
        </div>

        {{-- Voucher Type --}}
        <div class="form-group" style="margin-bottom:18px">
            <label>نوع السند *</label>
            <div class="type-selector">
                <input type="radio" class="type-option" name="voucher_type" id="type_visit" value="visit" 
                       {{ (old('voucher_type', $isEdit ? $voucher->voucher_type : '') === 'visit') ? 'checked' : '' }} required>
                <label class="type-label" for="type_visit">
                    <span class="check-icon"></span>
                    <span class="type-icon">🔧</span>
                    سند صيانة
                </label>

                <input type="radio" class="type-option" name="voucher_type" id="type_delivery" value="delivery"
                       {{ (old('voucher_type', $isEdit ? $voucher->voucher_type : '') === 'delivery') ? 'checked' : '' }}>
                <label class="type-label" for="type_delivery">
                    <span class="check-icon"></span>
                    <span class="type-icon">📦</span>
                    سند تسليم
                </label>

                <input type="radio" class="type-option" name="voucher_type" id="type_receive" value="receive"
                       {{ (old('voucher_type', $isEdit ? $voucher->voucher_type : '') === 'receive') ? 'checked' : '' }}>
                <label class="type-label" for="type_receive">
                    <span class="check-icon"></span>
                    <span class="type-icon">📋</span>
                    سند استلام
                </label>

                <input type="radio" class="type-option" name="voucher_type" id="type_inspection" value="inspection"
                       {{ (old('voucher_type', $isEdit ? $voucher->voucher_type : '') === 'inspection') ? 'checked' : '' }}>
                <label class="type-label" for="type_inspection">
                    <span class="check-icon"></span>
                    <span class="type-icon">🔍</span>
                    كشف موقع
                </label>
            </div>
        </div>

        {{-- Description --}}
        <div class="form-group">
            <label>الوصف</label>
            <textarea name="description" id="description"
                      placeholder="اكتب وصف السند هنا…">{{ old('description', $isEdit ? $voucher->description : '') }}</textarea>
        </div>
    </div>

    {{-- ─── Items Table ─── --}}
    <div class="card">
        <div class="card-title">تفاصيل القطع / الأصناف</div>
        <div class="items-table-wrap">
            <table class="items-table">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>ITEM</th>
                        <th>QTY</th>
                        <th>DESCRIPTION</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="itemsBody">
                    @if($isEdit && $voucher->items->isNotEmpty())
                        @foreach($voucher->items as $index => $item)
                            <tr>
                                <td class="no-cell">{{ $index + 1 }}</td>
                                <td><input type="text" name="items[{{ $index }}][item]" value="{{ $item->item }}" placeholder="اسم القطعة"></td>
                                <td style="width:80px"><input type="text" name="items[{{ $index }}][qty]" value="{{ $item->qty }}" placeholder="الكمية"></td>
                                <td><input type="text" name="items[{{ $index }}][description]" value="{{ $item->description }}" placeholder="الوصف"></td>
                                <td style="width:40px"><button type="button" class="remove-btn" onclick="removeRow(this)" title="حذف">✕</button></td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td class="no-cell">1</td>
                            <td><input type="text" name="items[0][item]" placeholder="اسم القطعة"></td>
                            <td style="width:80px"><input type="text" name="items[0][qty]" placeholder="الكمية"></td>
                            <td><input type="text" name="items[0][description]" placeholder="الوصف"></td>
                            <td style="width:40px"><button type="button" class="remove-btn" onclick="removeRow(this)" title="حذف">✕</button></td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <button type="button" class="btn btn-add" id="addRowBtn">＋ إضافة صف جديد</button>
    </div>

    {{-- ─── Signatures ─── --}}
    <div class="card">
        <div class="card-title">التوقيعات</div>
        <div class="form-row">
            <div class="form-group">
                <label>اسم المستلم / رقم الهاتف</label>
                <input type="text" name="recipient_name" id="recipient_name"
                       placeholder="اسم المستلم أو رقم الهاتف" value="{{ old('recipient_name', $isEdit ? $voucher->recipient_name : '') }}">
            </div>
            <div class="form-group">
                <label>الاسم (المسلّم)</label>
                <input type="text" name="our_name" id="our_name"
                       placeholder="اسم الموظف المسلّم" value="{{ old('our_name', $isEdit ? $voucher->our_name : '') }}">
            </div>
        </div>
    </div>

    {{-- ─── Images Upload ─── --}}
    <div class="card">
        <div class="card-title">الصور (اختياري)</div>
        <p style="font-size:.88rem;color:#64748b;margin-bottom:14px;">يمكنك إضافة صور من الجهاز أو تصوير مباشر – الصور تظهر في سجل السند فقط ولا تُطبع على الـ PDF</p>

        @if($isEdit && $voucher->images->isNotEmpty())
            <div style="margin-bottom:18px;">
                <label style="font-size: .85rem; font-weight: 600; color: var(--muted); display:block; margin-bottom:8px;">الصور الحالية (حدد لحذف الصورة):</label>
                <div style="display:flex; flex-wrap:wrap; gap:12px;">
                    @foreach($voucher->images as $image)
                        <label style="position:relative; width:100px; height:100px; cursor:pointer; display:block;">
                            <input type="checkbox" name="delete_images[]" value="{{ $image->id }}" style="position:absolute; top:4px; right:4px; z-index:10; width:18px; height:18px;">
                            <img src="{{ asset($image->path) }}" style="width:100px; height:100px; object-fit:cover; border-radius:10px; border:2px solid #cbd5e1;" />
                        </label>
                    @endforeach
                </div>
            </div>
        @endif

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
            <!-- Live Camera Button -->
            <button type="button" onclick="openCameraInput()" style="
                border: 2px solid #3b82f6;
                background: #eff6ff;
                border-radius: 12px;
                padding: 16px;
                text-align: center;
                cursor: pointer;
                font-family: 'Cairo', sans-serif;
                font-weight: 700;
                color: #1d4ed8;
                transition: all 0.2s;
            ">
                <div style="font-size: 1.8rem; margin-bottom: 4px;">📸</div>
                <div>تصوير مباشر (كاميرا)</div>
            </button>

            <!-- Gallery/File Upload Button -->
            <button type="button" onclick="openGalleryInput()" style="
                border: 2px solid #10b981;
                background: #ecfdf5;
                border-radius: 12px;
                padding: 16px;
                text-align: center;
                cursor: pointer;
                font-family: 'Cairo', sans-serif;
                font-weight: 700;
                color: #065f46;
                transition: all 0.2s;
            ">
                <div style="font-size: 1.8rem; margin-bottom: 4px;">🖼️</div>
                <div>البوم الصور (المعرض)</div>
            </button>
        </div>

        <!-- Single file input for all media uploads (Camera & Gallery) -->
        <input type="file" id="imageInput" multiple accept="image/*" style="display:none;" onchange="previewImages(event)">

        <!-- Laptop/Desktop Web Camera Capture Modal Overlay -->
        <div id="desktopCameraModal" style="
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.85);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 15px;
            padding: 20px;
        ">
            <div style="background: #fff; border-radius: 16px; padding: 20px; width: 100%; max-width: 500px; text-align: center; position: relative; box-shadow: 0 10px 25px rgba(0,0,0,0.3);">
                <h3 style="font-family:'Cairo',sans-serif; margin-bottom: 12px; color: #1e2a4a;">التقاط صورة مباشرة</h3>
                <video id="cameraVideo" autoplay playsinline style="width: 100%; max-height: 350px; background: #000; border-radius: 10px; transform: scaleX(-1);"></video>
                <canvas id="cameraCanvas" style="display: none;"></canvas>
                <div style="display: flex; gap: 10px; justify-content: center; margin-top: 15px;">
                    <button type="button" onclick="captureDesktopPhoto()" style="background: #3b82f6; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; font-family:'Cairo',sans-serif; font-weight: bold; cursor: pointer;">📸 التقط صورة</button>
                    <button type="button" onclick="closeDesktopCamera()" style="background: #ef4444; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; font-family:'Cairo',sans-serif; font-weight: bold; cursor: pointer;">إلغاء</button>
                </div>
            </div>
        </div>

        <!-- Drag & Drop Zone for Desktop users -->
        <div id="imageDropZone" style="
            border: 2px dashed #c7d2e1;
            border-radius: 14px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: border-color .2s, background .2s;
            background: #f8fafc;
            font-size: 0.85rem;
            color: #64748b;
        " onclick="document.getElementById('imageInput').click()">
            أو اسحب وأفلت الصور هنا (للكمبيوتر)
        </div>

        <div id="imagePreviews" style="display:flex;flex-wrap:wrap;gap:12px;margin-top:16px;"></div>
    </div>

    {{-- ─── Submit ─── --}}
    <div class="card" style="background:transparent;box-shadow:none;padding:0;">
        <button type="submit" class="btn btn-generate" id="generateBtn">
            <span>💾</span> {{ $isEdit ? 'حفظ التعديلات وتحديث السند' : 'Generate PDF – إنشاء السند' }}
        </button>
    </div>

</form>

<footer class="page-footer">
    © {{ date('Y') }} Ammar Al-Saadi &nbsp;|&nbsp; ammaralsaadi.dev
</footer>

<script>
let rowCount = {{ $isEdit ? $voucher->items->count() : 1 }};

document.getElementById('addRowBtn').addEventListener('click', function() {
    const tbody = document.getElementById('itemsBody');
    const idx = rowCount;
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td class="no-cell">${rowCount + 1}</td>
        <td><input type="text" name="items[${idx}][item]" placeholder="اسم القطعة"></td>
        <td style="width:80px"><input type="text" name="items[${idx}][qty]" placeholder="الكمية"></td>
        <td><input type="text" name="items[${idx}][description]" placeholder="الوصف"></td>
        <td style="width:40px"><button type="button" class="remove-btn" onclick="removeRow(this)" title="حذف">✕</button></td>
    `;
    tbody.appendChild(tr);
    rowCount++;
    renumberRows();
});

function removeRow(btn) {
    const tbody = document.getElementById('itemsBody');
    btn.closest('tr').remove();
    renumberRows();
}

function renumberRows() {
    document.querySelectorAll('#itemsBody tr').forEach((tr, i) => {
        tr.querySelector('.no-cell').textContent = i + 1;
    });
}

document.getElementById('voucherForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const type = document.querySelector('input[name="voucher_type"]:checked');
    if (!type) {
        alert('يرجى اختيار نوع السند أولاً');
        return;
    }
    
    const overlay = document.getElementById('spinnerOverlay');
    overlay.classList.add('active');
    
    // Build FormData and submit via AJAX
    const formData = new FormData(this);
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        overlay.classList.remove('active');
        if (data.success && data.download_url) {
            // Create an iframe to force download in background without blocking redirection
            let iframe = document.getElementById('downloadFrame');
            if (!iframe) {
                iframe = document.createElement('iframe');
                iframe.id = 'downloadFrame';
                iframe.style.display = 'none';
                document.body.appendChild(iframe);
            }
            iframe.src = data.download_url;
            
            // Redirect to history page after triggering download trigger
            setTimeout(() => {
                window.location.href = data.redirect_url;
            }, 1000);
        } else {
            alert('حدث خطأ أثناء معالجة السند.');
        }
    })
    .catch(err => {
        overlay.classList.remove('active');
        alert('فشل الاتصال بالخادم أو حدث خطأ أثناء الرفع.');
        console.error(err);
    });
});

// ── Image preview ──────────────────────────────────────────
// Handled by the image compression and upload section below.

    let selectedFiles = [];
    function openGalleryInput() {
        const input = document.getElementById('imageInput');
        input.removeAttribute('capture');
        input.click();
    }
    function openCameraInput() {
        const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        const input = document.getElementById('imageInput');
        if (isMobile) {
            input.setAttribute('capture', 'environment');
            input.click();
        } else {
            triggerDesktopCamera();
        }
    }
    function previewImages(event) {
        const files = Array.from(event.target.files);
        if (!files.length) return;
        files.forEach(file => {
            selectedFiles.push(file);
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    const canvas = document.createElement('canvas');
                    const max_size = 1200;
                    let width = img.width, height = img.height;
                    if (width > height) { if (width > max_size) { height *= max_size / width; width = max_size; } }
                    else { if (height > max_size) { width *= max_size / height; height = max_size; } }
                    canvas.width = width; canvas.height = height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);
                    canvas.toBlob(blob => {
                        const resizedFile = new File([blob], file.name, {type: 'image/jpeg'});
                        const idx = selectedFiles.indexOf(file);
                        if (idx !== -1) selectedFiles[idx] = resizedFile;
                        rebuildInput();
                        const container = document.createElement('div');
                        container.style.cssText = 'position:relative;width:100px;height:100px;flex-shrink:0;';
                        container.innerHTML = `<img src="${canvas.toDataURL('image/jpeg', 0.7)}" style="width:100px;height:100px;object-fit:cover;border-radius:10px;border:2px solid #e2e8f0;" /><button type="button" onclick="removeImage(this)" style="position:absolute;top:-8px;right:-8px;background:#ef4444;color:#fff;border:none;border-radius:50%;width:22px;height:22px;cursor:pointer;font-size:12px;line-height:1;display:flex;align-items:center;justify-content:center;">✕</button>`;
                        document.getElementById('imagePreviews').appendChild(container);
                    }, 'image/jpeg', 0.7);
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
        event.target.value = '';
    }
    function removeImage(btn) {
        const container = btn.closest('div');
        const idx = Array.from(document.getElementById('imagePreviews').children).indexOf(container);
        selectedFiles.splice(idx, 1);
        container.remove();
        rebuildInput();
    }
    function rebuildInput() {
        const dt = new DataTransfer();
        selectedFiles.forEach(f => dt.items.add(f));
        let hiddenInput = document.getElementById('masterImageInput');
        if (!hiddenInput) {
            hiddenInput = document.createElement('input');
            hiddenInput.type = 'file';
            hiddenInput.id = 'masterImageInput';
            hiddenInput.name = 'images[]';
            hiddenInput.multiple = true;
            hiddenInput.style.display = 'none';
            document.getElementById('voucherForm').appendChild(hiddenInput);
        }
        hiddenInput.files = dt.files;
    }

    const dropZone = document.getElementById('imageDropZone');
    if (dropZone) {
        dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.style.borderColor = '#4f6ef7'; dropZone.style.background = '#f0f4ff'; });
        dropZone.addEventListener('dragleave', () => { dropZone.style.borderColor = '#c7d2e1'; dropZone.style.background = '#f8fafc'; });
        dropZone.addEventListener('drop', e => { e.preventDefault(); dropZone.style.borderColor = '#c7d2e1'; dropZone.style.background = '#f8fafc'; const fakeEvent = { target: { files: e.dataTransfer.files } }; previewImages(fakeEvent); });
    }

    let localStream = null;
    function triggerDesktopCamera() {
        const modal = document.getElementById('desktopCameraModal');
        const video = document.getElementById('cameraVideo');
        modal.style.display = 'flex';
        navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false })
            .then(stream => { localStream = stream; video.srcObject = stream; })
            .catch(err => { alert('عذراً، لم نتمكن من الوصول للكاميرا: ' + err.message); closeDesktopCamera(); });
    }
    function closeDesktopCamera() {
        const modal = document.getElementById('desktopCameraModal');
        const video = document.getElementById('cameraVideo');
        if (localStream) { 
            localStream.getTracks().forEach(track => track.stop()); 
            localStream = null; 
        }
        video.srcObject = null;
        modal.style.display = 'none';
    }

function captureDesktopPhoto() {
    const video = document.getElementById('cameraVideo');
    const canvas = document.getElementById('cameraCanvas');
    const context = canvas.getContext('2d');
    
    if (video.videoWidth > 0 && video.videoHeight > 0) {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        
        context.translate(canvas.width, 0);
        context.scale(-1, 1);
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        canvas.toBlob(blob => {
            const file = new File([blob], "camera-capture-" + Date.now() + ".jpg", { type: "image/jpeg" });
            const fakeEvent = { target: { files: [file] } };
            previewImages(fakeEvent);
            closeDesktopCamera();
        }, 'image/jpeg', 0.9);
    }
}
</script>
</body>
</html>
