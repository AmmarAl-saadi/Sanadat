<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سند #{{ str_pad($voucher->voucher_number, 5, '0', STR_PAD_LEFT) }} – سنداتي</title>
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

        /* ── NAV ── */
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

        .nav-brand {
            font-size: 1.4rem;
            font-weight: 800;
            color: #fff;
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

        .nav-links a:hover { background: rgba(255,255,255,0.1); color: #fff; }

        .nav-links a.active {
            color: #fff !important;
            background: rgba(255,255,255,0.12) !important;
        }

        .nav-user { display: flex; align-items: center; gap: 12px; }
        .nav-user span { color: #c7d2e7; font-weight: 600; font-size: 0.9rem; white-space: nowrap; }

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
            white-space: nowrap;
            transition: background .2s;
        }
        .btn-logout:hover { background: rgba(239,68,68,.28); }

        /* ── MAIN ── */
        .main {
            max-width: 900px;
            margin: 20px auto;
            padding: 0 16px;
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

        /* ── VOUCHER HEADER CARD ── */
        .voucher-header {
            background: linear-gradient(135deg, #4f6ef7 0%, #8b5cf6 100%);
            border-radius: 18px;
            padding: 28px 32px;
            color: #fff;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .voucher-header h2 {
            font-size: 1.7rem;
            font-weight: 800;
        }

        .voucher-header .num {
            font-size: 2rem;
            font-weight: 800;
            opacity: 0.9;
        }

        .badge-type {
            display: inline-block;
            background: rgba(255,255,255,.25);
            border-radius: 20px;
            padding: 4px 16px;
            font-size: 0.9rem;
            font-weight: 700;
            margin-top: 4px;
        }

        .btn-reprint {
            background: rgba(255,255,255,.2);
            color: #fff;
            border: 2px solid rgba(255,255,255,.5);
            border-radius: 12px;
            padding: 10px 20px;
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background .2s;
        }

        .btn-reprint:hover { background: rgba(255,255,255,.35); }

        /* ── SECTION CARDS ── */
        .card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(60,80,180,.07);
            padding: 24px 28px;
            margin-bottom: 18px;
        }

        .card-title {
            font-size: 1rem;
            font-weight: 700;
            color: #4f6ef7;
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 1.5px solid #e8ecf5;
        }

        /* ── INFO GRID ── */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px 24px;
        }

        .info-item label {
            font-size: 0.78rem;
            font-weight: 700;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-bottom: 4px;
            display: block;
        }

        .info-item value {
            font-size: 1rem;
            font-weight: 600;
            color: #1e2a4a;
            display: block;
        }

        /* ── ITEMS TABLE ── */
        table { width: 100%; border-collapse: collapse; }

        thead th {
            background: #f8f9ff;
            color: #4f6ef7;
            font-size: 0.82rem;
            font-weight: 700;
            padding: 10px 14px;
            text-align: right;
            border-bottom: 2px solid #e8ecf5;
        }

        tbody tr { border-bottom: 1px solid #f0f2f8; }
        tbody tr:last-child { border-bottom: none; }

        tbody td {
            padding: 10px 14px;
            font-size: 0.9rem;
            color: #374151;
        }

        /* ── IMAGES ── */
        .images-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 14px;
        }

        .image-item {
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid #e8ecf5;
            position: relative;
            aspect-ratio: 1;
            cursor: pointer;
        }

        .image-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .2s;
        }

        .image-item:hover img { transform: scale(1.04); }

        /* ── LIGHTBOX ── */
        .lightbox {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.88);
            z-index: 999;
            align-items: center;
            justify-content: center;
        }

        .lightbox.active { display: flex; }

        .lightbox img {
            max-width: 90vw;
            max-height: 88vh;
            border-radius: 12px;
            box-shadow: 0 0 60px rgba(0,0,0,.5);
        }

        .lightbox-close {
            position: fixed;
            top: 20px;
            left: 20px;
            background: rgba(255,255,255,.2);
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-images {
            text-align: center;
            padding: 32px;
            color: #9ca3af;
            font-size: 0.9rem;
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
            .info-grid { grid-template-columns: 1fr; }
            .voucher-header { flex-direction: column; text-align: center; }
            .btn-reprint { margin-top: 8px; width: 100%; text-align: center; }
        }
    </style>
</head>
<body>

<nav>
    @if(auth()->user()->isAdmin())
        <div class="nav-brand" style="font-size: 1.4rem; font-weight: 800; color: #fff;">سنداتي | <span style="background: linear-gradient(135deg, #60a5fa, #a78bfa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">لوحة المدير</span></div>
    @else
        <div class="nav-brand">سنداتي</div>
    @endif
    <div class="nav-links">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('voucher.index') }}">سند جديد</a>
            <a href="{{ route('voucher.history') }}">سنداتي</a>
            <a href="{{ route('tasks.index') }}">المهام</a>
            <a href="{{ route('admin.vouchers') }}">السندات العامة</a>
            <a href="{{ route('admin.dashboard') }}">المستخدمين</a>
        @else
            <a href="{{ route('voucher.index') }}">سند جديد</a>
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
    </div>
