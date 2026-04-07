# LarabaseKit Phase 1 Blueprint

## 1. Blueprint Struktur Project

```text
app/
  Http/
    Controllers/
      Auth/
        AuthenticatedSessionController.php
        GoogleAuthController.php
      Admin/
        DashboardController.php
        RoleController.php
    Requests/
      Auth/
        LoginRequest.php
      RoleRequest.php
      ProfileUpdateRequest.php
    Resources/
  Models/
    User.php
    Role.php
    SocialAccount.php
    MenuCategory.php
    Menu.php
  Policies/
    UserPolicy.php
    RolePolicy.php
  Services/
    ActivityLogService.php
    DashboardService.php
    MenuService.php
    RoleService.php
    SocialAuthService.php

database/
  migrations/
    create_users_table.php
    create_permission_tables.php
    create_activity_log_table.php
    add_event_column_to_activity_log_table.php
    add_batch_uuid_column_to_activity_log_table.php
    create_social_accounts_table.php
    create_menu_categories_table.php
    create_menus_table.php
  seeders/
    DatabaseSeeder.php
    PermissionSeeder.php
    RoleSeeder.php
    MenuSeeder.php

resources/
  views/
    layouts/
      admin.blade.php
      guest.blade.php
    components/
      admin/
        breadcrumb.blade.php
        flash-alert.blade.php
        form-actions.blade.php
        icon.blade.php
        navbar.blade.php
        sidebar.blade.php
    pages/
      admin/
        dashboard/
          index.blade.php
        roles/
          index.blade.php
          create.blade.php
          edit.blade.php
          _form.blade.php

routes/
  web.php
  auth.php
```

## 2. Package Installation

```bash
composer create-project laravel/laravel . "^10.0"
composer require laravel/socialite spatie/laravel-permission spatie/laravel-activitylog
composer require laravel/breeze --dev
php artisan breeze:install blade --no-interaction
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider"
npm install
```

## 3. Migration Plan

- `users`
  - `name`, `email`, `password(nullable)`, `is_active`, `last_login_at`, `last_login_ip`
- `social_accounts`
  - relasi user, `provider_name`, `provider_id`, `provider_email`, `provider_avatar`
- `menu_categories`
  - `name`, `icon`, `sort_order`, `is_active`
- `menus`
  - `menu_category_id`, `parent_id`, `title`, `route_name`, `icon`, `permission_name`, `sort_order`, `is_active`
- Spatie permission tables
  - `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`
- Spatie activity log tables
  - `activity_log` dengan kolom event dan batch uuid

## 4. Urutan Implementasi Ideal

1. Scaffold Laravel + Breeze + package inti.
2. Finalisasi config, migration, dan seeder pondasi.
3. Implement auth login/logout/forgot/reset + Google social login.
4. Integrasi role-permission, policy, dan menu dinamis.
5. Bangun dashboard summary + recent activity.
6. Lanjut ke user management.
7. Lanjut ke menu category, menu management, dan audit log module.
