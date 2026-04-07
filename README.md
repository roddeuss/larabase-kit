# LarabaseKit

LarabaseKit adalah reusable Laravel admin starter kit untuk project internal berikutnya. Fokus utamanya adalah authentication, role and permission, dynamic sidebar menu, audit log, dashboard admin, dan struktur code yang tetap sederhana serta mudah dikembangkan tim.

## Stack

- PHP 8.1
- Laravel 10
- PostgreSQL 15
- Blade
- Tailwind CSS
- Vite
- Alpine.js
- Laravel Breeze
- Laravel Socialite
- spatie/laravel-permission
- spatie/laravel-activitylog

## Arsitektur

Struktur yang dipakai tetap sederhana:

- Controller
- Service
- Model
- Migration
- Request
- Policy

Business logic ditempatkan di service. Controller hanya menangani flow request-response. Authorization memakai policy dan permission Spatie.

## Fitur Yang Sudah Dibangun

- Login, logout, forgot password, reset password
- Login Google dengan Socialite
- Dashboard admin
- Role management
- Dynamic sidebar menu dari database
- Audit activity dasar untuk login, logout, dan role management
- Profile page
- Upload profile picture
- Profile settings: name, email, phone, bio, timezone, locale

## Struktur Folder

```text
app/
  Http/
    Controllers/
      Auth/
      Admin/
    Requests/
    Resources/
  Models/
  Policies/
  Services/

database/
  migrations/
  seeders/

resources/
  views/
    layouts/
    components/
    pages/

routes/
  web.php
  auth.php
```

## Instalasi

1. Clone repository lalu install dependency.

```bash
composer install
npm install
```

2. Copy file environment.

```bash
cp .env.example .env
php artisan key:generate
```

3. Pastikan koneksi database PostgreSQL benar.

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=larabasekit
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

4. Jika memakai Google login, isi juga:

```env
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

5. Jalankan migration, seeder, storage link, dan build asset.

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
```

6. Jalankan aplikasi.

```bash
php artisan serve
```

## Akun Default

Seeder default membuat akun admin:

- Email: `admin@larabasekit.test`
- Password: `password`

Nilai ini bisa diubah dari `.env`:

```env
LARABASEKIT_ADMIN_NAME="Super Admin"
LARABASEKIT_ADMIN_EMAIL="admin@larabasekit.test"
LARABASEKIT_ADMIN_PASSWORD=password
```

## Permission Default

Permission granular yang disiapkan:

- `dashboard.view`
- `users.view`
- `users.create`
- `users.update`
- `users.delete`
- `roles.view`
- `roles.create`
- `roles.update`
- `roles.delete`
- `menu-categories.view`
- `menu-categories.create`
- `menu-categories.update`
- `menu-categories.delete`
- `menus.view`
- `menus.create`
- `menus.update`
- `menus.delete`
- `audit-logs.view`

## Branch Strategy

- `dev` untuk development aktif
- `prod` untuk branch stabil production

## Catatan

- Public registration sengaja dinonaktifkan karena starter kit ini fokus untuk admin panel.
- Menu sidebar diambil dari database dan hanya muncul jika user memiliki permission yang sesuai.
- Untuk upload foto profil, pastikan `php artisan storage:link` sudah dijalankan.

## Next Module

Modul yang ideal untuk dilanjutkan:

- User Management
- Menu Category Management
- Menu Management
- Audit Log listing dan filtering
