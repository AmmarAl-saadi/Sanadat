<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ t('سند') }} #{{ str_pad($voucher->voucher_number, 5, '0', STR_PAD_LEFT) }} – {{ brand() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    @include('partials.theme')

    <style>
        /* ── SHOW PAGE SPECIFIC STYLES ── */
        .main {
            max-width: 900px;
            margin: 20px auto;
            padding: 0 16px;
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

        /* ── VOUCHER HEADER CARD ── */
        .voucher-header {
            background: #fff;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow);
            padding: 28px 32px;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            border-top: 4px solid var(--plum);
        }

        .voucher-header h2 {
            font-size: 1.7rem;
            font-weight: 800;
            color: var(--plum);
        }

        .voucher-header .num {
            font-size: 2rem;
            font-weight: 800;
            color: var(--plum);
        }

        .badge-type {
            display: inline-block;
            background: var(--milk);
            color: var(--plum);
            border-radius: 20px;
            padding: 4px 16px;
            font-size: 0.9rem;
            font-weight: 700;
            margin-top: 4px;
        }

        .btn-reprint {
            background: var(--plum);
            color: var(--milk);
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-reprint:focus { outline: 2px solid var(--plum); outline-offset: 2px; }

        /* ── SECTION CARDS ── */
        .card {
            background: #fff;
            border-radius: 16px;
            box-shadow: var(--shadow);
            padding: 24px 28px;
            margin-bottom: 18px;
        }

        .card-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--plum);
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 1.5px solid var(--border);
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
            color: var(--text-light);
            letter-spacing: normal;
            margin-bottom: 4px;
            display: block;
        }

        .info-item value {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text);
            display: block;
        }

        /* ── ITEMS TABLE ── */
        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table th {
            background: var(--milk);
            color: var(--plum);
            font-size: 0.82rem;
            font-weight: 700;
            padding: 10px 14px;
            text-align: start;
            border-bottom: 2px solid var(--border);
        }

        .items-table td {
            padding: 10px 14px;
            font-size: 0.9rem;
            color: var(--text);
            border-bottom: 1px solid var(--border);
        }

        .items-table tr:last-child td { border-bottom: none; }

        /* ── IMAGES ── */
        .images-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 14px;
        }

        .image-item {
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid var(--border);
            position: relative;
            aspect-ratio: 1;
            cursor: pointer;
        }

        .image-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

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
            color: var(--text-light);
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .main { padding: 0 14px; margin: 18px auto; }
            .voucher-header { padding: 18px 16px; }
            .voucher-header h2 { font-size: 1.4rem; }
            .voucher-header .num { font-size: 1.6rem; }
            .card { padding: 16px 14px; }
        }
        @media (max-width: 680px) {
            .info-grid { grid-template-columns: 1fr; }
            .voucher-header { flex-direction: column; text-align: center; }
            .btn-reprint { margin-top: 8px; width: 100%; text-align: center; }
            .images-grid { grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 10px; }
        }
    </style>
</head>
<body>

@include('partials.nav')

<div class="main">

    <a href="{{ route('voucher.history') }}" class="back-link">{{ t('← العودة لسنداتي') }}</a>

    {{-- Voucher Header --}}
    <div class="voucher-header">
        <div>
            <h2>{{ $voucherTypes[$voucher->voucher_type] ?? t('سند') }}</h2>
            <div class="badge-type">{{ $voucher->customer_name }}</div>
        </div>
        <div style="text-align:center;">
            <div class="num">#{{ str_pad($voucher->voucher_number, 5, '0', STR_PAD_LEFT) }}</div>
            <div style="font-size:.85rem;color:var(--text-muted);">{{ $voucher->date ? $voucher->date->format('d/m/Y') : '—' }}</div>
            @if($voucher->date)
                <div style="font-size:.78rem;color:var(--text-light);margin-top:2px;">{{ $voucher->created_at ? $voucher->created_at->format('H:i') : '' }}</div>
            @endif
        </div>
        <a href="{{ route('voucher.reprint', $voucher) }}" class="btn-reprint" target="_blank">
            {{ t('طباعة PDF') }}
        </a>
    </div>

    {{-- Voucher Info --}}
    <div class="card">
        <div class="card-title">{{ t('بيانات السند') }}</div>
        <div class="info-grid">
            <div class="info-item">
                <label>{{ t('العميل / السيد السادة') }}</label>
                <value>{{ $voucher->customer_name }}</value>
            </div>
            @php
                $displayDateTime = $voucher->date
                    ? $voucher->date->format('d/m/Y') . ($voucher->created_at ? ' ' . $voucher->created_at->format('H:i') : '')
                    : '—';
            @endphp
            <div class="info-item">
                <label>{{ t('التاريخ / الوقت') }}</label>
                <value>{{ $displayDateTime }}</value>
            </div>
            <div class="info-item">
                <label>{{ t('نوع السند') }}</label>
                <value>{{ $voucherTypes[$voucher->voucher_type] ?? $voucher->voucher_type }}</value>
            </div>
            <div class="info-item">
                <label>{{ t('رقم السند') }}</label>
                <value>#{{ str_pad($voucher->voucher_number, 5, '0', STR_PAD_LEFT) }}</value>
            </div>
            @if($voucher->recipient_name)
            <div class="info-item">
                <label>{{ t('اسم المستلم') }}</label>
                <value>{{ $voucher->recipient_name }}</value>
            </div>
            @endif
            @if($voucher->our_name)
            <div class="info-item">
                <label>{{ t('الاسم (المسلّم)') }}</label>
                <value>{{ $voucher->our_name }}</value>
            </div>
            @endif
            @if($voucher->description)
            <div class="info-item" style="grid-column: 1 / -1;">
                <label>{{ t('الوصف') }}</label>
                <value>{{ $voucher->description }}</value>
            </div>
            @endif
        </div>
    </div>

    {{-- Items --}}
    @if($voucher->items->isNotEmpty())
    <div class="card">
        <div class="card-title">{{ t('تفاصيل القطع / الأصناف') }}</div>
        <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
            <table class="items-table" style="min-width: 500px;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ t('الصنف') }}</th>
                        <th>{{ t('الكمية') }}</th>
                        <th>{{ t('الوصف') }}</th>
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
            {{ t('الصور المرفقة') }}
            @if($voucher->images->isNotEmpty())
                <span style="font-size:.78rem;color:var(--text-light);font-weight:500;"> {{ t('(:count صور)', ['count' => $voucher->images->count()]) }}</span>
            @endif
        </div>

        @if($voucher->images->isEmpty())
            <div class="empty-images">{{ t('لا توجد صور مرفقة مع هذا السند.') }}</div>
        @else
            <div class="images-grid">
                @foreach($voucher->images as $image)
                    <div class="image-item" onclick="openLightbox('{{ asset($image->path) }}')">
                        <img src="{{ asset($image->path) }}"
                             alt="{{ $image->original_name ?? t('صورة السند') }}"
                             loading="lazy">
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>

 {{-- Lightbox --}}
<div class="lightbox" id="lightbox" onclick="closeLightbox()">
    <button class="lightbox-close" onclick="closeLightbox()">×</button>
    <img id="lightboxImg" src="" alt="{{ t('صورة مكبرة') }}">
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