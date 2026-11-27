<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($sizes = ['startup','pequena','media','grande'])

    <div x-data="appCompaniesPage()">
        {{-- Header --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('appCompanies.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-text="$t('appCompanies.subtitle')"></p>
            </div>
            <button type="button" @click="openNew()" class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="plus" :size="16" /> <span x-text="$t('appCompanies.newCompany')"></span>
            </button>
        </div>

        {{-- Table --}}
        <div class="surface-card overflow-hidden rounded-xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('appCompanies.columns.name')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('appCompanies.columns.industry')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('appCompanies.columns.location')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('appCompanies.columns.openJobs')"></th>
                            <th class="px-5 py-3 text-right font-medium" x-text="$t('appCompanies.columns.actions')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="company in $store.jobs.companies" :key="company.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <x-jobs.logo src="company.logo" name="company.name" size="sm" />
                                        <span class="font-medium text-heading" x-text="company.name"></span>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="company.industry"></td>
                                <td class="px-5 py-3 text-muted" x-text="company.location"></td>
                                <td class="px-5 py-3 text-muted" x-text="window.jbHelpers.openJobsCount($store.jobs.jobs, company.id)"></td>
                                <td class="px-5 py-3">
                                    <div class="flex justify-end">
                                        <button type="button" @click="openEdit(company)" :title="$t('common.edit')" class="rounded-lg p-1.5 text-muted hover:bg-gray-100 dark:hover:bg-gray-800"><x-icon name="edit" :size="16" /></button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <template x-if="$store.jobs.companies.length === 0">
                            <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('common.noResults')"></td></tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Create / edit modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="modalOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modalOpen = false"></div>
            <div class="surface-card relative w-full max-w-lg rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="editing ? $t('appCompanies.editCompany') : $t('appCompanies.newCompany')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <form class="space-y-4" @submit.prevent="save()">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('companies.fields.name')"></label>
                        <input required x-model="form.name" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('companies.fields.industry')"></label>
                            <input x-model="form.industry" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('companies.fields.size')"></label>
                            <select x-model="form.size" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                @foreach ($sizes as $s)<option value="{{ $s }}" x-text="$t('companies.sizes.{{ $s }}')"></option>@endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('companies.fields.location')"></label>
                            <input x-model="form.location" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('companies.fields.website')"></label>
                            <input x-model="form.website" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('companies.fields.about')"></label>
                        <textarea rows="3" x-model="form.about" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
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
            function appCompaniesPage() {
                const emptyForm = () => ({ name: '', industry: '', size: 'media', location: '', website: '', about: '' });
                return {
                    modalOpen: false,
                    editing: null,
                    form: emptyForm(),
                    openNew() { this.editing = null; this.form = emptyForm(); this.modalOpen = true; },
                    openEdit(c) {
                        this.editing = c;
                        this.form = { name: c.name, industry: c.industry, size: c.size, location: c.location, website: c.website, about: c.about };
                        this.modalOpen = true;
                    },
                    save() {
                        if (this.editing) {
                            $store.jobs.updateCompany(this.editing.id, { ...this.form });
                            $store.ui.notifySuccess($t('appCompanies.updated'));
                        } else {
                            $store.jobs.createCompany({ ...this.form });
                            $store.ui.notifySuccess($t('appCompanies.created'));
                        }
                        this.modalOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
