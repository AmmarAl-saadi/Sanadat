<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ t('نظام إصدار سندات الصيانة') }}">
    <title>{{ t('إصدار السندات') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    @include('partials.theme')
</head>
<body>

@if(auth()->check())
    @include('partials.nav', ['active' => 'voucher.index'])
@endif

<!-- Spinner Overlay -->
<div class="spinner-overlay" id="spinnerOverlay">
    <div class="spinner"></div>
    <div class="spinner-text">{{ t('جارٍ إنشاء ملف PDF…') }}</div>
</div>

@php
    $isEdit = isset($voucher);
    $actionUrl = $isEdit ? route('voucher.update', $voucher) : route('voucher.generate');
@endphp

<div class="main">
    <header class="page-header">
        <h1 class="page-title">{{ $isEdit ? t('تعديل السند') : t('إصدار سند جديد') }}</h1>
        <p class="page-subtitle">{{ $isEdit ? t('تعديل بيانات السند رقم #:number', ['number' => str_pad($voucher->voucher_number, 5, '0', STR_PAD_LEFT)]) : t('املأ البيانات أدناه لإنشاء سند جديد') }}</p>
    </header>

    <form id="voucherForm" action="{{ $actionUrl }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- ─── Voucher Info ─── --}}
        <div class="card">
            <div class="card-title">{{ $isEdit ? t('تعديل بيانات السند') : t('بيانات السند') }}</div>
            <div class="form-row three">
                <div class="form-group">
                    <label>{{ t('اسم العميل *') }}</label>
                    <div class="cust-wrap">
                        <input type="text"
                               name="customer_name"
                               id="customer_name"
                               placeholder="{{ t('اسم العميل — اكتب اسماً جديداً أو اختر من القائمة') }}"
                               value="{{ old('customer_name', $isEdit ? $voucher->customer_name : '') }}"
                               required
                               autocomplete="off"
                               role="combobox"
                               aria-expanded="false"
                               aria-autocomplete="list"
                               aria-controls="customerDrop">
                        <div class="cust-drop" id="customerDrop" role="listbox" style="display:none;">
                            <div class="cust-drop-head">{{ t('عملاء مسجلون — اختر أو اكتب اسماً جديداً') }}</div>
                            <div class="cust-drop-list" id="customerDropList"></div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>{{ t('رقم السند') }}</label>
                    <input type="number"
                           name="voucher_number"
                           id="voucher_number"
                           value="{{ $isEdit ? $voucher->voucher_number : $nextNumber }}"
                           min="1"
                           readonly
                           required>
                </div>
                <div class="form-group">
                    <label>{{ t('التاريخ') }}</label>
                    <input type="date"
                           name="date"
                           id="date"
                           value="{{ old('date', $isEdit ? ($voucher->date ? $voucher->date->format('Y-m-d') : '') : now()->format('Y-m-d')) }}">
                </div>
            </div>

            {{-- Voucher Type --}}
            <div class="form-group" style="margin-bottom:18px">
                <label>{{ t('نوع السند *') }}</label>
                <div class="type-selector">
                    <input type="radio" class="type-option" name="voucher_type" id="type_visit" value="visit"
                           {{ (old('voucher_type', $isEdit ? $voucher->voucher_type : '') === 'visit') ? 'checked' : '' }} required>
                    <label class="type-label" for="type_visit">
                        <span class="check-icon"></span>
                        <span class="type-text">{{ t('سند صيانة') }}</span>
                    </label>

                    <input type="radio" class="type-option" name="voucher_type" id="type_delivery" value="delivery"
                           {{ (old('voucher_type', $isEdit ? $voucher->voucher_type : '') === 'delivery') ? 'checked' : '' }}>
                    <label class="type-label" for="type_delivery">
                        <span class="check-icon"></span>
                        <span class="type-text">{{ t('سند تسليم') }}</span>
                    </label>

                    <input type="radio" class="type-option" name="voucher_type" id="type_receive" value="receive"
                           {{ (old('voucher_type', $isEdit ? $voucher->voucher_type : '') === 'receive') ? 'checked' : '' }}>
                    <label class="type-label" for="type_receive">
                        <span class="check-icon"></span>
                        <span class="type-text">{{ t('سند استلام') }}</span>
                    </label>

                    <input type="radio" class="type-option" name="voucher_type" id="type_inspection" value="inspection"
                           {{ (old('voucher_type', $isEdit ? $voucher->voucher_type : '') === 'inspection') ? 'checked' : '' }}>
                    <label class="type-label" for="type_inspection">
                        <span class="check-icon"></span>
                        <span class="type-text">{{ t('كشف موقع') }}</span>
                    </label>
                </div>
            </div>

            {{-- Description --}}
            <div class="form-group">
                <label>{{ t('الوصف') }}</label>
                <textarea name="description"
                          id="description"
                          placeholder="{{ t('اكتب وصف السند هنا…') }}">{{ old('description', $isEdit ? $voucher->description : '') }}</textarea>
            </div>
        </div>

        {{-- ─── Items Table ─── --}}
        <div class="card">
            <div class="card-title">{{ t('تفاصيل القطع / الأصناف') }}</div>
            <div class="items-table-wrap">
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>{{ t('الرقم') }}</th>
                            <th>{{ t('القطعة') }}</th>
                            <th>{{ t('الكمية') }}</th>
                            <th>{{ t('الوصف') }}</th>
                            <th style="width:40px"></th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody">
                        @if($isEdit && $voucher->items->isNotEmpty())
                            @foreach($voucher->items as $index => $item)
                                <tr>
                                    <td class="no-cell">{{ $index + 1 }}</td>
                                    <td><input type="text" name="items[{{ $index }}][item]" value="{{ $item->item }}" placeholder="{{ t('اسم القطعة') }}"></td>
                                    <td style="width:80px"><input type="text" name="items[{{ $index }}][qty]" value="{{ $item->qty }}" placeholder="{{ t('الكمية') }}"></td>
                                    <td><input type="text" name="items[{{ $index }}][description]" value="{{ $item->description }}" placeholder="{{ t('الوصف') }}"></td>
                                    <td style="width:40px"><button type="button" class="remove-btn" onclick="removeRow(this)" title="{{ t('حذف') }}">×</button></td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td class="no-cell">1</td>
                                <td><input type="text" name="items[0][item]" placeholder="{{ t('اسم القطعة') }}"></td>
                                <td style="width:80px"><input type="text" name="items[0][qty]" placeholder="{{ t('الكمية') }}"></td>
                                <td><input type="text" name="items[0][description]" placeholder="{{ t('الوصف') }}"></td>
                                <td style="width:40px"><button type="button" class="remove-btn" onclick="removeRow(this)" title="{{ t('حذف') }}">×</button></td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <button type="button" class="btn btn-add" id="addRowBtn">{{ t('+ إضافة صف جديد') }}</button>
        </div>

        {{-- ─── Signatures ─── --}}
        <div class="card">
            <div class="card-title">{{ t('التوقيعات') }}</div>
            <div class="form-row">
                <div class="form-group">
                    <label>{{ t('اسم المستلم / رقم الهاتف') }}</label>
                    <input type="text"
                           name="recipient_name"
                           id="recipient_name"
                           placeholder="{{ t('اسم المستلم أو رقم الهاتف') }}"
                           value="{{ old('recipient_name', $isEdit ? $voucher->recipient_name : '') }}">
                </div>
                <div class="form-group">
                    <label>{{ t('اسم المسلّم') }}</label>
                    <input type="text"
                           name="our_name"
                           id="our_name"
                           placeholder="{{ t('اسم الموظف المسلّم') }}"
                           value="{{ old('our_name', $isEdit ? $voucher->our_name : '') }}">
                </div>
            </div>
        </div>

        {{-- ─── Images Upload ─── --}}
        <div class="card">
            <div class="card-title">{{ t('الصور (اختياري)') }}</div>
            <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:14px;">{{ t('يمكنك إضافة صور من الجهاز أو تصوير مباشر — الصور تظهر في سجل السند فقط ولا تُطبع على الـ PDF') }}</p>

            {{-- Current Images (Edit Mode) --}}
            @if($isEdit && $voucher->images->isNotEmpty())
                <div class="current-images">
                    <label>{{ t('الصور الحالية (حدد للحذف):') }}</label>
                    <div class="current-images-grid">
                        @foreach($voucher->images as $image)
                            <label class="current-image-item">
                                <input type="checkbox" name="delete_images[]" value="{{ $image->id }}">
                                <img src="{{ asset($image->path) }}" alt="{{ t('صورة السند') }}">
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Image Options --}}
            <div class="image-options">
                <button type="button" class="image-option-btn" onclick="openCameraInput()">
                    <span>{{ t('تصوير مباشر (كاميرا)') }}</span>
                </button>
                <button type="button" class="image-option-btn" onclick="openGalleryInput()">
                    <span>{{ t('البوم الصور (المعرض)') }}</span>
                </button>
            </div>

            {{-- Drop Zone --}}
            <div class="image-drop-zone" id="imageDropZone" onclick="document.getElementById('imageInput').click()">
                {{ t('أو اسحب وأفلت الصور هنا (للكمبيوتر)') }}
            </div>

            {{-- Hidden File Input --}}
            <input type="file" id="imageInput" multiple accept="image/*" style="display:none;" onchange="previewImages(event)">

            {{-- Previews --}}
            <div class="image-previews" id="imagePreviews"></div>
        </div>

        {{-- ─── Submit ─── --}}
        <div class="card" style="background:transparent;box-shadow:none;padding:0;">
            <button type="submit" class="btn btn-submit" id="generateBtn">
                {{ $isEdit ? t('حفظ التعديلات وتحديث السند') : t('إصدار السند وإنشاء PDF') }}
            </button>
        </div>
    </form>
</div>

<!-- Desktop Camera Modal -->
<div class="camera-modal" id="desktopCameraModal">
    <div class="camera-modal-content">
        <h3>{{ t('التقاط صورة مباشرة') }}</h3>
        <video id="cameraVideo" autoplay playsinline></video>
        <canvas id="cameraCanvas" style="display: none;"></canvas>
        <div class="camera-modal-actions">
            <button type="button" class="btn-capture" onclick="captureDesktopPhoto()">{{ t('التقط صورة') }}</button>
            <button type="button" class="btn-cancel" onclick="closeDesktopCamera()">{{ t('إلغاء') }}</button>
        </div>
    </div>
</div>

@include('partials.voucher-form-scripts')
</body>
</html>