@props([
    'name' => 'square-3-stack-3d',
    'class' => 'h-5 w-5',
])

@switch($name)
    @case('home')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10.5 12 3l9 7.5M5.25 9.75V21h13.5V9.75" />
        </svg>
        @break
    @case('shield-check')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12.75 11.25 15 15 9.75M5.25 5.654 12 3l6.75 2.654v5.094c0 4.155-2.64 7.85-6.75 9.252-4.11-1.402-6.75-5.097-6.75-9.252V5.654Z" />
        </svg>
        @break
    @case('users')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 21a6 6 0 0 0-12 0M15 7.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 10.5a4.5 4.5 0 0 0-3.75-4.434M18 3.75a3 3 0 0 1 0 5.25" />
        </svg>
        @break
    @case('folder')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 7.5A2.25 2.25 0 0 1 4.5 5.25h4.56a2.25 2.25 0 0 1 1.59.66l1.44 1.44c.422.422.994.66 1.59.66h5.81a2.25 2.25 0 0 1 2.25 2.25v7.5A2.25 2.25 0 0 1 19.5 20.25h-15A2.25 2.25 0 0 1 2.25 18V7.5Z" />
        </svg>
        @break
    @case('settings')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m10.5 6 1.5-3 1.5 3 3.318.482-2.4 2.339.567 3.304L12 10.5l-2.985 1.625.567-3.304-2.4-2.34L10.5 6ZM19.5 15l.75-1.5.75 1.5 1.654.24-1.197 1.168.283 1.652L21 17.25l-1.49.81.283-1.652-1.197-1.168L19.5 15ZM3 15l.75-1.5L4.5 15l1.654.24-1.197 1.168.283 1.652L3.75 17.25l-1.49.81.283-1.652L1.346 15.24 3 15Z" />
        </svg>
        @break
    @case('bars-3')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
        @break
    @case('logout')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m-6-3h11.25m0 0-3-3m3 3-3 3" />
        </svg>
        @break
    @case('chevron-down')
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
        </svg>
        @break
    @default
        <svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.5 5.25h15v13.5h-15z" />
        </svg>
@endswitch
