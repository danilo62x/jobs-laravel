<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="atsBoard(@js($job['id']))">
        {{-- Header --}}
        <div class="mb-6">
            <nav aria-label="Breadcrumb" class="mb-2">
                <ol class="flex flex-wrap items-center gap-1.5 text-sm">
                    <li><a href="{{ route('app.jobs') }}" class="text-muted transition hover:text-brand-600" x-text="$t('appNav.jobs')"></a></li>
                    <li class="flex items-center gap-1.5"><x-icon name="chevron-right" :size="14" class="text-gray-400" /><span class="font-medium text-heading">{{ $job['title'] }}</span></li>
                </ol>
            </nav>
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-heading">{{ $job['title'] }}</h1>
                    <p class="mt-1 text-sm text-muted">
                        <span>{{ \App\Support\JbData::companyById($job['companyId'])['name'] ?? '' }}</span> ·
                        <span x-text="$t('jobs.candidates', { count: $store.jobs.candidateCount({{ $job['id'] }}) })"></span>
                    </p>
                </div>
                <a href="{{ route('app.jobs') }}" class="flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-700">
                    <x-icon name="arrow-right" :size="14" class="rotate-180" /> <span x-text="$t('ats.backToJobs')"></span>
                </a>
            </div>
        </div>

        {{-- Kanban columns --}}
        <div class="flex gap-4 overflow-x-auto pb-4">
            <template x-for="stage in stages" :key="stage.id">
                <div
                    @dragover.prevent="$event.dataTransfer.dropEffect = 'move'; overStage = stage.id"
                    @dragleave="if (!$event.currentTarget.contains($event.relatedTarget)) overStage = null"
                    @drop.prevent="onDrop(stage.id)"
                    class="flex w-72 shrink-0 flex-col rounded-2xl border p-3 transition"
                    :class="overStage === stage.id ? 'border-brand-400 bg-brand-50/60 dark:bg-brand-500/10' : 'border-themed surface-card'">
                    <div class="mb-3 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full" :style="`background-color: ${stage.color}`"></span>
                            <span class="text-sm font-semibold text-heading" x-text="$t('stages.' + stage.nameKey)"></span>
                            <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-muted dark:bg-gray-800" x-text="candidatesFor(stage.id).length"></span>
                        </div>
                    </div>

                    <div class="flex flex-1 flex-col gap-2.5 overflow-y-auto no-scrollbar" style="min-height: 80px">
                        <template x-for="cand in candidatesFor(stage.id)" :key="cand.id">
                            <div
                                draggable="true"
                                @dragstart="onDragStart($event, cand.id)"
                                @dragend="onDragEnd()"
                                @click="active = cand"
                                class="surface-card cursor-grab rounded-xl border p-3 shadow-theme-xs transition active:cursor-grabbing hover:shadow-theme-md"
                                :class="dragId === cand.id ? 'opacity-40' : ''">
                                <div class="flex items-center gap-2.5">
                                    <img :src="cand.avatar" :alt="cand.name" loading="lazy" class="h-9 w-9 shrink-0 rounded-full object-cover" />
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-heading" x-text="cand.name"></p>
                                        <p class="truncate text-xs text-muted" x-text="cand.headline"></p>
                                    </div>
                                    <x-jobs.score-badge :score="'cand.score'" />
                                </div>
                                <div class="mt-3 flex items-center justify-between border-t border-themed pt-3 text-xs text-muted">
                                    <span class="truncate" x-text="cand.location"></span>
                                    <span class="flex items-center gap-1"><x-icon name="clock" :size="12" /> <span x-text="$date(cand.appliedAt)"></span></span>
                                </div>
                            </div>
                        </template>
                        <template x-if="candidatesFor(stage.id).length === 0">
                            <div class="flex flex-1 items-center justify-center rounded-xl border border-dashed border-themed py-6 text-xs text-muted" x-text="$t('ats.dropHere')"></div>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        {{-- Candidate modal --}}
        <div x-show="active" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="active = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="active = null"></div>
            <div class="surface-card relative w-full max-w-lg rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <template x-if="active">
                    <div class="space-y-5">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <img :src="active.avatar" :alt="active.name" class="h-14 w-14 rounded-full object-cover" />
                                <div>
                                    <p class="text-base font-semibold text-heading" x-text="active.name"></p>
                                    <p class="text-sm text-muted" x-text="active.headline"></p>
                                </div>
                            </div>
                            <x-jobs.score-badge :score="'active.score'" size="md" />
                        </div>

                        <dl class="grid grid-cols-2 gap-4 text-sm">
                            <div><dt class="text-xs text-muted" x-text="$t('ats.candidate.contact')"></dt><dd class="font-medium text-heading" x-text="active.email"></dd></div>
                            <div><dt class="text-xs text-muted" x-text="$t('ats.candidate.location')"></dt><dd class="font-medium text-heading" x-text="active.location"></dd></div>
                            <div><dt class="text-xs text-muted" x-text="$t('ats.candidate.source')"></dt><dd class="font-medium text-heading" x-text="active.source"></dd></div>
                            <div><dt class="text-xs text-muted" x-text="$t('ats.candidate.appliedAt')"></dt><dd class="font-medium text-heading" x-text="$date(active.appliedAt)"></dd></div>
                        </dl>

                        <div x-show="active.skills && active.skills.length">
                            <p class="mb-2 text-xs text-muted" x-text="$t('ats.candidate.skills')"></p>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="s in active.skills" :key="s">
                                    <x-jobs.skill-tag label="s" />
                                </template>
                            </div>
                        </div>

                        <div>
                            <p class="text-xs text-muted" x-text="$t('ats.candidate.resume')"></p>
                            <p class="mt-1 rounded-lg border border-themed p-3 text-sm text-body" x-text="active.resume"></p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs text-muted" x-text="$t('ats.moveTo')"></p>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="s in stages" :key="s.id">
                                    <button type="button" :disabled="s.id === active.stage" @click="move(active.id, s.id); active.stage = s.id" class="disabled:opacity-40">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                            :class="s.id === active.stage ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300'">
                                            <span class="h-1.5 w-1.5 rounded-full" :style="`background-color: ${s.color}`"></span>
                                            <span x-text="$t('stages.' + s.nameKey)"></span>
                                        </span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function atsBoard(jobId) {
                return {
                    jobId,
                    stages: window.jbHelpers.stages(),
                    dragId: null,
                    overStage: null,
                    active: null,

                    candidatesFor(stageId) {
                        const grouped = window.jbHelpers.candidatesByStage($store.jobs.candidates, this.jobId);
                        return grouped[stageId] || [];
                    },
                    onDragStart(e, id) {
                        this.dragId = id;
                        e.dataTransfer.effectAllowed = 'move';
                        e.dataTransfer.setData('text/plain', String(id));
                    },
                    onDragEnd() {
                        this.dragId = null;
                        this.overStage = null;
                    },
                    move(id, stage) {
                        const cand = $store.jobs.candidates.find(c => c.id === id);
                        if (cand && cand.stage !== stage) {
                            $store.jobs.moveStage(id, stage);
                            const s = window.jbHelpers.getStage(stage);
                            $store.ui.notifySuccess($t('ats.moved', { stage: $t('stages.' + s.nameKey) }));
                        }
                    },
                    onDrop(stageId) {
                        if (this.dragId != null) this.move(this.dragId, stageId);
                        this.dragId = null;
                        this.overStage = null;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
