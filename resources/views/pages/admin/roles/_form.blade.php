@php
    $selectedPermissions = old('permissions', isset($role) ? $role->permissions->pluck('name')->all() : []);
@endphp

<div class="space-y-6">
    <div class="grid gap-6 lg:grid-cols-[1fr_1.4fr]">
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <h3 class="text-lg font-semibold text-slate-900">Role Information</h3>
            <p class="mt-1 text-sm text-slate-500">Gunakan nama role yang jelas dan konsisten untuk tim.</p>

            <div class="mt-6">
                <label for="name" class="text-sm font-medium text-slate-700">Role Name</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', $role->name) }}"
                    required
                    class="mt-2 w-full rounded-2xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                    placeholder="Contoh: Manager"
                >
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6">
            <h3 class="text-lg font-semibold text-slate-900">Permissions</h3>
            <p class="mt-1 text-sm text-slate-500">Pilih permission granular yang boleh dimiliki role ini.</p>

            <div class="mt-6 space-y-6">
                @foreach ($groupedPermissions as $group => $permissions)
                    <div class="rounded-2xl border border-slate-200 p-5">
                        <div class="mb-4">
                            <h4 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-500">{{ $group }}</h4>
                            <p class="mt-1 text-sm text-slate-500">{{ $permissions->count() }} permission</p>
                        </div>

                        <div class="grid gap-3 md:grid-cols-2">
                            @foreach ($permissions as $permission)
                                <label class="flex items-start gap-3 rounded-2xl border border-slate-200 px-4 py-3 transition hover:border-sky-200 hover:bg-sky-50">
                                    <input
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->name }}"
                                        class="mt-1 rounded border-slate-300 text-sky-600 shadow-sm focus:ring-sky-500"
                                        @checked(in_array($permission->name, $selectedPermissions, true))
                                    >
                                    <span>
                                        <span class="block text-sm font-medium text-slate-800">{{ $permission->name }}</span>
                                        <span class="mt-1 block text-xs text-slate-500">Akses untuk modul {{ $group }}.</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                @error('permissions')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <x-admin.form-actions :cancel-url="route('admin.roles.index')" submit-label="Simpan Role" />
</div>
