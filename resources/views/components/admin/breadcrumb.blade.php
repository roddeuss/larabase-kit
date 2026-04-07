@props(['items' => []])

@if (count($items) > 0)
    <nav class="mb-6">
        <ol class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
            @foreach ($items as $item)
                <li class="flex items-center gap-2">
                    @if (! $loop->first)
                        <span>/</span>
                    @endif

                    @if (! empty($item['url']) && ! $loop->last)
                        <a href="{{ $item['url'] }}" class="transition hover:text-sky-600">{{ $item['label'] }}</a>
                    @else
                        <span class="{{ $loop->last ? 'font-medium text-slate-700' : '' }}">{{ $item['label'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
