@php
    $safeArabic = function($text) use ($arabic) {
        return $arabic->utf8Glyphs($text, 150, false);
    };
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $safeArabic($voucher_label) }} #{{ str_pad($voucher_number, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        @font-face {
            font-family: 'Cairo';
            font-style: normal;
            font-weight: normal;
            src: url('{{ $font_regular }}') format('truetype');
        }
        @font-face {
            font-family: 'Cairo';
            font-style: normal;
            font-weight: bold;
            src: url('{{ $font_bold }}') format('truetype');
        }

        @page {
            margin: 10mm 15mm 25mm 15mm;
            size: A4 portrait;
        }

        body {
            font-family: 'Cairo', DejaVu Sans, Arial, sans-serif;
            font-size: 18px;
            color: #000000;
            margin: 0;
            padding: 0;
            line-height: 1.3;
            background: #fff;
        }

        .container {
            width: 100%;
        }

        .bold-text {
            font-family: 'Cairo', DejaVu Sans, Arial, sans-serif;
            font-weight: bold;
        }

        /* ── HEADER ── */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }

        .logo {
            height: 65px;
            width: auto;
        }

        /* ── ITEMS TABLE ── */
        .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
            table-layout: fixed;
        }

        .product-table th {
            background-color: #2c2c2c;
            color: #ffffff;
            padding: 8px 5px;
            text-align: center;
            font-size: 16.5px;
            border: 1px solid #000000;
        }

        .product-table td {
            padding: 7px 8px;
            border: 1px solid #000000;
            font-size: 15.5px;
            vertical-align: middle;
            text-align: center;
            background-color: #ffffff;
            color: #000000;
            height: 30px;
        }

        /* Column widths */
        .no-col { width: 5%; }
        .item-col { width: 32%; }
        .qty-col { width: 5%; }
        .desc-col { width: 58%; }

        /* ── ABSOLUTE FOOTER ── */
        .footer-absolute {
            position: absolute;
            bottom: -15px;
            left: 0px;
            right: 0px;
            width: 100%;
        }
    </style>