</nav>

<div class="main">

    <a href="{{ route('voucher.history') }}" class="back-link">← العودة لسنداتي</a>

    {{-- Voucher Header --}}
    <div class="voucher-header">
        <div>
            <h2>{{ $voucherTypes[$voucher->voucher_type] ?? 'سند' }}</h2>
            <div class="badge-type">{{ $voucher->customer_name }}</div>
        </div>
        <div style="text-align:center;">
            <div class="num">#{{ str_pad($voucher->voucher_number, 5, '0', STR_PAD_LEFT) }}</div>
            <div style="font-size:.85rem;opacity:.8;">{{ $voucher->date ? $voucher->date->format('d/m/Y') : '—' }}</div>
            @if($voucher->date)
                <div style="font-size:.78rem;opacity:.7;margin-top:2px;">{{ $voucher->created_at ? $voucher->created_at->format('H:i') : '' }}</div>
            @endif
        </div>
        <a href="{{ route('voucher.reprint', $voucher) }}" class="btn-reprint" target="_blank">
            طباعة PDF
        </a>
    </div>

    {{-- Voucher Info --}}
    <div class="card">
        <div class="card-title">بيانات السند</div>
        <div class="info-grid">
            <div class="info-item">
                <label>العميل / السيد السادة</label>
                <value>{{ $voucher->customer_name }}</value>
            </div>
            @php
                $displayDateTime = $voucher->date
                    ? $voucher->date->format('d/m/Y') . ($voucher->created_at ? ' ' . $voucher->created_at->format('H:i') : '')
                    : '—';
            @endphp
            <div class="info-item">
                <label>التاريخ / الوقت</label>
                <value>{{ $displayDateTime }}</value>
            </div>
            <div class="info-item">
                <label>نوع السند</label>
                <value>{{ $voucherTypes[$voucher->voucher_type] ?? $voucher->voucher_type }}</value>
            </div>
            <div class="info-item">
                <label>رقم السند</label>
                <value>#{{ str_pad($voucher->voucher_number, 5, '0', STR_PAD_LEFT) }}</value>
            </div>
            @if($voucher->recipient_name)
            <div class="info-item">
                <label>اسم المستلم</label>
                <value>{{ $voucher->recipient_name }}</value>
            </div>
            @endif
            @if($voucher->our_name)
            <div class="info-item">
                <label>الاسم (المسلّم)</label>
                <value>{{ $voucher->our_name }}</value>
            </div>
            @endif
            @if($voucher->description)
            <div class="info-item" style="grid-column: 1 / -1;">
                <label>الوصف</label>
                <value>{{ $voucher->description }}</value>
            </div>
            @endif
        </div>
    </div>

    {{-- Items --}}
    @if($voucher->items->isNotEmpty())
    <div class="card">
        <div class="card-title">تفاصيل القطع / الأصناف</div>
        <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
            <table style="min-width: 500px;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الصنف</th>
                        <th>الكمية</th>
                        <th>الوصف</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($voucher->items as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item->item }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>{{ $item->description }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Images --}}
    <div class="card">
        <div class="card-title">
            الصور المرفقة
            @if($voucher->images->isNotEmpty())
                <span style="font-size:.78rem;color:#9ca3af;font-weight:500;"> ({{ $voucher->images->count() }} صور)</span>
            @endif
        </div>

        @if($voucher->images->isEmpty())
            <div class="empty-images">لا توجد صور مرفقة مع هذا السند.</div>
        @else
            <div class="images-grid">
                @foreach($voucher->images as $image)
                    <div class="image-item" onclick="openLightbox('{{ asset($image->path) }}')">
                        <img src="{{ asset($image->path) }}"
                             alt="{{ $image->original_name ?? 'صورة السند' }}"
                             loading="lazy">
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>

{{-- Lightbox --}}
<div class="lightbox" id="lightbox" onclick="closeLightbox()">
    <button class="lightbox-close" onclick="closeLightbox()">✕</button>
    <img id="lightboxImg" src="" alt="صورة مكبرة">
</div>

<script>
function openLightbox(src) {
    document.getElementById('lightboxImg').src = src;
    document.getElementById('lightbox').classList.add('active');
}

function closeLightbox() {
    document.getElementById('lightbox').classList.remove('active');
    document.getElementById('lightboxImg').src = '';
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeLightbox();
});
</script>

</body>
</html>
