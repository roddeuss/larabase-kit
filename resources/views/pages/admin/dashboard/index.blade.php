@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Users</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ number_format($summary['total_users']) }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Roles</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ number_format($summary['total_roles']) }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Menu Categories</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ number_format($summary['total_menu_categories']) }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Menus</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ number_format($summary['total_menus']) }}</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-base font-semibold text-slate-900">Overview</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Ringkasan modul utama starter kit yang sudah aktif di aplikasi.
                </p>

                <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl bg-slate-50 p-4">
                        <dt class="text-sm text-slate-500">Users</dt>
                        <dd class="mt-1 text-xl font-semibold text-slate-900">{{ number_format($summary['total_users']) }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <dt class="text-sm text-slate-500">Roles</dt>
                        <dd class="mt-1 text-xl font-semibold text-slate-900">{{ number_format($summary['total_roles']) }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <dt class="text-sm text-slate-500">Menu Categories</dt>
                        <dd class="mt-1 text-xl font-semibold text-slate-900">{{ number_format($summary['total_menu_categories']) }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <dt class="text-sm text-slate-500">Menus</dt>
                        <dd class="mt-1 text-xl font-semibold text-slate-900">{{ number_format($summary['total_menus']) }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-base font-semibold text-slate-900">Quick Notes</h3>
                <ul class="mt-4 space-y-3 text-sm text-slate-600">
                    <li class="rounded-xl bg-slate-50 px-4 py-3">Gunakan menu sidebar untuk mengelola role dan modul admin lain.</li>
                    <li class="rounded-xl bg-slate-50 px-4 py-3">Menu bersifat dinamis dari database dan akan tampil sesuai permission user.</li>
                    <li class="rounded-xl bg-slate-50 px-4 py-3">Semua aktivitas penting akan masuk ke audit log.</li>
                </ul>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-4">
                <h3 class="text-base font-semibold text-slate-900">Recent Audit Logs</h3>
                <p class="mt-1 text-sm text-slate-500">Aktivitas terbaru dari sistem LarabaseKit.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr class="text-left text-xs font-medium uppercase tracking-[0.16em] text-slate-500">
                            <th class="px-6 py-4">Waktu</th>
                            <th class="px-6 py-4">Event</th>
                            <th class="px-6 py-4">Deskripsi</th>
                            <th class="px-6 py-4">User</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-sm text-slate-700">
                        @forelse ($recentLogs as $log)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $log->created_at?->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex rounded-full border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600">
                                        {{ $log->event }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">{{ $log->description }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $log->causer?->name ?? 'System' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">
                                    Belum ada audit log.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
