<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($areas = ['engenharia','design','dados','marketing','produto','rh','vendas','financeiro','saude','operacoes','educacao'])
    @php($levels = ['junior','pleno','senior'])
    @php($regimes = ['clt','pj','estagio'])
    @php($modes = ['presencial','hibrido','remoto'])

    <div x-data="appJobsPage()">
        {{-- Header --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('appJobs.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-text="$t('appJobs.subtitle')"></p>
            </div>
            <button type="button" @click="openNew()" class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="plus" :size="16" /> <span x-text="$t('appJobs.newJob')"></span>
            </button>
        </div>

        {{-- DataTable --}}
        <div class="surface-card overflow-hidden rounded-xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('appJobs.columns.title')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('appJobs.columns.area')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('appJobs.columns.level')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('appJobs.columns.candidates')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('appJobs.columns.status')"></th>
                            <th class="px-5 py-3 text-right font-medium" x-text="$t('appJobs.columns.actions')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="job in paged" :key="job.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                <td class="px-5 py-3">
                                    <a :href="'{{ url('/app/vagas') }}/' + job.id" class="font-medium text-heading hover:text-brand-600" x-text="job.title"></a>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="$t('areas.' + job.area)"></td>
                                <td class="px-5 py-3 text-muted" x-text="$t('jobs.levels.' + job.level)"></td>
                                <td class="px-5 py-3 text-muted" x-text="$store.jobs.candidateCount(job.id)"></td>
                                <td class="px-5 py-3"><x-jobs.status-pill kind="job" :status="'job.status'" /></td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <button type="button" @click="openEdit(job)" :title="$t('common.edit')" class="rounded-lg p-1.5 text-muted hover:bg-gray-100 dark:hover:bg-gray-800"><x-icon name="edit" :size="16" /></button>
                                        <template x-if="job.status !== 'aberta'">
                                            <button type="button" @click="$store.jobs.publishJob(job.id); $store.ui.notifySuccess($t('appJobs.published'))" :title="$t('appJobs.actions.publish')" class="rounded-lg p-1.5 text-success-600 hover:bg-success-50 dark:hover:bg-success-500/10"><x-icon name="check-circle" :size="16" /></button>
                                        </template>
                                        <template x-if="job.status === 'aberta'">
                                            <button type="button" @click="$store.jobs.pauseJob(job.id); $store.ui.notifySuccess($t('appJobs.paused'))" :title="$t('appJobs.actions.pause')" class="rounded-lg p-1.5 text-warning-600 hover:bg-warning-50 dark:hover:bg-warning-500/10"><x-icon name="minus" :size="16" /></button>
                                        </template>
                                        <template x-if="job.status !== 'encerrada'">
                                            <button type="button" @click="$store.jobs.closeJob(job.id); $store.ui.notifySuccess($t('appJobs.closed'))" :title="$t('appJobs.actions.close')" class="rounded-lg p-1.5 text-error-500 hover:bg-error-50 dark:hover:bg-error-500/10"><x-icon name="x" :size="16" /></button>
                                        </template>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <template x-if="rows.length === 0">
                            <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('common.noResults')"></td></tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div x-show="totalPages > 1" class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm">
                <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page === 1" class="rounded-lg border border-themed px-3 py-1.5 font-medium text-body disabled:opacity-40" x-text="$t('common.previous')"></button>
                <span class="text-muted" x-text="page + ' / ' + totalPages"></span>
                <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages" class="rounded-lg border border-themed px-3 py-1.5 font-medium text-body disabled:opacity-40" x-text="$t('common.next')"></button>
            </div>
        </div>

        {{-- Create / edit modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="modalOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modalOpen = false"></div>
            <div class="surface-card relative w-full max-w-2xl rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="editing ? $t('appJobs.editJob') : $t('appJobs.createJob')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <form class="space-y-4" @submit.prevent="save()">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('appJobs.fields.title')"></label>
                        <input required x-model="form.title" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('appJobs.fields.company')"></label>
                            <select x-model.number="form.companyId" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                <template x-for="c in $store.jobs.companies" :key="c.id">
                                    <option :value="c.id" x-text="c.name"></option>
                                </template>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('appJobs.fields.area')"></label>
                            <select x-model="form.area" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                @foreach ($areas as $a)<option value="{{ $a }}" x-text="$t('areas.{{ $a }}')"></option>@endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('appJobs.fields.level')"></label>
                            <select x-model="form.level" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                @foreach ($levels as $l)<option value="{{ $l }}" x-text="$t('jobs.levels.{{ $l }}')"></option>@endforeach
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('appJobs.fields.regime')"></label>
                            <select x-model="form.regime" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                @foreach ($regimes as $r)<option value="{{ $r }}" x-text="$t('jobs.regimes.{{ $r }}')"></option>@endforeach
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('appJobs.fields.mode')"></label>
                            <select x-model="form.mode" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                @foreach ($modes as $m)<option value="{{ $m }}" x-text="$t('jobs.modes.{{ $m }}')"></option>@endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('appJobs.fields.location')"></label>
                            <input x-model="form.location" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('appJobs.fields.salaryFrom')"></label>
                            <input type="number" x-model.number="form.salaryFrom" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('appJobs.fields.salaryTo')"></label>
                            <input type="number" x-model.number="form.salaryTo" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('appJobs.fields.description')"></label>
                        <textarea rows="3" x-model="form.description" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function appJobsPage() {
                const emptyForm = () => ({
                    title: '', companyId: ($store.jobs.companies[0]?.id ?? 1), area: 'engenharia',
                    level: 'pleno', regime: 'clt', mode: 'hibrido', location: '', salaryFrom: 0, salaryTo: 0, description: '',
                });
                return {
                    modalOpen: false,
                    editing: null,
                    page: 1,
                    pageSize: 10,
                    form: emptyForm(),
                    get rows() { return $store.jobs.jobs; },
                    get totalPages() { return Math.max(1, Math.ceil(this.rows.length / this.pageSize)); },
                    get paged() { return window.jbHelpers.paginate(this.rows, this.page, this.pageSize); },
                    openNew() {
                        this.editing = null;
                        this.form = emptyForm();
                        this.modalOpen = true;
                    },
                    openEdit(job) {
                        this.editing = job;
                        this.form = {
                            title: job.title, companyId: job.companyId, area: job.area, level: job.level,
                            regime: job.regime, mode: job.mode, location: job.location,
                            salaryFrom: job.salaryFrom, salaryTo: job.salaryTo, description: job.description,
                        };
                        this.modalOpen = true;
                    },
                    save() {
                        const payload = {
                            ...this.form,
                            companyId: Number(this.form.companyId),
                            salaryFrom: Number(this.form.salaryFrom),
                            salaryTo: Number(this.form.salaryTo),
                        };
                        if (this.editing) {
                            $store.jobs.updateJob(this.editing.id, payload);
                            $store.ui.notifySuccess($t('appJobs.updated'));
                        } else {
                            $store.jobs.createJob({ ...payload, requirements: [], benefits: [], status: 'aberta' });
                            $store.ui.notifySuccess($t('appJobs.created'));
                        }
                        this.modalOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
