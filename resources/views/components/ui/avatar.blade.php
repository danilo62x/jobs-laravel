@props([
    'name' => '',
    'src' => null,
    'size' => 'md',
    'status' => null,
])
@php($sizeClass = [
    'xs' => 'h-7 w-7 text-[10px]',
    'sm' => 'h-9 w-9 text-xs',
    'md' => 'h-11 w-11 text-sm',
    'lg' => 'h-14 w-14 text-base',
    'xl' => 'h-16 w-16 text-lg',
][$size] ?? 'h-11 w-11 text-sm')
@php(
    $initials = collect(preg_split('/\s+/', trim((string) $name)))
        ->filter()->take(2)
        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
        ->implode('') ?: '?'
)
@php($statusColor = ['online' => 'bg-success-500', 'busy' => 'bg-warning-500', 'offline' => 'bg-gray-400'][$status] ?? null)
<span class="relative inline-flex shrink-0">
    @if ($src)
        <img src="{{ $src }}" alt="{{ $name }}" loading="lazy"
            class="rounded-full object-cover {{ $sizeClass }}" />
    @else
        <span class="flex items-center justify-center rounded-full bg-brand-500 font-bold text-white {{ $sizeClass }}">{{ $initials }}</span>
    @endif
    @if ($statusColor)
        <span class="absolute bottom-0 right-0 h-2.5 w-2.5 rounded-full border-2 border-white dark:border-gray-dark {{ $statusColor }}"></span>
    @endif
</span>
