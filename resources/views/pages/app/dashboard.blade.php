<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="{
        get jobs() { return $store.jobs.jobs; },
        get candidates() { return $store.jobs.candidates; },
        get metrics() { return window.jbHelpers.computeMetrics(this.jobs, this.candidates); },
        get recent() { return window.jbHelpers.recentJobs(this.jobs, 5); },
        get advance() { return window.jbHelpers.candidatesToAdvance(this.candidates, 5); },
        advanceCandidate(id, current) {
            const stages = window.jbHelpers.stages();
            const idx = stages.findIndex(s => s.id === current);
            const next = stages[Math.min(idx + 1, stages.length - 1)];
            $store.jobs.moveStage(id, next.id);
            $store.ui.notifySuccess($t('ats.moved', { stage: $t('stages.' + next.nameKey) }));
        },
    }">
        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('dashboard.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('dashboard.subtitle')"></p>
        </div>

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stats-card titleKey="dashboard.kpis.openJobs" value="metrics.openJobs" icon="briefcase" accent="brand" trend="up" trendValue="+12%" />
            <x-ui.stats-card titleKey="dashboard.kpis.candidates" value="metrics.candidates" icon="users" accent="info" trend="up" trendValue="+8%" />
            <x-ui.stats-card titleKey="dashboard.kpis.hires" value="metrics.hires" icon="award" accent="success" trend="up" trendValue="+2" />
            <x-ui.stats-card titleKey="dashboard.kpis.avgTime" value="$t('dashboard.kpis.days', { count: metrics.avgTimeToHire })" icon="clock" accent="warning" trend="down" trendValue="-3d" />
        </div>

        {{-- Charts --}}
        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 lg:col-span-2">
                <h3 class="mb-4 text-base font-semibold text-heading" x-text="$t('dashboard.applicationsChart')"></h3>
                <div x-data="applicationsChart()" x-init="render()" x-ref="el"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="mb-4 text-base font-semibold text-heading" x-text="$t('dashboard.funnelChart')"></h3>
                <div x-data="funnelChart()" x-init="render()" x-ref="el"></div>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Recent jobs --}}
            <div class="surface-card rounded-2xl border p-5">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.recentJobs')"></h3>
                    <a href="{{ route('app.jobs') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <ul class="divide-y divide-themed">
                    <template x-for="j in recent" :key="j.id">
                        <li class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <a :href="'{{ url('/app/vagas') }}/' + j.id" class="truncate text-sm font-medium text-heading hover:text-brand-600" x-text="j.title"></a>
                                <p class="mt-0.5 flex items-center gap-1 text-xs text-muted"><x-icon name="clock" :size="12" /> <span x-text="$fromNow(j.postedAt)"></span></p>
                            </div>
                            <x-jobs.status-pill kind="job" :status="'j.status'" />
                        </li>
                    </template>
                </ul>
            </div>

            {{-- Candidates to advance --}}
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="mb-4 text-base font-semibold text-heading" x-text="$t('dashboard.toAdvance')"></h3>
                <template x-if="advance.length === 0">
                    <p class="py-8 text-center text-sm text-muted" x-text="$t('dashboard.noToAdvance')"></p>
                </template>
                <ul class="divide-y divide-themed" x-show="advance.length > 0">
                    <template x-for="c in advance" :key="c.id">
                        <li class="flex items-center gap-3 py-3">
                            <img :src="c.avatar" :alt="c.name" loading="lazy" class="h-9 w-9 shrink-0 rounded-full object-cover" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="c.name"></p>
                                <p class="truncate text-xs text-muted"><span x-text="$store.jobs.jobTitle(c.jobId)"></span> · <span x-text="$t('stages.' + c.stage)"></span></p>
                            </div>
                            <x-jobs.score-badge :score="'c.score'" />
                            <button type="button" @click="advanceCandidate(c.id, c.stage)"
                                class="flex items-center gap-1 rounded-lg border border-themed px-2.5 py-1.5 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                <span x-text="$t('dashboard.advance')"></span> <x-icon name="arrow-right" :size="13" />
                            </button>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function chartBase() {
                const dark = Alpine.store('ui').darkMode;
                const fg = dark ? '#98a2b3' : '#667085';
                const grid = dark ? '#1f2937' : '#e4e7ec';
                return {
                    chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                    grid: { borderColor: grid, strokeDashArray: 4 },
                    tooltip: { theme: dark ? 'dark' : 'light' },
                    legend: { labels: { colors: fg } },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                };
            }

            function applicationsChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        const s = window.jbHelpers.applicationsSeries();
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'area', height: 300 },
                            colors: ['#465fff', '#12b76a'],
                            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                            legend: { ...base.legend, show: true, position: 'top' },
                            xaxis: { categories: s.categories },
                            series: [
                                { name: $t('dashboard.applicationsChart'), data: s.applications },
                                { name: $t('dashboard.kpis.hires'), data: s.hires },
                            ],
                        });
                        this.chart.render();
                    },
                };
            }

            function funnelChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        const f = window.jbHelpers.funnel(Alpine.store('jobs').candidates);
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'bar', height: 300 },
                            plotOptions: { bar: { horizontal: true, borderRadius: 3, barHeight: '60%' } },
                            colors: ['#465fff'],
                            xaxis: { categories: f.map(s => $t('stages.' + s.nameKey)) },
                            series: [{ name: $t('dashboard.kpis.candidates'), data: f.map(s => s.count) }],
                        });
                        this.chart.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
