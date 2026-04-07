<?php

return [
    'super_admin_role' => env('LARABASEKIT_SUPER_ADMIN_ROLE', 'Super Admin'),

    'social_default_role' => env('LARABASEKIT_SOCIAL_DEFAULT_ROLE', 'Super Admin'),

    'default_admin' => [
        'name' => env('LARABASEKIT_ADMIN_NAME', 'Super Admin'),
        'email' => env('LARABASEKIT_ADMIN_EMAIL', 'admin@larabasekit.test'),
        'password' => env('LARABASEKIT_ADMIN_PASSWORD', 'password'),
    ],

    'permissions' => [
        'dashboard.view',
        'users.view',
        'users.create',
        'users.update',
        'users.delete',
        'roles.view',
        'roles.create',
        'roles.update',
        'roles.delete',
        'menu-categories.view',
        'menu-categories.create',
        'menu-categories.update',
        'menu-categories.delete',
        'menus.view',
        'menus.create',
        'menus.update',
        'menus.delete',
        'audit-logs.view',
    ],
];
