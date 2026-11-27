@props([
    'score' => 'cand.score',  {{-- Alpine JS expression resolving to a 0–100 number --}}
    'size' => 'sm',           {{-- sm | md --}}
])
{{-- Recruiter-score chip (mirrors jobs/react ScoreBadge). Tone by score band. --}}
@php($dims = $size === 'md' ? 'h-9 px-3 text-sm' : 'h-6 px-2 text-xs')
<span class="inline-flex items-center justify-center gap-1 rounded-full font-semibold {{ $dims }}"
    :class="{
        'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': ({!! $score !!}) >= 80,
        'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500': ({!! $score !!}) >= 60 && ({!! $score !!}) < 80,
        'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400': ({!! $score !!}) < 60,
    }"
    x-text="{!! $score !!}"></span>
