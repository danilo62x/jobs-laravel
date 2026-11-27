<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($areaKey = $job['area'])
    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="jobDetail(@js($job), @js($company))">

        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-1.5 text-sm">
                <li><a href="{{ route('jobs') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.jobs')"></a></li>
                <li class="flex items-center gap-1.5"><x-icon name="chevron-right" :size="14" class="text-gray-400" /><span class="font-medium text-heading">{{ $job['title'] }}</span></li>
            </ol>
        </nav>

        <div class="surface-card mt-6 rounded-2xl border p-6 md:p-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div class="flex items-start gap-4">
                    <x-jobs.logo src="company?.logo" name="company?.name" size="lg" />
                    <div>
                        <h1 class="text-2xl font-bold text-heading md:text-3xl">{{ $job['title'] }}</h1>
                        <p class="mt-1 text-sm text-muted">{{ $company['name'] ?? '' }}</p>
                        <p class="mt-1 flex items-center gap-1 text-xs text-muted">
                            <x-icon name="clock" :size="13" /> <span x-text="$t('jobs.postedAt')"></span> <span x-text="$fromNow('{{ $job['postedAt'] }}')"></span>
                        </p>
                    </div>
                </div>
                @php($jobColor = ['aberta' => ['bg' => 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500', 'dot' => 'bg-success-500'], 'pausada' => ['bg' => 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500', 'dot' => 'bg-warning-500'], 'encerrada' => ['bg' => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300', 'dot' => 'bg-gray-400']][$job['status']])
                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium {{ $jobColor['bg'] }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $jobColor['dot'] }}"></span>
                    <span x-text="$t('jobs.statuses.{{ $job['status'] }}')"></span>
                </span>
            </div>

            <div class="mt-5 flex flex-wrap gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300"><x-icon name="map-pin" :size="12" /> {{ $job['location'] }}</span>
                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300" x-text="$t('jobs.modes.{{ $job['mode'] }}')"></span>
                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300" x-text="$t('jobs.levels.{{ $job['level'] }}')"></span>
                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300" x-text="$t('jobs.regimes.{{ $job['regime'] }}')"></span>
                <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400" x-text="$t('areas.{{ $areaKey }}')"></span>
            </div>

            <div class="mt-6 rounded-xl border border-themed p-4">
                <p class="text-xs text-muted" x-text="$t('jobs.salaryRange')"></p>
                <p class="mt-1 text-lg font-bold text-brand-600 dark:text-brand-400" x-text="$salary({{ $job['salaryFrom'] }}, {{ $job['salaryTo'] }})"></p>
            </div>

            <div class="mt-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('jobs.about')"></h2>
                <p class="mt-2 text-sm text-muted">{{ $job['description'] }}</p>
            </div>

            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <div>
                    <h2 class="text-base font-semibold text-heading" x-text="$t('jobs.requirements')"></h2>
                    <ul class="mt-3 space-y-2">
                        @foreach ($job['requirements'] as $r)
                            <li class="flex items-start gap-2 text-sm text-body"><x-icon name="check" :size="16" class="mt-0.5 text-brand-500" /> {{ $r }}</li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h2 class="text-base font-semibold text-heading" x-text="$t('jobs.benefits')"></h2>
                    <ul class="mt-3 space-y-2">
                        @foreach ($job['benefits'] as $b)
                            <li class="flex items-start gap-2 text-sm text-body"><x-icon name="heart" :size="16" class="mt-0.5 text-success-500" /> {{ $b }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            @if ($company)
                <div class="mt-6 rounded-xl border border-themed p-4">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('jobs.aboutCompany')"></h2>
                    <div class="mt-3 flex items-start gap-3">
                        <x-jobs.logo src="company.logo" name="company.name" size="md" />
                        <div>
                            <p class="text-sm font-medium text-heading">{{ $company['name'] }}</p>
                            <p class="mt-0.5 text-sm text-muted">{{ $company['about'] }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <button type="button" @click="openModal()" @disabled($job['status'] !== 'aberta')
                class="mt-8 flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600 disabled:opacity-50 sm:w-auto sm:px-8">
                <x-icon name="user-plus" :size="18" />
                <span x-text="'{{ $job['status'] }}' === 'aberta' ? $t('jobs.apply') : $t('jobs.applyForm.closed')"></span>
            </button>
        </div>

        {{-- Apply modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="modalOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modalOpen = false"></div>
            <div class="surface-card relative w-full max-w-lg rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('jobs.applyForm.title', { job: job.title })"></h3>
                    <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <form class="space-y-4" @submit.prevent="submit()">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('jobs.applyForm.name')"></label>
                        <input required x-model="draft.name" @blur="persist()" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('jobs.applyForm.email')"></label>
                            <input required type="email" x-model="draft.email" @blur="persist()" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading"><span x-text="$t('jobs.applyForm.phone')"></span> <span class="text-xs text-muted">(<span x-text="$t('common.optional')"></span>)</span></label>
                            <input x-model="draft.phone" @blur="persist()" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading"><span x-text="$t('jobs.applyForm.linkedin')"></span> <span class="text-xs text-muted">(<span x-text="$t('common.optional')"></span>)</span></label>
                        <input x-model="draft.linkedin" @blur="persist()" placeholder="https://linkedin.com/in/..." class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('jobs.applyForm.message')"></label>
                        <textarea rows="3" x-model="draft.message" @blur="persist()" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
                        <p class="text-xs text-muted" x-text="$t('jobs.applyForm.draftSaved')"></p>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('jobs.applyForm.submit')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function jobDetail(job, company) {
                return {
                    job,
                    company,
                    modalOpen: false,
                    draft: { name: '', email: '', phone: '', linkedin: '', message: '' },
                    openModal() {
                        // restore any persisted draft for this job slug
                        if ($store.apply.jobSlug === this.job.slug) {
                            this.draft = { ...this.draft, ...$store.apply.draft };
                        }
                        this.modalOpen = true;
                    },
                    persist() {
                        $store.apply.setDraft(this.job.slug, this.draft);
                    },
                    submit() {
                        $store.jobs.applyToJob(this.job.id, {
                            name: this.draft.name,
                            email: this.draft.email,
                            phone: this.draft.phone,
                            resume: this.draft.message,
                        });
                        $store.ui.notifySuccess($t('jobs.applyForm.success'));
                        $store.apply.clearDraft();
                        this.draft = { name: '', email: '', phone: '', linkedin: '', message: '' };
                        this.modalOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.marketing>
