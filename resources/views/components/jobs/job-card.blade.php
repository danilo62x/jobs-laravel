{{--
  Job board / ATS job card. Rendered inside an Alpine x-for over a `job` object
  (mirrors jobs/react JobCard). `variant` = public (view CTA) | admin (candidate count).
--}}
@props(['variant' => 'public'])
<div class="surface-card flex flex-col rounded-2xl border p-5 transition hover:shadow-theme-md">
    <div class="flex items-start justify-between gap-3">
        <div>
            <h3 class="text-base font-semibold text-heading" x-text="job.title"></h3>
            <p class="mt-1 text-xs text-muted" x-text="$store.jobs.companyName(job.companyId)"></p>
        </div>
        <x-jobs.status-pill kind="job" :status="'job.status'" />
    </div>

    <div class="mt-4 flex flex-wrap gap-2">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
            <x-icon name="map-pin" :size="12" /> <span x-text="job.location"></span>
        </span>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
            <x-icon name="briefcase" :size="12" /> <span x-text="$t('jobs.modes.' + job.mode)"></span>
        </span>
        <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300" x-text="$t('jobs.levels.' + job.level)"></span>
        <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400" x-text="$t('areas.' + job.area)"></span>
    </div>

    <p class="mt-4 line-clamp-2 text-sm text-muted" x-text="job.description"></p>

    <p class="mt-4 text-sm font-semibold text-brand-600 dark:text-brand-400" x-text="$salary(job.salaryFrom, job.salaryTo)"></p>

    <div class="mt-4 flex items-center justify-between border-t border-themed pt-4">
        @if ($variant === 'admin')
            <span class="flex items-center gap-1.5 text-xs text-muted">
                <x-icon name="users" :size="14" />
                <span x-text="$t('jobs.candidates', { count: $store.jobs.candidateCount(job.id) })"></span>
            </span>
            <a :href="'{{ url('/app/vagas') }}/' + job.id"
                class="flex items-center gap-1.5 rounded-lg border border-themed px-3 py-1.5 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                <span x-text="$t('appJobs.actions.pipeline')"></span> <x-icon name="arrow-right" :size="14" />
            </a>
        @else
            <span class="flex items-center gap-1 text-xs text-muted">
                <x-icon name="clock" :size="13" /> <span x-text="$fromNow(job.postedAt)"></span>
            </span>
            <a :href="'{{ url('/vagas') }}/' + job.slug"
                class="flex items-center gap-1.5 rounded-lg bg-brand-500 px-3.5 py-2 text-xs font-medium text-white transition hover:bg-brand-600">
                <span x-text="$t('jobs.viewJob')"></span> <x-icon name="arrow-right" :size="14" />
            </a>
        @endif
    </div>
</div>
