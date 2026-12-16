# Sanadat (سندات) — Arabic Operational Vouchers & Field-Team Task Platform

[![Zero-Login Interactive Demo](https://img.shields.io/badge/Interactive%20Demo-Try%20Without%20Login-10B981?style=for-the-badge)](https://ammaral-saadi.github.io/Portfolio/demos/sanadat)
[![Portfolio Case Study](https://img.shields.io/badge/Architecture-Case%20Study-0F172A?style=for-the-badge)](https://ammaral-saadi.github.io/Portfolio/projects/sanadat-arabic-voucher-task-platform)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-4.x-38BDF8?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)

> **Try Online Instantly (No Sign-In Required):** [https://ammaral-saadi.github.io/Portfolio/demos/sanadat](https://ammaral-saadi.github.io/Portfolio/demos/sanadat)
>
> **Architecture Case Study:** [https://ammaral-saadi.github.io/Portfolio/projects/sanadat-arabic-voucher-task-platform](https://ammaral-saadi.github.io/Portfolio/projects/sanadat-arabic-voucher-task-platform)

**Sanadat** is a bilingual Arabic/English operational paperwork and field-team coordination platform built on **Laravel 13 & PHP 8.3**. It digitizes service vouchers (**سند صيانة / تسليم / استلام / كشف موقع** — Maintenance, Delivery, Receipt, and Site Inspection) with sequential numbering, line items, photo attachments, print-ready RTL PDF exports, admin approval gates, and daily technician task tracking.

The interface follows a consistent **Burgundy `#66001F` + Cream `#FEFCEF`** design system with **Plus Jakarta Sans** for Latin text and **Cairo** for Arabic, full **AR/EN** switching, and a mobile-responsive layout.

---

## Live Demo

Open the interactive demo — **no account or sign-in required**:

**https://ammaral-saadi.github.io/Portfolio/demos/sanadat**

---

## Key Features

- **Bilingual Arabic/English UI:** Full RTL/LTR switching with session persistence, dynamic `lang` and `dir`, and Arabic fallback for any untranslated string.
- **Full Voucher Lifecycle:** Create, sequentially number, edit, archive, and reprint operational vouchers with structured line items (`VoucherItem`) and site evidence photos (`VoucherImage`).
- **Arabic-First Print PDFs:** Powered by `barryvdh/laravel-dompdf` and `khaled.alshamaa/ar-php` for crisp right-to-left Arabic shaping.
- **Integrated Technician Task Workflow:** Admins assign daily field jobs via `TaskController`, and employees check off completed tasks in real time.
- **Admin Governance & User Approval Gate:** Admins approve newly registered users, review voucher statuses across employees, and filter full historical logs.
- **Responsive Mobile Layout:** Tested down to 320px in both Arabic and English, with wrapping navigation, single-column forms, and scrollable tables.
- **Consistent Theme System:** Shared design tokens and component styles documented in [`MASTER-THEME.md`](./MASTER-THEME.md).

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | Laravel 13, PHP 8.3+ |
| Frontend | Blade, Tailwind CSS 4, Vite 8 |
| PDF | DomPDF + Ar-PHP |
| Database | SQLite by default; MySQL supported |
| Fonts | Plus Jakarta Sans + Cairo |

## Quick Start

```bash
git clone https://github.com/AmmarAl-saadi/Sanadat.git
cd Sanadat
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

The database seeder creates the first admin account from `ADMIN_NAME`, `ADMIN_EMAIL`, and `ADMIN_PASSWORD` in `.env`. If `ADMIN_PASSWORD` is left empty, a random password is generated and printed once by `php artisan db:seed`.

## Project Structure

```text
app/
  Http/Controllers/     Vouchers, tasks, admin, auth, locale switching
  Http/Middleware/      Session locale middleware
  Models/               User, Voucher, VoucherItem, VoucherImage, Task
  Support/              t() and brand() bilingual helpers
lang/en/ui.php          Arabic-to-English UI dictionary
resources/views/        Blade pages and shared theme/nav partials
routes/web.php          Application routes
database/migrations/    Schema migrations
database/seeders/       Admin and database seeders
MASTER-THEME.md         Single-file theme and bilingual design standard
```

---

## License & Copyright

**Copyright © 2026 Ammar Al-Saadi.** All rights reserved. See [LICENSE](./LICENSE).

[Portfolio & Live Demos](https://ammaral-saadi.github.io/Portfolio) · [LinkedIn](https://www.linkedin.com/in/ammar-al-saadi) · [GitHub](https://github.com/AmmarAl-saadi) · [ammar.bzns@outlook.com](mailto:ammar.bzns@outlook.com)
