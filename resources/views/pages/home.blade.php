<x-layout.marketing :pageTitle="$pageTitle ?? null">
    <div x-data="{
        query: '',
        location: '',
        get openJobs() { return $store.jobs.jobs.filter(j => j.status === 'aberta'); },
        get areas() { return window.jbHelpers.jobAreas(this.openJobs).slice(0, 8); },
        get featured() { return window.jbHelpers.recentJobs(this.openJobs, 6); },
        get featuredCompanies() { return $store.jobs.companies.slice(0, 6); },
        get stats() {
            return {
                jobs: window.jbHelpers.openJobsCount($store.jobs.jobs),
                companies: $store.jobs.companies.length,
                hires: $store.jobs.candidates.filter(c => c.stage === 'contratado').length,
            };
        },
        search() {
            $store.search.setMany({ query: this.query, location: this.location });
            window.location.href = '{{ route('jobs') }}';
        },
    }">
        {{-- Hero --}}
        <section class="relative overflow-hidden">
            <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-50 via-white to-brand-100/60 dark:from-gray-900 dark:via-gray-dark dark:to-gray-900"></div>
            <div class="mx-auto max-w-5xl px-4 py-20 text-center sm:px-6 lg:px-8 lg:py-28">
                <h1 class="text-4xl font-bold tracking-tight text-heading sm:text-5xl" x-text="$t('home.heroTitle')"></h1>
                <p class="mx-auto mt-5 max-w-2xl text-lg text-muted" x-text="$t('home.heroSubtitle')"></p>

                <form @submit.prevent="search()" class="surface-card mx-auto mt-10 flex max-w-3xl flex-col gap-3 rounded-2xl border p-3 shadow-theme-lg sm:flex-row">
                    <div class="relative flex-1">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><x-icon name="search" :size="18" /></span>
                        <input x-model="query" :placeholder="$t('jobs.searchTitle')"
                            class="focus-ring h-12 w-full rounded-lg border border-themed bg-transparent pl-11 pr-3 text-sm text-body" />
                    </div>
                    <div class="relative flex-1">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><x-icon name="map-pin" :size="18" /></span>
                        <input x-model="location" :placeholder="$t('jobs.locationPlaceholder')"
                            class="focus-ring h-12 w-full rounded-lg border border-themed bg-transparent pl-11 pr-3 text-sm text-body" />
                    </div>
                    <button type="submit" class="flex h-12 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600">
                        <x-icon name="search" :size="18" /> <span x-text="$t('home.searchButton')"></span>
                    </button>
                </form>

                <div class="mx-auto mt-12 grid max-w-2xl grid-cols-3 gap-6">
                    <div>
                        <p class="text-3xl font-bold text-brand-600 dark:text-brand-400"><span x-text="stats.jobs"></span>+</p>
                        <p class="mt-1 text-sm text-muted" x-text="$t('home.stats.jobs')"></p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-brand-600 dark:text-brand-400"><span x-text="stats.companies"></span>+</p>
                        <p class="mt-1 text-sm text-muted" x-text="$t('home.stats.companies')"></p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-brand-600 dark:text-brand-400"><span x-text="stats.hires"></span>+</p>
                        <p class="mt-1 text-sm text-muted" x-text="$t('home.stats.hires')"></p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Popular areas --}}
        <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-heading" x-text="$t('home.popularAreas')"></h2>
            <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                <template x-for="a in areas" :key="a.area">
                    <a :href="'{{ route('jobs') }}?area=' + a.area"
                        class="surface-card flex items-center justify-between rounded-xl border p-4 text-left transition hover:shadow-theme-md">
                        <div>
                            <p class="text-sm font-semibold text-heading" x-text="$t('areas.' + a.area)"></p>
                            <p class="mt-0.5 text-xs text-muted" x-text="$t('jobs.results', { count: a.count })"></p>
                        </div>
                        <x-icon name="arrow-right" :size="16" class="text-brand-500" />
                    </a>
                </template>
            </div>
        </section>

        {{-- Featured jobs --}}
        <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between">
                <h2 class="text-2xl font-bold text-heading" x-text="$t('home.featuredJobs')"></h2>
                <a href="{{ route('jobs') }}" class="flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-700">
                    <span x-text="$t('common.viewAll')"></span> <x-icon name="arrow-right" :size="15" />
                </a>
            </div>
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="job in featured" :key="job.id">
                    <div><x-jobs.job-card /></div>
                </template>
            </div>
        </section>

        {{-- Featured companies --}}
        <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between">
                <h2 class="text-2xl font-bold text-heading" x-text="$t('home.featuredCompanies')"></h2>
                <a href="{{ route('companies') }}" class="flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-700">
                    <span x-text="$t('common.viewAll')"></span> <x-icon name="arrow-right" :size="15" />
                </a>
            </div>
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="company in featuredCompanies" :key="company.id">
                    <div><x-jobs.company-card /></div>
                </template>
            </div>
        </section>

        {{-- How it works --}}
        <section class="bg-card-bg surface-card border-y border-themed">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <h2 class="text-center text-2xl font-bold text-heading" x-text="$t('home.howItWorks')"></h2>
                <div class="mt-10 grid gap-8 md:grid-cols-3">
                    @foreach ([['search', 'step1Title', 'step1Desc'], ['user-plus', 'step2Title', 'step2Desc'], ['award', 'step3Title', 'step3Desc']] as $i => $step)
                        <div class="text-center">
                            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <x-icon name="{{ $step[0] }}" :size="26" />
                            </span>
                            <p class="mt-4 text-xs font-semibold text-brand-500">0{{ $i + 1 }}</p>
                            <h3 class="mt-1 text-lg font-semibold text-heading" x-text="$t('home.{{ $step[1] }}')"></h3>
                            <p class="mt-2 text-sm text-muted" x-text="$t('home.{{ $step[2] }}')"></p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-brand-500 px-6 py-14 text-center text-white sm:px-12">
                <h2 class="text-3xl font-bold" x-text="$t('home.ctaTitle')"></h2>
                <p class="mx-auto mt-3 max-w-xl text-brand-50" x-text="$t('home.ctaDesc')"></p>
                <a href="{{ route('register') }}"
                    class="mt-8 inline-flex h-12 items-center gap-2 rounded-lg bg-white px-7 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                    <x-icon name="file-text" :size="18" /> <span x-text="$t('home.ctaButton')"></span>
                </a>
            </div>
        </section>
    </div>
</x-layout.marketing>
