{{-- Company card. Rendered inside an Alpine x-for over a `company` object (mirrors jobs/react CompanyCard). --}}
<div class="surface-card flex flex-col rounded-2xl border p-5 transition hover:shadow-theme-md">
    <div class="flex items-center gap-3">
        <x-jobs.logo src="company.logo" name="company.name" size="md" />
        <div class="min-w-0">
            <h3 class="truncate text-base font-semibold text-heading" x-text="company.name"></h3>
            <p class="truncate text-xs text-muted" x-text="company.industry"></p>
        </div>
    </div>

    <p class="mt-4 line-clamp-2 text-sm text-muted" x-text="company.about"></p>

    <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted">
        <span class="flex items-center gap-1"><x-icon name="map-pin" :size="13" /> <span x-text="company.location"></span></span>
        <span class="flex items-center gap-1"><x-icon name="users" :size="13" /> <span x-text="$t('companies.sizes.' + company.size)"></span></span>
    </div>

    <div class="mt-4 flex items-center justify-between border-t border-themed pt-4">
        <span class="text-xs font-medium text-brand-600 dark:text-brand-400"
            x-text="$t('companies.openJobs', { count: window.jbHelpers.openJobsCount($store.jobs.jobs, company.id) })"></span>
        <a :href="'{{ url('/vagas') }}?empresa=' + company.id"
            class="flex items-center gap-1.5 text-xs font-medium text-body transition hover:text-brand-600">
            <span x-text="$t('companies.viewJobs')"></span> <x-icon name="arrow-right" :size="14" />
        </a>
    </div>
</div>
