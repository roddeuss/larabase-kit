<section>
    <header>
        <h2 class="text-lg font-semibold text-slate-900">
            Profile Information
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Kelola identitas akun, foto profil, dan pengaturan dasar akun Anda.
        </p>
    </header>

    <form method="post" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="grid gap-6 lg:grid-cols-[220px_1fr]">
            <div>
                <label class="block text-sm font-medium text-slate-700">Profile Photo</label>
                <div class="mt-3 flex items-center gap-4">
                    @if ($user->profile_photo_url)
                        <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="h-20 w-20 rounded-full object-cover">
                    @else
                        <div class="flex h-20 w-20 items-center justify-center rounded-full bg-slate-900 text-lg font-semibold text-white">
                            {{ $user->initials }}
                        </div>
                    @endif
                </div>

                <div class="mt-4 space-y-3">
                    <input
                        id="profile_photo"
                        name="profile_photo"
                        type="file"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-slate-800"
                    >
                    <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remove_profile_photo" value="1" class="rounded border-slate-300 text-slate-900 focus:ring-slate-900">
                        <span>Hapus foto profil saat ini</span>
                    </label>
                    <x-input-error :messages="$errors->get('profile_photo')" class="mt-2" />
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input id="name" name="name" type="text" class="mt-2 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" name="email" type="email" class="mt-2 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />
                </div>

                <div>
                    <x-input-label for="phone" value="Phone" />
                    <x-text-input id="phone" name="phone" type="text" class="mt-2 block w-full" :value="old('phone', $user->phone)" autocomplete="tel" />
                    <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                </div>

                <div>
                    <x-input-label for="timezone" value="Timezone" />
                    <select id="timezone" name="timezone" class="mt-2 block w-full rounded-2xl border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                        @foreach ($timezoneOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('timezone', $user->timezone) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('timezone')" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="bio" value="Bio" />
                    <textarea id="bio" name="bio" rows="4" class="mt-2 block w-full rounded-2xl border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">{{ old('bio', $user->bio) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('bio')" />
                </div>

                <div>
                    <x-input-label for="locale" value="Language" />
                    <select id="locale" name="locale" class="mt-2 block w-full rounded-2xl border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                        @foreach ($localeOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('locale', $user->locale) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('locale')" />
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4 border-t border-slate-200 pt-6">
            <x-primary-button>Simpan Perubahan</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-slate-600"
                >Tersimpan.</p>
            @endif
        </div>
    </form>
</section>
