<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ t('المهام') }} – {{ brand() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    @include('partials.theme')

    <style>
        /* ── TASKS SPECIFIC STYLES ── */
        .main { max-width: 1100px; margin: 32px auto; padding: 0 20px; }
        .page-title { font-size: 1.7rem; font-weight: 800; color: var(--plum); margin-bottom: 4px; }
        .page-sub { color: var(--text-muted); font-size: .9rem; margin-bottom: 24px; }

        .alert-success { background: var(--success-bg); border: 1px solid #6ee7b7; color: var(--success); border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-weight: 600; }
        .alert-error { background: var(--danger-bg); border: 1px solid #fecaca; color: var(--danger); border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-weight: 600; }

        .card { background: #fff; border-radius: 18px; box-shadow: var(--shadow); padding: 24px; margin-bottom: 24px; }
        .card-title { font-size: 1.05rem; font-weight: 800; color: var(--plum); margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .form-grid .full { grid-column: 1 / -1; }

        label { display: block; font-size: .85rem; font-weight: 700; color: var(--text-muted); margin-bottom: 6px; }

        input[type=text], input[type=date], select, textarea {
            width: 100%; border: 2px solid var(--border); border-radius: 10px; padding: 10px 14px;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: .92rem; color: var(--text); outline: none; background: #fff;
        }
        input:focus, select:focus, textarea:focus { border-color: var(--plum); }
        textarea { resize: vertical; min-height: 70px; }

        .btn-primary { background: var(--plum); color: var(--milk); border: none; border-radius: 10px; padding: 11px 22px; font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-weight: 800; font-size: .95rem; cursor: pointer; margin-top: 14px; }
        .btn-primary:focus { outline: 2px solid var(--plum); outline-offset: 2px; }

        .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 24px; }
        .stat-card { background: #fff; border-radius: 16px; padding: 16px; box-shadow: var(--shadow); text-align: center; }
        .stat-num { font-size: 1.7rem; font-weight: 800; color: var(--plum); }
        .stat-label { font-size: .82rem; color: var(--text-muted); }

        .table-card { background: #fff; border-radius: 18px; box-shadow: var(--shadow); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 720px; }
        thead th { background: var(--milk); color: var(--plum); font-size: .83rem; font-weight: 700; padding: 12px 16px; text-align: start; border-bottom: 2px solid var(--border); }
        tbody tr { border-bottom: 1px solid var(--border); vertical-align: top; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr.done { background: var(--success-bg); }
        tbody td { padding: 13px 16px; font-size: .9rem; color: var(--text); }

        .badge { display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: .76rem; font-weight: 700; }
        .badge-done { background: var(--success-bg); color: var(--success); }
        .badge-pending { background: var(--warning-bg); color: #92400e; }
        .badge-overdue { background: var(--danger-bg); color: var(--danger); }

        .btn { border: none; border-radius: 8px; padding: 6px 14px; font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-weight: 700; font-size: .83rem; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-done { background: var(--success-bg); color: var(--success); }
        .btn-reopen { background: var(--warning-bg); color: #92400e; }
        .btn-edit { background: var(--milk); color: var(--plum); }
        .btn-del { background: var(--danger-bg); color: var(--danger); }

        .actions { display: flex; gap: 7px; flex-wrap: wrap; align-items: center; }
        .task-title { font-weight: 800; color: var(--plum); }
        .task-title.done-text { text-decoration: line-through; color: var(--text-light); }
        .task-desc { font-size: .83rem; color: var(--text-muted); margin-top: 4px; white-space: pre-line; }
        .meta { font-size: .78rem; color: var(--text-light); margin-top: 6px; }

        details.edit-box { margin-top: 10px; background: var(--milk); border: 1px solid var(--border); border-radius: 12px; padding: 12px 14px; }
        details.edit-box summary { cursor: pointer; font-weight: 800; color: var(--plum); font-size: .85rem; }

        .empty-state { text-align: center; padding: 48px 24px; color: var(--text-light); }
        .empty-state h3 { color: var(--text); }

        /* ── Employee autocomplete ── */
        .emp-picker { position: relative; }
        .emp-list {
            position: absolute; top: 100%; right: 0; left: 0; z-index: 50;
            background: #fff; border: 2px solid var(--border); border-top: none;
            border-radius: 0 0 10px 10px; max-height: 220px; overflow-y: auto;
            box-shadow: 0 10px 24px rgba(30,42,74,.12); display: none;
        }
        .emp-list.open { display: block; }
        .emp-item { padding: 9px 14px; cursor: pointer; font-size: .9rem; border-bottom: 1px solid var(--border); }
        .emp-item:last-child { border-bottom: none; }
        .emp-item.highlight { background: var(--milk); }
        .emp-item .emp-name { font-weight: 700; color: var(--plum); }
        .emp-item .emp-mail { font-size: .76rem; color: var(--text-light); }
        .emp-item mark { background: var(--warning-bg); border-radius: 3px; padding: 0 2px; }
        .emp-empty { padding: 10px 14px; font-size: .85rem; color: var(--text-light); }
        .emp-clear {
            position: absolute; inset-inline-end: 10px; top: 50%; transform: translateY(-50%);
            background: var(--milk-dark); border: none; border-radius: 50%; width: 22px; height: 22px;
            font-size: 12px; cursor: pointer; color: var(--text-muted); display: none; line-height: 1;
        }
        .emp-clear.show { display: block; }

        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .stats-row { grid-template-columns: repeat(3, 1fr); gap: 8px; }
            .stat-card { padding: 12px 8px; }
            .stat-num { font-size: 1.45rem; }
            .stat-label { font-size: 0.74rem; }
            .main { margin: 18px auto; padding: 0 14px; }
            .page-title { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

@include('partials.nav', ['active' => 'tasks.index'])

<div class="main">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="page-title">{{ t('المهام') }}</div>
    <div class="page-sub">
        @if(auth()->user()->isAdmin())
            {{ t('أضف مهام للموظفين وتابع إنجازهم — الموظف يضع check عند الانتهاء وأنت فقط من يعدل.') }}
        @else
            {{ t('مهامك المسندة إليك — ضع check على المهمة عند إنجازها.') }}
        @endif
    </div>

    @if(auth()->user()->isAdmin())
    <div class="card">
        <div class="card-title">{{ t('+ إضافة مهمة جديدة لموظف') }}</div>
        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf
            <div class="form-grid">
                <div>
                    <label>{{ t('عنوان المهمة *') }}</label>
                    <div class="emp-picker">
                        <input type="text" name="title" id="taskTitle" value="{{ old('title') }}"
                               autocomplete="off" required>
                        <div class="emp-list" id="titleList"></div>
                    </div>
                </div>
                <div>
                    <label>{{ t('الموظف *') }}</label>
                    <div class="emp-picker">
                        <input type="text" id="empSearch" autocomplete="off"
                               value="{{ old('assigned_to') ? (optional($employees->firstWhere('id', old('assigned_to')))->name ?? '') : '' }}">
                        <button type="button" class="emp-clear" id="empClear" title="{{ t('مسح') }}">×</button>
                        <input type="hidden" name="assigned_to" id="empId" value="{{ old('assigned_to') }}">
                        <div class="emp-list" id="empList"></div>
                    </div>
                </div>
                <div>
                    <label>{{ t('تاريخ الاستحقاق (اختياري)') }}</label>
                    <input type="date" name="due_date" value="{{ old('due_date') }}">
                </div>
                <div>
                    <label>{{ t('رقم هاتف العميل (اختياري)') }}</label>
                    <input type="text" name="customer_phone" id="customerPhone" value="{{ old('customer_phone') }}" inputmode="tel" style="direction:ltr;text-align:right;">
                </div>
                <div class="full">
                    <label>{{ t('وصف المهمة (اختياري)') }}</label>
                    <textarea name="description" placeholder="{{ t('اكتب تفاصيل المهمة هنا...') }}">{{ old('description') }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn-primary">{{ t('إضافة المهمة') }}</button>
        </form>
    </div>
    @endif

    @php
        $total = $tasks->count();
        $done = $tasks->where('is_completed', true)->count();
        $pending = $total - $done;
    @endphp
    <div class="stats-row">
        <div class="stat-card"><div class="stat-num">{{ $total }}</div><div class="stat-label">{{ t('إجمالي المهام') }}</div></div>
        <div class="stat-card"><div class="stat-num" style="color:var(--success);">{{ $done }}</div><div class="stat-label">{{ t('منجزة') }}</div></div>
        <div class="stat-card"><div class="stat-num" style="color:var(--warning);">{{ $pending }}</div><div class="stat-label">{{ t('قيد التنفيذ') }}</div></div>
    </div>

    <div class="table-card">
        @if($tasks->isEmpty())
            <div class="empty-state">
                <h3 style="color:var(--text);">{{ t('لا توجد مهام بعد') }}</h3>
                <p>{{ auth()->user()->isAdmin() ? t('أضف أول مهمة من النموذج بالأعلى.') : t('لم يتم إسناد أي مهمة إليك حتى الآن.') }}</p>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th style="width:36px;"></th>
                        <th>{{ t('المهمة') }}</th>
                        @if(auth()->user()->isAdmin())
                            <th>{{ t('الموظف') }}</th>
                        @endif
                        <th>{{ t('الاستحقاق') }}</th>
                        <th>{{ t('الحالة') }}</th>
                        <th>{{ t('إجراءات') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $task)
                        @php
                            $overdue = !$task->is_completed && $task->due_date && $task->due_date->isPast();
                        @endphp
                        <tr class="{{ $task->is_completed ? 'done' : '' }}">
                            <td style="text-align:center;">
                                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                                    @csrf
                                    <input type="checkbox" {{ $task->is_completed ? 'checked' : '' }}
                                           onchange="this.form.submit()" title="{{ t('تحديد كمنجزة') }}"
                                           style="width:20px;height:20px;cursor:pointer;accent-color:var(--success);">
                                </form>
                            </td>
                            <td>
                                <div class="task-title {{ $task->is_completed ? 'done-text' : '' }}">{{ $task->title }}</div>
                                @if($task->description)
                                    <div class="task-desc">{{ $task->description }}</div>
                                @endif
                                @if($task->customer_phone)
                                    <div style="margin-top:5px;">
                                        <a href="tel:{{ $task->customer_phone }}" style="display:inline-block;background:var(--milk);color:var(--plum);border-radius:20px;padding:2px 12px;font-size:.8rem;font-weight:700;text-decoration:none;direction:ltr;">{{ $task->customer_phone }}</a>
                                    </div>
                                @endif
                                <div class="meta">
                                    {{ t('أُنشئت :date', ['date' => $task->created_at->format('d/m/Y H:i')]) }}
                                    @if($task->creator) — {{ t('بواسطة') }} {{ $task->creator->name }} @endif
                                    @if($task->is_completed && $task->completed_at)
                                        — {{ t('أُنجزت :date', ['date' => $task->completed_at->format('d/m/Y H:i')]) }}
                                    @endif
                                </div>

                                @if(auth()->user()->isAdmin())
                                <details class="edit-box">
                                    <summary>{{ t('تعديل المهمة') }}</summary>
                                    <form method="POST" action="{{ route('tasks.update', $task) }}" style="margin-top:12px;">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-grid">
                                            <div>
                                                <label>{{ t('العنوان *') }}</label>
                                                <input type="text" name="title" value="{{ $task->title }}" required>
                                            </div>
                                            <div>
                                                <label>{{ t('الموظف *') }}</label>
                                                <div class="emp-picker">
                                                    <input type="text" id="empSearch-{{ $task->id }}"
                                                           autocomplete="off" value="{{ $task->assignedUser->name ?? '' }}">
                                                    <button type="button" class="emp-clear" id="empClear-{{ $task->id }}" title="{{ t('مسح') }}">×</button>
                                                    <input type="hidden" name="assigned_to" id="empId-{{ $task->id }}" value="{{ $task->assigned_to }}">
                                                    <div class="emp-list" id="empList-{{ $task->id }}"></div>
                                                </div>
                                            </div>
                                            <div>
                                                <label>{{ t('الاستحقاق') }}</label>
                                                <input type="date" name="due_date" value="{{ $task->due_date ? $task->due_date->format('Y-m-d') : '' }}">
                                            </div>
                                            <div>
                                                <label>{{ t('رقم هاتف العميل') }}</label>
                                                <input type="text" name="customer_phone" value="{{ $task->customer_phone }}" inputmode="tel" style="direction:ltr;text-align:right;">
                                            </div>
                                            <div>
                                                <label>{{ t('الوصف') }}</label>
                                                <input type="text" name="description" value="{{ $task->description }}">
                                            </div>
                                        </div>
                                        <button type="submit" class="btn-primary" style="margin-top:12px;">{{ t('حفظ التعديل') }}</button>
                                    </form>
                                </details>
                                @endif
                            </td>
                            @if(auth()->user()->isAdmin())
                                <td>
                                    <strong>{{ $task->assignedUser->name ?? '—' }}</strong>
                                    <div class="meta" style="margin-top:2px;">{{ $task->assignedUser->email ?? '' }}</div>
                                </td>
                            @endif
                            <td>
                                @if($task->due_date)
                                    {{ $task->due_date->format('d/m/Y') }}
                                    @if($overdue)
                                        <div><span class="badge badge-overdue">{{ t('متأخرة') }}</span></div>
                                    @endif
                                @else
                                    <span style="color:var(--border);">—</span>
                                @endif
                            </td>
                            <td>
                                @if($task->is_completed)
                                    <span class="badge badge-done">{{ t('منجزة') }}</span>
                                @else
                                    <span class="badge badge-pending">{{ t('قيد التنفيذ') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                                        @csrf
                                        @if($task->is_completed)
                                            <button type="submit" class="btn btn-reopen">{{ t('إعادة فتح') }}</button>
                                        @else
                                            <button type="submit" class="btn btn-done">{{ t('تم') }}</button>
                                        @endif
                                    </form>
                                    @if(auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                              onsubmit="return confirm('{{ e(t('هل أنت متأكد من حذف هذه المهمة؟')) }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-del">{{ t('حذف') }}</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

@if(auth()->user()->isAdmin())
@php
    $titleSuggestions = $tasks->groupBy('title')->map(function ($g) {
        $latest = $g->sortByDesc('created_at')->first();
        return ['t' => $latest->title, 'd' => $latest->description];
    })->values()->take(100);
@endphp
<script>
const EMPLOYEES = @json($employees->map(fn($e) => ['id' => $e->id, 'name' => $e->name, 'email' => $e->email])->values());
const TITLES = @json($titleSuggestions);
const CUSTOMERS = @json(($customers ?? collect())->values());
const EMPTY_EMP = @json(t('لا يوجد موظف بهذا الاسم'));
const CUSTOMER_TAG = @json(t('عميل'));

function norm(s) {
    return (s || '').toString().trim()
        .replace(/[أإآ]/g, 'ا').replace(/ة/g, 'ه').replace(/ى/g, 'ي');
}

function setupEmpPicker(searchId, hiddenId, listId, clearId) {
    const input = document.getElementById(searchId);
    const hidden = document.getElementById(hiddenId);
    const list = document.getElementById(listId);
    const clearBtn = document.getElementById(clearId);
    if (!input || !hidden || !list) return;
    let hiIndex = -1;

    function toggleClear() {
        if (clearBtn) clearBtn.classList.toggle('show', input.value !== '');
    }

    function close() { list.classList.remove('open'); hiIndex = -1; }
    function open() { render(input.value); }

    function matches(q) {
        const nq = norm(q).toLowerCase();
        if (nq === '') return EMPLOYEES.slice(0, 50);
        const starts = [], contains = [];
        EMPLOYEES.forEach(e => {
            const n = norm(e.name).toLowerCase(), m = norm(e.email).toLowerCase();
            if (n.startsWith(nq) || m.startsWith(nq)) starts.push(e);
            else if (n.includes(nq) || m.includes(nq)) contains.push(e);
        });
        return starts.concat(contains).slice(0, 50);
    }

    function render(q) {
        const rows = matches(q);
        hiIndex = -1;
        if (!rows.length) {
            list.innerHTML = '<div class="emp-empty">' + EMPTY_EMP + '</div>';
        } else {
            list.innerHTML = rows.map(e =>
                '<div class="emp-item" data-id="' + e.id + '" data-name="' + e.name.replace(/"/g, '&quot;') + '">' +
                    '<div class="emp-name">' + e.name + '</div>' +
                    '<div class="emp-mail">' + (e.email || '') + '</div>' +
                '</div>'
            ).join('');
        }
        list.classList.add('open');
    }

    function pick(el) {
        hidden.value = el.getAttribute('data-id');
        input.value = el.getAttribute('data-name');
        close();
        toggleClear();
    }

    input.addEventListener('input', () => {
        hidden.value = '';
        render(input.value);
        toggleClear();
    });
    input.addEventListener('focus', open);
    input.addEventListener('blur', () => setTimeout(close, 150));
    input.addEventListener('keydown', (e) => {
        const items = list.querySelectorAll('.emp-item');
        if (!list.classList.contains('open') || !items.length) return;
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            hiIndex = e.key === 'ArrowDown'
                ? (hiIndex + 1) % items.length
                : (hiIndex - 1 + items.length) % items.length;
            items.forEach((it, i) => it.classList.toggle('highlight', i === hiIndex));
            items[hiIndex].scrollIntoView({ block: 'nearest' });
        } else if (e.key === 'Enter' && hiIndex >= 0) {
            e.preventDefault();
            pick(items[hiIndex]);
        } else if (e.key === 'Escape') {
            close();
        }
    });
    list.addEventListener('mousedown', (e) => {
        const item = e.target.closest('.emp-item');
        if (item) { e.preventDefault(); pick(item); }
    });
    if (clearBtn) clearBtn.addEventListener('mousedown', (e) => {
        e.preventDefault();
        input.value = ''; hidden.value = '';
        toggleClear(); render('');
        input.focus();
    });
    toggleClear();

    // امنع الإرسال بدون اختيار موظف من القائمة
    const form = input.closest('form');
    if (form && !form.dataset.empGuard) {
        form.dataset.empGuard = '1';
        form.addEventListener('submit', (e) => {
            const hid = form.querySelector('input[type=hidden][name=assigned_to]');
            if (!hid || !hid.value) {
                e.preventDefault();
                alert(@json(t('يرجى اختيار الموظف من القائمة — اكتب بداية الاسم ثم اضغط على الموظف المطلوب.')));
                const txt = form.querySelector('input[type=text][id^=empSearch]');
                if (txt) txt.focus();
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    setupEmpPicker('empSearch', 'empId', 'empList', 'empClear');
    document.querySelectorAll('[id^="empSearch-"]').forEach(el => {
        const suffix = el.id.replace('empSearch-', '');
        setupEmpPicker('empSearch-' + suffix, 'empId-' + suffix, 'empList-' + suffix, 'empClear-' + suffix);
    });
    setupTitlePicker();
});

// ── اقتراحات عنوان المهمة: عملاء + عناوين سابقة ──
function setupTitlePicker() {
    const input = document.getElementById('taskTitle');
    const list = document.getElementById('titleList');
    if (!input || !list || (!TITLES.length && !CUSTOMERS.length)) return;
    let hiIndex = -1;

    function matches(q) {
        const nq = norm(q).toLowerCase();
        if (nq === '') return [];
        const out = [];
        // 1) العملاء أولاً (بالاسم أو برقم الهاتف)
        const cStarts = [], cContains = [];
        CUSTOMERS.forEach(e => {
            const n = norm(e.n).toLowerCase(), p = norm(e.p).toLowerCase();
            if (n.startsWith(nq) || (p && p.startsWith(nq))) cStarts.push({ kind: 'c', n: e.n, p: e.p });
            else if (n.includes(nq) || (p && p.includes(nq))) cContains.push({ kind: 'c', n: e.n, p: e.p });
        });
        cStarts.concat(cContains).slice(0, 5).forEach(e => out.push(e));
        // 2) ثم العناوين السابقة
        const tStarts = [], tContains = [];
        TITLES.forEach(e => {
            const n = norm(e.t).toLowerCase();
            if (n.startsWith(nq)) tStarts.push({ kind: 't', t: e.t, d: e.d });
            else if (n.includes(nq)) tContains.push({ kind: 't', t: e.t, d: e.d });
        });
        tStarts.concat(tContains).slice(0, 5).forEach(e => out.push(e));
        return out.slice(0, 8);
    }

    function esc(s) { return (s || '').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }

    function render(q) {
        const rows = matches(q);
        hiIndex = -1;
        if (!rows.length) { list.classList.remove('open'); return; }
        list.innerHTML = rows.map((e, i) => {
            if (e.kind === 'c') {
                return '<div class="emp-item" data-i="' + i + '">' +
                    '<div class="emp-name">' + esc(e.n) + '</div>' +
                    (e.p ? '<div class="emp-mail">' + esc(e.p) + '</div>' : '<div class="emp-mail">' + CUSTOMER_TAG + '</div>') +
                '</div>';
            }
            return '<div class="emp-item" data-i="' + i + '">' +
                '<div class="emp-name">' + esc(e.t) + '</div>' +
                (e.d ? '<div class="emp-mail">' + esc(e.d).substring(0, 80) + '</div>' : '') +
            '</div>';
        }).join('');
        list.dataset.rows = JSON.stringify(rows);
        list.classList.add('open');
    }

    function pick(el) {
        const rows = JSON.parse(list.dataset.rows || '[]');
        const row = rows[+el.getAttribute('data-i')];
        if (!row) return;
        const form = input.closest('form');
        const desc = form ? form.querySelector('textarea[name=description]') : null;
        if (row.kind === 'c') {
            input.value = row.n;
            // عبّئ حقل رقم الهاتف تلقائياً إذا كان فارغاً
            const phone = form ? form.querySelector('#customerPhone') : null;
            if (phone && !phone.value.trim() && row.p) phone.value = row.p;
        } else {
            input.value = row.t;
            // عبّئ الوصف تلقائياً إذا كان فارغاً
            if (desc && !desc.value.trim() && row.d) desc.value = row.d;
        }
        list.classList.remove('open');
    }

    input.addEventListener('input', () => render(input.value));
    input.addEventListener('focus', () => render(input.value));
    input.addEventListener('blur', () => setTimeout(() => list.classList.remove('open'), 150));
    input.addEventListener('keydown', (e) => {
        const items = list.querySelectorAll('.emp-item');
        if (!list.classList.contains('open') || !items.length) return;
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            hiIndex = e.key === 'ArrowDown'
                ? (hiIndex + 1) % items.length
                : (hiIndex - 1 + items.length) % items.length;
            items.forEach((it, i) => it.classList.toggle('highlight', i === hiIndex));
            items[hiIndex].scrollIntoView({ block: 'nearest' });
        } else if (e.key === 'Enter' && hiIndex >= 0) {
            e.preventDefault();
            pick(items[hiIndex]);
        } else if (e.key === 'Escape') {
            list.classList.remove('open');
        }
    });
    list.addEventListener('mousedown', (e) => {
        const item = e.target.closest('.emp-item');
        if (item) { e.preventDefault(); pick(item); }
    });
}
</script>
@endif

</body>
</html>