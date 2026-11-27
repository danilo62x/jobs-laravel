<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($stages = ['inscrito','triagem','entrevista','teste','proposta','contratado','reprovado'])

    <div x-data="candidatesPage()">
        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('candidates.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('candidates.subtitle')"></p>
        </div>

        {{-- Filters --}}
        <div class="surface-card rounded-2xl border p-4">
            <div class="flex flex-wrap gap-3">
                <div class="relative flex-1 min-w-[200px]">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="16" /></span>
                    <input type="text" x-model="query" :placeholder="$t('candidates.searchPlaceholder')"
                        class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent pl-9 pr-3 text-sm text-body" />
                </div>
                <select x-model="jobFilter" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                    <option value="" x-text="$t('candidates.filters.job')"></option>
                    <template x-for="j in $store.jobs.jobs" :key="j.id">
                        <option :value="j.id" x-text="j.title"></option>
                    </template>
                </select>
                <select x-model="stageFilter" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                    <option value="" x-text="$t('candidates.filters.stage')"></option>
                    @foreach ($stages as $s)
                        <option value="{{ $s }}" x-text="$t('stages.{{ $s }}')"></option>
                    @endforeach
                </select>
                <select x-model="skillFilter" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                    <option value="" x-text="$t('candidates.filters.skill')"></option>
                    <template x-for="s in skills" :key="s">
                        <option :value="s" x-text="s"></option>
                    </template>
                </select>
                <button type="button" @click="reset()"
                    class="ml-auto flex h-10 items-center gap-1.5 rounded-lg border border-themed px-3 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                    <x-icon name="x" :size="14" /> <span x-text="$t('common.clear')"></span>
                </button>
            </div>
        </div>

        {{-- Table --}}
        <div class="surface-card mt-6 overflow-hidden rounded-2xl border">
            <template x-if="filtered.length === 0">
                <div class="flex flex-col items-center py-16 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800"><x-icon name="users" :size="26" /></span>
                    <p class="mt-4 text-base font-semibold text-heading" x-text="$t('candidates.empty')"></p>
                </div>
            </template>
            <div x-show="filtered.length > 0" class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('candidates.columns.name')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('candidates.columns.job')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('candidates.columns.stage')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('candidates.columns.score')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('candidates.columns.applied')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="c in filtered" :key="c.id">
                            <tr @click="active = c" class="cursor-pointer border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="c.avatar" :alt="c.name" loading="lazy" class="h-9 w-9 shrink-0 rounded-full object-cover" />
                                        <div>
                                            <p class="font-medium text-heading" x-text="c.name"></p>
                                            <p class="text-xs text-muted" x-text="c.headline"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-body" x-text="$store.jobs.jobTitle(c.jobId)"></td>
                                <td class="px-5 py-3"><x-jobs.status-pill kind="stage" :status="'c.stage'" /></td>
                                <td class="px-5 py-3"><x-jobs.score-badge :score="'c.score'" /></td>
                                <td class="px-5 py-3 text-muted" x-text="$date(c.appliedAt)"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Detail drawer --}}
        <div x-show="active" x-cloak class="fixed inset-0 z-[80]" @keydown.escape.window="active = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="active = null"></div>
            <div class="surface-card absolute right-0 top-0 flex h-full w-full max-w-md flex-col border-l shadow-theme-xl"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full">
                <div class="flex items-center justify-between border-b border-themed px-5 py-4">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('candidates.detail')"></h3>
                    <button type="button" @click="active = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <div class="flex-1 overflow-y-auto p-5">
                    <template x-if="active">
                        <div class="space-y-6">
                            <div class="flex items-center gap-3">
                                <img :src="active.avatar" :alt="active.name" class="h-14 w-14 rounded-full object-cover" />
                                <div class="min-w-0 flex-1">
                                    <p class="text-base font-semibold text-heading" x-text="active.name"></p>
                                    <p class="text-sm text-muted" x-text="active.headline"></p>
                                </div>
                                <x-jobs.score-badge :score="'active.score'" size="md" />
                            </div>

                            <div class="space-y-3 text-sm">
                                <div class="flex items-center gap-2 text-body"><x-icon name="briefcase" :size="15" class="text-muted" /> <span x-text="$store.jobs.jobTitle(active.jobId)"></span></div>
                                <div class="flex items-center gap-2 text-body"><x-icon name="mail" :size="15" class="text-muted" /> <span x-text="active.email"></span></div>
                                <div class="flex items-center gap-2 text-body"><x-icon name="phone" :size="15" class="text-muted" /> <span x-text="active.phone"></span></div>
                                <div class="flex items-center gap-2 text-body"><x-icon name="map-pin" :size="15" class="text-muted" /> <span x-text="active.location"></span></div>
                                <div class="flex items-center gap-2"><x-jobs.status-pill kind="stage" :status="'active.stage'" /></div>
                            </div>

                            <div x-show="active.skills && active.skills.length">
                                <p class="mb-2 text-xs font-medium text-muted" x-text="$t('ats.candidate.skills')"></p>
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="s in active.skills" :key="s">
                                        <x-jobs.skill-tag label="s" />
                                    </template>
                                </div>
                            </div>

                            <div>
                                <p class="mb-1 text-xs font-medium text-muted" x-text="$t('ats.candidate.resume')"></p>
                                <p class="rounded-lg border border-themed p-3 text-sm text-body" x-text="active.resume"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function candidatesPage() {
                return {
                    query: '',
                    jobFilter: '',
                    stageFilter: '',
                    skillFilter: '',
                    active: null,
                    get skills() { return window.jbHelpers.allSkills($store.jobs.candidates); },
                    get filtered() {
                        return window.jbHelpers.filterCandidates($store.jobs.candidates, {
                            query: this.query,
                            jobId: this.jobFilter ? Number(this.jobFilter) : '',
                            stage: this.stageFilter,
                            skill: this.skillFilter,
                        });
                    },
                    reset() {
                        this.query = ''; this.jobFilter = ''; this.stageFilter = ''; this.skillFilter = '';
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
