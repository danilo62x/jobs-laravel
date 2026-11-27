@props([
    'src' => null,   {{-- Alpine JS expression resolving to the logo URL --}}
    'name' => null,  {{-- Alpine JS expression resolving to the company name (for alt + initials fallback) --}}
    'size' => 'md',  {{-- sm | md | lg --}}
])
@php($sizeClass = [
    'sm' => 'h-9 w-9 text-xs',
    'md' => 'h-12 w-12 text-sm',
    'lg' => 'h-16 w-16 text-lg',
][$size] ?? 'h-12 w-12 text-sm')
{{-- Square company logo with initials fallback (mirrors jobs/react Logo). src/name are Alpine expressions. --}}
<span class="shrink-0">
    <template x-if="{!! $src !!}">
        <img :src="{!! $src !!}" :alt="{!! $name !!}" loading="lazy"
            class="shrink-0 rounded-xl border border-themed object-cover {{ $sizeClass }}" />
    </template>
    <template x-if="!({!! $src !!})">
        <span class="flex shrink-0 items-center justify-center rounded-xl bg-brand-500 font-bold text-white {{ $sizeClass }}"
            x-text="(({!! $name !!}) || '?').trim().split(/\s+/).slice(0,2).map(p => (p[0]||'').toUpperCase()).join('')"></span>
    </template>
</span>
