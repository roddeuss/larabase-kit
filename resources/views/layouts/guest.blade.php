<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LarabaseKit') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
        <div class="min-h-screen">
            <div class="mx-auto flex min-h-screen max-w-7xl items-center px-4 py-12 sm:px-6 lg:px-8">
                <div class="grid w-full items-center gap-10 lg:grid-cols-[1.1fr_0.9fr]">
                    <div class="hidden lg:block">
                        <div class="max-w-xl">
                            <div class="mb-6 inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1 text-sm font-medium text-slate-600">
                                LarabaseKit
                            </div>
                            <h1 class="text-4xl font-semibold tracking-tight text-slate-900">
                                Laravel admin starter kit yang clean, reusable, dan siap dikembangkan tim.
                            </h1>
                            <p class="mt-4 text-base leading-7 text-slate-600">
                                Fokus pada authentication, role & permission, dynamic menu, audit log, dan dashboard dengan struktur yang tetap sederhana.
                            </p>

                            <div class="mt-8 grid grid-cols-2 gap-4">
                                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                                    <p class="text-sm text-slate-500">Authentication</p>
                                    <p class="mt-2 text-lg font-semibold text-slate-900">Breeze + Socialite</p>
                                </div>
                                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                                    <p class="text-sm text-slate-500">Access Control</p>
                                    <p class="mt-2 text-lg font-semibold text-slate-900">Spatie Permission</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
