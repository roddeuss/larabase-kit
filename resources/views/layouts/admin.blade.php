<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ ($pageTitle ?? 'Admin').' - '.config('app.name', 'LarabaseKit') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-100 text-slate-800 antialiased">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen">
            <div x-cloak x-show="sidebarOpen" class="fixed inset-0 z-40 bg-slate-900/40 lg:hidden" @click="sidebarOpen = false"></div>

            <div class="flex min-h-screen">
                <div
                    class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full border-r border-slate-200 bg-white px-5 py-6 transition-transform duration-300 lg:static lg:translate-x-0"
                    :class="{ 'translate-x-0': sidebarOpen }"
                >
                    <x-admin.sidebar :sidebar-menu-categories="$sidebarMenuCategories ?? collect()" />
                </div>

                <div class="flex min-h-screen flex-1 flex-col">
                    <x-admin.navbar :page-title="$pageTitle ?? 'Dashboard'" />

                    <main class="flex-1">
                        <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                            <x-admin.flash-alert />
                            <x-admin.breadcrumb :items="$breadcrumbs ?? []" />
                            @yield('content')
                        </div>
                    </main>

                    <x-admin.footer />
                </div>
            </div>
        </div>
    </body>
</html>
