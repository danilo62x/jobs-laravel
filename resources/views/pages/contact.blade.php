<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($info = [
        ['icon' => 'mail', 'labelKey' => 'contact.emailLabel', 'value' => 'contato@vagas.com'],
        ['icon' => 'phone', 'labelKey' => 'contact.phoneLabel', 'value' => '+55 11 4002-8922'],
        ['icon' => 'map-pin', 'labelKey' => 'contact.addressLabel', 'value' => 'Av. Paulista, 1000 — São Paulo, SP'],
    ])
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8" x-data="{ form: { name: '', email: '', subject: '', message: '' }, errors: {},
        submit() {
            const e = {};
            if (!this.form.name.trim()) e.name = true;
            if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(this.form.email)) e.email = true;
            if (!this.form.message.trim()) e.message = true;
            this.errors = e;
            if (Object.keys(e).length) return;
            $store.ui.notifySuccess($t('contact.success'));
            this.form = { name: '', email: '', subject: '', message: '' };
        } }">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('contact.title')"></h1>
            <p class="mx-auto mt-4 max-w-xl text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="mt-12 grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="surface-card rounded-2xl border p-6 md:p-8">
                    <form class="space-y-4" @submit.prevent="submit()">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-heading" x-text="$t('contact.name')"></label>
                                <input x-model="form.name" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.name ? 'border-error-500' : 'border-themed'" />
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-heading" x-text="$t('contact.email')"></label>
                                <input type="email" x-model="form.email" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.email ? 'border-error-500' : 'border-themed'" />
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('contact.subject')"></label>
                            <input x-model="form.subject" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('contact.message')"></label>
                            <textarea x-model="form.message" rows="5" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.message ? 'border-error-500' : 'border-themed'"></textarea>
                        </div>
                        <button type="submit" class="rounded-lg bg-brand-500 px-6 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('contact.send')"></button>
                    </form>
                </div>
            </div>

            <div class="space-y-4">
                <h2 class="text-sm font-semibold text-heading" x-text="$t('contact.infoTitle')"></h2>
                @foreach ($info as $i)
                    <div class="surface-card flex items-center gap-3 rounded-xl border p-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="{{ $i['icon'] }}" :size="18" /></span>
                        <div>
                            <p class="text-xs text-muted" x-text="$t('{{ $i['labelKey'] }}')"></p>
                            <p class="text-sm font-medium text-heading">{{ $i['value'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layout.marketing>
