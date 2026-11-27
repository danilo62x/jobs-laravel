@props([
    'label' => 'skill',  {{-- Alpine JS expression resolving to the skill label --}}
])
{{-- Skill chip (mirrors jobs/react SkillTag). --}}
<span class="inline-flex items-center rounded-md bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
    x-text="{!! $label !!}"></span>
