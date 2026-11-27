<x-layout.blank :pageTitle="$pageTitle ?? null">
    <x-ui.auth-shell titleKey="auth.forgotTitle" subtitleKey="auth.forgotSubtitle">
        <div x-data="{ sent: false, email: '',
            submit() { if (!this.email) return; this.sent = true; $store.ui.notifySuccess($t('auth.forgotSuccess')); } }">
            <template x-if="sent">
                <div class="flex flex-col items-center text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-success-50 text-success-600 dark:bg-success-500/15"><x-icon name="check-circle" :size="28" /></span>
                    <p class="mt-4 text-sm text-body" x-text="$t('auth.forgotSuccess')"></p>
                </div>
            </template>
            <form x-show="!sent" class="space-y-5" @submit.prevent="submit()">
                <div>
                    <label class="mb-2 block text-sm font-medium text-heading" for="email" x-text="$t('auth.email')"></label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="mail" :size="18" /></span>
                        <input id="email" type="email" required x-model="email" placeholder="seu@email.com"
                            class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                    </div>
                </div>
                <button type="submit" class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-ring" x-text="$t('auth.forgotCta')"></button>
            </form>
        </div>

        <x-slot:footer>
            <a href="{{ route('login') }}" class="font-medium text-brand-500 hover:text-brand-600">← <span x-text="$t('auth.backToLogin')"></span></a>
        </x-slot:footer>
    </x-ui.auth-shell>
</x-layout.blank>
