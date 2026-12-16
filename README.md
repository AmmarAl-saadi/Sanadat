# Sanadat (سندات) — Arabic Operational Vouchers & Field-Team Task Platform

[![Zero-Login Interactive Demo](https://img.shields.io/badge/Interactive%20Demo-Try%20Without%20Login-10B981?style=for-the-badge)](https://ammaral-saadi.github.io/Portfolio/demos/sanadat)
[![Portfolio Case Study](https://img.shields.io/badge/Architecture-Case%20Study-0F172A?style=for-the-badge)](https://ammaral-saadi.github.io/Portfolio/projects/sanadat-arabic-voucher-task-platform)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-4.x-38BDF8?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)

> **Try Online Instantly (No Sign-In Required):** [https://ammaral-saadi.github.io/Portfolio/demos/sanadat](https://ammaral-saadi.github.io/Portfolio/demos/sanadat)  
> **Architecture Case Study:** [https://ammaral-saadi.github.io/Portfolio/projects/sanadat-arabic-voucher-task-platform](https://ammaral-saadi.github.io/Portfolio/projects/sanadat-arabic-voucher-task-platform)

**Sanadat** is an Arabic-first business paperwork and field-team coordination platform built on **Laravel 13 & PHP 8.3**. It digitizes operational service vouchers (**سند صيانة / تسليم / استلام / كشف موقع** — Maintenance, Delivery, Receipt, and Site Inspection reports) with sequential numbering, line items, photo attachments, print-ready RTL PDF exports, admin approval gates, and daily technician task tracking.

---

## System Architecture

```mermaid
flowchart LR
    A[Mobile-Ready Arabic RTL UI<br/>Blade + Tailwind 4 + Vite] --> B[Laravel 13 Controllers<br/>Vouchers · Tasks · Admin RBAC]
    B --> C[DomPDF + Ar-PHP Engine<br/>Shaped Arabic Print PDFs]
    B --> D[(MySQL Database & Storage<br/>Vouchers · Items · Site Photos)]
```

## Key Features

- **Full Voucher Lifecycle:** Create, sequentially number, edit, archive, and reprint operational vouchers with structured line items (`VoucherItem`) and site evidence photos (`VoucherImage`).
- **Integrated Technician Task Workflow:** Admins assign daily field jobs via `TaskController`, and employees check off completed tasks in real time.
- **Arabic-First Print PDFs:** Powered by `barryvdh/laravel-dompdf` and `khaled.alshamaa/ar-php` for crisp right-to-left Arabic shaping.
- **Admin Governance & User Approval Gate:** Admins approve newly registered users, review voucher statuses across employees, and filter full historical logs.

## Quick Start

```bash
git clone https://github.com/AmmarAl-saadi/Sanadat.git
cd Sanadat
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

---

## License & Copyright

**Copyright © 2026 Ammar Al-Saadi.** All rights reserved. See [LICENSE](./LICENSE).  
[Portfolio & Live Demos](https://ammaral-saadi.github.io/Portfolio) · [LinkedIn](https://www.linkedin.com/in/ammar-al-saadi) · [GitHub](https://github.com/AmmarAl-saadi) · ammar.bzns@outlook.com
