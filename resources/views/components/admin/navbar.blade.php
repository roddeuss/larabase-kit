@props([
    'pageTitle' => 'Dashboard',
])

<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/80 backdrop-blur">
    <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
            <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm lg:hidden" @click="sidebarOpen = true">
                <x-admin.icon name="bars-3" class="h-5 w-5" />
            </button>

            <div>
                <p class="text-xs font-medium uppercase tracking-[0.18em] text-slate-400">Admin Panel</p>
                <h2 class="text-lg font-semibold text-slate-900">{{ $pageTitle ?? 'Dashboard' }}</h2>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="hidden items-center gap-3 rounded-xl border border-slate-200 bg-white px-3 py-2 text-right shadow-sm sm:flex">
                @if (auth()->user()->profile_photo_url)
                    <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" class="h-10 w-10 rounded-full object-cover">
                @else
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-900 text-sm font-semibold text-white">
                        {{ auth()->user()->initials }}
                    </div>
                @endif
                <div>
                    <p class="text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                </div>
            </div>

            <a href="{{ route('admin.profile.edit') }}" class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                Profil
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800">
                    <x-admin.icon name="logout" class="h-4 w-4" />
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</header>