</head>
<body>
<div class="container">

    {{-- ══ HEADER ══ --}}
    <table class="header-table">
        <tr>
            <!-- Left Logo Info -->
            <td style="width: 35%; text-align: left; vertical-align: top;">
                @if($logo)
                    <img class="logo" src="{{ $logo }}" alt="DC Tech Logo">
                @else
                    <div style="font-size: 22px; font-weight: bold; color: #000;">DC Tech</div>
                @endif
                <div style="font-size: 11px; color: #000; margin-top: 3px; line-height: 1.1;">IT Trade and Services</div>
                <div style="font-size: 10px; color: #000; margin-top: 1px; line-height: 1.1;">ammaralsaadi.dev</div>
            </td>
            <!-- Center Title -->
            <td style="width: 30%; text-align: center; vertical-align: middle; font-size: 28px; color: #000; font-weight: bold;">
                {{ $safeArabic($voucher_label) }}
            </td>
            <!-- Right Company Name -->
            <td style="width: 35%; text-align: right; vertical-align: top; direction: rtl;">
                <div style="font-size: 26px; color: #000; line-height: 1.1; font-weight: bold;">
                    {{ $safeArabic('الابداع الرقمي') }}
                </div>
                <div style="font-size: 13px; color: #000; margin-top: 3px; line-height: 1.2;">
                    {{ $safeArabic('لتجارة وخدمات تكنولوجيا المعلومات') }}
                </div>
            </td>
        </tr>
    </table>

    {{-- Header Divider --}}
    <div style="border-top: 1.5px solid #000; border-bottom: 0.5px solid #000; height: 3px; margin-top: 10px; margin-bottom: 20px;"></div>

    {{-- ══ INFO SECTIONS ══ --}}
    <!-- Customer row -->
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 12px;">
        <tr>
            <td style="border-bottom: 1px dotted #000; text-align: right; padding-bottom: 4px; direction: rtl; font-size: 18px; vertical-align: bottom;">
                {{ $safeArabic($customer_name) }}
            </td>
            <td style="width: 135px; text-align: right; font-size: 18px; padding-left: 5px; padding-bottom: 4px; white-space: nowrap; direction: rtl; vertical-align: bottom; font-weight: bold;">
                {{ $safeArabic('السيد / السادة :') }}
            </td>
        </tr>
    </table>

    <!-- Date & Number row -->
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 12px;">
        <tr>
            <!-- Number on Left -->
            <td style="width: 40%; text-align: left; vertical-align: middle;">
                <span style="font-size: 22px; font-weight: bold; color: #c00;">№</span>
                <span style="font-size: 20px; font-weight: bold; color: #c00; font-family: 'Courier New', Courier, monospace; margin-left: 3px;">
                    {{ str_pad($voucher_number, 5, '0', STR_PAD_LEFT) }}
                </span>
            </td>
            <!-- Date on Right -->
            <td style="width: 60%; text-align: right; padding-bottom: 4px; font-size: 18px; vertical-align: bottom; white-space: nowrap;">
                @if($date)
                    @php
                        // Format date to show DD/MM/YYYY
                        try {
                            $formattedDate = \Carbon\Carbon::parse($date)->format('d/m/Y');
                        } catch (\Exception $e) {
                            $formattedDate = $date;
                        }
                    @endphp
                    {{ $formattedDate }}
                @endif
                &nbsp;
                <span style="font-weight: bold;">{{ $safeArabic('التاريخ :') }}</span>
            </td>
        </tr>
    </table>

    <!-- Description row -->
    <table style="width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 15px;">
        <tr>
            <td style="border-bottom: 1px dotted #000; text-align: right; padding-bottom: 4px; font-size: 18px; vertical-align: bottom; min-height: 25px;">
                @if($description)
                    {{ $safeArabic($description) }}
                @else
                    &nbsp;
                @endif
            </td>
            <td style="width: 95px; text-align: right; font-size: 18px; padding-left: 5px; padding-bottom: 4px; white-space: nowrap; direction: rtl; vertical-align: bottom; font-weight: bold;">
                {{ $safeArabic('الوصف :') }}
            </td>
        </tr>
    </table>

    {{-- Divider line above table --}}
    <div style="border-top: 1px solid #000; margin-bottom: 10px; margin-top: 20px;"></div>

    {{-- ══ ITEMS TABLE ══ --}}
    <table class="product-table">
        <thead>
            <tr>
                <th class="no-col">NO</th>
                <th class="item-col">ITEM</th>
                <th class="qty-col">QTY</th>
                <th class="desc-col">DESCRIPTION</th>
            </tr>
        </thead>
        <tbody>
            @php
                $filledItems = collect($items)->filter(fn($i) => !empty($i['item']) || !empty($i['qty']) || !empty($i['description']));
                $totalRows   = max($filledItems->count(), 14); // Show all items but keep at least 14 rows for pre-printed layout
            @endphp
            @for($i = 0; $i < $totalRows; $i++)
                @php $row = $filledItems->values()->get($i) ?? null; @endphp
                <tr>
                    <td class="no-col">
                        {{ $row ? ($i + 1) : '' }}
                    </td>
                    <td class="item-col">
                        {{ $row && isset($row['item']) ? $safeArabic($row['item']) : '' }}
                    </td>
                    <td class="qty-col">
                        {{ $row && isset($row['qty']) ? $row['qty'] : '' }}
                    </td>
                    <td class="desc-col">
                        {{ $row && isset($row['description']) ? $safeArabic($row['description']) : '' }}
                    </td>
                </tr>
            @endfor
        </tbody>
    </table>

    {{-- ══ SIGNATURES ══ --}}
    <table style="width: 100%; border-collapse: collapse; margin-top: 40px;">
        <tr>
            <!-- Left: Our Name -->
            <td style="width: 45%; text-align: center; vertical-align: top;">
                <div style="font-size: 17px; margin-bottom: 20px; font-weight: bold;">
                    {{ $safeArabic('الاسم') }}
                </div>
                <table style="width: 80%; margin: 0 auto; border-collapse: collapse;">
                    <tr>
                        <td style="border-bottom: 1px dotted #000; height: 30px; vertical-align: bottom; text-align: center; font-size: 17px; padding-bottom: 3px; color: #000;">
                            {!! $our_name ? $safeArabic($our_name) : '&nbsp;' !!}
                        </td>
                    </tr>
                </table>
            </td>
            <!-- Middle Spacer -->
            <td style="width: 10%;"></td>
            <!-- Right: Recipient Name -->
            <td style="width: 45%; text-align: center; vertical-align: top;">
                <div style="font-size: 17px; margin-bottom: 20px; font-weight: bold;">
                    {{ $safeArabic('اسم المستلم / رقم الهاتف') }}
                </div>
                <table style="width: 80%; margin: 0 auto; border-collapse: collapse;">
                    <tr>
                        <td style="border-bottom: 1px dotted #000; height: 30px; vertical-align: bottom; text-align: center; font-size: 17px; padding-bottom: 3px; color: #000;">
                            {!! $recipient_name ? $safeArabic($recipient_name) : '&nbsp;' !!}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- ══ ABSOLUTE FOOTER INFO ══ --}}
    <div class="footer-absolute">
        <hr style="border: none; border-top: 1.5px solid #000; margin-bottom: 8px;">
        <table style="width: 100%; border-collapse: collapse;">
            <!-- Phones -->
            <tr>
                <td colspan="3" style="text-align: center; font-size: 14px; font-weight: bold; padding-bottom: 8px;">
                    0782683333 - 0782603333 - 0782684444 - 0782604444
                </td>
            </tr>
            <!-- Location, Email, Web -->
            <tr>
                <!-- Left location -->
                <td style="width: 35%; text-align: left; font-size: 13px; font-weight: bold;">
                    {{ $safeArabic('شارع وصفي التل مجمع 26') }}
                </td>
                <!-- Center Email -->
                <td style="width: 30%; text-align: center; font-size: 13px; font-weight: bold;">
                    ammar.bzns@outlook.com
                </td>
                <!-- Right Web -->
                <td style="width: 35%; text-align: right; font-size: 13px; font-weight: bold;">
                    ammaralsaadi.dev
                </td>
            </tr>
        </table>
    </div>

