{{-- Master Theme: Burgundy & Cream — shared across all sites --}}
{{-- Typography: Plus Jakarta Sans (Latin/English) + Cairo (Arabic), weights 400–800 --}}
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
        /* ── Master brand: Burgundy ── */
        --brand-900: #3D0012;
        --brand-800: #52001A;
        --brand-700: #66001F;
        --brand-600: #7F0A2B;
        --brand-500: #9A1B3D;
        --brand-100: #F5D9E0;
        --brand-50:  #FBEFF2;

        /* Legacy token names kept so existing markup keeps working */
        --plum: var(--brand-700);
        --plum-light: var(--brand-600);
        --plum-lighter: var(--brand-500);
        --plum-hover: var(--brand-800);
        --plum-bg: var(--brand-900);

        /* ── Master neutral: Cream ── */
        --milk: #FEFCEF;
        --milk-dark: #F8F3E2;
        --milk-darker: #E9E0CE;

        --text: #2B1B21;
        --text-muted: #6E5A60;
        --text-light: #7D6B71;

        --border: #E9E0CE;
        --border-dark: #D8CBB4;

        --success: #1B7F5B;
        --success-bg: #E3F5EC;
        --danger: #C0392B;
        --danger-bg: #FDECEA;
        --warning: #B26A00;
        --warning-bg: #FDF1D8;
        --info: #2F5D8A;
        --info-bg: #E7F0F8;

        --radius: 10px;
        --radius-lg: 14px;
        --radius-xl: 18px;
        --shadow: 0 2px 16px rgba(61, 0, 18, 0.08);
        --shadow-lg: 0 4px 24px rgba(61, 0, 18, 0.12);
    }

    body {
        font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: var(--milk);
        color: var(--text);
        min-height: 100vh;
    }

    /* ── NAV ── */
    nav {
        background: var(--plum);
        padding: 0 32px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: var(--shadow);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .nav-brand {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--milk);
        line-height: 1.25;
    }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .nav-links a {
        color: rgba(254,252,239,0.7);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 6px 14px;
        border-radius: 8px;
        white-space: nowrap;
    }

    .nav-links a.active {
        color: var(--milk) !important;
        background: rgba(255,255,255,.12) !important;
    }

    .nav-user {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .nav-user span {
        color: rgba(254,252,239,0.8);
        font-weight: 600;
        font-size: 0.9rem;
    }

    .btn-logout {
        background: rgba(239,68,68,.15);
        color: #fca5a5;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-logout:focus-visible { outline: 2px solid var(--milk); outline-offset: 2px; }

    /* ── LANGUAGE SWITCHER ── */
    .lang-switch {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .lang-switch a {
        color: rgba(254,252,239,0.7);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.82rem;
        padding: 4px 10px;
        border-radius: 7px;
        white-space: nowrap;
    }

    .lang-switch a.active {
        color: var(--milk);
        background: rgba(255,255,255,.12);
    }

    .lang-switch a:focus-visible { outline: 2px solid var(--milk); outline-offset: 2px; }

    .lang-switch-light a { color: var(--text-muted); }
    .lang-switch-light a.active { color: var(--plum); background: var(--milk-dark); }
    .lang-switch-light a:focus-visible { outline: 2px solid var(--plum); outline-offset: 2px; }

    /* ── MAIN ── */
    .main {
        max-width: 900px;
        margin: 0 auto;
        padding: 32px 24px 60px;
    }

    .page-header {
        margin-bottom: 28px;
    }

    .page-title {
        font-size: 1.9rem;
        font-weight: 800;
        color: var(--plum);
        margin-bottom: 6px;
    }

    .page-subtitle {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    /* ── CARD ── */
    .card {
        background: #fff;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow);
        padding: 30px;
        margin-bottom: 24px;
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--plum);
        margin-bottom: 22px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border);
    }

    /* ── FORM GRID ── */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-bottom: 18px;
    }

    .form-row.three {
        grid-template-columns: 1fr 1fr 1fr;
    }

    .form-row.full {
        grid-template-columns: 1fr;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-group label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        min-width: 0;
        background: #fff;
        border: 2px solid var(--border);
        border-radius: var(--radius);
        color: var(--text);
        font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 0.95rem;
        padding: 10px 14px;
        outline: none;
        transition: border-color .2s;
    }

    .form-group input[type="checkbox"],
    .form-group input[type="radio"] {
        width: auto;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        border-color: var(--plum);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    .form-group input[readonly] {
        background: var(--milk);
        color: var(--text-light);
    }

    /* ── CUSTOMER AUTOCOMPLETE ── */
    .cust-wrap { position: relative; width: 100%; }
    .cust-wrap input { width: 100%; }

    .cust-drop {
        position: absolute;
        top: calc(100% + 6px);
        right: 0; left: 0;
        background: #fff;
        border: 1.5px solid var(--border);
        border-radius: 12px;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        z-index: 60;
        max-height: 264px;
        display: flex;
        flex-direction: column;
    }

    .cust-drop-head {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-muted);
        background: var(--milk);
        border-bottom: 1px solid var(--border);
        padding: 10px 14px;
        line-height: 1.7;
    }

    .cust-drop-list {
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: var(--border-dark) transparent;
    }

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
        font-size: 0.92rem;
        font-weight: 600;
        color: var(--text);
        cursor: pointer;
        transition: background .12s;
    }

    .cust-item:last-child { border-bottom: none; }
    .cust-item.active { background: var(--milk); }

    .cust-item .cust-name { flex: 1; }

    .cust-empty {
        padding: 14px;
        text-align: center;
        font-size: 0.85rem;
        color: var(--text-light);
    }

    /* ── VOUCHER TYPE SELECTOR ── */
    .type-selector {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .type-option { display: none; }

    .type-label {
        flex: 1;
        min-width: 150px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 14px 18px;
        border: 2px solid var(--border);
        border-radius: 10px;
        cursor: pointer;
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-muted);
        transition: all .2s;
        background: #fff;
    }

    .type-label .check-icon {
        width: 22px;
        height: 22px;
        border: 2px solid var(--border-dark);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        transition: all .2s;
        flex-shrink: 0;
    }

    .type-option:checked + .type-label {
        border-color: var(--plum);
        color: var(--plum);
        background: var(--milk);
    }

    .type-option:checked + .type-label .check-icon {
        background: var(--plum);
        border-color: var(--plum);
        color: var(--milk);
    }

    .type-option:checked + .type-label .check-icon::after { content: '✓'; }

    .type-label .type-text { font-weight: 600; }

    /* ── ITEMS TABLE ── */
    .items-table-wrap { overflow-x: auto; margin-top: 6px; }

    .items-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.88rem;
    }

    .items-table th {
        background: var(--milk);
        border: 1px solid var(--border);
        padding: 10px 12px;
        color: var(--plum);
        font-weight: 700;
        white-space: nowrap;
    }

    .items-table td {
        border: 1px solid var(--border);
        padding: 8px;
        background: #fff;
    }

    .items-table td input {
        background: transparent;
        border: none;
        color: var(--text);
        font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 0.88rem;
        width: 100%;
        outline: none;
        padding: 4px 6px;
    }

    .items-table td input:focus {
        background: var(--milk);
        border-radius: 4px;
    }

    .items-table .no-cell {
        text-align: center;
        color: var(--text-muted);
        font-weight: 700;
        width: 42px;
    }

    .items-table .remove-btn {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--text-light);
        font-size: 1rem;
        padding: 4px 8px;
        border-radius: 4px;
        transition: background .15s, color .15s;
    }

    /* ── BUTTONS ── */
    .btn {
        font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 700;
        font-size: 1rem;
        border: none;
        cursor: pointer;
        border-radius: var(--radius);
        padding: 12px 26px;
        transition: all .2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-add {
        background: #fff;
        color: var(--plum);
        border: 2px dashed var(--border-dark);
        margin-top: 12px;
    }

    .btn-submit {
        background: var(--plum);
        color: var(--milk);
        width: 100%;
        justify-content: center;
        font-size: 1.1rem;
        padding: 15px;
        margin-top: 8px;
    }

    .btn-submit:focus { outline: 2px solid var(--plum); outline-offset: 2px; }

    /* ── ALERTS ── */
    .alert-success,
    .alert-error {
        border-radius: var(--radius);
        padding: 12px 16px;
        margin-bottom: 20px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .alert-success {
        background: var(--success-bg);
        border: 1px solid #6ee7b7;
        color: #047857;
    }

    .alert-error {
        background: var(--danger-bg);
        border: 1px solid #fecaca;
        color: #b91c1c;
    }

    /* ── DIVIDER ── */
    .divider {
        border: none;
        border-top: 1px solid var(--border);
        margin: 24px 0;
    }

    /* ── SPINNER OVERLAY ── */
    .spinner-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(254,252,239,.95);
        z-index: 999;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 16px;
    }

    .spinner-overlay.active { display: flex; }

    .spinner {
        width: 56px;
        height: 56px;
        border: 5px solid var(--border);
        border-top-color: var(--plum);
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin { to { transform: rotate(360deg); } }

    .spinner-text { color: var(--text); font-size: 1rem; }

    /* ── IMAGE UPLOAD ── */
    .image-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 14px;
    }

    .image-option-btn {
        border: 2px solid var(--border);
        background: #fff;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        cursor: pointer;
        font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 700;
        color: var(--plum);
        transition: all 0.2s;
    }

    .image-option-btn:focus { outline: 2px solid var(--plum); outline-offset: 2px; }

    .image-drop-zone {
        border: 2px dashed var(--border-dark);
        border-radius: 14px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: border-color .2s, background .2s;
        background: var(--milk);
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    .image-drop-zone.dragover {
        border-color: var(--plum);
        background: var(--milk-dark);
    }

    .image-previews {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 16px;
    }

    .image-preview {
        position: relative;
        width: 100px;
        height: 100px;
        flex-shrink: 0;
    }

    .image-preview img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 10px;
        border: 2px solid var(--border);
    }

    .image-preview .remove-btn {
        position: absolute;
        top: -8px;
        inset-inline-end: -8px;
        background: var(--danger);
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 22px;
        height: 22px;
        cursor: pointer;
        font-size: 12px;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* ── CURRENT IMAGES (EDIT MODE) ── */
    .current-images { margin-bottom: 18px; }

    .current-images label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
        display: block;
        margin-bottom: 8px;
    }

    .current-images-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .current-image-item {
        position: relative;
        width: 100px;
        height: 100px;
        cursor: pointer;
        display: block;
    }

    .current-image-item img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 10px;
        border: 2px solid var(--border);
    }

    .current-image-item input[type="checkbox"] {
        position: absolute;
        top: 4px;
        inset-inline-end: 4px;
        z-index: 10;
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    /* ── DESKTOP CAMERA MODAL ── */
    .camera-modal {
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
    }

    .camera-modal.active { display: flex; }

    .camera-modal-content {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        width: 100%;
        max-width: 500px;
        text-align: center;
        position: relative;
        box-shadow: var(--shadow-lg);
    }

    .camera-modal-content h3 {
        font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        margin-bottom: 12px;
        color: var(--plum);
    }

    .camera-modal-content video {
        width: 100%;
        max-height: 350px;
        background: #000;
        border-radius: 10px;
        transform: scaleX(-1);
    }

    .camera-modal-actions {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin-top: 15px;
    }

    .camera-modal-actions .btn-capture {
        background: var(--plum);
        color: var(--milk);
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: bold;
        cursor: pointer;
    }

    .camera-modal-actions .btn-cancel {
        background: var(--danger);
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: bold;
        cursor: pointer;
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 768px) {
        nav {
            flex-direction: row;
            flex-wrap: wrap;
            height: auto;
            padding: 10px 14px;
            gap: 8px 10px;
            justify-content: center;
        }
        .nav-brand {
            flex: 1 1 100%;
            text-align: center;
            font-size: 1.15rem;
        }
        .nav-links {
            flex: 1 1 100%;
            flex-wrap: wrap;
            justify-content: center;
            gap: 4px 6px;
        }
        .nav-links a {
            font-size: 0.82rem;
            padding: 5px 10px;
        }
        .nav-user {
            flex: 1 1 100%;
            flex-wrap: wrap;
            justify-content: center;
            gap: 6px 10px;
        }
        .nav-user > span { font-size: 0.82rem; }
        .btn-logout { padding: 5px 12px; font-size: 0.82rem; }
        .lang-switch a { padding: 3px 8px; font-size: 0.78rem; }
        .form-row, .form-row.three { grid-template-columns: 1fr; gap: 14px; }
        .card { padding: 18px 14px; }
        .main { padding: 18px 14px 36px; }
        .page-title { font-size: 1.5rem; }
        .items-table { min-width: 600px; }
        .image-options { grid-template-columns: 1fr; }
        .type-label { padding: 12px 10px; font-size: 0.88rem; }
        .cust-drop { max-height: 220px; }
        /* Prevent iOS Safari from zooming when an input receives focus */
        input, select, textarea { font-size: 16px !important; }
    }

    @media (max-width: 600px) {
        .type-selector .type-label { min-width: 0; flex: 1 1 45%; }
        .btn { padding: 11px 18px; font-size: 0.95rem; }
        .btn-submit { font-size: 1rem; padding: 14px; }
        .camera-modal-actions { flex-wrap: wrap; }
    }

    /* Logical direction support: toggle knob slides toward the end side */
    html[dir="ltr"] .switch.on::after { transform: translateX(16px); }
</style>