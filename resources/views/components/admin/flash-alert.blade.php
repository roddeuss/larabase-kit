@php
    $type = session('flash.type');
    $message = session('flash.message');

    $styles = match ($type) {
        'error' => 'border-red-200 bg-red-50 text-red-700',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-700',
        default => 'border-emerald-200 bg-emerald-50 text-emerald-700',
    };
@endphp

@if ($message)
    <div class="{{ $styles }} mb-6 rounded-2xl border px-4 py-3 text-sm font-medium shadow-sm">
        {{ $message }}
    </div>
@endif
