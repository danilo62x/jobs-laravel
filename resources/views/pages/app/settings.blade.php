<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="{ tab: 'profile' }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('settings.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('settings.subtitle')"></p>
        </div>

        <div class="surface-card rounded-2xl border p-6">
            {{-- Tabs --}}
            <div class="mb-6 flex flex-wrap gap-1 border-b border-themed">
                @php($tabs = [
                    ['id' => 'profile', 'key' => 'settings.tabs.profile', 'icon' => 'user'],
                    ['id' => 'company', 'key' => 'settings.tabs.company', 'icon' => 'building'],
                    ['id' => 'notifications', 'key' => 'settings.tabs.notifications', 'icon' => 'bell'],
                ])
                @foreach ($tabs as $tb)
                    <button type="button" @click="tab = '{{ $tb['id'] }}'"
                        class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                        :class="tab === '{{ $tb['id'] }}' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-heading'">
                        <x-icon name="{{ $tb['icon'] }}" :size="16" /> <span x-text="$t('{{ $tb['key'] }}')"></span>
                    </button>
                @endforeach
            </div>

            {{-- Profile --}}
            <div x-show="tab === 'profile'"
                x-data="{ form: { name: $store.auth.user?.name || '', email: $store.auth.user?.email || '', role: $store.auth.user?.role || '' },
                    save() { $store.auth.updateProfile(this.form); $store.ui.notifySuccess($t('settings.saved')); } }">
                <form class="max-w-xl space-y-4" @submit.prevent="save()">
                    <div class="flex items-center gap-4">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-500 text-base font-bold text-white"
                            x-text="(form.name || '?').split(' ').slice(0,2).map(w => (w[0]||'').toUpperCase()).join('')"></span>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('settings.profile.name')"></label>
                            <input x-model="form.name" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('settings.profile.email')"></label>
                            <input type="email" x-model="form.email" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('settings.profile.role')"></label>
                        <input x-model="form.role" class="focus-ring w-full max-w-sm rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('settings.profile.save')"></button>
                </form>
            </div>

            {{-- Company --}}
            <div x-show="tab === 'company'" x-cloak
                x-data="{ form: { name: $store.auth.user?.company || 'Nimbus Tech', website: 'nimbus.tech', industry: 'Tecnologia' },
                    save() { $store.ui.notifySuccess($t('settings.saved')); } }">
                <form class="max-w-xl space-y-4" @submit.prevent="save()">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('settings.company.name')"></label>
                        <input x-model="form.name" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('settings.company.website')"></label>
                            <input x-model="form.website" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('settings.company.industry')"></label>
                            <input x-model="form.industry" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                    </div>
                    <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('settings.company.save')"></button>
                </form>
            </div>

            {{-- Notifications --}}
            <div x-show="tab === 'notifications'" x-cloak x-data="{ notif: { newApplications: true, interviews: true, weekly: false } }">
                <div class="max-w-xl">
                    @foreach (['newApplications', 'interviews', 'weekly'] as $k)
                        <div class="flex items-center justify-between border-b border-themed py-4 last:border-0">
                            <div>
                                <p class="text-sm font-medium text-heading" x-text="$t('settings.notifications.{{ $k }}')"></p>
                                <p class="text-xs text-muted" x-text="$t('settings.notifications.{{ $k }}Desc')"></p>
                            </div>
                            <button type="button" @click="notif.{{ $k }} = !notif.{{ $k }}"
                                class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition"
                                :class="notif.{{ $k }} ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                                <span class="inline-block h-4 w-4 transform rounded-full bg-white transition" :class="notif.{{ $k }} ? 'translate-x-6' : 'translate-x-1'"></span>
                            </button>
                        </div>
                    @endforeach
                    <button type="button" @click="$store.ui.notifySuccess($t('settings.saved'))" class="mt-5 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>
            </div>
        </div>
    </div>
</x-layout.app>
