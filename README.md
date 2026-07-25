<div align="center">

<img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white"/>
<img src="https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white"/>
<img src="https://img.shields.io/badge/Payments-Razorpay-0C2451?style=for-the-badge"/>
<img src="https://img.shields.io/badge/DB-MySQL%20%2F%20SQLite-4479A1?style=for-the-badge&logo=mysql&logoColor=white"/>
<img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge"/>

# 💊 Medtrip

### An online medicine store built with Laravel — auth, catalog, cart, orders, and real Razorpay checkout

</div>

---

## Features

| Feature | Description |
|---|---|
| 🔐 **Authentication** | Register/login/logout using Laravel's built-in session-based auth |
| 💊 **Medicine Catalog** | Searchable, paginated catalog with per-item stock tracking |
| 🛒 **Cart** | Session-based cart — add/remove items, stock-aware quantities |
| 📦 **Orders** | Checkout creates an order tied to the logged-in user |
| 💳 **Razorpay Payments** | Real checkout flow — creates a Razorpay order, opens the Razorpay widget, and **verifies the payment signature server-side** before marking an order paid |
| 🛠️ **Admin Panel** | Admin-only dashboard to add/remove medicines, gated by an `is_admin` flag + custom middleware |

## Tech Stack

- **Framework:** Laravel 10.x
- **Language:** PHP 8.1+
- **Frontend:** Blade templates + Bootstrap 5 (CDN, no build step)
- **Database:** MySQL (default) or SQLite
- **Payments:** [Razorpay PHP SDK](https://github.com/razorpay/razorpay-php)

## Folder Structure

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
│   └── EnsureUserIsAdmin.php       # Custom 'admin' route middleware
└── Models/
    ├── Medicine.php                # name, description, price, stock
    ├── Order.php
    └── User.php                    # is_admin flag + orders() relation

database/
├── migrations/                     # users, medicines, orders
└── seeders/DatabaseSeeder.php      # Seeds an admin user, a customer, and sample medicines
```

## API / Routes

All routes are session-authenticated web routes (not a separate REST API). Full list from `routes/web.php`:

| Method | Route | Controller@method | Auth required |
|---|---|---|---|
| GET | `/` | `HomeController@index` | No |
| GET | `/medicines` | `MedicineController@index` | No |
| GET | `/medicines/{medicine}` | `MedicineController@show` | No |
| GET/POST | `/register` | `RegisteredUserController` | Guest only |
| GET/POST | `/login` | `AuthenticatedSessionController` | Guest only |
| POST | `/logout` | `AuthenticatedSessionController@destroy` | Yes |
| GET | `/cart` | `CartController@show` | Yes |
| POST | `/cart/add/{id}` | `CartController@add` | Yes |
| POST | `/cart/remove/{id}` | `CartController@remove` | Yes |
| POST | `/checkout` | `OrderController@checkout` | Yes |
| GET | `/orders` | `OrderController@index` | Yes |
| GET | `/payment/{order}` | `PaymentController@show` | Yes |
| POST | `/payment/callback` | `PaymentController@callback` | Yes |
| GET | `/admin` | `MedicineController@dashboard` | Yes + `is_admin` |
| GET/POST | `/admin/medicines/create` \| `/admin/medicines` | `MedicineController@create` \| `@store` | Yes + `is_admin` |
| DELETE | `/admin/medicines/{medicine}` | `MedicineController@destroy` | Yes + `is_admin` |

## Installation

**Prerequisites:** PHP 8.1+, Composer, MySQL (or SQLite for a zero-config setup)

```bash
git clone https://github.com/samihavahora05/medtrip.git
cd medtrip

composer install
cp .env.example .env
php artisan key:generate
```

Configure your database in `.env` — either MySQL:
```env
DB_CONNECTION=mysql
DB_DATABASE=medtrip
DB_USERNAME=root
DB_PASSWORD=
```
or SQLite for zero-config local dev:
```bash
touch database/database.sqlite
# then set DB_CONNECTION=sqlite in .env
```

Add your [Razorpay test keys](https://dashboard.razorpay.com/app/keys) to `.env`:
```env
RAZORPAY_KEY=rzp_test_your_key_here
RAZORPAY_SECRET=your_test_secret_here
```

Run migrations and seed sample data (admin user, customer, sample medicines):
```bash
php artisan migrate --seed
php artisan serve
```

## Future Improvements

- [ ] Convert to a proper REST API (Sanctum tokens) so a separate frontend (React/Vue) could consume it
- [ ] Add automated feature tests for checkout and payment verification flows
- [ ] Add order status transitions (pending → shipped → delivered) instead of a single paid flag
- [ ] Move medicine images out of hardcoded paths into proper file storage

## License

MIT — see [LICENSE](LICENSE).
