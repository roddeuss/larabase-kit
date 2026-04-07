@props([
    'cancelUrl' => null,
    'submitLabel' => 'Simpan',
])

<div class="flex flex-col gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-end">
    @if ($cancelUrl)
        <a href="{{ $cancelUrl }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:border-slate-300 hover:text-slate-900">
            Batal
        </a>
    @endif

    <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800">
        {{ $submitLabel }}
    </button>
</div>
