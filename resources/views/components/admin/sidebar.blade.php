@props([
    'sidebarMenuCategories' => collect(),
])

<div class="flex h-full flex-col">
    <div class="mb-8 flex items-center gap-3">
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-900 text-white">
            <x-admin.icon name="shield-check" class="h-5 w-5" />
        </div>
        <div>
            <p class="text-xs font-medium uppercase tracking-[0.2em] text-slate-400">Starter Kit</p>
            <h1 class="text-lg font-semibold text-slate-900">LarabaseKit</h1>
        </div>
    </div>

    <div class="flex-1 space-y-6 overflow-y-auto pr-1">
        @forelse ($sidebarMenuCategories as $category)
            <div class="space-y-2">
                <div class="flex items-center gap-2 px-3 text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">
                    @if (! empty($category['icon']))
                        <x-admin.icon :name="$category['icon']" class="h-4 w-4" />
                    @endif
                    <span>{{ $category['name'] }}</span>
                </div>

                <div class="space-y-1">
                    @foreach ($category['menus'] as $menu)
                        @php
                            $hasChildren = collect($menu['children'])->isNotEmpty();
                            $isActive = $menu['route_name'] ? request()->routeIs($menu['route_name']) : false;
                            $hasActiveChild = collect($menu['children'])->contains(fn ($child) => $child['route_name'] && request()->routeIs($child['route_name']));
                        @endphp

                        @if ($hasChildren)
                            <div x-data="{ open: {{ $hasActiveChild ? 'true' : 'false' }} }" class="rounded-xl border border-slate-200">
                                <button type="button" class="flex w-full items-center justify-between gap-3 rounded-xl px-3 py-3 text-left text-sm font-medium text-slate-700 transition hover:bg-slate-50" @click="open = !open">
                                    <span class="flex items-center gap-3">
                                        <x-admin.icon :name="$menu['icon'] ?: 'folder'" class="h-5 w-5 text-slate-400" />
                                        <span>{{ $menu['title'] }}</span>
                                    </span>
                                    <x-admin.icon name="chevron-down" class="h-4 w-4 text-slate-400 transition" ::class="{ 'rotate-180': open }" />
                                </button>

                                <div x-cloak x-show="open" class="space-y-1 px-3 pb-3">
                                    @foreach ($menu['children'] as $child)
                                        <a href="{{ $child['route_name'] ? route($child['route_name']) : '#' }}" class="{{ ($child['route_name'] && request()->routeIs($child['route_name'])) ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition">
                                            <x-admin.icon :name="$child['icon'] ?: 'square-3-stack-3d'" class="h-4 w-4" />
                                            <span>{{ $child['title'] }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <a href="{{ $menu['route_name'] ? route($menu['route_name']) : '#' }}" class="{{ $isActive ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }} flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition">
                                <x-admin.icon :name="$menu['icon'] ?: 'square-3-stack-3d'" class="h-5 w-5" />
                                <span>{{ $menu['title'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        @empty
            <div class="rounded-xl border border-dashed border-slate-300 px-4 py-5 text-sm text-slate-500">
                Belum ada menu aktif yang bisa diakses.
            </div>
        @endforelse
    </div>
</div>
