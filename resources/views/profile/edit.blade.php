@php
    $pageTitle = 'Profile';
    $breadcrumbs = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Profile'],
    ];

    $timezoneOptions = [
        'Asia/Jakarta' => 'Asia/Jakarta',
        'Asia/Makassar' => 'Asia/Makassar',
        'Asia/Jayapura' => 'Asia/Jayapura',
        'UTC' => 'UTC',
    ];

    $localeOptions = [
        'id' => 'Indonesia',
        'en' => 'English',
    ];
@endphp

@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <div class="grid gap-6 xl:grid-cols-[320px_1fr]">
            <div class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-col items-center text-center">
                        @if ($user->profile_photo_url)
                            <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="h-24 w-24 rounded-full object-cover">
                        @else
                            <div class="flex h-24 w-24 items-center justify-center rounded-full bg-slate-900 text-2xl font-semibold text-white">
                                {{ $user->initials }}
                            </div>
                        @endif

                        <h3 class="mt-4 text-lg font-semibold text-slate-900">{{ $user->name }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ $user->email }}</p>

                        <dl class="mt-6 w-full space-y-3 text-left text-sm">
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-slate-500">Phone</dt>
                                <dd class="font-medium text-slate-900">{{ $user->phone ?: '-' }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-slate-500">Timezone</dt>
                                <dd class="font-medium text-slate-900">{{ $user->timezone }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-slate-500">Language</dt>
                                <dd class="font-medium text-slate-900">{{ strtoupper($user->locale) }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-slate-500">Last Login</dt>
                                <dd class="font-medium text-slate-900">{{ $user->last_login_at?->format('d M Y H:i') ?: '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="max-w-none">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    @include('profile.partials.update-profile-information-form', [
                        'timezoneOptions' => $timezoneOptions,
                        'localeOptions' => $localeOptions,
                    ])
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>
    </div>
@endsection
