<div align="center">

<img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white"/>
<img src="https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white"/>
<img src="https://img.shields.io/badge/Payments-Razorpay-0C2451?style=for-the-badge"/>
<img src="https://img.shields.io/badge/DB-MySQL%20%2F%20SQLite-4479A1?style=for-the-badge&logo=mysql&logoColor=white"/>

<br/><br/>

# 💊 Medtrip

### *An online medicine store built with Laravel — auth, a medicine catalog, cart, orders, and Razorpay payments.*

</div>

---

## ✨ Features

| Feature | Description |
|---|---|
| 🔐 **Authentication** | Register/login/logout using Laravel's session-based auth |
| 💊 **Medicine Catalog** | Searchable, paginated catalog with per-item stock tracking |
| 🛒 **Cart** | Session-based cart — add/remove items, stock-aware quantities |
| 📦 **Orders** | Checkout creates an order tied to the logged-in user |
| 💳 **Razorpay Payments** | Real checkout flow — creates a Razorpay order, opens the Razorpay widget, and verifies the payment signature server-side before marking an order paid |
| 🛠️ **Admin Panel** | Admin-only dashboard to add/remove medicines (protected by an `is_admin` flag + middleware) |

---

## 🛠️ Tech Stack

- **Framework:** Laravel 10.x
- **Language:** PHP 8.1+
- **Frontend:** Blade templates + Bootstrap 5 (via CDN — no build step required)
- **Database:** MySQL (default) or SQLite
- **Payments:** [Razorpay PHP SDK](https://github.com/razorpay/razorpay-php)

---

## 📁 Project Structure

```
app/
├── Http/Controllers/
│   ├── Auth/                       # Login & registration
│   ├── CartController.php          # Session cart: show / add / remove
│   ├── HomeController.php          # Landing page
│   ├── MedicineController.php      # Catalog, product detail, admin CRUD
│   ├── OrderController.php         # Checkout + order history
│   └── PaymentController.php       # Razorpay order creation & signature verification
├── Http/Middleware/
│   └── EnsureUserIsAdmin.php        # Custom 'admin' route middleware
└── Models/
    ├── Medicine.php
    ├── Order.php
    └── User.php                     # is_admin flag + orders() relation

database/migrations/                 # users, medicines, orders
database/seeders/DatabaseSeeder.php  # Seeds an admin user, a customer, and sample medicines

resources/views/
├── layouts/                         # app.blade.php, nav.blade.php
├── auth/                            # login.blade.php, register.blade.php
├── medicines/                       # index, show, create
├── cart/show.blade.php
├── orders/                          # index.blade.php, payment.blade.php (Razorpay checkout)
└── admin/dashboard.blade.php

routes/web.php                       # All routes, grouped by guest / auth / admin
```

---

## 🚀 Getting Started

### Prerequisites

- PHP 8.1+
- Composer
- MySQL (or SQLite for a zero-config local setup)
- A free [Razorpay](https://dashboard.razorpay.com/signup) account for test API keys

### Installation

```bash
git clone https://github.com/samihavahora05/medtrip.git
cd medtrip

composer install

cp .env.example .env
php artisan key:generate
```

### Database setup

**Option A — MySQL** (default in `.env.example`): create a database named `medtrip` and set `DB_USERNAME` / `DB_PASSWORD` in `.env`.

**Option B — SQLite** (fastest for local testing):
```bash
touch database/database.sqlite
```
then set `DB_CONNECTION=sqlite` in `.env`.

Run migrations and seed sample data:
```bash
php artisan migrate --seed
```

This creates:
- Admin login: `admin@medtrip.test` / `password`
- Customer login: `customer@medtrip.test` / `password`
- 6 sample medicines in the catalog

### Razorpay setup

1. Sign up at [dashboard.razorpay.com](https://dashboard.razorpay.com/signup) and grab your **test mode** API keys
2. Add them to `.env`:
   ```
   RAZORPAY_KEY=rzp_test_xxxxxxxxxxxx
   RAZORPAY_SECRET=your_test_secret
   ```

### Run it

```bash
php artisan serve
```

Visit **http://localhost:8000** 🎉

---

## 💳 How checkout works

1. User adds medicines to their cart (`CartController`)
2. On checkout, an `Order` is created with `payment_status = pending` (`OrderController::checkout`)
3. User is redirected to `/payment/{order}`, which creates a Razorpay order via the API and renders the Razorpay checkout widget (`PaymentController::show`)
4. After payment, Razorpay returns a signed response to `/payment/callback`, which is verified server-side using `razorpay/razorpay`'s `verifyPaymentSignature()` before the order is marked `paid` (`PaymentController::callback`)

Use [Razorpay's test card numbers](https://razorpay.com/docs/payments/payments/test-card-upi-details/) to simulate a full payment in test mode.

---

## 📄 License

MIT — see [LICENSE](LICENSE).
