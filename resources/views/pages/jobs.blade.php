<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($areas = ['engenharia','design','dados','marketing','produto','rh','vendas','financeiro','saude','operacoes','educacao'])
    @php($levels = ['junior','pleno','senior'])
    @php($regimes = ['clt','pj','estagio'])
    @php($modes = ['presencial','hibrido','remoto'])

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" x-data="jobsPage()">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-heading" x-text="$t('jobs.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('jobs.subtitle')"></p>
        </div>

        {{-- Filter bar --}}
        <div class="surface-card rounded-2xl border p-4">
            <div class="flex flex-col gap-3 lg:flex-row">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="16" /></span>
                    <input type="text" :placeholder="$t('jobs.searchTitle')"
                        :value="$store.search.query" @input="$store.search.setFilter('query', $event.target.value); page = 1"
                        class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent pl-9 pr-3 text-sm text-body" />
                </div>
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="map-pin" :size="16" /></span>
                    <input type="text" :placeholder="$t('jobs.locationPlaceholder')"
                        :value="$store.search.location" @input="$store.search.setFilter('location', $event.target.value); page = 1"
                        class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent pl-9 pr-3 text-sm text-body" />
                </div>
            </div>
            <div class="mt-3 flex flex-wrap gap-3">
                <select @change="$store.search.setFilter('area', $event.target.value); page = 1"
                    class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                    <option value="" x-text="$t('jobs.filters.area')"></option>
                    @foreach ($areas as $a)
                        <option value="{{ $a }}" :selected="$store.search.area === '{{ $a }}'" x-text="$t('areas.{{ $a }}')"></option>
                    @endforeach
                </select>
                <select @change="$store.search.setFilter('level', $event.target.value); page = 1"
                    class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                    <option value="" x-text="$t('jobs.filters.level')"></option>
                    @foreach ($levels as $l)
                        <option value="{{ $l }}" :selected="$store.search.level === '{{ $l }}'" x-text="$t('jobs.levels.{{ $l }}')"></option>
                    @endforeach
                </select>
                <select @change="$store.search.setFilter('regime', $event.target.value); page = 1"
                    class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                    <option value="" x-text="$t('jobs.filters.regime')"></option>
                    @foreach ($regimes as $r)
                        <option value="{{ $r }}" :selected="$store.search.regime === '{{ $r }}'" x-text="$t('jobs.regimes.{{ $r }}')"></option>
                    @endforeach
                </select>
                <select @change="$store.search.setFilter('mode', $event.target.value); page = 1"
                    class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                    <option value="" x-text="$t('jobs.filters.mode')"></option>
                    @foreach ($modes as $m)
                        <option value="{{ $m }}" :selected="$store.search.mode === '{{ $m }}'" x-text="$t('jobs.modes.{{ $m }}')"></option>
                    @endforeach
                </select>
                <button type="button" @click="$store.search.reset(); page = 1"
                    class="ml-auto flex h-10 items-center gap-1.5 rounded-lg border border-themed px-3 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                    <x-icon name="x" :size="14" /> <span x-text="$t('common.clear')"></span>
                </button>
            </div>
        </div>

        <p class="mt-6 text-sm text-muted" x-text="$t('jobs.results', { count: filtered.length })"></p>

        <template x-if="filtered.length === 0">
            <div class="surface-card mt-4 flex flex-col items-center rounded-2xl border py-16 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800"><x-icon name="briefcase" :size="26" /></span>
                <p class="mt-4 text-base font-semibold text-heading" x-text="$t('jobs.empty')"></p>
                <p class="mt-1 text-sm text-muted" x-text="$t('jobs.emptyDesc')"></p>
            </div>
        </template>

        <template x-if="filtered.length > 0">
            <div>
                <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <template x-for="job in paged" :key="job.id">
                        <div><x-jobs.job-card /></div>
                    </template>
                </div>
                <div x-show="totalPages > 1" class="mt-8 flex items-center justify-center gap-2">
                    <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page === 1"
                        class="rounded-lg border border-themed px-3 py-1.5 text-sm font-medium text-body disabled:opacity-40" x-text="$t('common.previous')"></button>
                    <span class="px-2 text-sm text-muted" x-text="page + ' / ' + totalPages"></span>
                    <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages"
                        class="rounded-lg border border-themed px-3 py-1.5 text-sm font-medium text-body disabled:opacity-40" x-text="$t('common.next')"></button>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function jobsPage() {
                return {
                    page: 1,
                    pageSize: 9,
                    init() {
                        const params = new URLSearchParams(window.location.search);
                        const patch = {};
                        if (params.get('area')) patch.area = params.get('area');
                        if (params.get('empresa')) patch.companyId = Number(params.get('empresa'));
                        if (params.get('q')) patch.query = params.get('q');
                        if (Object.keys(patch).length) $store.search.setMany(patch);
                    },
                    get filtered() {
                        return window.jbHelpers.filterJobs($store.jobs.jobs, {
                            openOnly: true,
                            query: $store.search.query,
                            location: $store.search.location,
                            area: $store.search.area,
                            level: $store.search.level,
                            regime: $store.search.regime,
                            mode: $store.search.mode,
                            companyId: $store.search.companyId,
                        });
                    },
                    get totalPages() { return Math.max(1, Math.ceil(this.filtered.length / this.pageSize)); },
                    get paged() { return window.jbHelpers.paginate(this.filtered, this.page, this.pageSize); },
                };
            }
        </script>
    @endpush
</x-layout.marketing>