</div>

{{-- ══ SECOND PAGE: IMAGES (OPTIONAL) ══ --}}
@if(!empty($images))
    <div style="page-break-before: always; padding-top: 10px;">
        {{-- Header block on second page --}}
        <table class="header-table" style="margin-bottom: 10px;">
            <tr>
                <td style="width: 35%; text-align: left; vertical-align: top;">
                    @if($logo)
                        <img class="logo" src="{{ $logo }}" alt="DC Tech Logo" style="height: 50px;">
                    @endif
                </td>
                <td style="width: 30%; text-align: center; vertical-align: middle; font-size: 20px; color: #000; font-weight: bold;">
                    {{ $safeArabic('مرفق الصور') }}
                </td>
                <td style="width: 35%; text-align: right; vertical-align: top; direction: rtl;">
                    <div style="font-size: 13px; font-weight: bold;">
                        {{ $safeArabic('السند') }} #{{ str_pad($voucher_number, 5, '0', STR_PAD_LEFT) }}
                    </div>
                    <div style="font-size: 12px; color: #666;">
                        {{ $date }}
                    </div>
                </td>
            </tr>
        </table>

        <div style="border-top: 1px solid #000; margin-bottom: 25px;"></div>

        <div style="text-align: center;">
            @foreach($images as $img)
                <div style="display: inline-block; margin: 15px; width: 44%; max-width: 44%; text-align: center; vertical-align: top; border: 1px solid #ddd; padding: 6px; background: #fafafa; border-radius: 8px;">
                    <img src="{{ $img }}" style="width: 100%; height: auto; max-height: 320px; object-fit: contain; border-radius: 4px; display: block;" />
                </div>
            @endforeach
        </div>
    </div>
@endif

</body>
</html>
