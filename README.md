<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

<h1 align="center">🛍️ ShutStore — E-Commerce Platform</h1>

<p align="center">
  <strong>A full-featured online store built with Laravel 13, Tailwind CSS v4, and Pest testing.</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/TailwindCSS-4.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Pest-4.x-F54332?style=for-the-badge&logo=php&logoColor=white" alt="Pest">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="MIT License">
</p>

---

## 📋 Table of Contents

- [About the Project](#about-the-project)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Running the App](#running-the-app)
- [Admin Panel](#admin-panel)
- [Testing](#testing)
- [Project Structure](#project-structure)
- [Contributing](#contributing)
- [License](#license)

---

## 📖 About the Project

**ShutStore** is a full-featured e-commerce web application built with Laravel 13. It provides a clean shopping experience for customers and a powerful admin dashboard for store management. The platform supports product management, a shopping cart, order processing, PDF invoice export, and email notifications.

---

## ✨ Features

### 🛒 Customer Storefront
- Browse and search products
- Detailed product pages
- Shopping cart with session persistence
- Checkout and order placement
- Order confirmation email

### 🔐 Authentication
- Register and login
- Secure session-based authentication
- Admin role with protected routes

### 🖥️ Admin Dashboard
- Overview with sales statistics and charts
- **Product management** — Create, edit, delete, image upload
- **Order management** — View, update order status
- **Reports** — Export orders/products to PDF
- **CSV/PDF export** functionality

### 📦 Technical
- RESTful controllers
- Form request validation
- File upload handling (product images)
- PDF generation with DomPDF
- Email notifications (Mailable)
- Pest feature & unit tests

---

## 🛠️ Tech Stack

| Layer        | Technology                  |
|--------------|-----------------------------|
| Backend      | PHP 8.3+, Laravel 13        |
| Frontend     | Blade, Tailwind CSS v4      |
| Database     | SQLite (dev) / MySQL (prod) |
| Testing      | Pest v4 + PHPUnit v12       |
| PDF Export   | DomPDF 3.x                  |
| Build Tool   | Vite + NPM                  |
| Dev Tools    | Laravel Pint, Laravel Pail  |

---

## ✅ Requirements

Make sure you have the following installed:

- **PHP** >= 8.3 with extensions: `pdo`, `sqlite3` (or `pdo_mysql`), `mbstring`, `xml`, `curl`
- **Composer** >= 2.x
- **Node.js** >= 18.x and **NPM** >= 9.x
- **Git**

> **Optional:** [Laragon](https://laragon.org/) (Windows) or [Laravel Herd](https://herd.laravel.com/) for a seamless local environment.

---

## 🚀 Installation

### 1. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/shutstore.git
cd shutstore
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install Node dependencies

```bash
npm install
```

### 4. Set up environment file

```bash
cp .env.example .env
php artisan key:generate
```

### 5. Configure the database

By default, the app uses **SQLite**. The file is created automatically.

```bash
# SQLite (default — no extra config needed)
touch database/database.sqlite

# Run migrations + seeders
php artisan migrate --seed
```

> **Using MySQL instead?** Update the `.env` file (see [Configuration](#configuration)) and run `php artisan migrate --seed`.

### 6. Build frontend assets

```bash
npm run build
```

### ⚡ One-command setup (alternative)

```bash
composer run setup
```

This runs install, key generation, migrations, npm install and build in one step.

---

## ⚙️ Configuration

Open `.env` and adjust as needed:

```env
APP_NAME="ShutStore"
APP_ENV=local
APP_URL=http://localhost

# Database (SQLite — default)
DB_CONNECTION=sqlite

# Database (MySQL — optional)
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=shutstore
# DB_USERNAME=root
# DB_PASSWORD=

# Mail (for order confirmation emails)
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@shutstore.com"
MAIL_FROM_NAME="ShutStore"
```

> **Tip:** For local email testing, keep `MAIL_MAILER=log` — emails will appear in `storage/logs/laravel.log`.

---

## ▶️ Running the App

### Development server (all services at once)

```bash
composer run dev
```

This starts:
- **Laravel server** on `http://localhost:8000`
- **Vite** (HMR) for assets
- **Queue worker** for background jobs

### Or start manually

```bash
php artisan serve        # Laravel dev server
npm run dev              # Vite asset watcher (separate terminal)
```

Open your browser at: **[http://localhost:8000](http://localhost:8000)**

---

## 🔑 Admin Panel

Access the admin dashboard at `/admin`.

To create an admin user, run:

```bash
php artisan tinker --execute "App\Models\User::factory()->create(['name' => 'Admin', 'email' => 'admin@shutstore.com', 'password' => bcrypt('password'), 'role' => 'admin']);"
```

Then log in at `/login` with:
- **Email:** `admin@shutstore.com`
- **Password:** `password`

---

## 🧪 Testing

This project uses **[Pest](https://pestphp.com/)** for testing.

```bash
# Run all tests
php artisan test --compact

# Run a specific test file
php artisan test --compact --filter=ProductTest

# Run with coverage (requires Xdebug or PCOV)
php artisan test --coverage
```

---

## 📁 Project Structure

```
shutstore/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin controllers
│   │   │   ├── AuthController.php
│   │   │   ├── CartController.php
│   │   │   ├── OrderController.php
│   │   │   └── ProductController.php
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Mail/                   # Mailables (order confirmation, etc.)
│   └── Models/                 # Eloquent models (User, Product, Order)
├── database/
│   ├── factories/              # Model factories
│   ├── migrations/             # Database schema
│   └── seeders/                # Database seeders
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── admin/              # Admin dashboard views
│       ├── auth/               # Login / register
│       ├── layouts/            # Blade layout templates
│       └── shop/               # Customer-facing views
├── routes/
│   └── web.php                 # Application routes
└── tests/
    ├── Feature/                # Feature tests (HTTP, DB)
    └── Unit/                   # Unit tests
```

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create your feature branch: `git checkout -b feature/amazing-feature`
3. Commit your changes: `git commit -m 'feat: add amazing feature'`
4. Push to the branch: `git push origin feature/amazing-feature`
5. Open a Pull Request

Please make sure your code follows the project conventions and all tests pass before submitting.

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

<p align="center">
  Built with ❤️ using <a href="https://laravel.com">Laravel</a>
</p>
