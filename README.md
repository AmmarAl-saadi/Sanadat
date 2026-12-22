# Sanadat — Arabic Operational Vouchers & Field-Team System

Arabic RTL operational voucher management system built with **Laravel** for issuing, tracking, approving, and printing sequential **maintenance, delivery, receipt, and site-inspection vouchers** with photo attachments and field-team tasks.

**Live Interactive Demo (No Login Required):** https://ammaral-saadi.github.io/Portfolio/demos/sanadat  
**All Live Demos:** https://ammaral-saadi.github.io/Portfolio/demos

---

## Key Features
- **Sequential Numbered Vouchers:** Visit, Delivery, Receipt, and Site-Inspection workflows with clear status badges.
- **Photo Attachments & Reprinting:** Attach site evidence photos and export clean Arabic RTL PDF vouchers.
- **Approval Gates & Task Lists:** Role-based admin approval and field-team task tracking.
- **Consistent Design System:** **Burgundy (`#66001F`) & Cream (`#FEFCEF`)** theme with `Plus Jakarta Sans` + `Cairo`.

## Tech Stack
- **Backend:** PHP 8.2+, Laravel, SQLite / MySQL
- **Frontend:** Blade, Tailwind CSS, Vite
- **PDFs:** Arabic RTL print/PDF templates

## How to Run Locally

### Option 1 — Windows (1-Click, Silent)
1. Double-click **`START.bat`** — starts Laravel (`http://127.0.0.1:8000`), queue worker, and Vite silently in the background.
2. Double-click **`STOP.bat`** to stop all services cleanly.

### Option 2 — Manual CLI
```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

## Security Notes
- Use environment variables (`ADMIN_EMAIL`, `ADMIN_PASSWORD`) in production — never commit `.env` or `.sqlite` databases.
- Set `APP_ENV=production` and `APP_DEBUG=false` when deploying live.

## Copyright
© **Ammar Al-Saadi**. All rights reserved.
