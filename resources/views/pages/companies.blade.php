<x-layout.marketing :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" x-data="{ query: '',
        get filtered() {
            const q = this.query.trim().toLowerCase();
            if (!q) return $store.jobs.companies;
            return $store.jobs.companies.filter(c => c.name.toLowerCase().includes(q) || c.industry.toLowerCase().includes(q));
        } }">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-heading" x-text="$t('companies.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('companies.subtitle')"></p>
        </div>

        <div class="relative max-w-md">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><x-icon name="search" :size="16" /></span>
            <input x-model="query" :placeholder="$t('common.search')"
                class="focus-ring h-11 w-full rounded-lg border border-themed bg-card-bg py-2 pl-9 pr-3 text-sm text-body surface-card" />
        </div>

        <template x-if="filtered.length === 0">
            <div class="surface-card mt-6 flex flex-col items-center rounded-2xl border py-16 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800"><x-icon name="building" :size="26" /></span>
                <p class="mt-4 text-base font-semibold text-heading" x-text="$t('companies.empty')"></p>
            </div>
        </template>

        <template x-if="filtered.length > 0">
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="company in filtered" :key="company.id">
                    <div><x-jobs.company-card /></div>
                </template>
            </div>
        </template>
    </div>
</x-layout.marketing>
